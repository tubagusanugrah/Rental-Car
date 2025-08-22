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

        .report-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        /* Page Header */
        .report-header {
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

        .report-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(34, 197, 94, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: pulse 4s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1) rotate(0deg);
                opacity: 0.5;
            }

            50% {
                transform: scale(1.1) rotate(180deg);
                opacity: 0.8;
            }
        }

        .report-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin: 0;
            background: linear-gradient(135deg, #22c55e, #16a34a, #15803d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }

        .report-subtitle {
            font-size: 1.3rem;
            color: #cbd5e1;
            margin-top: 0.5rem;
            font-weight: 400;
            position: relative;
            z-index: 1;
        }

        .report-period {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            border-radius: 50px;
            margin-top: 1.5rem;
            display: inline-block;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Summary Cards */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #22c55e, #16a34a);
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
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 1rem;
            box-shadow: 0 8px 25px rgba(34, 197, 94, 0.3);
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
            color: #16a34a;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        /* Monthly Cards */
        .monthly-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.08);
            margin-bottom: 2.5rem;
            overflow: hidden;
            border: 1px solid #f1f5f9;
            transition: all 0.3s ease;
        }

        .monthly-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.12);
        }

        .monthly-header {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
            padding: 2.5rem 2rem;
            position: relative;
            overflow: hidden;
        }

        .monthly-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(34, 197, 94, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(50px, -50px);
        }

        .month-title {
            font-size: 2.2rem;
            font-weight: 800;
            margin: 0;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            z-index: 1;
        }

        .month-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
            position: relative;
            z-index: 1;
        }

        .month-stat {
            text-align: center;
        }

        .month-stat-label {
            font-size: 0.85rem;
            color: #cbd5e1;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .month-stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
        }

        /* Table Styling */
        .table-container {
            padding: 0;
            background: white;
        }

        .income-table {
            margin: 0;
            border: none;
            background: white;
        }

        .income-table thead {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 2px solid #e2e8f0;
        }

        .income-table thead th {
            border: none;
            padding: 1.5rem 1.2rem;
            font-weight: 700;
            color: #374151;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            position: relative;
        }

        .income-table thead th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 2px;
            background: #22c55e;
        }

        .income-table tbody td {
            padding: 1.2rem 1.2rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            color: #374151;
            font-weight: 500;
        }

        .income-table tbody tr {
            transition: all 0.3s ease;
            position: relative;
        }

        .income-table tbody tr::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 0;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            transition: width 0.3s ease;
        }

        .income-table tbody tr:hover {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            transform: translateX(5px);
        }

        .income-table tbody tr:hover::before {
            width: 4px;
        }

        .date-cell {
            font-weight: 600;
            color: #1e293b;
        }

        .day-cell {
            color: #6b7280;
            font-weight: 500;
            text-transform: capitalize;
        }

        .amount-cell {
            font-weight: 700;
            color: #16a34a;
            font-size: 1.1rem;
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            padding: 0.5rem 1rem;
            border-radius: 12px;
            display: inline-block;
            min-width: 120px;
            text-align: center;
        }

        .total-row {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
            font-weight: 700;
        }

        .total-row td {
            border: none;
            padding: 1.5rem 1.2rem;
            font-size: 1.1rem;
        }

        .total-amount {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 800;
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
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
            .report-title {
                font-size: 2.5rem;
            }

            .month-title {
                font-size: 1.8rem;
            }

            .monthly-header {
                padding: 2rem 1rem;
            }

            .month-stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .income-table {
                font-size: 0.9rem;
            }

            .income-table thead th,
            .income-table tbody td {
                padding: 1rem 0.8rem;
            }

            .amount-cell {
                font-size: 1rem;
                min-width: 100px;
            }
        }

        @media (max-width: 576px) {
            .report-container {
                padding: 1rem 0.5rem;
            }

            .report-header {
                padding: 2rem 1rem;
                border-radius: 16px;
            }

            .report-title {
                font-size: 2rem;
            }

            .monthly-card {
                border-radius: 16px;
            }

            .summary-cards {
                grid-template-columns: 1fr;
            }

            .month-stats {
                grid-template-columns: 1fr;
            }
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
            }

            .report-header::before,
            .monthly-header::before {
                display: none;
            }

            .monthly-card {
                box-shadow: none;
                border: 1px solid #e2e8f0;
                break-inside: avoid;
            }
        }
    </style>

    <div class="report-container">
        <!-- Report Header -->
        <div class="report-header">
            <h1 class="report-title">💰 Monthly Income Report</h1>
            <p class="report-subtitle">Comprehensive financial overview and performance analytics</p>
            <div class="report-period">
                <i class="fas fa-calendar-alt me-2"></i>
                Financial Year {{ date('Y') }}
            </div>
        </div>

        <!-- Summary Cards -->
        @php
            $totalIncome = 0;
            $totalTransactions = 0;
            $monthCount = count($monthlyIncomeCollection);

            foreach ($monthlyIncomeCollection as $monthData) {
                foreach ($monthData->transactions as $trx) {
                    $totalIncome += $trx->amount;
                    $totalTransactions++;
                }
            }

            $averageMonthly = $monthCount > 0 ? $totalIncome / $monthCount : 0;
        @endphp

        <div class="summary-cards">
            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="summary-label">Total Revenue</div>
                <div class="summary-value">Rp{{ number_format($totalIncome, 0, ',', '.') }}</div>
                <div class="summary-change">
                    <i class="fas fa-arrow-up"></i>
                    Year to date
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="summary-label">Total Transactions</div>
                <div class="summary-value">{{ number_format($totalTransactions) }}</div>
                <div class="summary-change">
                    <i class="fas fa-arrow-up"></i>
                    All periods
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div class="summary-label">Monthly Average</div>
                <div class="summary-value">Rp{{ number_format($averageMonthly, 0, ',', '.') }}</div>
                <div class="summary-change">
                    <i class="fas fa-arrow-up"></i>
                    Per month
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="summary-label">Active Months</div>
                <div class="summary-value">{{ $monthCount }}</div>
                <div class="summary-change">
                    <i class="fas fa-arrow-up"></i>
                    With revenue
                </div>
            </div>
        </div>

        <!-- Monthly Reports -->
        @forelse ($monthlyIncomeCollection as $monthData)
            @php
                $monthlyTotal = 0;
                $transactionCount = count($monthData->transactions);
                foreach ($monthData->transactions as $trx) {
                    $monthlyTotal += $trx->amount;
                }
                $dailyAverage = $transactionCount > 0 ? $monthlyTotal / $transactionCount : 0;
            @endphp

            <div class="monthly-card">
                <div class="monthly-header">
                    <h3 class="month-title">
                        {{ \Carbon\Carbon::create()->month($monthData->month)->format('F') }} {{ $monthData->year }}
                    </h3>

                    <div class="month-stats">
                        <div class="month-stat">
                            <div class="month-stat-label">Monthly Total</div>
                            <div class="month-stat-value">Rp{{ number_format($monthlyTotal, 0, ',', '.') }}</div>
                        </div>
                        <div class="month-stat">
                            <div class="month-stat-label">Transactions</div>
                            <div class="month-stat-value">{{ $transactionCount }}</div>
                        </div>
                        <div class="month-stat">
                            <div class="month-stat-label">Daily Average</div>
                            <div class="month-stat-value">Rp{{ number_format($dailyAverage, 0, ',', '.') }}</div>
                        </div>
                        <div class="month-stat">
                            <div class="month-stat-label">Active Days</div>
                            <div class="month-stat-value">{{ $transactionCount }}</div>
                        </div>
                    </div>
                </div>

                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table income-table">
                            <thead>
                                <tr>
                                    <th>
                                        <i class="fas fa-calendar-day me-2"></i>Date
                                    </th>
                                    <th>
                                        <i class="fas fa-clock me-2"></i>Day
                                    </th>
                                    <th>
                                        <i class="fas fa-money-bill-wave me-2"></i>Revenue
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($monthData->transactions as $trx)
                                    <tr>
                                        <td class="date-cell">
                                            {{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }}
                                        </td>
                                        <td class="day-cell">
                                            {{ \Carbon\Carbon::parse($trx->date)->isoFormat('dddd') }}
                                        </td>
                                        <td>
                                            <span class="amount-cell">
                                                Rp{{ number_format($trx->amount, 0, ',', '.') }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="empty-state">
                                            <div class="empty-state-icon">📊</div>
                                            <div class="empty-state-text">No transactions this month</div>
                                            <div class="empty-state-subtext">Revenue data will appear here when transactions
                                                are made</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if ($transactionCount > 0)
                                <tfoot>
                                    <tr class="total-row">
                                        <td colspan="2">
                                            <i class="fas fa-calculator me-2"></i>
                                            <strong>{{ \Carbon\Carbon::create()->month($monthData->month)->format('F') }}
                                                Total</strong>
                                        </td>
                                        <td>
                                            <span class="total-amount">
                                                Rp{{ number_format($monthlyTotal, 0, ',', '.') }}
                                            </span>
                                        </td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="monthly-card">
                <div class="table-container">
                    <div class="empty-state">
                        <div class="empty-state-icon">📈</div>
                        <div class="empty-state-text">No income data available</div>
                        <div class="empty-state-subtext">Monthly income reports will appear here once transactions are
                            processed</div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection
