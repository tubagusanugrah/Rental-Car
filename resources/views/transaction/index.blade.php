@extends('layouts.app')

@section('title', 'Transactions List')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            color: #f8fafc;
        }

        .transactions-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
            padding: 3rem 2rem;
            border-radius: 24px;
            margin-bottom: 2rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        .page-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin: 0;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }

        .page-subtitle {
            font-size: 1.2rem;
            color: #cbd5e1;
            margin-top: 0.5rem;
            font-weight: 400;
            position: relative;
            z-index: 1;
        }

        /* Success Alert */
        .alert-custom {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
            border: none;
            border-radius: 16px;
            padding: 1.2rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 25px rgba(34, 197, 94, 0.2);
            border-left: 4px solid #16a34a;
            backdrop-filter: blur(10px);
        }

        /* Main Table Container */
        .table-container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            border: 1px solid #e2e8f0;
            backdrop-filter: blur(20px);
        }

        /* Table Styling */
        .transactions-table {
            margin: 0;
            border: none;
            background: white;
            color: #1e293b;
        }

        .transactions-table thead {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            position: relative;
        }

        .transactions-table thead::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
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

        .transactions-table thead th {
            border: none;
            padding: 1.8rem 1.2rem;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-align: center;
            white-space: nowrap;
            position: relative;
        }

        .transactions-table thead th::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            width: 1px;
            height: 20px;
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-50%);
        }

        .transactions-table thead th:first-child::before {
            display: none;
        }

        .transactions-table tbody td {
            padding: 1.5rem 1.2rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            text-align: center;
            color: #374151;
            font-weight: 500;
        }

        .transactions-table tbody tr {
            transition: all 0.3s ease;
            background: white;
            position: relative;
        }

        .transactions-table tbody tr::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 0;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            transition: width 0.3s ease;
        }

        .transactions-table tbody tr:hover {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .transactions-table tbody tr:hover::before {
            width: 4px;
        }

        .transactions-table tbody tr:nth-child(even) {
            background: #fafbfc;
        }

        .transactions-table tbody tr:nth-child(even):hover {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        }

        /* Table Cell Styling */
        .row-number {
            font-weight: 700;
            color: #6b7280;
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
            padding: 0.5rem 0.8rem;
            border-radius: 12px;
            display: inline-block;
            min-width: 40px;
        }

        .user-name {
            font-weight: 600;
            color: #1e293b;
            font-size: 1rem;
        }

        .car-name {
            font-weight: 600;
            color: #059669;
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            padding: 0.5rem 1rem;
            border-radius: 12px;
            display: inline-block;
            min-width: 120px;
        }

        .invoice-number {
            font-family: 'Courier New', monospace;
            font-weight: 700;
            color: #7c3aed;
            background: linear-gradient(135deg, #faf5ff, #f3e8ff);
            padding: 0.5rem 1rem;
            border-radius: 12px;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
        }

        .status-badge {
            padding: 0.6rem 1.2rem;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: none;
            min-width: 100px;
            display: inline-block;
        }

        .status-available {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
        }

        .status-not-available {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        .date-cell {
            color: #6b7280;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .price-cell {
            font-weight: 700;
            color: #059669;
            font-size: 1.1rem;
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            padding: 0.6rem 1rem;
            border-radius: 12px;
            display: inline-block;
            min-width: 120px;
        }

        /* Empty State */
        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
            color: #6b7280;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state-text {
            font-size: 1.2rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .empty-state-subtext {
            font-size: 1rem;
            color: #9ca3af;
        }

        /* DataTables Styling */
        .dataTables_wrapper {
            padding: 2rem;
            background: white;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            color: #374151;
            margin: 1rem 0;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 0.5rem 1rem;
            background: white;
            color: #374151;
            transition: all 0.3s ease;
        }

        .dataTables_wrapper .dataTables_length select:focus,
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
        }

        .dataTables_wrapper .dataTables_paginate {
            text-align: center;
            margin-top: 2rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 2px solid #e2e8f0;
            color: #374151 !important;
            border-radius: 12px;
            margin: 0 4px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white !important;
            border-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white !important;
            border-color: #3b82f6;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            background: #f3f4f6;
            color: #9ca3af !important;
            border-color: #e5e7eb;
            cursor: not-allowed;
        }

        .dataTables_wrapper .dataTables_info {
            font-weight: 500;
            color: #6b7280;
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            font-weight: 600;
            color: #374151;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Search Box Enhancement */
        .dataTables_filter {
            position: relative;
        }

        .dataTables_filter input {
            padding-left: 2.5rem;
        }

        .dataTables_filter::before {
            content: '🔍';
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1rem;
            z-index: 1;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2.5rem;
            }

            .transactions-table {
                font-size: 0.85rem;
            }

            .transactions-table thead th,
            .transactions-table tbody td {
                padding: 1rem 0.5rem;
            }

            .status-badge,
            .car-name,
            .invoice-number,
            .price-cell {
                font-size: 0.75rem;
                padding: 0.4rem 0.8rem;
                min-width: 80px;
            }

            .dataTables_wrapper {
                padding: 1rem;
            }

            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                text-align: center;
                margin-bottom: 1rem;
            }
        }

        @media (max-width: 576px) {
            .transactions-container {
                padding: 1rem 0.5rem;
            }

            .page-header {
                padding: 2rem 1rem;
                border-radius: 16px;
            }

            .page-title {
                font-size: 2rem;
            }

            .table-container {
                border-radius: 16px;
            }

            .transactions-table thead th {
                font-size: 0.7rem;
                padding: 1rem 0.3rem;
            }

            .transactions-table tbody td {
                padding: 0.8rem 0.3rem;
            }
        }

        /* Loading Animation */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            backdrop-filter: blur(5px);
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(59, 130, 246, 0.3);
            border-top: 3px solid #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>

    <div class="transactions-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">📊 Transaction Analytics</h1>
            <p class="page-subtitle">Complete overview of all rental transactions</p>
        </div>

        <!-- Success Alert -->
        @if (session('success'))
            <div class="alert alert-custom">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Main Table Container -->
        <div class="table-container">
            <div class="table-responsive">
                <table id="transactionsTable" class="table transactions-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Vehicle</th>
                            <th>Cars</th>
                            <th>Invoice Number</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $index => $transaction)
                            @foreach ($transaction->items as $item)
                                @php
                                    $today = \Carbon\Carbon::today();
                                    $rentalDate = $item->rental_date;
                                    $returnDate = $item->return_date;

                                    if ($rentalDate && $returnDate) {
                                        $status = $today->between($rentalDate, $returnDate)
                                            ? 'Not Available'
                                            : 'Available';
                                    } else {
                                        $status = 'Unknown';
                                    }
                                @endphp

                                <tr>
                                    <td>
                                        <span class="row-number">{{ $loop->parent->index + 1 }}</span>
                                    </td>
                                    <td class="user-name">{{ $transaction->user->name ?? 'Unknown User' }}</td>
                                    <td>
                                        <span class="car-name">{{ $item->car->name ?? 'Unknown Car' }}</span>
                                    </td>
                                    <td>
                                        <span class="invoice-number">{{ $transaction->invoice_number }}</span>
                                    </td>
                                    <td>
                                        <span
                                            class="status-badge {{ $status === 'Not Available' ? 'status-not-available' : 'status-available' }}">
                                            {{ $status === 'Not Available' ? 'Active' : 'Completed' }}
                                        </span>
                                    </td>
                                    <td class="date-cell">
                                        {{ $rentalDate ? \Carbon\Carbon::parse($rentalDate)->format('d M Y') : '-' }}
                                    </td>
                                    <td class="date-cell">
                                        {{ $returnDate ? \Carbon\Carbon::parse($returnDate)->format('d M Y') : '-' }}
                                    </td>
                                    <td>
                                        <span class="price-cell">
                                            Rp{{ number_format($item->total_price, 0, ',', '.') }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="8" class="empty-state">
                                    <div class="empty-state-icon">📋</div>
                                    <div class="empty-state-text">No transactions found</div>
                                    <div class="empty-state-subtext">Transactions will appear here once customers start
                                        renting vehicles</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay" style="display: none;">
        <div class="loading-spinner"></div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="//cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="//cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            // Show loading overlay
            $('#loadingOverlay').show();

            // Initialize DataTable
            $('#transactionsTable').DataTable({
                pageLength: 10,
                order: [],
                responsive: true,
                language: {
                    search: "Search transactions:",
                    lengthMenu: "Show _MENU_ transactions per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ transactions",
                    infoEmpty: "No transactions available",
                    infoFiltered: "(filtered from _MAX_ total transactions)",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    },
                    emptyTable: "No transaction data available"
                },
                drawCallback: function() {
                    // Add icons to pagination buttons
                    $('.paginate_button.previous').html(
                        '<i class="fas fa-chevron-left me-1"></i>Previous');
                    $('.paginate_button.next').html('Next<i class="fas fa-chevron-right ms-1"></i>');
                },
                initComplete: function() {
                    // Hide loading overlay when table is ready
                    $('#loadingOverlay').hide();

                    // Add search icon functionality
                    $('.dataTables_filter input').attr('placeholder', 'Search transactions...');
                }
            });

            // Add smooth scrolling to table when filtering
            $('#transactionsTable_filter input').on('keyup', function() {
                setTimeout(function() {
                    $('html, body').animate({
                        scrollTop: $('#transactionsTable').offset().top - 100
                    }, 300);
                }, 100);
            });

            // Add loading state to pagination buttons
            $(document).on('click', '.paginate_button', function() {
                if (!$(this).hasClass('disabled') && !$(this).hasClass('current')) {
                    $('#loadingOverlay').show();
                    setTimeout(function() {
                        $('#loadingOverlay').hide();
                    }, 500);
                }
            });
        });
    </script>
@endpush
