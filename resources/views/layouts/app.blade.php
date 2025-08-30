<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Mosop Farm Inputs | Agrochemical AI Agent</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Background gradient */
    body {
      background: linear-gradient(135deg, #d9fbee, #f0fff4);
      min-height: 100vh;
      font-family: 'Segoe UI', sans-serif;
    }

    /* Glassmorphism effect */
    .glass {
      background: rgba(255, 255, 255, 0.15);
      border-radius: 20px;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    }

    /* Navbar */
    .navbar {
      background: rgba(255, 255, 255, 0.25) !important;
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }
    .navbar-brand {
      font-weight: bold;
      color: #1b4332 !important;
      font-size: 1.3rem;
    }
    .nav-link {
      color: #2d6a4f !important;
      font-weight: 500;
      transition: color 0.3s ease;
    }
    .nav-link:hover {
      color: #40916c !important;
    }

    /* Hero */
    .hero {
      text-align: center;
      padding: 100px 20px;
      color: #1b4332;
    }
    .hero h1 {
      font-size: 2.8rem;
      font-weight: 700;
    }
    .hero p {
      font-size: 1.2rem;
      margin-top: 15px;
      color: #2d6a4f;
    }
    .btn-glass {
      padding: 12px 24px;
      border-radius: 12px;
      border: none;
      font-weight: 600;
      background: rgba(45, 106, 79, 0.8);
      color: #fff;
      transition: 0.3s;
    }
    .btn-glass:hover {
      background: rgba(45, 106, 79, 1);
    }

    /* Section cards */
    .section {
      padding: 60px 0;
    }
    .glass-card {
      padding: 30px;
      margin: 15px 0;
    }

    /* Footer */
    .footer {
      background: rgba(45, 106, 79, 0.9);
      color: #fff;
      padding: 20px 0;
      text-align: center;
      backdrop-filter: blur(8px);
    }

    /* Chatbot placeholder (bottom right) */
    #chatbot {
      position: fixed;
      bottom: 20px;
      right: 20px;
      width: 320px;
      height: 450px;
      border-radius: 16px;
      overflow: hidden;
      z-index: 9999;
      display: none; /* hidden until toggled */
    }
    #chat-toggle {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: #2d6a4f;
      color: #fff;
      border: none;
      padding: 14px;
      border-radius: 50%;
      font-size: 20px;
      cursor: pointer;
      z-index: 10000;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="#">🌱 Mosop Farm Inputs</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#products">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <h1>Agrochemicals AI Agent for Farmers</h1>
      <p>Your trusted digital assistant for crop care, pest control, and farm productivity.</p>
      <a href="#products" class="btn-glass mt-3">Explore Solutions</a>
    </div>
  </section>

  <!-- Products Section -->
  <section id="products" class="section">
    <div class="container">
      <h2 class="text-center mb-5">Our Partner Agrochemical Brands</h2>
      <div class="row">
        <div class="col-md-4">
          <div class="glass glass-card">
            <h4>🌾 Greenlife</h4>
            <p>Trusted crop protection and productivity enhancers.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="glass glass-card">
            <h4>🧪 Bayer Crop Science</h4>
            <p>Innovations for sustainable farming and healthier harvests.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="glass glass-card">
            <h4>🐄 Twiga Agrochemicals</h4>
            <p>Wide range of inputs for livestock and crop success.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="section">
    <div class="container">
      <div class="glass glass-card text-center">
        <h2>About Us</h2>
        <p>Mosop Farm Inputs, based in Eldoret, provides quality agrochemicals from leading companies.  
           With 2 branches, we are committed to empowering farmers with modern tools and AI-driven support.</p>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="section">
    <div class="container">
      <div class="glass glass-card text-center">
        <h2>Contact Us</h2>
        <p>📍 Eldoret Town | 2 Branches</p>
        <p>📞 Call: <a href="tel:+254708889099">+254 708 889 099</a></p>
        <p>💬 WhatsApp: <a href="https://wa.me/254708889099">Chat with us</a></p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    Mosop Farm Inputs &copy; {{ date('Y') }} | Empowering Farmers with AI
  </footer>

  <!-- Chatbot toggle + iframe -->
  
  <iframe id="chatbot" src="/chatbot"></iframe>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const toggleBtn = document.getElementById('chat-toggle');
    const chatbot = document.getElementById('chatbot');
    toggleBtn.addEventListener('click', () => {
      chatbot.style.display = chatbot.style.display === 'none' ? 'block' : 'none';
    });
  </script>
</body>
</html>
