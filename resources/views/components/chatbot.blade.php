@extends('layouts.app')

<!-- Floating Chatbot Launcher -->
<div id="chatbot-launcher"
     class="chatbot-launcher">
    <span>💬</span>
</div>

<!-- Chatbot Widget -->
<div id="chatbot-widget" class="chatbot-widget">
    <!-- Header -->
    <div class="chatbot-header">
        <span>🌱 Agrochemicals AI Agent</span>
        <button id="chatbot-close" class="chatbot-close">✖</button>
    </div>

    <!-- Messages -->
    <div id="chatbot-messages" class="chatbot-messages">
        <div class="chatbot-hint">👋 Hello! I can help with farm inputs, pest control & agrochemicals. (English/Swahili)</div>
    </div>

    <!-- Input -->
    <div class="chatbot-input-area">
        <input id="chatbot-input" type="text" placeholder="Ask about crops, pests, or farm inputs..." />
        <button id="chatbot-send">➤</button>
    </div>
</div>

<script src="{{ asset('chatbot.js') }}"></script>

<style>
/* Floating Launcher */
.chatbot-launcher {
    position: fixed;
    bottom: 24px;
    right: 24px;
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #2d6a4f, #40916c);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 6px 18px rgba(0,0,0,0.3);
    z-index: 9999;
    transition: transform 0.2s ease, box-shadow 0.3s ease;
}
.chatbot-launcher:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 24px rgba(0,0,0,0.4);
}
.chatbot-launcher span {
    color: #fff;
    font-size: 32px;
}

/* Chatbot Widget */
.chatbot-widget {
    position: fixed;
    bottom: 110px;
    right: 24px;
    width: 420px;
    height: 560px;
    background: rgba(255,255,255,0.18);
    border: 1.5px solid rgba(255,255,255,0.35);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(31,38,135,0.37);
    backdrop-filter: blur(16px) saturate(180%);
    -webkit-backdrop-filter: blur(16px) saturate(180%);
    display: none;
    flex-direction: column;
    overflow: hidden;
    z-index: 9999;
    animation: fadeInUp 0.35s ease;
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Header */
.chatbot-header {
    background: rgba(22,101,52,0.9);
    color: #fff;
    padding: 16px;
    border-radius: 20px 20px 0 0;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.chatbot-close {
    background: transparent;
    border: none;
    color: #fff;
    font-size: 20px;
    cursor: pointer;
    transition: transform 0.2s ease;
}
.chatbot-close:hover {
    transform: rotate(90deg);
}

/* Messages */
.chatbot-messages {
    flex: 1;
    padding: 18px;
    overflow-y: auto;
    font-size: 15px;
    color: #222;
}
.chatbot-hint {
    color: #444;
    font-style: italic;
    margin-bottom: 10px;
}

/* Input Area */
.chatbot-input-area {
    display: flex;
    border-top: 1px solid rgba(255,255,255,0.3);
    background: rgba(255,255,255,0.25);
}
.chatbot-input-area input {
    flex: 1;
    border: none;
    padding: 14px;
    font-size: 15px;
    background: transparent;
    color: #222;
    outline: none;
}
.chatbot-input-area input::placeholder {
    color: #555;
}
.chatbot-input-area button {
    background: #166534;
    color: #fff;
    border: none;
    padding: 14px 18px;
    cursor: pointer;
    font-size: 18px;
    transition: background 0.3s ease;
}
.chatbot-input-area button:hover {
    background: #1b4332;
}
</style>
