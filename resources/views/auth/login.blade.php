@extends('layouts.app')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --danger-color: #dc3545;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --dark-color: #343a40;
            --light-color: #f8f9fa;
            --border-radius: 16px;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }

        .login-container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .login-card {
            background: white;
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            border: none;
            padding: 2.5rem 2rem 2rem;
            text-align: center;
            color: white;
        }

        .car-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: drive 3s ease-in-out infinite alternate;
        }

        @keyframes drive {
            0% {
                transform: translateX(-5px) rotate(-2deg);
            }

            100% {
                transform: translateX(5px) rotate(2deg);
            }
        }

        .card-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }

        .card-subtitle {
            font-size: 1rem;
            opacity: 0.9;
            font-weight: 400;
        }

        .card-body {
            padding: 2.5rem 2rem;
        }

        .form-floating {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-control {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 1.2rem 3rem 1.2rem 1rem;
            font-size: 1rem;
            font-weight: 500;
            color: var(--dark-color);
            height: auto;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-control:focus {
            background: white;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: transparent;
        }

        .form-control.is-invalid {
            border-color: var(--danger-color);
            background: rgba(220, 53, 69, 0.05);
        }

        .form-floating>label {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            padding: 1.2rem 1rem;
            pointer-events: none;
            border: 1px solid transparent;
            transform-origin: 0 0;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            color: #6c757d;
            font-weight: 500;
            z-index: 2;
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label {
            opacity: 0.8;
            transform: scale(0.85) translateY(-0.7rem) translateX(0.15rem);
            color: var(--primary-color);
            font-weight: 600;
        }

        .input-icon {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 3;
            font-size: 1.1rem;
            transition: all 0.2s ease;
        }

        .form-control:focus~.input-icon {
            color: var(--primary-color);
        }

        .btn-login {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            border: none;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-weight: 600;
            font-size: 1.1rem;
            color: white;
            width: 100%;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 123, 255, 0.3);
            filter: brightness(1.05);
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:active {
            transform: translateY(-1px);
        }

        .btn-login:focus {
            box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.25);
        }

        .alert {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.2);
            border-radius: 10px;
            color: var(--danger-color);
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-weight: 500;
            text-align: center;
        }

        .text-danger {
            color: var(--danger-color) !important;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        .signup-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e9ecef;
        }

        .signup-link small {
            color: #6c757d;
            font-size: 0.95rem;
        }

        .signup-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .signup-link a:hover {
            color: #0056b3;
            text-decoration: underline;
        }

        /* Car-themed decorations */
        .speed-lines {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 60px;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 2px;
        }

        .speed-lines::before,
        .speed-lines::after {
            content: '';
            position: absolute;
            width: 40px;
            height: 3px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 2px;
            top: 8px;
        }

        .speed-lines::after {
            width: 30px;
            top: 16px;
        }

        /* Loading Animation */
        .btn-login.loading {
            position: relative;
            color: transparent;
        }

        .btn-login.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid transparent;
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive Design */
        @media (max-width: 576px) {
            .login-container {
                padding: 1rem 0.5rem;
            }

            .card-header {
                padding: 2rem 1.5rem 1.5rem;
            }

            .card-body {
                padding: 2rem 1.5rem;
            }

            .car-icon {
                width: 70px;
                height: 70px;
                font-size: 2rem;
            }

            .card-title {
                font-size: 1.6rem;
            }
        }

        /* Gear animation */
        .gear {
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-50%);
            font-size: 1.2rem;
            opacity: 0.1;
            animation: rotate 4s linear infinite;
        }

        @keyframes rotate {
            from {
                transform: translateY(-50%) rotate(0deg);
            }

            to {
                transform: translateY(-50%) rotate(360deg);
            }
        }
    </style>

    <div class="container-fluid login-container">
        <div class="row justify-content-center">
            <div class="col-12 d-flex justify-content-center">
                <div class="card login-card">
                    <div class="card-header position-relative">
                        <div class="speed-lines"></div>
                        <div class="car-icon">
                            🏎️
                        </div>
                        <h1 class="card-title">Rent Car</h1>
                        <p class="card-subtitle">Let's Login!</p>
                        <div class="gear">⚙️</div>
                    </div>

                    <div class="card-body">
                        @if ($message = Session::get('success'))
                            <div class="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ $message }}
                            </div>
                        @endif

                        <form action="{{ route('authenticate') }}" method="post" id="loginForm">
                            @csrf

                            <div class="form-floating">
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email"
                                    required autocomplete="email">
                                <label for="email">Email Address</label>
                                <i class="fas fa-user input-icon"></i>
                                @error('email')
                                    <div class="text-danger">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-floating">
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" placeholder="Enter your password" required
                                    autocomplete="current-password">
                                <label for="password">Password</label>
                                <i class="fas fa-key input-icon"></i>
                                @error('password')
                                    <div class="text-danger">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-login" id="loginBtn">
                                <span class="btn-text">
                                    🚗 Drive In
                                    <i class="fas fa-arrow-right ms-2"></i>
                                </span>
                            </button>
                        </form>

                        <div class="signup-link">
                            <small>
                                New driver?
                                <a href="{{ route('register') }}">Get your license here</a>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add loading state to login button
        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('loginBtn');
            btn.classList.add('loading');
            btn.disabled = true;
        });

        // Enhanced floating label animations
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.closest('.form-floating').classList.add('focused');
            });

            input.addEventListener('blur', function() {
                if (this.value === '') {
                    this.closest('.form-floating').classList.remove('focused');
                }
            });

            // Add driving sound effect on focus (optional)
            input.addEventListener('focus', function() {
                // You can add sound effects here if needed
            });
        });

        // Prevent form resubmission
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }

        // Add engine start animation on page load
        window.addEventListener('load', function() {
            const carIcon = document.querySelector('.car-icon');
            setTimeout(() => {
                carIcon.style.animation = 'drive 3s ease-in-out infinite alternate';
            }, 500);
        });
    </script>
@endsection
