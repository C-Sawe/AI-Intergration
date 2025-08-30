<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('components.chatbot');
});

use App\Http\Controllers\ChatbotController;


Route::get('/chatbot/history', function () {
    return response()->json(['history' => session('chat_history', [])]);
});

Route::post('/chatbot/send', [ChatbotController::class, 'sendMessage']);
Route::get('/chatbot/stream', [ChatbotController::class, 'stream']);