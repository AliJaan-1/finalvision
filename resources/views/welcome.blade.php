<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name', 'SmartMart Management System') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary-dark: #1a1a2e;
            --secondary-dark: #16213e;
            --accent-dark: #0f3460;
            --text-light: #e94560;
            --text-secondary: #cccccc;
            --card-bg: #1e1e2f;
            --border-color: #2a2a3e;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--secondary-dark) 100%);
            color: var(--text-secondary);
            overflow-x: hidden;
        }

        .hero-bg {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--secondary-dark) 100%);
        }

        .feature-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .btn-primary {
            background: var(--text-light);
            border: none;
        }

        .btn-primary:hover {
            background: #d43d51;
        }

        .btn-secondary {
            background: var(--accent-dark);
            border: none;
        }

        .btn-secondary:hover {
            background: #0a2a4a;
        }

        .project-detail-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        /* Responsive fixes for horizontal scroll */
        * {
            box-sizing: border-box;
        }

        html, body {
            overflow-x: hidden;
            width: 100%;
            margin: 0;
            padding: 0;
        }

        @media (max-width: 768px) {
            .hero-bg {
                padding: 4rem 1rem;
            }
            .hero-bg h1 {
                font-size: 2.5rem;
                line-height: 1.2;
            }
            .hero-bg p {
                font-size: 1rem;
                line-height: 1.4;
            }
            .max-w-7xl {
                max-width: 100% !important;
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
            .feature-card {
                margin: 0 0.5rem;
            }
            .project-detail-card {
                margin: 0 0.5rem;
            }
        }

        @media (max-width: 640px) {
            .hero-bg h1 {
                font-size: 2rem;
            }
            .hero-bg p {
                font-size: 0.9rem;
            }
            .text-4xl {
                font-size: 1.875rem;
            }
            .text-5xl {
                font-size: 2rem;
            }
            .text-6xl {
                font-size: 2.25rem;
            }
            .px-4 {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
            .py-32 {
                padding-top: 6rem !important;
                padding-bottom: 6rem !important;
            }
            .gap-8 {
                gap: 1rem !important;
            }
            .gap-12 {
                gap: 1.5rem !important;
            }
            .mb-12 {
                margin-bottom: 2rem !important;
            }
            .p-6 {
                padding: 1rem !important;
            }
            .p-8 {
                padding: 1.5rem !important;
            }
        }

        @media (max-width: 480px) {
            .hero-bg h1 {
                font-size: 1.75rem;
            }
            .hero-bg p {
                font-size: 0.85rem;
            }
            .text-xl {
                font-size: 1.125rem;
            }
            .text-2xl {
                font-size: 1.5rem;
            }
            .px-8 {
                padding-left: 1.5rem !important;
                padding-right: 1.5rem !important;
            }
            .py-3 {
                padding-top: 0.75rem !important;
                padding-bottom: 0.75rem !important;
            }
            .w-16 {
                width: 3rem !important;
                height: 3rem !important;
            }
            .text-3xl {
                font-size: 1.5rem !important;
            }
            .text-2xl {
                font-size: 1.25rem !important;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="bg-black bg-opacity-50 backdrop-blur-md fixed w-full z-10 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="#" class="text-white font-bold text-xl flex items-center gap-2">
                        <i class="fas fa-shopping-cart text-red-500"></i> SmartMart
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-4">
                    <a href="#hero" class="text-gray-300 hover:text-white transition">Home</a>
                    <a href="#features" class="text-gray-300 hover:text-white transition">Features</a>
                    <a href="#project-details" class="text-gray-300 hover:text-white transition">About</a>
                    @guest
                    <a href="{{ route('login') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full transition">Login</a>
                    @endguest
                    @auth
                    <a href="{{ url('/dashboard') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full transition">Dashboard</a>
                    @endauth
                </div>
                <div class="flex md:hidden items-center">
                    <button id="mobile-menu-button" class="text-gray-300 hover:text-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-red-500">
                        <i class="fas fa-bars fa-lg"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile menu, show/hide based on menu state. -->
        <div id="mobile-menu" class="hidden md:hidden bg-black bg-opacity-90 backdrop-blur-md">
            <a href="#hero" class="block px-4 py-2 text-gray-300 hover:text-white border-b border-gray-700">Home</a>
            <a href="#features" class="block px-4 py-2 text-gray-300 hover:text-white border-b border-gray-700">Features</a>
            <a href="#project-details" class="block px-4 py-2 text-gray-300 hover:text-white border-b border-gray-700">About</a>
            @guest
            <a href="{{ route('login') }}" class="block px-4 py-2 text-white bg-red-600 hover:bg-red-700 border-b border-gray-700">Login</a>
            @endguest
            @auth
            <a href="{{ url('/dashboard') }}" class="block px-4 py-2 text-white bg-red-600 hover:bg-red-700 border-b border-gray-700">Dashboard</a>
            @endauth
        </div>
    </nav>

    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            if (mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.remove('hidden');
            } else {
                mobileMenu.classList.add('hidden');
            }
        });
    </script>

    <!-- Hero Section -->
    <section id="hero" class="hero-bg flex-grow text-white flex flex-col justify-center items-center text-center py-32 px-4 min-h-screen relative overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 opacity-15">
            <img src="https://images.unsplash.com/photo-1486312338219-ce68e2c6f44d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2072&q=80"
                 alt="Modern Office Workspace"
                 class="w-full h-full object-cover">
        </div>

        <div class="relative z-1" data-aos="fade-up">
            <div class="mb-8">
                <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=400&q=80"
                     alt="Office Team Working on Attendance Management"
                     class="mx-auto rounded-2xl shadow-2xl w-64 h-48 md:w-80 md:h-60 object-cover border-4 border-red-500">
            </div>

            <h1 class="text-5xl md:text-6xl font-extrabold mb-4 flex items-center justify-center gap-3">
                <i class="fas fa-shopping-cart text-red-500"></i> SmartMart Management System
            </h1>
            <p class="max-w-3xl text-lg md:text-xl italic mb-8">
                A comprehensive business management solution designed to streamline your operations,
                manage staff, track attendance, handle fabric inventory, and optimize your workflow.
            </p>
            <div class="flex flex-wrap gap-4 justify-center">
                @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-primary px-8 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl transition transform hover:scale-105">
                    <i class="fas fa-rocket mr-2"></i> Get Started
                </a>
                @endauth
                @guest
                <a href="{{ route('login') }}" class="btn btn-primary px-8 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl transition transform hover:scale-105">
                    <i class="fas fa-sign-in-alt mr-2"></i> Login to Access
                </a>
                @endguest
                <a href="#features" class="btn btn-secondary px-8 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl transition transform hover:scale-105">
                    <i class="fas fa-info-circle mr-2"></i> Learn More
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 px-4" style="background: var(--secondary-dark);">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-white" data-aos="fade-up">Powerful Features</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="feature-card p-6 rounded-xl text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon mx-auto mb-4 bg-red-600 w-16 h-16 rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-white">Staff Management</h3>
                    <p class="text-gray-300">Efficiently manage your staff members, roles, and permissions with our intuitive interface.</p>
                </div>
                <div class="feature-card p-6 rounded-xl text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon mx-auto mb-4 bg-red-600 w-16 h-16 rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar-check text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-white">Attendance Tracking</h3>
                    <p class="text-gray-300">Monitor employee attendance, track working hours, and manage time-offs seamlessly.</p>
                </div>
                <div class="feature-card p-6 rounded-xl text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon mx-auto mb-4 bg-red-600 w-16 h-16 rounded-full flex items-center justify-center">
                        <i class="fas fa-boxes text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-white">Fabric Inventory</h3>
                    <p class="text-gray-300">Keep track of your fabric stock, manage suppliers, and optimize inventory levels.</p>
                </div>
                <div class="feature-card p-6 rounded-xl text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon mx-auto mb-4 bg-red-600 w-16 h-16 rounded-full flex items-center justify-center">
                        <i class="fas fa-chart-line text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-white">Analytics & Reports</h3>
                    <p class="text-gray-300">Generate detailed reports and gain insights into your business performance.</p>
                </div>
                <div class="feature-card p-6 rounded-xl text-center" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-icon mx-auto mb-4 bg-red-600 w-16 h-16 rounded-full flex items-center justify-center">
                        <i class="fas fa-shield-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-white">Secure & Reliable</h3>
                    <p class="text-gray-300">Built with security in mind, ensuring your data is safe and accessible only to authorized users.</p>
                </div>
                <div class="feature-card p-6 rounded-xl text-center" data-aos="fade-up" data-aos-delay="600">
                    <div class="feature-icon mx-auto mb-4 bg-red-600 w-16 h-16 rounded-full flex items-center justify-center">
                        <i class="fas fa-mobile-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-white">Mobile Responsive</h3>
                    <p class="text-gray-300">Access your management system from any device, anywhere, with our responsive design.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Project Details Section -->
    <section id="project-details" class="py-20 px-4" style="background: var(--primary-dark);">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold text-center mb-12 text-white" data-aos="fade-up">About SmartMart</h2>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div class="project-detail-card p-8 rounded-xl" data-aos="fade-right">
                    <h3 class="text-2xl font-semibold mb-4 text-white">Project Overview</h3>
                    <p class="text-gray-300 mb-4">
                        SmartMart Management System is a comprehensive Laravel-based application designed to revolutionize retail and business operations.
                        Built with modern web technologies, it provides a robust platform for managing staff, tracking attendance,
                        handling inventory, and optimizing retail workflow with ease.
                    </p>
                    <ul class="text-gray-300 space-y-2">
                        <li><i class="fas fa-check text-red-500 mr-2"></i> Laravel 11 Framework</li>
                        <li><i class="fas fa-check text-red-500 mr-2"></i> Tailwind CSS for Styling</li>
                        <li><i class="fas fa-check text-red-500 mr-2"></i> MySQL Database</li>
                        <li><i class="fas fa-check text-red-500 mr-2"></i> Responsive Design</li>
                        <li><i class="fas fa-check text-red-500 mr-2"></i> Role-based Access Control</li>
                    </ul>
                </div>
                <div class="project-detail-card p-8 rounded-xl" data-aos="fade-left">
                    <h3 class="text-2xl font-semibold mb-4 text-white">Key Technologies</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-gray-800 p-4 rounded-lg text-center">
                            <i class="fab fa-laravel text-red-500 text-3xl mb-2"></i>
                            <p class="text-white font-semibold">Laravel</p>
                        </div>
                        <div class="bg-gray-800 p-4 rounded-lg text-center">
                            <i class="fab fa-php text-blue-500 text-3xl mb-2"></i>
                            <p class="text-white font-semibold">PHP</p>
                        </div>
                        <div class="bg-gray-800 p-4 rounded-lg text-center">
                            <i class="fas fa-database text-green-500 text-3xl mb-2"></i>
                            <p class="text-white font-semibold">MySQL</p>
                        </div>
                        <div class="bg-gray-800 p-4 rounded-lg text-center">
                            <i class="fab fa-css3-alt text-blue-400 text-3xl mb-2"></i>
                            <p class="text-white font-semibold">Tailwind</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black bg-opacity-80 text-white py-8 px-4">
        <div class="max-w-7xl mx-auto text-center">
            <p class="text-gray-400">&copy; 2024 SmartMart Management System. All rights reserved.</p>
            <div class="mt-4 flex justify-center space-x-6">
                <a href="#" class="text-gray-400 hover:text-white transition">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-white transition">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-white transition">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-white transition">
                    <i class="fab fa-github"></i>
                </a>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>
</body>
</html>
