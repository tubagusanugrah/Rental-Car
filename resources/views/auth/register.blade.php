@extends('layouts.app')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --accent-color: #f59e0b;
            --success-color: #16a34a;
            --danger-color: #dc2626;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f8fafc;
            --border-color: #e5e7eb;
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        * {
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
            font-family: 'Poppins', sans-serif;
            position: relative;
        }

        /* Animated car background */
        .bg-cars {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .car-silhouette {
            position: absolute;
            font-size: 3.5rem;
            opacity: 0.04;
            animation: drift 25s linear infinite;
        }

        .car-1 {
            top: 15%;
            left: -120px;
            animation-delay: 0s;
        }

        .car-2 {
            top: 35%;
            left: -150px;
            animation-delay: 6s;
        }

        .car-3 {
            top: 55%;
            left: -100px;
            animation-delay: 12s;
        }

        .car-4 {
            top: 75%;
            left: -180px;
            animation-delay: 18s;
        }

        .car-5 {
            top: 25%;
            right: -120px;
            animation-delay: 3s;
            animation-direction: reverse;
        }

        .car-6 {
            top: 65%;
            right: -150px;
            animation-delay: 9s;
            animation-direction: reverse;
        }

        @keyframes drift {
            0% {
                transform: translateX(0) rotate(0deg);
            }

            50% {
                transform: translateX(50vw) rotate(1deg);
            }

            100% {
                transform: translateX(100vw) rotate(0deg);
            }
        }

        /* Road pattern */
        .road-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: repeating-linear-gradient(90deg,
                    transparent,
                    transparent 98px,
                    rgba(255, 255, 255, 0.02) 100px,
                    rgba(255, 255, 255, 0.02) 102px);
            z-index: 2;
        }

        .register-container {
            height: 95vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            position: relative;
            z-index: 10;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 480px;
            overflow: hidden;
            animation: slideInUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(60px) scale(0.9);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 2.5rem 2rem 2rem;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .header-sparkles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .sparkle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: twinkle 2s ease-in-out infinite;
        }

        .sparkle:nth-child(1) {
            top: 20%;
            left: 15%;
            animation-delay: 0s;
        }

        .sparkle:nth-child(2) {
            top: 30%;
            right: 20%;
            animation-delay: 0.5s;
        }

        .sparkle:nth-child(3) {
            top: 60%;
            left: 25%;
            animation-delay: 1s;
        }

        .sparkle:nth-child(4) {
            top: 70%;
            right: 15%;
            animation-delay: 1.5s;
        }

        @keyframes twinkle {

            0%,
            100% {
                opacity: 0.3;
                transform: scale(1);
            }

            50% {
                opacity: 1;
                transform: scale(1.2);
            }
        }

        .register-logo {
            width: 85px;
            height: 85px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.8rem;
            border: 3px solid rgba(255, 255, 255, 0.2);
            animation: glow 3s ease-in-out infinite alternate;
            position: relative;
            overflow: hidden;
        }

        .register-logo::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg,
                    transparent 0deg,
                    rgba(255, 255, 255, 0.2) 90deg,
                    transparent 180deg);
            animation: rotate 4s linear infinite;
        }

        @keyframes glow {
            0% {
                box-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
            }

            100% {
                box-shadow: 0 0 40px rgba(255, 255, 255, 0.6);
            }
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .brand-title {
            font-size: 1.9rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .brand-subtitle {
            font-size: 0.95rem;
            opacity: 0.95;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .card-body {
            padding: 2.5rem 2rem;
            background: white;
        }

        .welcome-text {
            text-align: center;
            color: var(--text-light);
            font-size: 1rem;
            margin-bottom: 2rem;
            font-weight: 500;
        }

        .form-floating {
            position: relative;
            margin-bottom: 1.25rem;
        }

        .form-control {
            background: var(--bg-light);
            border: 2px solid var(--border-color);
            border-radius: 14px;
            padding: 1.2rem 3.5rem 1.2rem 1.2rem;
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--text-dark);
            height: auto;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-control:focus {
            background: white;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.08);
            outline: none;
            transform: translateY(-1px);
        }

        .form-control::placeholder {
            color: transparent;
        }

        .form-control.is-invalid {
            border-color: var(--danger-color);
            background: rgba(220, 38, 38, 0.04);
        }

        .form-control.is-valid {
            border-color: var(--success-color);
            background: rgba(22, 163, 74, 0.04);
        }

        .form-floating>label {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            padding: 1.2rem;
            pointer-events: none;
            border: 1px solid transparent;
            transform-origin: 0 0;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            color: var(--text-light);
            font-weight: 500;
            z-index: 2;
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label {
            opacity: 0.8;
            transform: scale(0.82) translateY(-0.7rem) translateX(0.2rem);
            color: var(--primary-color);
            font-weight: 600;
        }

        .input-icon {
            position: absolute;
            right: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            z-index: 3;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus~.input-icon {
            color: var(--primary-color);
            transform: translateY(-50%) scale(1.1);
        }

        .password-strength {
            font-size: 0.8rem;
            color: var(--text-light);
            margin-top: 0.5rem;
            padding-left: 0.2rem;
            font-weight: 500;
        }

        .password-match {
            font-size: 0.8rem;
            margin-top: 0.5rem;
            padding-left: 0.2rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .password-match.match {
            color: var(--success-color);
        }

        .password-match.no-match {
            color: var(--danger-color);
        }

        .btn-register {
            background: linear-gradient(135deg, var(--success-color) 0%, #15803d 100%);
            border: none;
            border-radius: 14px;
            padding: 1.2rem 2rem;
            font-weight: 600;
            font-size: 1.05rem;
            color: white;
            width: 100%;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 1rem;
        }

        .btn-register::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(22, 163, 74, 0.4);
            filter: brightness(1.1);
        }

        .btn-register:hover::before {
            left: 100%;
        }

        .btn-register:active {
            transform: translateY(-1px);
        }

        .btn-register:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .text-danger {
            color: var(--danger-color) !important;
            font-size: 0.85rem;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        .login-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
        }

        .login-link small {
            color: var(--text-light);
            font-size: 0.95rem;
            font-weight: 500;
        }

        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }

        /* Loading state */
        .btn-register.loading {
            color: transparent;
            cursor: not-allowed;
        }

        .btn-register.loading::after {
            content: '';
            position: absolute;
            width: 22px;
            height: 22px;
            top: 50%;
            left: 50%;
            margin-left: -11px;
            margin-top: -11px;
            border: 3px solid transparent;
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Premium features badge */
        .premium-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--accent-color);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            animation: pulse-badge 2s ease-in-out infinite;
        }

        @keyframes pulse-badge {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        /* Form validation styles */
        .validation-icon {
            position: absolute;
            right: 3.5rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1rem;
            z-index: 4;
        }

        .validation-icon.valid {
            color: var(--success-color);
        }

        .validation-icon.invalid {
            color: var(--danger-color);
        }

        /* Responsive */
        @media (max-width: 576px) {
            .register-container {
                padding: 0.5rem;
            }

            .card-header {
                padding: 2rem 1.5rem 1.5rem;
            }

            .card-body {
                padding: 2rem 1.5rem;
            }

            .register-logo {
                width: 75px;
                height: 75px;
                font-size: 2.3rem;
            }

            .brand-title {
                font-size: 1.7rem;
            }

            .car-silhouette {
                font-size: 2.8rem;
            }
        }

        @media (max-height: 650px) {
            .card-header {
                padding: 1.8rem 2rem 1.5rem;
            }

            .card-body {
                padding: 2rem;
            }

            .register-logo {
                width: 70px;
                height: 70px;
                font-size: 2rem;
                margin-bottom: 1rem;
            }

            .brand-title {
                font-size: 1.6rem;
            }

            .form-floating {
                margin-bottom: 1rem;
            }
        }
    </style>

    <!-- Background animations -->
    <div class="bg-cars">
        <div class="car-silhouette car-1">🚗</div>
        <div class="car-silhouette car-2">🚙</div>
        <div class="car-silhouette car-3">🚕</div>
        <div class="car-silhouette car-4">🚐</div>
        <div class="car-silhouette car-5">🏎️</div>
        <div class="car-silhouette car-6">🚓</div>
    </div>
    <div class="road-pattern"></div>

    <div class="register-container">
        <div class="register-card">
            <div class="premium-badge">Join Fleet</div>
            <div class="card-header">
                <div class="header-sparkles">
                    <div class="sparkle"></div>
                    <div class="sparkle"></div>
                    <div class="sparkle"></div>
                    <div class="sparkle"></div>
                </div>
                <div class="register-logo">
                    🚗
                </div>
                <h1 class="brand-title">Join RentDrive</h1>
                <p class="brand-subtitle">Start your premium rental journey</p>
            </div>

            <div class="card-body">
                <div class="welcome-text">
                    Create your account to access premium vehicles
                </div>

                <form action="{{ route('store') }}" method="post" id="registerForm">
                    @csrf

                    <div class="form-floating">
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                            name="name" value="{{ old('name') }}" placeholder="Enter your full name" required>
                        <label for="name">Full Name</label>
                        <i class="fas fa-user input-icon"></i>
                        <div class="validation-icon" id="name-validation"></div>
                        @error('name')
                            <div class="text-danger">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-floating">
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            name="email" value="{{ old('email') }}" placeholder="Enter your email" required>
                        <label for="email">Email Address</label>
                        <i class="fas fa-envelope input-icon"></i>
                        <div class="validation-icon" id="email-validation"></div>
                        @error('email')
                            <div class="text-danger">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-floating">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                            name="password" placeholder="Create a password" required>
                        <label for="password">Password</label>
                        <i class="fas fa-lock input-icon"></i>
                        <div class="validation-icon" id="password-validation"></div>
                        <div class="password-strength" id="password-strength">
                            Password should be at least 8 characters with letters and numbers
                        </div>
                        @error('password')
                            <div class="text-danger">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-floating">
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                            placeholder="Confirm your password" required>
                        <label for="password_confirmation">Confirm Password</label>
                        <i class="fas fa-key input-icon"></i>
                        <div class="validation-icon" id="confirm-validation"></div>
                        <div class="password-match" id="password-match"></div>
                    </div>

                    <button type="submit" class="btn btn-register" id="registerBtn">
                        <span class="btn-text">
                            <i class="fas fa-car-side me-2"></i>
                            Start Driving Today
                        </span>
                    </button>
                </form>

                <div class="login-link">
                    <small>
                        Already a member?
                        <a href="{{ route('login') }}">Sign in here</a>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Prevent scrolling
        document.body.style.overflow = 'hidden';
        document.documentElement.style.overflow = 'hidden';

        // Form validation
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        const registerBtn = document.getElementById('registerBtn');

        // Name validation
        nameInput.addEventListener('input', function() {
            const validation = document.getElementById('name-validation');
            if (this.value.length >= 2) {
                this.classList.add('is-valid');
                this.classList.remove('is-invalid');
                validation.innerHTML = '<i class="fas fa-check"></i>';
                validation.className = 'validation-icon valid';
            } else {
                this.classList.remove('is-valid');
                validation.innerHTML = '';
            }
        });

        // Email validation
        emailInput.addEventListener('input', function() {
            const validation = document.getElementById('email-validation');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailRegex.test(this.value)) {
                this.classList.add('is-valid');
                this.classList.remove('is-invalid');
                validation.innerHTML = '<i class="fas fa-check"></i>';
                validation.className = 'validation-icon valid';
            } else {
                this.classList.remove('is-valid');
                validation.innerHTML = '';
            }
        });

        // Password strength validation
        passwordInput.addEventListener('input', function() {
            const validation = document.getElementById('password-validation');
            const strength = document.getElementById('password-strength');
            const password = this.value;

            let score = 0;
            let feedback = [];

            if (password.length >= 8) score++;
            else feedback.push('at least 8 characters');

            if (/[a-z]/.test(password)) score++;
            else feedback.push('lowercase letter');

            if (/[A-Z]/.test(password)) score++;
            else feedback.push('uppercase letter');

            if (/[0-9]/.test(password)) score++;
            else feedback.push('number');

            if (score >= 3) {
                this.classList.add('is-valid');
                this.classList.remove('is-invalid');
                validation.innerHTML = '<i class="fas fa-check"></i>';
                validation.className = 'validation-icon valid';
                strength.style.color = 'var(--success-color)';
                strength.textContent = 'Strong password ✓';
            } else if (score >= 2) {
                this.classList.remove('is-invalid', 'is-valid');
                validation.innerHTML = '';
                strength.style.color = 'var(--accent-color)';
                strength.textContent = 'Medium strength - needs: ' + feedback.join(', ');
            } else {
                this.classList.remove('is-valid');
                validation.innerHTML = '';
                strength.style.color = 'var(--text-light)';
                strength.textContent = 'Weak - needs: ' + feedback.join(', ');
            }

            checkPasswordMatch();
        });

        // Password confirmation validation
        confirmInput.addEventListener('input', checkPasswordMatch);

        function checkPasswordMatch() {
            const validation = document.getElementById('confirm-validation');
            const matchText = document.getElementById('password-match');

            if (confirmInput.value && passwordInput.value) {
                if (confirmInput.value === passwordInput.value) {
                    confirmInput.classList.add('is-valid');
                    confirmInput.classList.remove('is-invalid');
                    validation.innerHTML = '<i class="fas fa-check"></i>';
                    validation.className = 'validation-icon valid';
                    matchText.textContent = 'Passwords match ✓';
                    matchText.className = 'password-match match';
                } else {
                    confirmInput.classList.remove('is-valid');
                    validation.innerHTML = '<i class="fas fa-times"></i>';
                    validation.className = 'validation-icon invalid';
                    matchText.textContent = 'Passwords do not match';
                    matchText.className = 'password-match no-match';
                }
            } else {
                confirmInput.classList.remove('is-valid', 'is-invalid');
                validation.innerHTML = '';
                matchText.textContent = '';
            }
        }

        // Form submission
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('registerBtn');
            btn.classList.add('loading');
            btn.disabled = true;
        });

        // Enhanced form interactions
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.closest('.form-floating').classList.add('focused');
            });

            input.addEventListener('blur', function() {
                if (this.value === '') {
                    this.closest('.form-floating').classList.remove('focused');
                }
            });
        });

        // Prevent scroll restoration
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        // Dynamic height adjustment
        function setViewportHeight() {
            const vh = window.innerHeight * 0.01;
            document.documentElement.style.setProperty('--vh', `${vh}px`);
        }

        setViewportHeight();
        window.addEventListener('resize', setViewportHeight);
    </script>
@endsection
