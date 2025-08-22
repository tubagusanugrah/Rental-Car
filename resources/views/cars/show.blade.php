@extends('layouts.app')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }

        .rental-container {
            padding: 2rem 1rem;
            min-height: 100vh;
        }

        .main-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.15);
            border: none;
            overflow: hidden;
            backdrop-filter: blur(20px);
            position: relative;
        }

        .main-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c);
            background-size: 400% 400%;
            animation: gradientShift 3s ease infinite;
        }

        @keyframes gradientShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        .card-body-custom {
            padding: 3rem 2rem;
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        }

        /* Alert Styling */
        .alert-custom {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #dc2626;
            border-left: 4px solid #dc2626;
        }

        .alert-success {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #16a34a;
            border-left: 4px solid #16a34a;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #d97706;
            border-left: 4px solid #f59e0b;
        }

        /* Car Image Section */
        .car-image-container {
            position: relative;
            margin-bottom: 3rem;
        }

        .car-image {
            max-width: 400px;
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            transition: all 0.4s ease;
            border: 4px solid white;
        }

        .car-image:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.3);
        }

        .car-image-overlay {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            color: #1e293b;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Car Title */
        .car-title {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-align: center;
            margin-bottom: 3rem;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Info Cards */
        .info-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .info-card {
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
            border-radius: 16px;
            padding: 2rem 1.5rem;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .info-card:hover::before {
            transform: scaleX(1);
        }

        .info-label {
            font-size: 0.85rem;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .info-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
        }

        .price-value {
            color: #059669;
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            padding: 0.5rem 1rem;
            border-radius: 12px;
            display: inline-block;
        }

        /* Rental Form Section */
        .rental-form-section {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            margin-top: 2rem;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title::before {
            content: '🚗';
            font-size: 1.5rem;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        /* Button Styling */
        .btn-custom {
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .btn-secondary-custom {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
            color: white;
        }

        .btn-secondary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(107, 114, 128, 0.3);
            color: white;
        }

        .btn-success-custom {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: white;
        }

        .btn-success-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(22, 163, 74, 0.3);
            color: white;
        }

        .btn-register {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.4);
            color: white;
        }

        /* Price Calculation Section */
        .price-calculation {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border-radius: 16px;
            padding: 2rem;
            margin-top: 2rem;
            border: 2px solid #0ea5e9;
            box-shadow: 0 8px 25px rgba(14, 165, 233, 0.1);
        }

        .price-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding: 1rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .price-label {
            font-weight: 600;
            color: #374151;
        }

        .price-amount {
            font-weight: 700;
            font-size: 1.2rem;
            color: #059669;
        }

        /* Extra Cars Section */
        .extra-cars-section {
            margin-top: 2rem;
            padding: 2rem;
            background: linear-gradient(135deg, #fef7ff 0%, #faf5ff 100%);
            border-radius: 16px;
            border: 2px solid #a855f7;
        }

        .extra-cars-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .extra-cars-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #7c3aed;
            margin: 0;
        }

        .add-car-btn {
            background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .add-car-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(168, 85, 247, 0.3);
        }

        .extra-car-item {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
            position: relative;
        }

        .extra-car-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f3f4f6;
        }

        .extra-car-title {
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .remove-car-btn {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            border: none;
            padding: 0.4rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .remove-car-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        /* Registration Notice */
        .registration-notice {
            text-align: center;
            padding: 3rem 2rem;
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-radius: 20px;
            border: 2px solid #f59e0b;
            margin-top: 2rem;
        }

        .registration-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.8;
        }

        .registration-text {
            font-size: 1.2rem;
            color: #92400e;
            margin-bottom: 2rem;
            font-weight: 500;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .car-title {
                font-size: 2rem;
            }

            .card-body-custom {
                padding: 2rem 1rem;
            }

            .rental-form-section {
                padding: 1.5rem;
            }

            .info-cards {
                grid-template-columns: 1fr;
            }

            .car-image {
                max-width: 100%;
                height: 200px;
            }

            .btn-custom {
                width: 100%;
                justify-content: center;
                margin-bottom: 0.5rem;
            }
        }

        @media (max-width: 576px) {
            .rental-container {
                padding: 1rem 0.5rem;
            }

            .main-card {
                border-radius: 16px;
            }

            .car-title {
                font-size: 1.8rem;
            }

            .section-title {
                font-size: 1.5rem;
            }
        }
    </style>

    <div class="rental-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="main-card">
                        <div class="card-body-custom">

                            {{-- Flash Messages --}}
                            @if (session('error'))
                                <div class="alert alert-danger alert-custom">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    {{ session('error') }}
                                </div>
                            @endif
                            @if (session('success'))
                                <div class="alert alert-success alert-custom">
                                    <i class="fas fa-check-circle me-2"></i>
                                    {{ session('success') }}
                                </div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger alert-custom">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- Car Image Section -->
                            <div class="car-image-container text-center">
                                <div class="position-relative d-inline-block">
                                    <img src="{{ asset('/storage/public/cars/' . $car->image) }}" alt="{{ $car->name }}"
                                        class="car-image">
                                    <div class="car-image-overlay">
                                        <i class="fas fa-star text-warning me-1"></i>
                                        Premium
                                    </div>
                                </div>
                            </div>

                            <!-- Car Title -->
                            <h1 class="car-title">{{ $car->name }}</h1>

                            <!-- Car Details -->
                            <div class="info-cards">
                                <div class="info-card">
                                    <div class="info-label">Vehicle ID</div>
                                    <div class="info-value">#{{ str_pad($car->id, 4, '0', STR_PAD_LEFT) }}</div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">Daily Rate</div>
                                    <div class="info-value price-value">
                                        Rp{{ number_format($car->price, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">License Plate</div>
                                    <div class="info-value">{{ $car->plate_number ?? 'N/A' }}</div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">Status</div>
                                    <div class="info-value">
                                        <span class="badge bg-success">Available</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Rental Form Section -->
                            <div class="rental-form-section">
                                <h4 class="section-title">Calculate Rental Cost</h4>

                                @if (Auth::check())
                                    <form action="{{ route('cars.show', $car->id) }}" method="GET" class="mb-4">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="rental_date" class="form-label">
                                                        <i class="fas fa-calendar-alt me-2"></i>Pickup Date
                                                    </label>
                                                    <input type="date" name="rental_date" id="rental_date"
                                                        class="form-control" value="{{ request('rental_date') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="return_date" class="form-label">
                                                        <i class="fas fa-calendar-check me-2"></i>Return Date
                                                    </label>
                                                    <input type="date" name="return_date" id="return_date"
                                                        class="form-control" value="{{ request('return_date') }}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex flex-wrap gap-3 mt-3">
                                            <button type="submit" class="btn-custom btn-primary-custom">
                                                <i class="fas fa-calculator"></i>
                                                Calculate Price
                                            </button>
                                            <a href="{{ route('cars.index') }}" class="btn-custom btn-secondary-custom">
                                                <i class="fas fa-arrow-left"></i>
                                                Back to Fleet
                                            </a>
                                        </div>
                                    </form>

                                    {{-- Price Calculation Results --}}
                                    @if (isset($finalPrice))
                                        <div class="price-calculation">
                                            <h5 class="mb-3">
                                                <i class="fas fa-receipt me-2"></i>Rental Summary
                                            </h5>

                                            <div class="price-summary">
                                                <span class="price-label">Total Days:</span>
                                                <span class="price-amount">{{ $totalDays }} day(s)</span>
                                            </div>

                                            <div class="price-summary">
                                                <span class="price-label">Total Cost:</span>
                                                <span
                                                    class="price-amount">Rp{{ number_format($finalPrice, 0, ',', '.') }}</span>
                                            </div>

                                            <form action="{{ route('transaction.store') }}" method="POST"
                                                id="multiRentForm">
                                                @csrf

                                                {{-- Main Car Hidden Inputs --}}
                                                <input type="hidden" name="cars[0][car_id]" value="{{ $car->id }}">
                                                <input type="hidden" name="cars[0][rental_date]"
                                                    value="{{ request('rental_date') }}">
                                                <input type="hidden" name="cars[0][return_date]"
                                                    value="{{ request('return_date') }}">

                                                {{-- Extra Cars Section --}}
                                                <div class="extra-cars-section">
                                                    <div class="extra-cars-header">
                                                        <h5 class="extra-cars-title">
                                                            <i class="fas fa-plus-circle me-2"></i>Add More Vehicles
                                                        </h5>
                                                        <button type="button" class="add-car-btn" id="addCarBtn">
                                                            <i class="fas fa-plus me-1"></i>Add Vehicle
                                                        </button>
                                                    </div>
                                                    <p class="text-muted mb-3">
                                                        <i class="fas fa-info-circle me-1"></i>
                                                        Rent multiple vehicles for your group or extended needs.
                                                    </p>
                                                    <div id="extraCars"></div>
                                                </div>

                                                <div class="text-center mt-4">
                                                    <button type="submit" class="btn-custom btn-success-custom"
                                                        style="font-size: 1.2rem; padding: 1rem 3rem;">
                                                        <i class="fas fa-car me-2"></i>
                                                        Proceed to Rental
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    @endif
                                @else
                                    <div class="registration-notice">
                                        <div class="registration-icon">🔐</div>
                                        <div class="registration-text">
                                            Please register or login to rent this vehicle
                                        </div>
                                        @php
                                            session(['redirect_after_register' => url()->full()]);
                                        @endphp
                                        <a href="{{ route('register') }}" class="btn-custom btn-register">
                                            <i class="fas fa-user-plus me-2"></i>
                                            Register Now
                                        </a>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (isset($finalPrice))
        <script>
            (function() {
                let idx = 1;
                const extraWrap = document.getElementById('extraCars');
                const addBtn = document.getElementById('addCarBtn');
                const defaultStart = "{{ request('rental_date') ?? '' }}";
                const defaultEnd = "{{ request('return_date') ?? '' }}";

                const makeBlock = (i) => {
                    return `
                <div class="extra-car-item">
                    <div class="extra-car-header">
                        <h6 class="extra-car-title">
                            <i class="fas fa-car me-2"></i>Additional Vehicle #${i}
                        </h6>
                        <button type="button" class="remove-car-btn removeCarBtn">
                            <i class="fas fa-trash me-1"></i>Remove
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                <i class="fas fa-car-side me-1"></i>Select Vehicle
                            </label>
                            <select name="cars[${i}][car_id]" class="form-control car-select" required>
                                <option value="">-- Choose Vehicle --</option>
                                @foreach ($allCars as $c)
                                    @if ($c->id != $car->id)
                                        <option value="{{ $c->id }}">{{ $c->name }} - Rp{{ number_format($c->price, 0, ',', '.') }}/day</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                <i class="fas fa-calendar-alt me-1"></i>Pickup Date
                            </label>
                            <input type="date" name="cars[${i}][rental_date]" class="form-control" value="${defaultStart}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                <i class="fas fa-calendar-check me-1"></i>Return Date
                            </label>
                            <input type="date" name="cars[${i}][return_date]" class="form-control" value="${defaultEnd}" required>
                        </div>
                    </div>
                </div>`;
                };

                function filterCarOptions() {
                    const selects = document.querySelectorAll('.car-select');
                    const selectedIds = Array.from(selects)
                        .map(s => s.value)
                        .filter(v => v !== "");

                    selects.forEach(select => {
                        const currentValue = select.value;
                        Array.from(select.options).forEach(option => {
                            if (option.value && option.value !== currentValue && selectedIds.includes(option
                                    .value)) {
                                option.hidden = true;
                            } else {
                                option.hidden = false;
                            }
                        });
                    });
                }

                addBtn.addEventListener('click', function() {
                    extraWrap.insertAdjacentHTML('beforeend', makeBlock(idx));
                    idx++;
                    filterCarOptions();
                });

                document.addEventListener('click', function(e) {
                    if (e.target.classList.contains('removeCarBtn') || e.target.closest('.removeCarBtn')) {
                        e.target.closest('.extra-car-item').remove();
                        filterCarOptions();
                    }
                });

                document.addEventListener('change', function(e) {
                    if (e.target.classList.contains('car-select')) {
                        filterCarOptions();
                    }
                });

                // Set minimum date to today
                const today = new Date().toISOString().split('T')[0];
                document.querySelectorAll('input[type="date"]').forEach(input => {
                    input.min = today;
                });

                filterCarOptions();
            })();
        </script>
    @endif
@endsection
