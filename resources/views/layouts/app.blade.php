<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'LMS') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4F46E5;
            --secondary-color: #6B7280;
            --accent-color: #10B981;
            --background-color: #F9FAFB;
            --sidebar-width: 280px;
            --header-height: 70px;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background-color);
            color: var(--secondary-color);
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: white;
            box-shadow: var(--card-shadow);
            z-index: 1000;
            transition: var(--transition);
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            transition: var(--transition);
        }

        .sidebar-header {
            height: var(--header-height);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: var(--secondary-color);
            transition: var(--transition);
            border-radius: 0.5rem;
            margin: 0.25rem 1rem;
        }

        .nav-link:hover, .nav-link.active {
            background-color: rgba(79, 70, 229, 0.05);
            color: var(--primary-color);
        }

        .nav-link i {
            width: 20px;
            margin-right: 0.75rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar.active {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body>
    @auth
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-header">
            <h4 class="m-0 text-primary fw-bold">
                <i class="fas fa-graduation-cap me-2"></i>LMS
            </h4>
        </div>
        <div class="py-4">
            @if(auth()->user()->isAdmin())
                <small class="text-uppercase text-muted fw-bold px-4 mb-2 d-block">Admin</small>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
                <a href="{{ route('admin.materials.index') }}" class="nav-link {{ Request::is('admin/materials*') ? 'active' : '' }}">
                    <i class="fas fa-book"></i> Materi
                </a>
                <a href="{{ route('admin.quizzes.index') }}" class="nav-link {{ Request::is('admin/quizzes*') ? 'active' : '' }}">
                    <i class="fas fa-question"></i> Quiz
                </a>
            @else
                <small class="text-uppercase text-muted fw-bold px-4 mb-2 d-block">Student</small>
                <a href="{{ route('user.dashboard') }}" class="nav-link {{ Request::is('user/dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="{{ route('user.materials.index') }}" class="nav-link {{ Request::is('user/materials*') ? 'active' : '' }}">
                    <i class="fas fa-book"></i> Materi
                </a>
                <a href="{{ route('user.quizzes.index') }}" class="nav-link {{ Request::is('user/quizzes*') ? 'active' : '' }}">
                    <i class="fas fa-question"></i> Quiz
                </a>
            @endif

            <div class="border-top mt-4 pt-4 px-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-light rounded-circle p-2 me-2">
                        <i class="fas fa-user text-primary"></i>
                    </div>
                    <div>
                        <p class="mb-0 fw-bold text-dark">{{ auth()->user()->name }}</p>
                        <small class="text-muted">{{ auth()->user()->email }}</small>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 btn-sm">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>
    @endauth

    <!-- Main Content -->
    <div class="{{ auth()->check() ? 'main-content' : '' }}">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
