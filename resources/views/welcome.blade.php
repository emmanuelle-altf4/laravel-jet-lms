<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>StudyHive - School Management System</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #fafafa;
            color: #1e1e1e;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* Navigation */
        .navbar {
            padding: 1.5rem 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.5rem;
            font-weight: 600;
            color: #1e1e1e;
            text-decoration: none;
        }

        .logo-icon {
            width: 50px;
            height: 32px;
            background: darkgreen;
            color: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .nav-links {
            display: flex;
            
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #ffffff;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: #1e1e1e;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
            font-size: 1rem;
        }

        .btn-primary {
            background: darkgreen;
            color: white;
        }

        .btn-primary:hover {
            background: #333;
            transform: translateY(-1px);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid #e0e0e0;
            color: #1e1e1e;
        }

        .btn-outline:hover {
            background: #f5f5f5;
        }

        /* Hero Section */
        .hero {
            padding: 4rem 0;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            color: #1e1e1e;
        }

        .hero-subtitle {
            font-size: 1.125rem;
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
        }

        .hero-image {
            background: #f0f0f0;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid #eaeaea;
        }

        .stat-item {
            text-align: left;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #1e1e1e;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            color: #666;
            font-size: 0.875rem;
        }

    
        .features {
            padding: 4rem 0;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 3rem;
            text-align: center;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .feature-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.02);
            border: 1px solid #f0f0f0;
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            background: #f5f5f5;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        .feature-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .feature-description {
            color: #666;
            line-height: 1.6;
        }

        /* Footer */
        .footer {
            padding: 2rem 0;
            border-top: 1px solid #eaeaea;
            text-align: center;
            color: #666;
        }

        @media (max-width: 768px) {
            .hero {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-buttons {
                justify-content: center;
            }
            
            .stats {
                justify-content: center;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Navigation -->
        <nav class="navbar">
            <a href="/" class="logo">
                <span class="logo-icon">SH</span>
                StudyHive
            </a>
            <div class="nav-links">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}">Sign in</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
                    @endauth
                @endif
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero">
            <div>
                <h1 class="hero-title">Your peaceful learning space</h1>
                <p class="hero-subtitle">StudyHive helps students and teachers connect, collaborate, and succeed in a calm, organized environment.</p>
                <div class="hero-buttons">
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
                        <a href="{{ route('login') }}" class="btn btn-outline">Sign In</a>
                    @else
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">Go to Dashboard</a>
                    @endguest
                </div>
                
                <div class="stats">
                    <div class="stat-item">
                        <div class="stat-number">10K+</div>
                        <div class="stat-label">Active Students</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Expert Teachers</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">100+</div>
                        <div class="stat-label">Courses</div>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <svg width="100%" height="200" viewBox="0 0 400 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="50" y="50" width="100" height="100" rx="8" fill="#e0e0e0" />
                    <rect x="170" y="30" width="60" height="20" rx="4" fill="#d0d0d0" />
                    <rect x="170" y="60" width="120" height="20" rx="4" fill="#d0d0d0" />
                    <rect x="170" y="90" width="90" height="20" rx="4" fill="#d0d0d0" />
                    <rect x="250" y="50" width="100" height="100" rx="8" fill="#e8e8e8" />
                </svg>
            </div>
        </section>

        <!-- Features Add logo or emoji -->
        <section class="features">
            <h2 class="section-title">Everything you need in one place</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">logo-img</div>
                    <h3 class="feature-title">Course Management</h3>
                    <p class="feature-description">Create and manage courses, track progress, and organize learning materials efficiently.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">logo-img</div>
                    <h3 class="feature-title">Assessments</h3>
                    <p class="feature-description">Create quizzes, assignments, and exams. Track grades and provide feedback.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">logo-img</div>
                    <h3 class="feature-title">Announcements</h3>
                    <p class="feature-description">Keep everyone informed with targeted announcements and updates.</p>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <p>&copy; {{ date('Y') }} StudyHive. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>