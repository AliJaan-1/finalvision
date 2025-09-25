<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>StockX</title>

  <link rel="preconnect" href="https://cdn.jsdelivr.net">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <script> tailwind = { config: { corePlugins: { preflight: false } } };</script>
  <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@700;800;900&display=swap"
    rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <style>
    :root {
      --primary: #0066cc;
      --primary-dark: #0052a3;
      --secondary: #1a365d;
      --accent: #f5f5f5;
      --dark: #000000;
      --darker: #000000;
      --card-bg: rgba(26, 26, 26, .9);
      --border-color: rgba(255, 255, 255, .1);
      --transition: all .3s cubic-bezier(.4, 0, .2, 1);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0
    }

    html {
      scroll-behavior: smooth
    }

    body {
      font-family: 'Inter', sans-serif;
      color: #ffffff;
      background: #000000;
      min-height: 100vh;
      overflow-x: hidden;
      position: relative;
    }

    body::before {
      content: "";
      position: fixed;
      inset: 0;
      z-index: -1;
      background: url('https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&w=1600&q=60') center/cover no-repeat;
      opacity: .03;
    }

    /* NAVBAR */
    .navbar {
      background: rgba(26, 26, 26, .95);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--border-color);
      transition: var(--transition);
      padding: 1rem 0;
    }

    .navbar.scrolled {
      padding: .5rem 0;
      background: rgba(26, 26, 26, .98);
      box-shadow: 0 4px 20px rgba(0, 0, 0, .3)
    }

    .navbar-brand {
      font-family: 'Poppins', sans-serif;
      font-weight: 800;
      color: var(--primary) !important;
      letter-spacing: -.5px
    }

    .navbar .nav-link {
      color: #ffffff !important;
      font-weight: 500;
      position: relative
    }

    .navbar .nav-link:hover {
      color: var(--primary) !important
    }

    .navbar .nav-link::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -2px;
      width: 0;
      height: 2px;
      background: var(--primary);
      transition: width .3s
    }

    .navbar .nav-link:hover::after {
      width: 100%
    }

    @media (min-width: 992px) {
      .navbar .desktop-menu {
        display: flex !important;
      }

      .navbar .navbar-toggler {
        display: none !important;
      }
    }

    @media (max-width: 991.98px) {
      .navbar .desktop-menu {
        display: none !important;
      }

      .navbar .navbar-toggler {
        display: inline-flex !important;
      }
    }

    .offcanvas {
      z-index: 1300;
      background: #1a1a1a;
      color: #ffffff;
      max-width: 320px;
    }

    .offcanvas .nav-link {
      color: #ffffff;
    }

    .offcanvas .nav-link:hover {
      color: var(--primary);
    }

    .btn-custom {
      padding: .6rem 1.5rem;
      border-radius: 50px;
      font-weight: 600;
      border: 1px solid var(--primary);
      position: relative;
      overflow: hidden;
      transition: var(--transition);
      background: #1a1a1a;
      color: var(--primary);
    }

    .btn-custom::before {
      content: "";
      position: absolute;
      inset: 0;
      width: 0;
      background: var(--primary);
      transition: width .3s;
      z-index: -1
    }

    .btn-custom:hover::before {
      width: 100%
    }

    .btn-custom:hover {
      color: #ffffff;
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(0, 102, 204, .2)
    }

    .btn-primary-custom {
      background: var(--primary);
      color: #ffffff;
      box-shadow: 0 4px 15px rgba(0, 102, 204, .4)
    }

    .btn-primary-custom:hover {
      background: var(--primary-dark);
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(0, 102, 204, .5)
    }

    .btn-secondary-custom {
      background: transparent;
      color: var(--primary);
      border: 2px solid var(--primary)
    }

    .btn-secondary-custom:hover {
      background: var(--primary);
      color: #ffffff;
      transform: translateY(-3px)
    }

    .hero-section {
      min-height: 100vh;
      display: flex;
      align-items: center;
      padding: 6rem 0 4rem;
      position: relative;
      overflow: hidden;
      background: linear-gradient(rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.95)),
        url('https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
    }

    .hero-bg-pattern {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image:
        radial-gradient(circle at 10% 20%, rgba(0, 102, 204, 0.08) 0%, transparent 20%),
        radial-gradient(circle at 80% 60%, rgba(0, 102, 204, 0.1) 0%, transparent 30%),
        radial-gradient(circle at 40% 80%, rgba(0, 102, 204, 0.08) 0%, transparent 15%);
      z-index: -1;
    }

    .hero-grid {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image:
        linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
      background-size: 40px 40px;
      z-index: -1;
    }

    .hero-title {
      font-family: 'Poppins', sans-serif;
      font-weight: 900;
      font-size: clamp(2.5rem, 8vw, 5rem);
      line-height: 1.1;
      margin-bottom: 1.5rem;
      background: linear-gradient(90deg, #ffffff, #e0e0e0);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      position: relative;
      z-index: 2;
      text-shadow: 0 2px 15px rgba(0, 0, 0, 0.8);
    }

    .hero-subtitle {
      font-size: clamp(1rem, 3vw, 1.25rem);
      color: #ffffff;
      max-width: 800px;
      margin: 0 auto 2.5rem;
      position: relative;
      z-index: 2;
      text-shadow: 0 1px 8px rgba(0, 0, 0, 0.9);
    }

    .hero-content-wrapper {
      position: relative;
      z-index: 2;
      /* Darker background for better text contrast */
      background: rgba(0, 0, 0, 0.7);
      padding: 2.5rem;
      border-radius: 16px;
      backdrop-filter: blur(8px);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .hero-badges {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      margin-top: 2rem;
      justify-content: center;
      position: relative;
      z-index: 2;
    }

    .hero-badge {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.25);
      border-radius: 50px;
      padding: 0.6rem 1.2rem;
      font-size: 0.9rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      transition: var(--transition);
    }

    .hero-badge:hover {
      background: rgba(0, 102, 204, 0.25);
      transform: translateY(-3px);
    }

    .hero-badge i {
      color: var(--primary);
    }

    .floating-shape {
      position: absolute;
      border-radius: 50%;
      filter: blur(40px);
      z-index: 1;
      animation: float 9s ease-in-out infinite;
    }

    .shape-1 {
      width: 300px;
      height: 300px;
      top: 10%;
      left: 5%;
      background: rgba(0, 102, 204, .15);
    }

    .shape-2 {
      width: 200px;
      height: 200px;
      bottom: 10%;
      right: 10%;
      background: rgba(26, 54, 93, .15);
    }

    .shape-3 {
      width: 150px;
      height: 150px;
      top: 50%;
      left: 50%;
      background: rgba(0, 102, 204, 0.2);
      animation: float 12s ease-in-out infinite reverse;
    }

    @keyframes float {

      0%,
      100% {
        transform: translateY(0) rotate(0)
      }

      50% {
        transform: translateY(-18px) rotate(5deg)
      }
    }

    .hero-particles {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 1;
    }

    .particle {
      position: absolute;
      background-color: rgba(255, 255, 255, 0.6);
      border-radius: 50%;
    }

    .particle-1 {
      width: 10px;
      height: 10px;
      top: 20%;
      left: 20%;
      animation: particle-float 15s infinite linear;
    }

    .particle-2 {
      width: 15px;
      height: 15px;
      top: 60%;
      left: 80%;
      animation: particle-float 12s infinite linear;
      animation-delay: 2s;
    }

    .particle-3 {
      width: 8px;
      height: 8px;
      top: 80%;
      left: 30%;
      animation: particle-float 18s infinite linear;
      animation-delay: 5s;
    }

    @keyframes particle-float {
      0% {
        transform: translate(0, 0);
        opacity: 0;
      }

      10% {
        opacity: 1;
      }

      90% {
        opacity: 1;
      }

      100% {
        transform: translate(100px, -100px);
        opacity: 0;
      }
    }

    .features-section {
      padding: 6rem 0;
      background: #0a0a0a;
    }

    .project-section {
      padding: 6rem 0;
      background: #0f0f0f;
    }

    .section-title {
      font-family: 'Poppins', sans-serif;
      font-weight: 800;
      font-size: clamp(2rem, 5vw, 3.5rem);
      margin-bottom: 1rem;
      display: inline-block;
      position: relative;
      color: #ffffff;
    }

    .section-title::after {
      content: "";
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      bottom: -10px;
      width: 80px;
      height: 4px;
      background: var(--primary);
      border-radius: 2px
    }

    .section-subtitle {
      color: #cccccc;
      max-width: 700px;
      margin: 0 auto 3rem
    }

    .feature-card,
    .project-card {
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 16px;
      padding: 2rem;
      transition: var(--transition);
      backdrop-filter: blur(10px);
      height: 100%;
    }

    .feature-card {
      position: relative;
      overflow: hidden
    }

    .feature-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, var(--primary), var(--secondary));
      transform: scaleX(0);
      transform-origin: left;
      transition: transform .3s
    }

    .feature-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, .3)
    }

    .feature-card:hover::before {
      transform: scaleX(1)
    }

    .feature-icon {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.5rem;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      box-shadow: 0 10px 20px rgba(0, 102, 204, .3)
    }

    .feature-icon i {
      color: #ffffff;
      font-size: 1.75rem
    }

    .feature-title {
      color: #ffffff;
      font-weight: 700
    }

    .feature-text {
      color: #cccccc
    }

    .tech-badge {
      display: inline-flex;
      align-items: center;
      background: rgba(0, 102, 204, .1);
      padding: .5rem 1rem;
      border-radius: 50px;
      margin: .25rem;
      font-size: .9rem;
      transition: var(--transition);
      border: 1px solid rgba(0, 102, 204, .2);
    }

    .tech-badge:hover {
      background: rgba(0, 102, 204, .2);
      transform: translateY(-3px)
    }

    .tech-badge i {
      margin-right: .5rem;
      font-size: 1.25rem;
      color: var(--primary);
    }

    footer {
      background: linear-gradient(135deg, #1a1a1a, #0a0a0a);
      border-top: 1px solid var(--border-color);
      padding: 3rem 0 1.5rem;
      color: #ffffff;
    }

    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      text-align: center
    }

    .social-links a {
      width: 40px;
      height: 40px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      background: rgba(255, 255, 255, .1);
      color: #ffffff;
      margin: 0 .5rem;
      transition: var(--transition)
    }

    .social-links a:hover {
      background: var(--primary);
      color: #ffffff;
      transform: translateY(-5px)
    }

    .loader {
      position: fixed;
      inset: 0;
      background: #000000;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      transition: opacity .5s
    }

    .loader.hidden {
      opacity: 0;
      pointer-events: none
    }

    .loader-circle {
      width: 50px;
      height: 50px;
      border: 5px solid rgba(0, 102, 204, .1);
      border-top-color: var(--primary);
      border-radius: 50%;
      animation: spin 1s linear infinite
    }

    @keyframes spin {
      to {
        transform: rotate(360deg)
      }
    }

    .form-control {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      color: #ffffff;
    }

    .form-control:focus {
      background: rgba(255, 255, 255, 0.08);
      border-color: var(--primary);
      box-shadow: 0 0 0 0.25rem rgba(0, 102, 204, 0.25);
    }

    .form-control::placeholder {
      color: #888888;
    }

    .form-label {
      color: #ffffff;
    }

    /* New styles for added images */
    .feature-image-container {
      position: relative;
      margin-top: 1.5rem;
      border-radius: 12px;
      overflow: hidden;
      height: 180px;
    }

    .feature-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .feature-card:hover .feature-image {
      transform: scale(1.05);
    }

    .project-image-container {
      position: relative;
      margin-bottom: 1.5rem;
      border-radius: 12px;
      overflow: hidden;
      height: 200px;
    }

    .project-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .project-card:hover .project-image {
      transform: scale(1.03);
    }

    .image-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.5));
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .feature-card:hover .image-overlay,
    .project-card:hover .image-overlay {
      opacity: 1;
    }

    .overlay-text {
      color: white;
      font-weight: 600;
      text-align: center;
      padding: 0 1rem;
      text-shadow: 0 1px 3px rgba(0, 0, 0, 0.8);
    }

    @media (max-width: 768px) {
      .hero-section {
        padding: 4rem 0 2rem;
        background-position: center;
      }

      .hero-title {
        font-size: 2.5rem;
      }

      .hero-subtitle {
        font-size: 1rem;
      }

      .hero-content-wrapper {
        padding: 1.5rem;
      }

      .features-section,
      .project-section {
        padding: 4rem 0;
      }

      .section-title {
        font-size: 1.8rem;
      }

      .feature-card,
      .project-card {
        padding: 1.5rem;
        margin-bottom: 1.5rem;
      }

      .feature-icon {
        width: 60px;
        height: 60px;
      }

      .feature-icon i {
        font-size: 1.5rem;
      }

      .btn-custom {
        padding: 0.5rem 1.2rem;
        font-size: 0.9rem;
      }

      .navbar-brand {
        font-size: 1.3rem;
      }

      .hero-badges {
        gap: 0.5rem;
      }

      .hero-badge {
        font-size: 0.8rem;
        padding: 0.4rem 0.8rem;
      }

      .feature-image-container {
        height: 140px;
        margin-top: 1rem;
      }

      .project-image-container {
        height: 160px;
        margin-bottom: 1rem;
      }

      .overlay-text {
        font-size: 0.9rem;
      }
    }

    @media (max-width: 576px) {
      .hero-title {
        font-size: 2rem;
      }

      .hero-subtitle {
        font-size: 0.9rem;
      }

      .feature-image-container {
        height: 120px;
      }

      .project-image-container {
        height: 140px;
      }
    }
  </style>
</head>

<body>
  <div class="loader" id="loader">
    <div class="loader-circle"></div>
  </div>

  <nav class="navbar navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="#">
        <i class="fas fa-shield-alt text-white text-lg"></i><span>StockX</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#StockXMenu"
        aria-controls="StockXMenu" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="desktop-menu ms-auto align-items-center gap-2">
        <a class="nav-link px-2" href="#hero">Home</a>
        <a class="nav-link px-2" href="#features">Features</a>
        <a class="nav-link px-2" href="#project-details">About</a>
        <a class="nav-link px-2" href="#contact">Contact</a>
        @guest
          <a href="{{ route('login') }}" class="btn btn-primary-custom">Login</a>
          <a href="{{ route('register') }}" class="btn btn-primary-custom">Register</a>

        @endguest
        @auth
          <a href="{{ url('/dashboard') }}" class="btn btn-primary-custom">Dashboard</a>
        @endauth
      </div>
    </div>
  </nav>

  <div class="offcanvas offcanvas-end" tabindex="-1" id="StockXMenu" aria-labelledby="StockXMenuLabel"
    data-bs-backdrop="static">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="StockXMenuLabel">StockX</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-2">
      <a class="nav-link" data-bs-dismiss="offcanvas" href="#hero">Home</a>
      <a class="nav-link" data-bs-dismiss="offcanvas" href="#features">Features</a>
      <a class="nav-link" data-bs-dismiss="offcanvas" href="#project-details">About</a>
      <a class="nav-link" data-bs-dismiss="offcanvas" href="#contact">Contact</a>
      <div class="pt-2 border-top border-secondary mt-2"></div>
      @guest
        <a data-bs-dismiss="offcanvas" href="{{ route('login') }}" class="btn btn-primary-custom w-100">Login</a>
      @endguest
      @auth
        <a data-bs-dismiss="offcanvas" href="{{ url('/dashboard') }}" class="btn btn-primary-custom w-100">Dashboard</a>
      @endauth
    </div>
  </div>

  <section id="hero" class="hero-section">
    <div class="hero-bg-pattern"></div>
    <div class="hero-grid"></div>

    <div class="hero-particles">
      <div class="particle particle-1"></div>
      <div class="particle particle-2"></div>
      <div class="particle particle-3"></div>
    </div>

    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>

    <div class="container">
      <div class="row align-items-center min-vh-100">
        <div class="col-lg-12 text-center">
          <div class="hero-content-wrapper" data-aos="fade-up">
            <h1 class="hero-title">StockX Management System</h1>
            <p class="hero-subtitle">A comprehensive business management solution designed to streamline your
              operations, manage staff, track attendance, handle inventory, and optimize your workflow.</p>

            <div class="hero-badges">
              <div class="hero-badge">
                <i class="fas fa-users"></i>
                <span>Staff Management</span>
              </div>
              <div class="hero-badge">
                <i class="fas fa-calendar-check"></i>
                <span>Attendance Tracking</span>
              </div>
              <div class="hero-badge">
                <i class="fas fa-boxes"></i>
                <span>Inventory Control</span>
              </div>
            </div>

            <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
              @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-primary-custom"><i class="fas fa-rocket me-2"></i> Get
                  Started</a>
              @endauth
              @guest
                <a href="{{ route('login') }}" class="btn btn-primary-custom"><i class="fas fa-sign-in-alt me-2"></i>
                  Login to Access</a>
              @endguest
              <a href="#features" class="btn btn-secondary-custom"><i class="fas fa-info-circle me-2"></i> Learn
                More</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="features" class="features-section">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="section-title">Powerful Features</h2>
        <p class="section-subtitle">Discover the comprehensive capabilities of StockX Management System</p>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-users"></i></div>
            <h3 class="feature-title">Staff Management</h3>
            <p class="feature-text">Efficiently manage your staff members, roles, and permissions with our intuitive
              interface.</p>
            <div class="feature-image-container">
              <img
                src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80"
                alt="Staff Management" class="feature-image">
              <div class="image-overlay">
                <div class="overlay-text">Manage your team efficiently</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
          <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-calendar-check"></i></div>
            <h3 class="feature-title">Attendance Tracking</h3>
            <p class="feature-text">Monitor employee attendance, track working hours, and manage time-offs seamlessly.
            </p>
            <div class="feature-image-container">
              <img
                src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80"
                alt="Attendance Tracking" class="feature-image">
              <div class="image-overlay">
                <div class="overlay-text">Track attendance with ease</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
          <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-boxes"></i></div>
            <h3 class="feature-title">Fabric Inventory</h3>
            <p class="feature-text">Keep track of your fabric stock, manage suppliers, and optimize inventory levels.
            </p>
            <div class="feature-image-container">
              <img
                src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80"
                alt="Fabric Inventory" class="feature-image">
              <div class="image-overlay">
                <div class="overlay-text">Optimize your inventory</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
          <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
            <h3 class="feature-title">Analytics & Reports</h3>
            <p class="feature-text">Generate detailed reports and gain insights into your business performance.</p>
            <div class="feature-image-container">
              <img
                src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80"
                alt="Analytics & Reports" class="feature-image">
              <div class="image-overlay">
                <div class="overlay-text">Data-driven decisions</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="500">
          <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
            <h3 class="feature-title">Secure & Reliable</h3>
            <p class="feature-text">Built with security in mind, ensuring your data is safe and accessible only to
              authorized users.</p>
            <div class="feature-image-container">
              <img
                src="https://images.unsplash.com/photo-1563013544-824ae1b704d3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80"
                alt="Secure & Reliable" class="feature-image">
              <div class="image-overlay">
                <div class="overlay-text">Enterprise-grade security</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="600">
          <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
            <h3 class="feature-title">Mobile Responsive</h3>
            <p class="feature-text">Access your management system from any device, anywhere, with our responsive design.
            </p>
            <div class="feature-image-container">
              <img
                src="https://media.istockphoto.com/id/2232843523/photo/ui-ux-design-and-development-concepts-developers-interact-with-cutting-edge-virtual-screens.webp?a=1&b=1&s=612x612&w=0&k=20&c=oRxcqQ6K26SrfueA-zgyxhk28yWC-Mlnlg1GEgVB8FA="
                alt="Mobile Responsive" class="feature-image">
              <div class="image-overlay">
                <div class="overlay-text">Access anywhere, anytime</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="project-details" class="project-section">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="section-title">About StockX</h2>
        <p class="section-subtitle">Learn more about our comprehensive management solution</p>
      </div>
      <div class="row g-4">
        <div class="col-lg-6" data-aos="fade-right">
          <div class="project-card">
            <div class="project-image-container">
              <img
                src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80"
                alt="StockX Dashboard" class="project-image">
            </div>
            <h3 class="feature-title mb-4">Project Overview</h3>
            <p class="feature-text mb-4">StockX Management System is a comprehensive Laravel-based application designed
              to revolutionize retail and business operations. Built with modern web technologies, it provides a robust
              platform for managing staff, tracking attendance, handling inventory, and optimizing retail workflow with
              ease.</p>
            <div class="mt-4">
              <h4 class="text-white mb-3">Key Features:</h4>
              <ul class="list-unstyled">
                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Laravel 11 Framework</li>
                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Tailwind CSS for Styling</li>
                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> MySQL Database</li>
                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Responsive Design</li>
                <li><i class="fas fa-check text-primary me-2"></i> Role-based Access Control</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left">
          <div class="project-card">
            <div class="project-image-container">
              <img
                src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80"
                alt="Technology Stack" class="project-image">
            </div>
            <h3 class="feature-title mb-4">Key Technologies</h3>
            <p class="feature-text mb-4">Our system is built with cutting-edge technologies to ensure performance,
              security, and scalability.</p>
            <div class="d-flex flex-wrap">
              <div class="tech-badge"><i class="fab fa-laravel text-primary"></i><span>Laravel</span></div>
              <div class="tech-badge"><i class="fab fa-php text-primary"></i><span>PHP</span></div>
              <div class="tech-badge"><i class="fas fa-database text-success"></i><span>MySQL</span></div>
              <div class="tech-badge"><i class="fab fa-css3-alt text-info"></i><span>Tailwind</span></div>
              <div class="tech-badge"><i class="fab fa-js text-warning"></i><span>JavaScript</span></div>
              <div class="tech-badge"><i class="fab fa-bootstrap text-purple"></i><span>Bootstrap</span></div>
            </div>

            <div class="mt-4">
              <h4 class="text-white mb-3">Benefits:</h4>
              <ul class="list-unstyled">
                <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i> Streamlined Operations</li>
                <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i> Increased Efficiency</li>
                <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i> Better Decision Making</li>
                <li><i class="fas fa-arrow-right text-primary me-2"></i> Enhanced Security</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="contact" class="project-section">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="section-title">Contact Us</h2>
        <p class="section-subtitle">Get in touch with our team for any inquiries or support</p>
      </div>
      <div class="row g-4 justify-content-center">
        <div class="col-lg-6" data-aos="fade-up">
          <div class="project-card">
            <form method="POST" action="{{ route('contact.send') }}">
              @csrf
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label" for="name">Your Name</label>
                  <input id="name" name="name" type="text" class="form-control text-white" placeholder="Enter Your Name"
                    required>
                </div>
                <div class="col-md-6">
                  <label class="form-label" for="email">Your Email</label>
                  <input id="email" name="email" type="email" class="form-control text-white"
                    placeholder="Enter Your Email" required>
                </div>
                <div class="col-12">
                  <label class="form-label" for="subject">Subject</label>
                  <input id="subject" name="subject" type="text" class="form-control text-white"
                    placeholder="How can we help?" required>
                </div>
                <div class="col-12">
                  <label class="form-label" for="message">Message</label>
                  <textarea id="message" name="message" rows="5" class="form-control text-white"
                    placeholder="Your message here..." required></textarea>
                </div>
                <div class="col-12 text-center">
                  <button type="submit" class="btn btn-primary-custom">
                    <i class="fas fa-paper-plane me-2"></i> Send Message
                  </button>
                </div>
              </div>
            </form>

            @if(session('success'))
              <div class="alert alert-success mt-3">{{ session('success') }}</div>
            @endif

            @if($errors->any())
              <div class="alert alert-danger mt-3">
                <ul class="mb-0">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

          </div>
        </div>

        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
          <div class="project-card h-100">
            <div class="project-image-container mb-4">
              <img
                src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80"
                alt="Contact Us" class="project-image">
            </div>
            <h3 class="feature-title mb-4">Contact Information</h3>
            <div class="d-flex align-items-center mb-3">
              <div class="feature-icon me-3" style="width:50px;height:50px;"><i class="fas fa-map-marker-alt"></i></div>
              <div>
                <h5 class="text-white mb-0">Address</h5>
                <p class="text-white mb-0">123 Business Street, Suite 100, New York, NY 10001</p>
              </div>
            </div>
            <div class="d-flex align-items-center mb-3">
              <div class="feature-icon me-3" style="width:50px;height:50px;"><i class="fas fa-phone"></i></div>
              <div>
                <h5 class="text-white mb-0">Phone</h5>
                <p class="text-white mb-0">+1 (555) 123-4567</p>
              </div>
            </div>
            <div class="d-flex align-items-center">
              <div class="feature-icon me-3" style="width:50px;height:50px;"><i class="fas fa-envelope"></i></div>
              <div>
                <h5 class="text-white mb-0">Email</h5>
                <p class="text-white mb-0">info@StockX.com</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <div class="footer-content">
      <div class="mb-4" data-aos="fade-up">
        <h3 class="mb-3">StockX Management System</h3>
        <p class="text-white">Comprehensive solution for modern retail management</p>
      </div>
      <div class="social-links mb-4" data-aos="fade-up" data-aos-delay="100">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
        <a href="#"><i class="fab fa-github"></i></a>
      </div>
      <div class="border-top border-white pt-3" data-aos="fade-up" data-aos-delay="200">
        <p class="text-white mb-0">&copy; 2024 StockX Management System. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <script>
    AOS.init({ duration: 800, once: true, disable: 'mobile' });

    window.addEventListener('load', () =>
      setTimeout(() => document.getElementById('loader').classList.add('hidden'), 500)
    );

    (function () {
      const nav = document.querySelector('.navbar');
      let ticking = false;
      const THRESH = 80, HYST = 12;
      let last = null;
      function onScroll() {
        const y = window.scrollY || window.pageYOffset;
        const shrink = y > THRESH;
        if (shrink !== last) {
          if (shrink) nav.classList.add('scrolled');
          else if (y < THRESH - HYST) nav.classList.remove('scrolled');
          last = shrink;
        }
        ticking = false;
      }
      window.addEventListener('scroll', () => {
        if (!ticking) { requestAnimationFrame(onScroll); ticking = true; }
      }, { passive: true });
      onScroll();
    })();

    document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (!target) return;
        e.preventDefault();
        window.scrollTo({ top: target.offsetTop - 80, behavior: 'smooth' });

        const oc = document.getElementById('StockXMenu');
        if (oc && oc.classList.contains('show')) {
          bootstrap.Offcanvas.getOrCreateInstance(oc).hide();
        }
      });
    });

  </script>
</body>

</html>