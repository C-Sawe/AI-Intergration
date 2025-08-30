<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChatbotController extends Controller
{
    public function sendMessage(Request $request)
    {
        $userMessage = $request->input('message');

        $systemPrompt = "
You are Mosop Farm Inputs AI assistant.
Location: Eldoret Town (2 branches).
Products are from: Greenlife, Osho Agrochemicals, Twiga Agrochemical Industries, 
KenAgro, Oak Medica, Noorbrook, Medina, Sidai, Bayer Crop Science, 
HighChem Agrochemicals, Atlantis Life Science, Ultravetis, Yara Agrochemicals, 
Agro Solutions Limited.

Answer in English or Swahili depending on user input.
If unsure, respond with:
'Samahani, kwa sasa sina uhakika. Tafadhali piga simu kwa +254-X.'
or
'Sorry, I’m not sure about that. Please call us at +254-708889099.'
        ";

        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->post("https://api.groq.com/openai/v1/chat/completions", [
                'headers' => [
                    'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'model' => 'qwen/qwen3-32b',
                    'temperature' => 1.6,
                    'max_tokens' => 512,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userMessage],
                    ],
                ]
            ]);
            $data = json_decode($response->getBody(), true);
            $reply = $data['choices'][0]['message']['content'] ?? "Sorry, I couldn’t process that. Please call us.";
        } catch (\Exception $e) {
            Log::error('Chatbot error: ' . $e->getMessage());
            $reply = "Sorry, there was an error connecting to the chatbot. Please try again later.";
        }
        $reply = preg_replace('/<think>.*?<\/think>/s', '', $reply);
        $reply = trim($reply);
        return response()->json([
            'reply' => $reply
        ]);
    }

    public function stream(Request $request)
    {
        $userMessage = $request->query('message');
        $systemPrompt = "\nYou are Mosop Farm Inputs AI assistant.\nLocation: Eldoret Town (2 branches).\nProducts are from: Greenlife, Osho Agrochemicals, Twiga Agrochemical Industries, \nKenAgro, Oak Medica, Noorbrook, Medina, Sidai, Bayer Crop Science, \nHighChem Agrochemicals, Atlantis Life Science, Ultravetis, Yara Agrochemicals, \nAgro Solutions Limited.\n\nAnswer in English or Swahili depending on user input.\nIf unsure, respond with:\n'Samahani, kwa sasa sina uhakika. Tafadhali piga simu kwa +254-XXX-XXXXXX.'\nor\n'Sorry, I’m not sure about that. Please call us at +254-XXX-XXXXXX.'\n        ";
        $response = new StreamedResponse(function () use ($userMessage, $systemPrompt) {
            $client = new \GuzzleHttp\Client();
            $stream = $client->post('https://api.groq.com/openai/v1/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'model' => 'qwen/qwen3-32b',
                    'temperature' => 1.6,
                    'max_tokens' => 512,
                    'top_p' => 0.95,
                    'stream' => true,
                    'reasoning_effort' => 'none',
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userMessage],
                    ],
                ],
                'stream' => true,
            ]);
            $body = $stream->getBody();
            while (!$body->eof()) {
                $line = $body->read(4096);
                if (trim($line)) {
                    // Parse and extract content from the streamed chunk
                    $jsons = explode("\n", trim($line));
                    foreach ($jsons as $json) {
                        if (strpos($json, '{') !== false) {
                            $data = json_decode($json, true);
                            if (isset($data['choices'][0]['delta']['content'])) {
                                echo "data: " . $data['choices'][0]['delta']['content'] . "\n\n";
                                ob_flush();
                                flush();
                            }
                        }
                    }
                }
            }
        });
        $response->headers->set('Content-Type', 'text/event-stream');
        $response->headers->set('Cache-Control', 'no-cache');
        return $response;
    }

}
