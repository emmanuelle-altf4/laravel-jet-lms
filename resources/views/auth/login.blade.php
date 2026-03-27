<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>StudyHive - Sign In</title>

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
            max-width: 400px;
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
            color: Black;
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
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            font-weight: 500;
            color: #1e1e1e;
            margin-bottom: 0.5rem;
        }

        input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        input:focus {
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

        .alert-warning {
            background: #fff8e7;
            border: 1px solid #ffe0b2;
            color: #b45f06;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #666;
            font-weight: 400;
        }

        .checkbox-label input[type="checkbox"] {
            width: auto;
        }

        .forgot-link {
            color: #1e1e1e;
            text-decoration: none;
            font-size: 0.875rem;
        }

        .forgot-link:hover {
            text-decoration: underline;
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
            margin-bottom: 2rem;
        }

        .btn:hover {
            background: #333;
        }

        .demo-accounts {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #eaeaea;
        }

        .demo-title {
            text-align: center;
            color: #666;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }

        .demo-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.75rem;
        }

        .demo-card {
            background: #f5f5f5;
            border-radius: 6px;
            padding: 0.75rem;
            text-align: center;
            cursor: pointer;
            transition: background 0.2s;
        }

        .demo-card:hover {
            background: #eaeaea;
        }

        .demo-role {
            font-weight: 600;
            color: #1e1e1e;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .demo-email {
            color: #666;
            font-size: 0.7rem;
            margin-bottom: 0.25rem;
        }

        .demo-pass {
            color: #888;
            font-size: 0.7rem;
        }

        .register-link {
            text-align: center;
            color: #666;
        }

        .register-link a {
            color: #1e1e1e;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .arrow-icon {
            display: inline-block;
            margin-left: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="/" class="logo">
                <span class="logo-icon">SH</span>
                StudyHive
            </a>
            <h1>Sign in to your account</h1>
            <div class="subtitle">Welcome back! Please enter your details.</div>
        </div>

        <!-- Pending Approval Alert -->
        @if(session('pending') || (isset($pending) && $pending))
            <div class="alert alert-warning">
                <strong>Your account is pending admin approval.</strong><br>
                Please wait for a confirmation email.
            </div>
        @endif

        <!-- Error Messages -->
        @if($errors->any())
            <div class="alert">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    placeholder="Enter your email"
                    required 
                    autofocus
                />
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Enter your password"
                    required 
                />
            </div>

            <div class="checkbox-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember"> Remember me
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                @endif
            </div>

            <button type="submit" class="btn">
                → Sign In
            </button>
        </form>

        <!-- Demo Accounts -->
        <div class="demo-accounts">
            <div class="demo-title">Demo Accounts</div>
            <div class="demo-grid">
                <div class="demo-card" onclick="fillDemo('admin@school.com', 'password')">
                    <div class="demo-role">Admin</div>
                    <div class="demo-email">admin@school.com</div>
                    <div class="demo-pass">password</div>
                </div>
                <div class="demo-card" onclick="fillDemo('teacher@school.com', 'password')">
                    <div class="demo-role">Teacher</div>
                    <div class="demo-email">teacher@school.com</div>
                    <div class="demo-pass">password</div>
                </div>
                <div class="demo-card" onclick="fillDemo('student@school.com', 'password')">
                    <div class="demo-role">Student</div>
                    <div class="demo-email">student@school.com</div>
                    <div class="demo-pass">password</div>
                </div>
            </div>
        </div>

        <!-- Register Link -->
        <div class="register-link">
            Don't have an account? <a href="{{ route('register') }}">Sign up</a>
        </div>
    </div>

    <script>
        function fillDemo(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
            
            // Highlight effect
            document.getElementById('email').style.borderColor = '#1e1e1e';
            document.getElementById('password').style.borderColor = '#1e1e1e';
            setTimeout(() => {
                document.getElementById('email').style.borderColor = '#e0e0e0';
                document.getElementById('password').style.borderColor = '#e0e0e0';
            }, 1000);
        }
    </script>
</body>
</html>