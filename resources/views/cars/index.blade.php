@extends('layouts.app')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }

        .page-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .page-header {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
            padding: 3rem 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 10px 40px rgba(30, 41, 59, 0.3);
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: rgba(59, 130, 246, 0.1);
            border-radius: 50%;
            transform: rotate(45deg);
        }

        .page-title {
            font-size: 3rem;
            font-weight: 800;
            text-align: center;
            margin: 0;
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .main-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .card-header-custom {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 2rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .create-btn {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .create-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(59, 130, 246, 0.4);
            color: white;
        }

        .table-container {
            padding: 0;
            background: white;
        }

        .cars-table {
            margin: 0;
            border: none;
            background: white;
            font-size: 0.95rem;
        }

        .cars-table thead {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
        }

        .cars-table thead th {
            border: none;
            padding: 1.5rem 1rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            text-align: center;
            white-space: nowrap;
            position: relative;
        }

        .cars-table thead th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 2px;
            background: #3b82f6;
        }

        .cars-table tbody td {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            text-align: center;
            color: #374151;
        }

        .cars-table tbody tr {
            transition: all 0.3s ease;
            background: white;
        }

        .cars-table tbody tr:hover {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .cars-table tbody tr:nth-child(even) {
            background: #fafbfc;
        }

        .cars-table tbody tr:nth-child(even):hover {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        }

        .car-name {
            font-weight: 700;
            color: #1e293b;
            font-size: 1.1rem;
        }

        .car-price {
            font-weight: 700;
            color: #059669;
            font-size: 1.1rem;
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            display: inline-block;
            min-width: 120px;
        }

        .plate-number {
            background: linear-gradient(135deg, #1e293b, #334155);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            font-family: 'Courier New', monospace;
            letter-spacing: 1px;
        }

        .status-available {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
        }

        .status-unavailable {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        .car-image {
            width: 120px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            border: 3px solid #e2e8f0;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .car-image:hover {
            transform: scale(1.05);
            border-color: #3b82f6;
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
        }

        .description-cell {
            max-width: 200px;
            color: #6b7280;
            font-style: italic;
            line-height: 1.4;
        }

        .qr-container {
            background: white;
            padding: 1rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid #e2e8f0;
        }

        .qr-container:hover {
            transform: scale(1.05);
            border-color: #3b82f6;
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.2);
        }

        .qr-text {
            font-size: 0.7rem;
            color: #6b7280;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        .action-btn {
            padding: 0.6rem 1.2rem;
            border-radius: 20px;
            border: none;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            margin: 0.2rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 100px;
            justify-content: center;
        }

        .btn-detail {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
        }

        .btn-detail:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(14, 165, 233, 0.4);
            color: white;
        }

        .btn-rent {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
        }

        .btn-rent:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(22, 163, 74, 0.4);
            color: white;
        }

        .btn-edit {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
            color: white;
        }

        .btn-delete {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
            color: white;
        }

        .not-available-badge {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(107, 114, 128, 0.3);
        }

        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
            color: #6b7280;
            font-style: italic;
            font-size: 1.1rem;
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* Modal Styling */
        .modal-content {
            background: white;
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 1px solid #e2e8f0;
            border-radius: 20px 20px 0 0;
            padding: 2rem;
        }

        .modal-title {
            color: #1e293b;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .modal-body {
            padding: 2rem;
        }

        /* DataTables Styling */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            color: #374151;
            margin: 1rem 0;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 1px solid #e2e8f0;
            color: #374151 !important;
            border-radius: 8px;
            margin: 0 2px;
            padding: 0.5rem 1rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white !important;
            border-color: #3b82f6;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white !important;
            border-color: #3b82f6;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }

            .cars-table {
                font-size: 0.8rem;
            }

            .cars-table thead th,
            .cars-table tbody td {
                padding: 1rem 0.5rem;
            }

            .car-image {
                width: 80px;
                height: 60px;
            }

            .action-btn {
                font-size: 0.75rem;
                padding: 0.5rem 0.8rem;
                min-width: 80px;
            }

            .create-btn {
                padding: 0.8rem 1.5rem;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 576px) {
            .page-container {
                padding: 1rem 0.5rem;
            }

            .page-header {
                padding: 2rem 1rem;
            }

            .page-title {
                font-size: 1.8rem;
            }

            .main-card {
                border-radius: 16px;
            }
        }
    </style>

    <div class="page-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">🚗 Premium Car Fleet</h1>
        </div>

        <!-- Main Card -->
        <div class="main-card">
            <!-- Card Header -->
            @if (Auth::check() && Auth::user()->role === 'admin')
                <div class="card-header-custom text-center">
                    <a href="{{ route('cars.create') }}" class="create-btn">
                        <i class="fas fa-plus"></i>
                        Add New Vehicle
                    </a>
                </div>
            @endif

            <!-- Table Container -->
            <div class="table-container">
                <div class="table-responsive">
                    <table id="carsTable" class="table cars-table">
                        <thead>
                            <tr>
                                <th>Vehicle</th>
                                <th>Daily Rate</th>
                                <th>License</th>
                                <th>Status</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>QR Code</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($cars->count() > 0)
                                @foreach ($cars as $car)
                                    @php
                                        $isRented = in_array($car->id, $rentedCarIds);
                                    @endphp
                                    <tr>
                                        <td class="car-name">{{ $car->name }}</td>
                                        <td>
                                            <span class="car-price">
                                                Rp {{ number_format($car->price, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="plate-number">{{ $car->plate_number }}</span>
                                        </td>
                                        <td>
                                            <span class="{{ $isRented ? 'status-unavailable' : 'status-available' }}">
                                                {{ $isRented ? 'Rented' : 'Available' }}
                                            </span>
                                        </td>
                                        <td class="description-cell" title="{{ $car->description }}">
                                            {{ Str::limit($car->description, 50) }}
                                        </td>
                                        <td>
                                            <img src="{{ asset('/storage/public/cars/' . $car->image) }}" class="car-image"
                                                alt="{{ $car->name }}">
                                        </td>
                                        <td>
                                            @php
                                                $qrUrl = env('APP_URL') . '/cars/' . $car->id . '/show';
                                            @endphp
                                            <div class="qr-container qr-trigger" data-qr="{{ $qrUrl }}">
                                                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(80)->generate($qrUrl) !!}
                                                <div class="qr-text">Scan for details</div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column align-items-center gap-2">
                                                <a href="{{ route('cars.show', $car->id) }}" class="action-btn btn-detail">
                                                    <i class="fas fa-eye"></i> View
                                                </a>

                                                @if (!$isRented)
                                                    @if (Auth::check() && Auth::user()->role === 'user')
                                                        <a href="{{ route('transaction.show', $car->id) }}"
                                                            class="action-btn btn-rent">
                                                            <i class="fas fa-car"></i> Rent
                                                        </a>
                                                    @endif
                                                @else
                                                    <span class="not-available-badge">
                                                        <i class="fas fa-times"></i> Unavailable
                                                    </span>
                                                @endif

                                                @if (Auth::check() && Auth::user()->role === 'admin')
                                                    <a href="{{ route('cars.edit', $car->id) }}"
                                                        class="action-btn btn-edit">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <form action="{{ route('cars.destroy', $car->id) }}" method="POST"
                                                        onsubmit="return confirm('Are you sure you want to delete this car?')"
                                                        style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="action-btn btn-delete">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8" class="empty-state">
                                        <div class="empty-state-icon">🚫</div>
                                        <div>No vehicles available at the moment</div>
                                        <small>Please check back later or contact support</small>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- QR Code Modal -->
        <div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="qrModalLabel">
                            <i class="fas fa-qrcode me-2"></i>Vehicle Details QR Code
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div id="qrModalContent"></div>
                        <p class="mt-3 text-muted">Scan this QR code to view vehicle details on your mobile device</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="//cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="//cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            if (!$.fn.DataTable.isDataTable('#carsTable')) {
                $('#carsTable').DataTable({
                    pageLength: 10,
                    order: [],
                    responsive: true,
                    language: {
                        search: "Search vehicles:",
                        lengthMenu: "Show _MENU_ vehicles per page",
                        info: "Showing _START_ to _END_ of _TOTAL_ vehicles",
                        paginate: {
                            first: "First",
                            last: "Last",
                            next: "Next",
                            previous: "Previous"
                        }
                    }
                });
            }

            // QR Code Modal
            $('.qr-trigger').on('click', function(e) {
                e.preventDefault();
                let url = $(this).data('qr');

                $('#qrModalContent').empty();

                new QRCode(document.getElementById("qrModalContent"), {
                    text: url,
                    width: 300,
                    height: 300,
                    colorDark: "#1e293b",
                    colorLight: "#ffffff",
                    correctLevel: QRCode.CorrectLevel.H
                });

                var qrModal = new bootstrap.Modal(document.getElementById('qrModal'));
                qrModal.show();
            });

            // Add loading animation for buttons
            $('.action-btn').on('click', function() {
                if (!$(this).hasClass('btn-delete')) {
                    $(this).html('<i class="fas fa-spinner fa-spin"></i> Loading...');
                }
            });
        });
    </script>
@endpush
