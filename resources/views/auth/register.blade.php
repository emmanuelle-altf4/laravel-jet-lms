<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>StudyHive - Sign Up</title>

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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 480px;
            padding: 2rem;
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.5rem;
            font-weight: 600;
            color: #1e1e1e;
            text-decoration: none;
            margin-bottom: 2rem;
        }

        .logo-icon {
            width: 50px;
            height: 32px;
            background: DarkGreen;
            color: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        h1 {
            font-size: 2rem;
            font-weight: 600;
            color: #1e1e1e;
            margin-bottom: 0.5rem;
        }

        .subtitle {
            color: #666;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        label {
            display: block;
            font-weight: 500;
            color: #1e1e1e;
            margin-bottom: 0.5rem;
        }

        input, select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #1e1e1e;
        }

        input::placeholder {
            color: #aaa;
        }

        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .alert {
            background: #fff3f3;
            border: 1px solid #ffcdd2;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            color: #b71c1c;
            font-size: 0.95rem;
        }

        .btn {
            width: 100%;
            padding: 0.875rem;
            background: DarkGreen;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin: 1.5rem 0 2rem;
        }

        .btn:hover {
            background: #333;
        }

        .login-link {
            text-align: center;
            color: #666;
        }

        .login-link a {
            color: #1e1e1e;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            color: #666;
            text-decoration: none;
            margin-bottom: 2rem;
            gap: 0.5rem;
        }

        .back-link:hover {
            color: #1e1e1e;
        }

        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('login') }}" class="back-link">
            ← Back to sign in
        </a>

        <div class="header">
            <a href="/" class="logo">
                <span class="logo-icon">SH</span>
                StudyHive
            </a>
            <h1>Create your account</h1>
            <div class="subtitle">Join our peaceful learning community</div>
        </div>

        <!-- Error Messages -->
        @if($errors->any())
            <div class="alert">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <!-- Registration Form -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="{{ old('name') }}" 
                    placeholder="Enter your full name"
                    required 
                    autofocus
                />
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    placeholder="Enter your email"
                    required 
                />
            </div>

            <div class="form-group">
                <label for="role">I want to join as</label>
                <select id="role" name="role" required>
                    <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                  
                </select>
            </div>

            <div id="student-id-field" class="form-group {{ old('role') == 'student' ? '' : 'hidden' }}">
                <label for="student_id">Student ID</label>
                <input 
                    type="text" 
                    id="student_id" 
                    name="student_id" 
                    value="{{ old('student_id') }}" 
                    placeholder="e.g., STU2024001"
                />
            </div>

            <div class="form-group">
                <label for="phone">Phone Number (optional)</label>
                <input 
                    type="text" 
                    id="phone" 
                    name="phone" 
                    value="{{ old('phone') }}" 
                    placeholder="+1 234 567 8900"
                />
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Create a password"
                    required 
                />
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    placeholder="Confirm your password"
                    required 
                />
            </div>

            <button type="submit" class="btn">
                → Create Account
            </button>
        </form>

        <!-- Login Link -->
        <div class="login-link">
            Already have an account? <a href="{{ route('login') }}">Sign in</a>
        </div>
    </div>

    <script>
        document.getElementById('role').addEventListener('change', function() {
            const studentIdField = document.getElementById('student-id-field');
            if (this.value === 'student') {
                studentIdField.classList.remove('hidden');
            } else {
                studentIdField.classList.add('hidden');
            }
        });
    </script>
</body>
</html>