# 🌱 Agrochemicals AI Agent – Mosop Farm Inputs

An AI-powered chatbot built with **Laravel (PHP)** and **JavaScript** to support farmers with questions about:
- Agrochemical products & safe usage
- Pest & crop management
- Information about Mosop Farm Inputs branches
- General farming guidance  

If the chatbot cannot confidently answer, it **refers the user to a support phone number** for direct help.

---

## 🚀 Features
- 🤖 AI chatbot integrated with a free/open-source LLM API (e.g., Groq)
- 💬 Persistent chat history for each session
- 🌐 Supports **English & Swahili**
- 🎨 **Modern glassmorphism UI** with blur & transparency effects
- 📱 Floating chatbot widget that works on desktop & mobile
- 🔄 Falls back to a **human support number** if AI cannot answer
- 🔐 Secured with Laravel CSRF protection

---

## 🛠️ Tech Stack
- **Backend:** Laravel 10 (PHP)
- **Frontend:** Vanilla JavaScript + Bootstrap 5
- **Database:** SQLite / MySQL (for session & chat history)
- **AI API:** Groq / Open source LLM API
- **Styling:** Glassmorphism + Bootstrap

---

## 📦 Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/your-username/agrochemicals-ai-agent.git
   cd agrochemicals-ai-agent
Install dependencies

bash
Copy code
composer install
npm install
Set up environment
Copy .env.example to .env and update:

env
Copy code
APP_NAME="Agrochemicals AI Agent"
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite   # or mysql
GROQ_API_KEY=your_api_key_here
Run migrations

bash
Copy code
php artisan migrate
Start the server

bash
Copy code
php artisan serve
Visit:
👉 http://127.0.0.1:8000

📸 Screenshots

🌱 Roadmap
 Add voice input/output for farmers

 Multi-language (local African dialects)

 Offline FAQ fallback system

 Admin dashboard to train FAQs