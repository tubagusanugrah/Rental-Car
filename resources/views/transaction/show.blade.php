@extends('layouts.app')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        body {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            color: #1e293b;
        }

        .details-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .page-title {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #1e293b 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .page-subtitle {
            color: #64748b;
            font-size: 1.2rem;
            font-weight: 500;
        }

        /* Alert Styling */
        .alert-custom {
            border: none;
            border-radius: 16px;
            padding: 1.2rem 1.5rem;
            margin-bottom: 2rem;
            font-weight: 500;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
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

        /* Car Image Section */
        .car-showcase {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .car-image-container {
            display: inline-block;
            position: relative;
            margin-bottom: 2rem;
        }

        .car-image {
            width: 100%;
            max-width: 400px;
            height: 280px;
            object-fit: cover;
            border-radius: 24px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.15);
            border: 4px solid white;
            transition: all 0.4s ease;
            position: relative;
        }

        .car-image:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 35px 100px rgba(0, 0, 0, 0.25);
        }

        .car-image-overlay {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            color: #1e293b;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            font-size: 0.9rem;
        }

        /* Card Sections */
        .card-section {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            border: 1px solid #f1f5f9;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .card-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899);
            background-size: 200% 200%;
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

        .card-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
        }

        /* Car Details Section */
        .car-details {
            text-align: center;
        }

        .car-name {
            font-size: 2.5rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 2rem;
            background: linear-gradient(135deg, #1e293b 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .detail-item {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 1.5rem;
            border-radius: 16px;
            text-align: center;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .detail-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .detail-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .detail-item:hover::before {
            transform: scaleX(1);
        }

        .detail-label {
            font-size: 0.85rem;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .detail-value {
            font-size: 1.2rem;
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

        .status-badge {
            padding: 0.6rem 1.2rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-available {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
        }

        .status-unavailable {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        /* Form Sections */
        .form-section {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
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
            content: '💰';
            font-size: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
            transform: translateY(-1px);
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
            position: relative;
            overflow: hidden;
        }

        .btn-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-custom:hover::before {
            left: 100%;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
            color: white;
        }

        .btn-secondary-custom {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
        }

        .btn-secondary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 41, 59, 0.3);
            color: white;
        }

        .btn-info-custom {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            color: white;
            font-size: 1.2rem;
            padding: 1rem 3rem;
        }

        .btn-info-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(14, 165, 233, 0.4);
            color: white;
        }

        /* Price Calculation Section */
        .price-section {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 2px solid #0ea5e9;
            position: relative;
        }

        .price-section::before {
            background: linear-gradient(90deg, #0ea5e9, #3b82f6, #8b5cf6);
        }

        .price-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding: 1.5rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }

        .price-label {
            font-weight: 600;
            color: #374151;
            font-size: 1.1rem;
        }

        .price-amount {
            font-weight: 700;
            font-size: 1.3rem;
            color: #059669;
        }

        /* Extra Cars Section */
        .extra-cars-section {
            background: linear-gradient(135deg, #fef7ff 0%, #faf5ff 100%);
            border: 2px solid #a855f7;
            margin-top: 2rem;
        }

        .extra-cars-section::before {
            background: linear-gradient(90deg, #a855f7, #8b5cf6, #ec4899);
        }

        .extra-cars-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .extra-cars-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #7c3aed;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .extra-cars-title::before {
            content: '🚗';
            font-size: 1.3rem;
        }

        .add-car-btn {
            background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(168, 85, 247, 0.3);
        }

        .add-car-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(168, 85, 247, 0.4);
        }

        .extra-car-item {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border: 2px dashed #e5e7eb;
            position: relative;
            transition: all 0.3s ease;
        }

        .extra-car-item:hover {
            border-color: #a855f7;
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
        }

        .extra-car-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f3f4f6;
        }

        .extra-car-title {
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            font-size: 1.2rem;
        }

        .remove-car-btn {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        .remove-car-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
        }

        .extra-cars-description {
            color: #6b7280;
            font-style: italic;
            margin-bottom: 2rem;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 12px;
            border-left: 4px solid #a855f7;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2.2rem;
            }

            .car-name {
                font-size: 2rem;
            }

            .card-section {
                padding: 1.5rem;
            }

            .detail-grid {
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

            .price-summary {
                flex-direction: column;
                gap: 0.5rem;
                text-align: center;
            }

            .extra-cars-header {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }
        }

        @media (max-width: 576px) {
            .details-container {
                padding: 1rem 0.5rem;
            }

            .page-title {
                font-size: 1.8rem;
            }

            .car-name {
                font-size: 1.6rem;
            }

            .section-title {
                font-size: 1.4rem;
            }

            .card-section {
                border-radius: 16px;
                padding: 1rem;
            }
        }
    </style>

    <div class="details-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Vehicle Details</h1>
            <p class="page-subtitle">Explore premium rental options</p>
        </div>

        <!-- Flash Messages -->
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

        <!-- Car Showcase -->
        <div class="car-showcase">
            <div class="car-image-container">
                <img src="{{ asset('/storage/public/cars/' . $car->image) }}" alt="{{ $car->name }}" class="car-image">
                <div class="car-image-overlay">
                    <i class="fas fa-star text-warning me-1"></i>
                    Premium
                </div>
            </div>
        </div>

        <!-- Car Details -->
        <div class="card-section car-details">
            <h2 class="car-name">{{ $car->name }}</h2>

            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-hashtag me-1"></i>Vehicle ID
                    </div>
                    <div class="detail-value">#{{ str_pad($car->id, 4, '0', STR_PAD_LEFT) }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-dollar-sign me-1"></i>Daily Rate
                    </div>
                    <div class="detail-value price-value">
                        Rp{{ number_format($car->price, 0, ',', '.') }}
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-info-circle me-1"></i>Status
                    </div>
                    <div class="detail-value">
                        <span
                            class="status-badge {{ $car->status == 'available' ? 'status-available' : 'status-unavailable' }}">
                            {{ ucfirst($car->status) }}
                        </span>
                    </div>
                </div>

                <div class="detail-item" style="grid-column: 1 / -1;">
                    <div class="detail-label">
                        <i class="fas fa-file-alt me-1"></i>Description
                    </div>
                    <div class="detail-value" style="font-size: 1rem; line-height: 1.6; color: #6b7280;">
                        {{ $car->description }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Price Check Form -->
        <div class="card-section form-section">
            <h4 class="section-title">Calculate Rental Cost</h4>
            <form action="{{ route('transaction.show', $car->id) }}" method="GET">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="rental_date" class="form-label">
                                <i class="fas fa-calendar-alt"></i>Pickup Date
                            </label>
                            <input type="date" name="rental_date" id="rental_date" class="form-control"
                                value="{{ request('rental_date') }}" required min="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="return_date" class="form-label">
                                <i class="fas fa-calendar-check"></i>Return Date
                            </label>
                            <input type="date" name="return_date" id="return_date" class="form-control"
                                value="{{ request('return_date') }}" required min="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3 mt-4">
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
        </div>

        <!-- Price Calculation Results -->
        @if (isset($finalPrice))
            <div class="card-section price-section">
                <h4 class="section-title">Rental Summary</h4>

                <div class="price-summary">
                    <span class="price-label">
                        <i class="fas fa-calendar-day me-2"></i>Total Days:
                    </span>
                    <span class="price-amount">{{ $totalDays }} day(s)</span>
                </div>

                <div class="price-summary">
                    <span class="price-label">
                        <i class="fas fa-money-bill-wave me-2"></i>Total Cost:
                    </span>
                    <span class="price-amount">Rp{{ number_format($finalPrice, 0, ',', '.') }}</span>
                </div>

                <form action="{{ route('transaction.store') }}" method="POST" id="multiRentForm">
                    @csrf

                    <!-- Main Car Hidden Inputs -->
                    <input type="hidden" name="cars[0][car_id]" value="{{ $car->id }}">
                    <input type="hidden" name="cars[0][rental_date]" value="{{ request('rental_date') }}">
                    <input type="hidden" name="cars[0][return_date]" value="{{ request('return_date') }}">

                    <!-- Extra Cars Section -->
                    <div class="card-section extra-cars-section">
                        <div class="extra-cars-header">
                            <h5 class="extra-cars-title">Add More Vehicles</h5>
                            <button type="button" class="add-car-btn" id="addCarBtn">
                                <i class="fas fa-plus me-1"></i>Add Vehicle
                            </button>
                        </div>

                        <div class="extra-cars-description">
                            <i class="fas fa-info-circle me-2"></i>
                            Rent multiple vehicles for your group or extended needs. Each vehicle will be calculated
                            separately based on your selected dates.
                        </div>

                        <div id="extraCars"></div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn-custom btn-info-custom">
                            <i class="fas fa-car me-2"></i>
                            Proceed to Rental
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>

    @if (isset($finalPrice))
        <script>
            (function() {
                let idx = 1;
                const extraWrap = document.getElementById('extraCars');
                const addBtn = document.getElementById('addCarBtn');
                const minDate = "{{ date('Y-m-d') }}";
                const defaultStart = "{{ request('rental_date') ?? '' }}";
                const defaultEnd = "{{ request('return_date') ?? '' }}";

                const makeBlock = (i) => `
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
                            <i class="fas fa-car-side"></i>Select Vehicle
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
                            <i class="fas fa-calendar-alt"></i>Pickup Date
                        </label>
                        <input type="date" name="cars[${i}][rental_date]" class="form-control" value="${defaultStart}" required min="${minDate}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            <i class="fas fa-calendar-check"></i>Return Date
                        </label>
                        <input type="date" name="cars[${i}][return_date]" class="form-control" value="${defaultEnd}" required min="${minDate}">
                    </div>
                </div>
            </div>
        `;

                function filterCarOptions() {
                    const selects = document.querySelectorAll('.car-select');
                    const selectedIds = Array.from(selects).map(s => s.value).filter(v => v !== "");
                    selects.forEach(select => {
                        const currentValue = select.value;
                        Array.from(select.options).forEach(option => {
                            option.hidden = option.value && option.value !== currentValue && selectedIds
                                .includes(option.value);
                        });
                    });
                }

                addBtn.addEventListener('click', () => {
                    extraWrap.insertAdjacentHTML('beforeend', makeBlock(idx));
                    idx++;
                    filterCarOptions();
                });

                document.addEventListener('click', e => {
                    if (e.target.classList.contains('removeCarBtn') || e.target.closest('.removeCarBtn')) {
                        e.target.closest('.extra-car-item').remove();
                        filterCarOptions();
                    }
                });

                document.addEventListener('change', e => {
                    if (e.target.classList.contains('car-select')) {
                        filterCarOptions();
                    }
                });

                // Set minimum date validation
                const rentalDateInput = document.getElementById('rental_date');
                const returnDateInput = document.getElementById('return_date');

                rentalDateInput.addEventListener('change', function() {
                    returnDateInput.min = this.value;
                });

                filterCarOptions();
            })();
        </script>
    @endif
@endsection
