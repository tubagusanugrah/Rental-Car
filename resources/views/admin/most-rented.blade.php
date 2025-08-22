@extends('layouts.app')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            color: #1e293b;
        }

        .statistics-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        /* Page Header */
        .stats-header {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
            padding: 3rem 2rem;
            border-radius: 24px;
            margin-bottom: 3rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .stats-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .stats-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin: 0;
            background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }

        .stats-subtitle {
            font-size: 1.3rem;
            color: #cbd5e1;
            margin-top: 0.5rem;
            font-weight: 400;
            position: relative;
            z-index: 1;
        }

        /* Summary Cards */
        .summary-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .summary-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid #f1f5f9;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            text-align: center;
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .summary-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
        }

        .summary-card:hover::before {
            transform: scaleX(1);
        }

        .summary-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .summary-label {
            font-size: 0.9rem;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .summary-value {
            font-size: 2rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .summary-change {
            font-size: 0.85rem;
            font-weight: 600;
            color: #667eea;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
        }

        /* Main Content Cards */
        .content-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.08);
            border: 1px solid #f1f5f9;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
        }

        .content-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.12);
        }

        .card-header-custom {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 2rem;
            border-bottom: 1px solid #e2e8f0;
            position: relative;
        }

        .card-header-custom::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-body-custom {
            padding: 2rem;
        }

        /* Chart Container */
        .chart-container {
            position: relative;
            height: 400px;
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
            border-radius: 16px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        /* Top Cars List */
        .top-cars-list {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 0.5rem;
        }

        .top-cars-list::-webkit-scrollbar {
            width: 6px;
        }

        .top-cars-list::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }

        .top-cars-list::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 3px;
        }

        .car-item {
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .car-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            transition: width 0.3s ease;
        }

        .car-item:hover {
            transform: translateX(5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border-color: #667eea;
        }

        .car-item:hover::before {
            width: 4px;
        }

        .car-name {
            font-weight: 700;
            color: #1e293b;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .car-id {
            color: #6b7280;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .car-income {
            color: #059669;
            font-weight: 600;
            font-size: 0.9rem;
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            padding: 0.3rem 0.8rem;
            border-radius: 12px;
            display: inline-block;
        }

        .rental-badge {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
            position: absolute;
            top: 1rem;
            right: 1rem;
        }

        /* Action Button */
        .action-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            width: 100%;
            justify-content: center;
            margin-top: 1rem;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }

        /* Full Report Table */
        .report-table {
            margin: 0;
            border: none;
            background: white;
        }

        .report-table thead {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
        }

        .report-table thead th {
            border: none;
            padding: 1.5rem 1.2rem;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            text-align: center;
            position: relative;
        }

        .report-table thead th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 2px;
            background: #667eea;
        }

        .report-table tbody td {
            padding: 1.2rem 1.2rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            text-align: center;
            color: #374151;
            font-weight: 500;
        }

        .report-table tbody tr {
            transition: all 0.3s ease;
            position: relative;
        }

        .report-table tbody tr::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            transition: width 0.3s ease;
        }

        .report-table tbody tr:hover {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            transform: translateX(5px);
        }

        .report-table tbody tr:hover::before {
            width: 4px;
        }

        .rank-number {
            font-weight: 700;
            color: #667eea;
            background: linear-gradient(135deg, #f0f4ff, #e0e7ff);
            padding: 0.5rem 0.8rem;
            border-radius: 12px;
            display: inline-block;
            min-width: 40px;
        }

        .car-name-cell {
            font-weight: 600;
            color: #1e293b;
            text-align: left;
        }

        .car-id-small {
            color: #6b7280;
            font-size: 0.8rem;
            font-weight: 400;
        }

        .rental-count {
            font-weight: 700;
            color: #667eea;
            background: linear-gradient(135deg, #f0f4ff, #e0e7ff);
            padding: 0.5rem 1rem;
            border-radius: 12px;
            display: inline-block;
            min-width: 60px;
        }

        .income-amount {
            font-weight: 700;
            color: #059669;
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            padding: 0.5rem 1rem;
            border-radius: 12px;
            display: inline-block;
            min-width: 120px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: #6b7280;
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
            color: #9ca3af;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .stats-title {
                font-size: 2.5rem;
            }

            .chart-container {
                height: 300px;
            }

            .summary-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .report-table {
                font-size: 0.85rem;
            }

            .report-table thead th,
            .report-table tbody td {
                padding: 1rem 0.5rem;
            }

            .car-item {
                padding: 1rem;
            }

            .rental-badge {
                position: static;
                margin-top: 0.5rem;
                display: inline-block;
            }
        }

        @media (max-width: 576px) {
            .statistics-container {
                padding: 1rem 0.5rem;
            }

            .stats-header {
                padding: 2rem 1rem;
                border-radius: 16px;
            }

            .stats-title {
                font-size: 2rem;
            }

            .summary-stats {
                grid-template-columns: 1fr;
            }

            .content-card {
                border-radius: 16px;
            }
        }
    </style>

    <div class="statistics-container">
        <!-- Statistics Header -->
        <div class="stats-header">
            <h1 class="stats-title">📊 Rental Analytics Dashboard</h1>
            <p class="stats-subtitle">Comprehensive insights into vehicle performance and revenue</p>
        </div>

        <!-- Summary Statistics -->
        @php
            $totalRentals = $mostRented->sum('total_rents');
            $totalRevenue = $mostRented->sum('total_income');
            $averageRentals = $mostRented->count() > 0 ? $totalRentals / $mostRented->count() : 0;
            $topPerformer = $mostRented->first();
        @endphp

        <div class="summary-stats">
            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fas fa-car"></i>
                </div>
                <div class="summary-label">Total Rentals</div>
                <div class="summary-value">{{ number_format($totalRentals) }}</div>
                <div class="summary-change">
                    <i class="fas fa-arrow-up"></i>
                    All vehicles
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="summary-label">Total Revenue</div>
                <div class="summary-value">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="summary-change">
                    <i class="fas fa-arrow-up"></i>
                    From rentals
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div class="summary-label">Average Rentals</div>
                <div class="summary-value">{{ number_format($averageRentals, 1) }}</div>
                <div class="summary-change">
                    <i class="fas fa-arrow-up"></i>
                    Per vehicle
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="summary-label">Top Performer</div>
                <div class="summary-value">{{ $topPerformer->car_name ?? 'N/A' }}</div>
                <div class="summary-change">
                    <i class="fas fa-star"></i>
                    Most rented
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row g-4">
            <!-- Chart Section -->
            <div class="col-lg-8">
                <div class="content-card">
                    <div class="card-header-custom">
                        <h2 class="card-title">
                            <i class="fas fa-chart-column"></i>
                            Performance Analytics
                        </h2>
                    </div>
                    <div class="card-body-custom">
                        <div class="chart-container">
                            <canvas id="mostRentedChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Cars Section -->
            <div class="col-lg-4">
                <div class="content-card">
                    <div class="card-header-custom">
                        <h2 class="card-title">
                            <i class="fas fa-medal"></i>
                            Top Performers
                        </h2>
                    </div>
                    <div class="card-body-custom">
                        <div class="top-cars-list">
                            @forelse($mostRented->take(5) as $item)
                                <div class="car-item">
                                    <div class="rental-badge">{{ $item->total_rents }}</div>
                                    <div class="car-name">{{ $item->car_name }}</div>
                                    <div class="car-id">Vehicle ID: #{{ $item->car_id }}</div>
                                    <div class="car-income">
                                        <i class="fas fa-money-bill-wave me-1"></i>
                                        Rp{{ number_format($item->total_income, 0, ',', '.') }}
                                    </div>
                                </div>
                            @empty
                                <div class="empty-state">
                                    <div class="empty-state-icon">🚗</div>
                                    <div class="empty-state-text">No rental data yet</div>
                                    <div class="empty-state-subtext">Statistics will appear once vehicles are rented</div>
                                </div>
                            @endforelse
                        </div>

                        <a href="{{ route('transaction.index') }}" class="action-btn">
                            <i class="fas fa-list"></i>
                            View All Transactions
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Full Report Table -->
        <div class="content-card mt-4">
            <div class="card-header-custom">
                <h2 class="card-title">
                    <i class="fas fa-table"></i>
                    Complete Performance Report
                </h2>
            </div>
            <div class="card-body-custom">
                <div class="table-responsive">
                    <table class="table report-table">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Vehicle</th>
                                <th>Rentals</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mostRented as $index => $row)
                                <tr>
                                    <td>
                                        <span class="rank-number">{{ $index + 1 }}</span>
                                    </td>
                                    <td class="car-name-cell">
                                        <div>{{ $row->car_name }}</div>
                                        <small class="car-id-small">ID: #{{ $row->car_id }}</small>
                                    </td>
                                    <td>
                                        <span class="rental-count">{{ $row->total_rents }}</span>
                                    </td>
                                    <td>
                                        <span class="income-amount">
                                            Rp{{ number_format($row->total_income, 0, ',', '.') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-state">
                                        <div class="empty-state-icon">📊</div>
                                        <div class="empty-state-text">No rental statistics available</div>
                                        <div class="empty-state-subtext">Data will appear here once vehicles are rented
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('mostRentedChart').getContext('2d');

            const labels = {!! $labels->toJson() !!};
            const dataRents = {!! $dataRents->toJson() !!};
            const dataIncome = {!! $dataIncome->toJson() !!};

            // Create gradient backgrounds
            const gradientRents = ctx.createLinearGradient(0, 0, 0, 400);
            gradientRents.addColorStop(0, 'rgba(102, 126, 234, 0.8)');
            gradientRents.addColorStop(1, 'rgba(102, 126, 234, 0.2)');

            const gradientIncome = ctx.createLinearGradient(0, 0, 0, 400);
            gradientIncome.addColorStop(0, 'rgba(34, 197, 94, 0.8)');
            gradientIncome.addColorStop(1, 'rgba(34, 197, 94, 0.2)');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Times Rented',
                        data: dataRents,
                        backgroundColor: gradientRents,
                        borderColor: '#667eea',
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                        barPercentage: 0.7,
                        categoryPercentage: 0.8,
                    }, {
                        label: 'Income (Rp)',
                        data: dataIncome,
                        backgroundColor: gradientIncome,
                        borderColor: '#22c55e',
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                        barPercentage: 0.7,
                        categoryPercentage: 0.8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                                font: {
                                    size: 12,
                                    weight: '600'
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(30, 41, 59, 0.9)',
                            titleColor: '#f8fafc',
                            bodyColor: '#f8fafc',
                            borderColor: '#667eea',
                            borderWidth: 1,
                            cornerRadius: 12,
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    if (context.dataset.label === 'Income (Rp)') {
                                        return 'Revenue: Rp' + context.parsed.y.toLocaleString();
                                    }
                                    return 'Rentals: ' + context.parsed.y + ' times';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                maxRotation: 45,
                                minRotation: 0,
                                font: {
                                    size: 11,
                                    weight: '600'
                                },
                                color: '#64748b'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(148, 163, 184, 0.1)',
                                drawBorder: false
                            },
                            ticks: {
                                font: {
                                    size: 11,
                                    weight: '500'
                                },
                                color: '#64748b',
                                callback: function(value) {
                                    if (value >= 1000000) {
                                        return (value / 1000000).toFixed(1) + 'M';
                                    } else if (value >= 1000) {
                                        return (value / 1000).toFixed(1) + 'K';
                                    }
                                    return value;
                                }
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        });
    </script>
@endpush
