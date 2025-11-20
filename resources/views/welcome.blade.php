<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'LMS') }}</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <!-- Font Awesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

            <style>
            body {
                font-family: 'Poppins', sans-serif;
                background-color: #f8f9fa;
            }

            .hero-section {
                background: linear-gradient(135deg, #4A90E2 0%, #2C3E50 100%);
                color: white;
                padding: 100px 0;
                position: relative;
                overflow: hidden;
            }

            .hero-section::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff10" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
                background-size: cover;
                background-position: center;
                opacity: 0.1;
            }

            .feature-card {
                background: white;
                border-radius: 15px;
                padding: 30px;
                margin: 20px 0;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                border: none;
                box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            }

            .feature-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            }

            .feature-icon {
                width: 60px;
                height: 60px;
                background: #4A90E2;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 20px;
                color: white;
            }

            .btn-primary {
                background: #4A90E2;
                border: none;
                padding: 12px 30px;
                border-radius: 50px;
                font-weight: 500;
                transition: all 0.3s ease;
            }

            .btn-primary:hover {
                background: #357ABD;
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(74, 144, 226, 0.3);
            }

            .navbar {
                padding: 20px 0;
                background: transparent;
                transition: all 0.3s ease;
            }

            .navbar.scrolled {
                background: white;
                box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            }

            .nav-link {
                color: white;
                font-weight: 500;
                margin: 0 15px;
                transition: all 0.3s ease;
            }

            .nav-link:hover {
                color: rgba(255,255,255,0.8);
            }

            .scrolled .nav-link {
                color: #2C3E50;
            }

            .scrolled .nav-link:hover {
                color: #4A90E2;
            }
            </style>
    </head>
    <body>
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg fixed-top">
            <div class="container">
                <a class="navbar-brand text-white" href="#">
                    <i class="fas fa-graduation-cap me-2"></i>
                    {{ config('app.name', 'LMS') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                        @if (Route::has('login'))
                        <ul class="navbar-nav">
                                @auth
                                <li class="nav-item">
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
                                @else
                                        <a href="{{ route('user.dashboard') }}" class="nav-link">Dashboard</a>
                                    @endif
                                </li>
                            @else
                                <li class="nav-item">
                                    <a href="{{ route('login') }}" class="nav-link">Login</a>
                                </li>
                                    @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a href="{{ route('register') }}" class="btn btn-light ms-3">Register</a>
                                    </li>
                                    @endif
                                @endauth
                        </ul>
                    @endif
                </div>
            </div>
                            </nav>

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h1 class="display-4 fw-bold mb-4">Welcome to Our Learning Platform</h1>
                        <p class="lead mb-4">Enhance your skills with our comprehensive online courses and interactive learning materials.</p>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg">Get Started</a>
                        @endif
                                </div>
                    <div class="col-lg-6">
                        <img src="https://via.placeholder.com/600x400" alt="Learning" class="img-fluid rounded-3 shadow">
                                        </div>
                                        </div>
                                    </div>
        </section>

        <!-- Features Section -->
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Why Choose Our Platform?</h2>
                    <p class="text-muted">Discover the benefits of learning with us</p>
                                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-book-reader fa-lg"></i>
                                </div>
                            <h4>Interactive Learning</h4>
                            <p class="text-muted">Engage with our interactive learning materials and enhance your understanding.</p>
                                </div>
                                </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-tasks fa-lg"></i>
                                </div>
                            <h4>Progress Tracking</h4>
                            <p class="text-muted">Monitor your progress with detailed assessments and performance tracking.</p>
                                </div>
                                </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-certificate fa-lg"></i>
                            </div>
                            <h4>Certifications</h4>
                            <p class="text-muted">Earn certificates upon completion of courses and showcase your achievements.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-dark text-white py-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-0">© {{ date('Y') }} {{ config('app.name', 'LMS') }}. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0">Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})</p>
                    </div>
            </div>
        </div>
        </footer>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
        <script>
            // Navbar scroll effect
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    document.querySelector('.navbar').classList.add('scrolled');
                } else {
                    document.querySelector('.navbar').classList.remove('scrolled');
                }
            });
        </script>
    </body>
</html>
