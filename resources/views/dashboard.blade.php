@extends('layouts.app')

@section('content')
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #10b981;
            --accent-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1e293b;
            --light-color: #f8fafc;
            --border-color: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --gradient-primary: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            --gradient-card: linear-gradient(135deg, #ffffff, #f8fafc);
        }

        .dashboard-hero {
            background: var(--gradient-primary);
            border-radius: 24px;
            padding: 3rem 2rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .dashboard-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
            pointer-events: none;
        }

        .dashboard-title {
            color: white;
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .dashboard-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            font-size: 1.2rem;
            margin-bottom: 2rem;
            position: relative;
        }

        .qr-section {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            text-align: center;
            position: relative;
            margin: 2rem 0;
        }

        .qr-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 20px 20px 0 0;
        }

        .qr-container {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            border-radius: 16px;
            padding: 1.5rem;
            display: inline-block;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .qr-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, transparent, rgba(99, 102, 241, 0.1), transparent);
            animation: rotate 3s linear infinite;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .qr-container:hover::before {
            opacity: 1;
        }

        .qr-container:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2);
        }

        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .qr-instruction {
            color: var(--dark-color);
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .stat-card-primary {
            background: var(--gradient-primary);
            color: white;
        }

        .stat-card-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .stat-card-warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .stat-card-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-weight: 500;
            opacity: 0.9;
            margin-bottom: 1rem;
        }

        .stat-trend {
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.2);
            display: inline-block;
        }

        .feature-showcase {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            margin: 2rem 0;
        }

        .feature-showcase h3 {
            color: var(--dark-color);
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
            font-size: 2rem;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .feature-card {
            background: var(--gradient-card);
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            border: 1px solid var(--border-color);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(99, 102, 241, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .feature-card:hover::before {
            left: 100%;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-color);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: block;
        }

        .feature-title {
            color: var(--dark-color);
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        .feature-desc {
            color: #64748b;
            font-weight: 500;
            line-height: 1.6;
        }

        .car-showcase {
            background: linear-gradient(135deg, #1e293b, #334155);
            border-radius: 20px;
            padding: 3rem 2rem;
            margin: 2rem 0;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .car-showcase::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            pointer-events: none;
        }

        .car-image-container {
            position: relative;
            text-align: center;
            z-index: 1;
        }

        .car-image-container h3 {
            color: white;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 2rem;
        }

        .car-image-container img {
            max-width: 100%;
            max-height: 400px;
            object-fit: contain;
            border-radius: 12px;
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.3));
            transition: transform 0.3s ease;
        }

        .car-image-container img:hover {
            transform: scale(1.05);
        }

        .cta-section {
            background: var(--gradient-primary);
            border-radius: 20px;
            padding: 3rem 2rem;
            text-align: center;
            margin: 2rem 0;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            animation: float 10s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }

            50% {
                transform: translate(-20px, -20px) rotate(180deg);
            }
        }

        .cta-title {
            color: white;
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 1rem;
            position: relative;
        }

        .cta-desc {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            margin-bottom: 2rem;
            position: relative;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            position: relative;
        }

        .btn-cta {
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-cta-primary {
            background: white;
            color: var(--primary-color);
            border: 2px solid white;
        }

        .btn-cta-primary:hover {
            background: transparent;
            color: white;
            transform: translateY(-2px);
        }

        .btn-cta-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-cta-outline:hover {
            background: white;
            color: var(--primary-color);
            transform: translateY(-2px);
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }

        .modal-header {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 1.5rem 2rem;
        }

        .modal-title {
            font-weight: 700;
        }

        .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-body {
            padding: 2rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-title {
                font-size: 2rem;
            }

            .dashboard-subtitle {
                font-size: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>

    <!-- Hero Section -->
    <div class="dashboard-hero">
        <div class="text-center">
            <h1 class="dashboard-title">
                <i class="bi bi-car-front-fill me-3"></i>
                Welcome To Premium Car Rental
            </h1>
            <p class="dashboard-subtitle">Experience luxury and comfort with our premium fleet</p>

            <div class="cta-buttons">
                <a href="{{ route('cars.index') }}" class="btn-cta btn-cta-primary">
                    <i class="bi bi-search"></i>
                    Browse Cars
                </a>
                <a href="#qr-section" class="btn-cta btn-cta-outline">
                    <i class="bi bi-qr-code"></i>
                    Quick Access
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="stats-grid">
        <div class="stat-card stat-card-primary">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-number">250+</div>
                    <div class="stat-label">Premium Cars</div>
                    <div class="stat-trend">+15% this month</div>
                </div>
                <i class="bi bi-car-front-fill" style="font-size: 3rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="stat-card stat-card-success">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-number">1,200+</div>
                    <div class="stat-label">Happy Customers</div>
                    <div class="stat-trend">98% satisfaction</div>
                </div>
                <i class="bi bi-people-fill" style="font-size: 3rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="stat-card stat-card-warning">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Customer Support</div>
                    <div class="stat-trend">Always available</div>
                </div>
                <i class="bi bi-headset" style="font-size: 3rem; opacity: 0.3;"></i>
            </div>
        </div>

        <div class="stat-card stat-card-danger">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Locations</div>
                    <div class="stat-trend">Nationwide coverage</div>
                </div>
                <i class="bi bi-geo-alt-fill" style="font-size: 3rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <!-- QR Code Section -->
    <div class="qr-section" id="qr-section">
        <div class="qr-instruction">
            <i class="bi bi-qr-code-scan"></i>
            Scan QR Code for Quick Access to Our Car Collection
        </div>
        <div class="qr-container">
            @php
                $qrUrl = env('APP_URL') . '/cars';
            @endphp
            <a href="#" class="qr-trigger" data-qr="{{ $qrUrl }}">
                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->generate($qrUrl) !!}
            </a>
        </div>
        <p class="mt-3 text-muted">No registration required • Instant access • All devices supported</p>
    </div>

    <!-- Car Showcase -->
    <div class="car-showcase">
        <div class="car-image-container">
            <h3>
                <i class="bi bi-stars me-2"></i>
                Featured Premium Vehicle
            </h3>
            <img src="{{ asset('images/car1.png') }}" alt="Premium Car">
            <p class="text-white mt-3 opacity-75">Experience luxury with our premium collection</p>
        </div>
    </div>

    <!-- Features Section -->
    <div class="feature-showcase">
        <h3>
            <i class="bi bi-gem me-2" style="color: var(--primary-color);"></i>
            Why Choose Us
        </h3>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">🚗</div>
                <div class="feature-title">Premium Fleet</div>
                <div class="feature-desc">Carefully selected luxury and economy vehicles with latest features and superior
                    comfort</div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <div class="feature-title">Instant Booking</div>
                <div class="feature-desc">Quick and easy reservation process with real-time availability and instant
                    confirmation</div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🛡️</div>
                <div class="feature-title">Full Insurance</div>
                <div class="feature-desc">Comprehensive coverage and protection for complete peace of mind during your
                    journey</div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <div class="feature-title">24/7 Support</div>
                <div class="feature-desc">Round-the-clock customer assistance and roadside support wherever you are</div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">💎</div>
                <div class="feature-title">Best Prices</div>
                <div class="feature-desc">Competitive rates with transparent pricing and no hidden fees or charges</div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🌟</div>
                <div class="feature-title">Premium Experience</div>
                <div class="feature-desc">Luxury service with personalized attention to make your rental experience
                    exceptional</div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="cta-section">
        <h2 class="cta-title">
            <i class="bi bi-rocket-takeoff me-2"></i>
            Ready to Start Your Journey?
        </h2>
        <p class="cta-desc">Join thousands of satisfied customers and experience premium car rental service</p>
        <div class="cta-buttons">
            @guest
                <a href="{{ route('register') }}" class="btn-cta btn-cta-primary">
                    <i class="bi bi-person-plus"></i>
                    Sign Up Now
                </a>
                <a href="{{ route('login') }}" class="btn-cta btn-cta-outline">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Login
                </a>
            @else
                <a href="{{ route('cars.index') }}" class="btn-cta btn-cta-primary">
                    <i class="bi bi-car-front"></i>
                    Book Your Car
                </a>
                <a href="{{ route('transaction.detail', auth()->user()->transactions->last()->id ?? 1) }}"
                    class="btn-cta btn-cta-outline">
                    <i class="bi bi-clock-history"></i>
                    My Bookings
                </a>
            @endguest
        </div>
    </div>

    <!-- QR Modal -->
    <div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="qrModalLabel">
                        <i class="bi bi-qr-code me-2"></i>
                        Scan QR Code
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center" id="qrModalContent">
                    <!-- QR akan muncul di sini -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/qrcodejs/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const qrTriggers = document.querySelectorAll('.qr-trigger');

            qrTriggers.forEach(trigger => {
                trigger.addEventListener('click', function(e) {
                    e.preventDefault();
                    const qrUrl = this.dataset.qr;

                    // Hapus QR lama
                    const modalContent = document.getElementById('qrModalContent');
                    modalContent.innerHTML = '';

                    // Generate QR baru
                    new QRCode(modalContent, {
                        text: qrUrl,
                        width: 250,
                        height: 250,
                        colorDark: "#6366f1",
                        colorLight: "#ffffff",
                        correctLevel: QRCode.CorrectLevel.H
                    });

                    // Tampilkan modal
                    const qrModal = new bootstrap.Modal(document.getElementById('qrModal'));
                    qrModal.show();
                });
            });

            // Smooth scroll untuk anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                });
            });
        });
    </script>
@endsection
