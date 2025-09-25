<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register | StockX Management System</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">
  <style>
    :root {
      --primary: #0066cc;
      --primary-dark: #0052a3;
      --primary-soft: rgba(0, 102, 204, 0.22);
      --accent: #f5f5f5;
      --glass-bg: rgba(26, 26, 26, 0.95);
      --glass-stroke: rgba(0, 102, 204, 0.15);
      --input-bg: rgba(30, 58, 138, 0.25);
      --input-border: rgba(0, 102, 204, 0.3);
      --input-border-focus: rgba(0, 102, 204, 0.7);
      --bg-overlay: linear-gradient(135deg, rgba(15, 23, 42, 0.85), rgba(2, 6, 23, 0.95));
    }

    * {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html,
    body {
      height: 100%;
      overflow: hidden;
    }

    body {
      background: radial-gradient(ellipse at bottom, #0a0a0a 0%, #000000 100%);
      color: var(--accent);
      position: relative;
    }

    body::before {
      content: "";
      position: fixed;
      inset: 0;
      background: url('https://images.unsplash.com/photo-1556740738-b6a63e27c4df?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1740&q=80') center/cover no-repeat;
      opacity: 0.04;
      z-index: 0;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    img {
      display: block;
      width: 100%;
    }

    button {
      border: none;
      background: none;
      cursor: pointer;
    }

    input,
    button,
    textarea,
    select {
      font: inherit;
      color: inherit;
    }

    .floating-shape {
      position: absolute;
      border-radius: 50%;
      filter: blur(60px);
      z-index: 0;
      animation: float 15s infinite ease-in-out;
    }

    .shape-1 {
      width: 400px;
      height: 400px;
      background: rgba(0, 102, 204, 0.15);
      top: 10%;
      left: 5%;
      animation-delay: 0s;
    }

    .shape-2 {
      width: 300px;
      height: 300px;
      background: rgba(0, 82, 163, 0.25);
      bottom: 15%;
      right: 8%;
      animation-delay: 3s;
    }

    .shape-3 {
      width: 250px;
      height: 250px;
      background: rgba(0, 102, 204, 0.2);
      top: 50%;
      right: 30%;
      animation-delay: 6s;
    }

    .auth-wrapper {
      position: relative;
      z-index: 1;
      height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }

    .auth-grid {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
      width: 100%;
      max-width: 1100px;
      margin: 0 auto;
      flex-grow: 1;
      max-height: calc(100vh - 4rem);
    }

    @media (max-width: 1023px) {
      .auth-grid {
        max-width: 100%;
        max-height: calc(100vh - 3.5rem);
      }

      .hero-panel {
        display: none;
      }
    }

    @media (min-width: 1024px) {
      .auth-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 440px);
        align-items: stretch;
      }

      .hero-card,
      .auth-panel {
        height: 100%;
      }
    }

    @media (min-width: 1280px) {
      .auth-grid {
        grid-template-columns: minmax(0, 1.2fr) minmax(440px, 1fr);
      }
    }

    .glass-panel {
      background: var(--glass-bg);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid var(--glass-stroke);
      border-radius: 24px;
      box-shadow: 0 0px 70px rgba(5, 8, 15, 0.55);
      position: relative;
    }

    .hero-card {
      display: flex;
      height: 100%;
      min-height: clamp(320px, 45vh, 560px);
      position: relative;
      isolation: isolate;
      overflow: hidden;
      border-radius: inherit;
    }

    .hero-card img {
      height: 100%;
      object-fit: cover;
    }

    .hero-card::after {
      content: "";
      position: absolute;
      inset: 0;
      background: var(--bg-overlay);
      z-index: 1;
    }

    .hero-content {
      position: absolute;
      inset: 0;
      z-index: 2;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      gap: clamp(1.25rem, 2vw, 2.25rem);
      padding: clamp(2rem, 4vw, 3.5rem);
    }

    .hero-chip {
      align-self: flex-start;
      text-transform: uppercase;
      font-size: 0.75rem;
      letter-spacing: 0.14em;
      background: rgba(0, 102, 204, 0.2);
      border: 1px solid rgba(0, 102, 204, 0.45);
      padding: 0.35rem 0.9rem;
      border-radius: 999px;
      font-weight: 600;
    }

    .hero-title {
      font-size: clamp(1.8rem, 2.2vw + 1rem, 2.8rem);
      line-height: 1.15;
      font-weight: 700;
    }

    .hero-subtitle {
      font-size: clamp(0.9rem, 0.6vw + 0.85rem, 1rem);
      color: rgba(245, 245, 245, 0.8);
      max-width: 28rem;
    }

    .hero-stats {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .hero-stat {
      display: flex;
      align-items: center;
      gap: 0.85rem;
      padding: 0.85rem 1rem;
      border-radius: 16px;
      background: rgba(30, 58, 138, 0.3);
      border: 1px solid rgba(0, 102, 204, 0.2);
    }

    .hero-icon {
      width: 2.6rem;
      height: 2.6rem;
      display: grid;
      place-items: center;
      border-radius: 999px;
      background: rgba(0, 102, 204, 0.3);
      color: #ffffff;
      font-size: 1.1rem;
    }

    .stat-heading {
      font-weight: 600;
      font-size: 0.95rem;
    }

    .stat-copy {
      font-size: 0.85rem;
      color: rgba(245, 245, 245, 0.72);
    }

    .auth-panel {
      padding: clamp(1.5rem, 3vw + 1rem, 2rem);
      display: flex;
      flex-direction: column;
      overflow: hidden;
      height: 100%;
    }

    .auth-content {
      overflow-y: auto;
      scrollbar-width: none;
      /* Firefox */
      -ms-overflow-style: none;
      /* IE and Edge */
      padding-right: 0.5rem;
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .auth-content::-webkit-scrollbar {
      display: none;
      /* Chrome, Safari and Opera */
    }

    .auth-header {
      text-align: center;
      margin-bottom: 1.5rem;
      flex-shrink: 0;
    }

    .logo-badge {
      width: 3.5rem;
      height: 3.5rem;
      display: grid;
      place-items: center;
      border-radius: 1rem;
      margin: 0 auto 1rem;
      background: linear-gradient(135deg, rgba(0, 102, 204, 0.95), rgba(0, 82, 163, 0.92));
      box-shadow: 0 18px 40px rgba(0, 102, 204, 0.35);
    }

    .logo-badge i {
      font-size: 1.5rem;
      color: #ffffff;
    }

    .form-title {
      font-size: clamp(1.5rem, 0.9vw + 1.2rem, 1.8rem);
      font-weight: 700;
      letter-spacing: -0.01em;
    }

    .form-subtitle {
      margin-top: 0.5rem;
      font-size: 0.9rem;
      color: rgba(245, 245, 245, 0.7);
    }

    .form-field {
      margin-bottom: 0.9rem;
      width: 100%;
    }

    .form-field label {
      display: block;
      font-size: 0.85rem;
      font-weight: 500;
      color: rgba(245, 245, 245, 0.86);
      margin-bottom: 0.35rem;
    }

    .input-group {
      position: relative;
      width: 100%;
    }

    .input-control {
      width: 100%;
      border-radius: 16px;
      padding: 0.75rem 2.8rem 0.75rem 2.8rem;
      border: 1px solid var(--input-border);
      background: var(--input-bg);
      color: #ffffff;
      transition: border-color 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
      font-size: 0.9rem;
    }

    .input-control::placeholder {
      color: rgba(255, 255, 255, 0.55);
    }

    .input-control:focus {
      outline: none;
      border-color: var(--input-border-focus);
      box-shadow: 0 0 0 4px rgba(0, 102, 204, 0.25);
      background: rgba(30, 58, 138, 0.35);
    }

    .input-icon {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: rgba(255, 255, 255, 0.65);
      transition: color 0.25s ease;
      pointer-events: none;
    }

    .input-control:focus+.input-icon {
      color: #0066cc;
    }

    .toggle-password {
      position: absolute;
      right: 0.75rem;
      top: 50%;
      transform: translateY(-50%);
      display: grid;
      place-items: center;
      width: 2.2rem;
      height: 2.2rem;
      border-radius: 999px;
      color: rgba(255, 255, 255, 0.7);
      transition: color 0.25s ease, background 0.25s ease, transform 0.2s ease;
    }

    .toggle-password:hover {
      color: #ffffff;
      background: rgba(0, 102, 204, 0.2);
    }

    .toggle-password:focus-visible {
      outline: 2px solid rgba(0, 102, 204, 0.45);
      outline-offset: 2px;
    }

    .error-text {
      margin-top: 0.35rem;
      font-size: 0.8rem;
      color: #fda4af;
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }

    .error-text i {
      color: #f87171;
    }

    .form-link {
      text-align: center;
      margin-bottom: 1rem;
    }

    .btn-link {
      color: rgba(147, 197, 253, 0.9);
      font-weight: 600;
      font-size: 0.85rem;
      transition: color 0.2s ease;
    }

    .btn-link:hover {
      color: #ffffff;
      text-decoration: underline;
    }

    .btn-primary {
      width: 100%;
      border-radius: 16px;
      padding: 0.85rem 1.25rem;
      font-size: 0.95rem;
      font-weight: 600;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.55rem;
      box-shadow: 0 0px 18px rgba(0, 102, 204, 0.35);
      transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
      margin: 0 auto;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 18px rgba(0, 102, 204, 0.45);
    }

    .btn-primary:focus-visible {
      outline: 2px solid rgba(0, 102, 204, 0.55);
      outline-offset: 3px;
    }

    .form-divider {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      margin: 1.2rem 0 1rem;
      text-transform: uppercase;
      font-size: 0.7rem;
      letter-spacing: 0.18em;
      color: rgba(245, 245, 245, 0.55);
    }

    .form-divider span {
      flex: 1;
      height: 1px;
      background: rgba(255, 255, 255, 0.2);
    }

    .form-divider p {
      white-space: nowrap;
    }

    .social-login {
      display: grid;
      gap: 0.75rem;
      grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
      margin-bottom: 1.2rem;
    }

    .social-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.55rem;
      padding: 0.75rem 1rem;
      border-radius: 14px;
      border: 1px solid rgba(0, 102, 204, 0.3);
      background: rgba(30, 58, 138, 0.25);
      color: #ffffff;
      font-weight: 600;
      font-size: 0.85rem;
      transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease;
    }

    .social-btn:hover {
      transform: translateY(-2px);
      border-color: rgba(0, 102, 204, 0.6);
      background: rgba(0, 102, 204, 0.3);
    }

    .register-copy {
      text-align: center;
      font-size: 0.85rem;
      color: rgba(245, 245, 245, 0.78);
      margin-top: 0.4rem;
    }

    .register-copy a {
      color: rgba(147, 197, 253, 0.9);
      font-weight: 600;
      transition: color 0.2s ease;
    }

    .register-copy a:hover {
      color: #ffffff;
      text-decoration: underline;
    }

    .auth-footer {
      text-align: center;
      font-size: 0.75rem;
      color: rgba(245, 245, 245, 0.55);
      margin-top: 1rem;
      padding-bottom: 0.5rem;
      flex-shrink: 0;
    }

    /* Responsive adjustments */
    @media (max-width: 1023px) {
      .auth-wrapper {
        padding: 0.5rem;
      }

      .auth-panel {
        padding: 1.5rem;
      }

      .auth-grid {
        max-height: calc(100vh - 3.5rem);
      }

      .auth-content {
        padding-right: 0;
      }
    }

    @media (max-width: 900px) {
      .hero-stats {
        gap: 0.75rem;
      }
    }

    @media (max-width: 768px) {
      .auth-wrapper {
        padding: 0.5rem;
      }

      .auth-panel {
        padding: 1.25rem;
      }

      .form-title {
        font-size: 1.5rem;
      }

      .form-subtitle {
        font-size: 0.85rem;
      }

      .input-control {
        padding: 0.65rem 2.5rem 0.65rem 2.5rem;
        font-size: 0.85rem;
      }

      .input-icon {
        left: 0.85rem;
      }

      .toggle-password {
        right: 0.65rem;
        width: 2rem;
        height: 2rem;
      }

      .btn-primary {
        padding: 0.75rem 1.1rem;
        font-size: 0.9rem;
      }

      .social-btn {
        padding: 0.65rem 0.85rem;
        font-size: 0.8rem;
      }
    }

    @media (max-width: 640px) {
      .auth-wrapper {
        padding: 0.5rem;
      }

      .auth-panel {
        padding: 1rem;
      }

      .hero-stats {
        flex-direction: column;
        align-items: stretch;
      }

      .hero-stat {
        justify-content: center;
      }

      .btn-primary {
        width: 100%;
      }

      .social-login {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 480px) {
      .glass-panel {
        border-radius: 18px;
      }

      .hero-card {
        min-height: 280px;
      }

      .form-divider {
        font-size: 0.65rem;
      }

      .social-login {
        grid-template-columns: 1fr;
      }

      .auth-panel {
        padding: 0.75rem;
      }

      .logo-badge {
        width: 3rem;
        height: 3rem;
      }

      .logo-badge i {
        font-size: 1.25rem;
      }

      .form-title {
        font-size: 1.25rem;
      }

      .form-subtitle {
        font-size: 0.8rem;
      }

      .input-control {
        padding: 0.6rem 2.3rem 0.6rem 2.3rem;
        font-size: 0.8rem;
      }

      .input-icon {
        left: 0.75rem;
        font-size: 0.85rem;
      }

      .toggle-password {
        right: 0.5rem;
        width: 1.8rem;
        height: 1.8rem;
      }

      .btn-primary {
        padding: 0.65rem 1rem;
        font-size: 0.85rem;
      }

      .social-btn {
        padding: 0.6rem 0.8rem;
        font-size: 0.75rem;
      }

      .form-field label {
        font-size: 0.8rem;
      }

      .error-text {
        font-size: 0.75rem;
      }
    }

    @media (max-width: 380px) {
      .auth-wrapper {
        padding: 0.25rem;
      }

      .auth-panel {
        padding: 0.5rem;
      }

      .form-title {
        font-size: 1.1rem;
      }

      .input-control {
        padding: 0.55rem 2.2rem 0.55rem 2.2rem;
      }
    }

    @keyframes float {

      0%,
      100% {
        transform: translateY(0) scale(1);
      }

      50% {
        transform: translateY(-20px) scale(1.05);
      }
    }
  </style>
</head>

<body class="relative">
  <div class="floating-shape shape-1"></div>
  <div class="floating-shape shape-2"></div>
  <div class="floating-shape shape-3"></div>

  <main class="auth-wrapper">
    <div class="auth-grid">
      <section class="hero-panel">
        <div class="glass-panel hero-card">
          <img
            src="https://images.unsplash.com/photo-1556740738-b6a63e27c4df?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1740&q=80"
            alt="StockX retail analytics dashboard" loading="lazy" />
          <div class="hero-content">
            <span class="hero-chip">StockX</span>
            <h2 class="hero-title">Join thousands of retailers optimizing their operations</h2>
            <p class="hero-subtitle">Create your account to access powerful analytics, attendance tracking, and payroll
              management tools.</p>
            <div class="hero-stats">
              <div class="hero-stat">
                <span class="hero-icon">
                  <i class="fas fa-shield-alt"></i>
                </span>
                <div>
                  <p class="stat-heading">5,000+ Stores</p>
                  <p class="stat-copy">Using StockX worldwide</p>
                </div>
              </div>
              <div class="hero-stat">
                <span class="hero-icon">
                  <i class="fas fa-users"></i>
                </span>
                <div>
                  <p class="stat-heading">50,000+ Users</p>
                  <p class="stat-copy">Managing retail operations</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="auth-panel glass-panel">
        <div class="auth-content">
          <div class="auth-header">
            <div class="logo-badge">
              <i class="fas fa-shield-alt text-white text-lg sm:text-xl"></i>
            </div>
            <h1 class="form-title">Create an Account</h1>
            <p class="form-subtitle">Join StockX to manage your retail operations</p>
          </div>

          <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <!-- Name -->
            <div class="form-field">
              <label for="name">Full Name</label>
              <div class="input-group">
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="input-control"
                  placeholder="Your full name" />
                <div class="input-icon">
                  <i class="fas fa-user"></i>
                </div>
              </div>
              @error('name')
                <p class="error-text">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </p>
              @enderror
            </div>

            <!-- Email Address -->
            <div class="form-field">
              <label for="email">Email Address</label>
              <div class="input-group">
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="input-control"
                  placeholder="you@example.com" />
                <div class="input-icon">
                  <i class="fas fa-envelope"></i>
                </div>
              </div>
              @error('email')
                <p class="error-text">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </p>
              @enderror
            </div>

            <!-- Password -->
            <div class="form-field">
              <label for="password">Password</label>
              <div class="input-group">
                <input id="password" type="password" name="password" required autocomplete="new-password" class="input-control"
                  placeholder="••••••••" />
                <div class="input-icon">
                  <i class="fas fa-lock"></i>
                </div>
                <button type="button" id="togglePwd" class="toggle-password" aria-label="Show password">
                  <i id="eyeIcon" class="fas fa-eye"></i>
                </button>
              </div>
              @error('password')
                <p class="error-text">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </p>
              @enderror
            </div>

            <!-- Confirm Password -->
            <div class="form-field">
              <label for="password_confirmation">Confirm Password</label>
              <div class="input-group">
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                  class="input-control" placeholder="••••••••" />
                <div class="input-icon">
                  <i class="fas fa-lock"></i>
                </div>
                <button type="button" id="toggleConfirmPwd" class="toggle-password" aria-label="Show password">
                  <i id="eyeConfirmIcon" class="fas fa-eye"></i>
                </button>
              </div>
              @error('password_confirmation')
                <p class="error-text">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </p>
              @enderror
            </div>

            <div class="form-link">
              <a href="{{ route('login') }}" class="btn-link">
                Already registered?
              </a>
            </div>

            <button type="submit" class="btn-primary">
              <i class="fas fa-user-plus"></i>
              Register
            </button>

            <div class="form-divider">
              <span></span>
              <p>or continue with</p>
              <span></span>
            </div>
            <div class="social-login">
              <a href="#" class="social-btn">
                <i class="fab fa-google"></i>
                Google
              </a>
              <a href="#" class="social-btn">
                <i class="fab fa-microsoft"></i>
                Microsoft
              </a>
            </div>

            @if (Route::has('login'))
              <p class="register-copy">
                Already have an account?
                <a href="{{ route('login') }}">Sign in</a>
              </p>
            @endif
          </form>
        </div>
      </section>
    </div>

    <p class="auth-footer">&copy; {{ date('Y') }} StockX Management System. All rights reserved.</p>
  </main>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const pwd = document.getElementById('password');
      const btn = document.getElementById('togglePwd');
      const icon = document.getElementById('eyeIcon');

      if (pwd && btn && icon) {
        btn.addEventListener('click', () => {
          const hidden = pwd.type === 'password';
          pwd.type = hidden ? 'text' : 'password';
          btn.setAttribute('aria-label', hidden ? 'Hide password' : 'Show password');
          icon.classList.toggle('fa-eye');
          icon.classList.toggle('fa-eye-slash');
        });
      }

      const confirmPwd = document.getElementById('password_confirmation');
      const confirmBtn = document.getElementById('toggleConfirmPwd');
      const confirmIcon = document.getElementById('eyeConfirmIcon');

      if (confirmPwd && confirmBtn && confirmIcon) {
        confirmBtn.addEventListener('click', () => {
          const hidden = confirmPwd.type === 'password';
          confirmPwd.type = hidden ? 'text' : 'password';
          confirmBtn.setAttribute('aria-label', hidden ? 'Hide password' : 'Show password');
          confirmIcon.classList.toggle('fa-eye');
          confirmIcon.classList.toggle('fa-eye-slash');
        });
      }
    });
  </script>
</body>
</html>