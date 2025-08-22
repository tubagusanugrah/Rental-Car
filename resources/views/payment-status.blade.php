@extends('layouts.app')

@section('content')
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .status-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1rem;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .status-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 100%;
        }

        .status-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .status-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
        }

        .status-icon.paid {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .status-icon.pending {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .status-icon.failed,
        .status-icon.expired {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .status-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #1f2937;
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }

        .status-badge {
            display: inline-block;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-paid {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .status-pending {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }

        .status-failed,
        .status-expired {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }

        .invoice-info {
            text-align: center;
            margin: 2rem 0;
            padding: 1.5rem;
            background: rgba(99, 102, 241, 0.1);
            border-radius: 16px;
            border-left: 4px solid #6366f1;
        }

        .invoice-number {
            font-size: 1.2rem;
            font-weight: 600;
            color: #4338ca;
        }

        .details-table {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin: 2rem 0;
        }

        .details-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .details-table th {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white;
            padding: 1.25rem;
            font-weight: 600;
            text-align: left;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .details-table td {
            padding: 1.25rem;
            border-bottom: 1px solid #f1f5f9;
            color: #475569;
            font-weight: 500;
        }

        .details-table tr:hover {
            background: rgba(99, 102, 241, 0.02);
        }

        .details-table tr:last-child td {
            border-bottom: none;
        }

        .grand-total {
            text-align: center;
            margin: 2.5rem 0;
            padding: 2rem;
            background: linear-gradient(135deg, #1e293b, #334155);
            border-radius: 16px;
            color: white;
        }

        .grand-total-label {
            font-size: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }

        .grand-total-amount {
            font-size: 2.5rem;
            font-weight: 900;
            color: #fbbf24;
        }

        .status-message {
            text-align: center;
            margin: 2rem 0;
            padding: 1.5rem;
            border-radius: 16px;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .status-message.success {
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            color: #166534;
            border: 1px solid #86efac;
        }

        .status-message.warning {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #92400e;
            border: 1px solid #facc15;
        }

        .status-message.error {
            background: linear-gradient(135deg, #fecaca, #fca5a5);
            color: #991b1b;
            border: 1px solid #f87171;
        }

        .action-buttons {
            text-align: center;
            margin-top: 2.5rem;
        }

        .btn {
            display: inline-block;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
        }

        .price-cell {
            font-weight: 700;
            color: #1f2937;
            font-size: 1.1rem;
        }

        @media (max-width: 768px) {
            .status-container {
                padding: 1rem;
            }

            .status-card {
                padding: 2rem 1.5rem;
            }

            .status-title {
                font-size: 2rem;
            }

            .grand-total-amount {
                font-size: 2rem;
            }

            .details-table th,
            .details-table td {
                padding: 1rem 0.75rem;
                font-size: 0.9rem;
            }
        }
    </style>

    <div class="status-container">
        <div class="status-card">
            <div class="status-header">
                @php
                    $status = strtolower($transaction->status);
                    $statusClass = $status;

                    $statusIcons = [
                        'paid' => '✅',
                        'pending' => '⏳',
                        'failed' => '❌',
                        'expired' => '⏰',
                    ];

                    $icon = $statusIcons[$status] ?? '📄';
                @endphp

                <div class="status-icon {{ $statusClass }}">
                    {{ $icon }}
                </div>

                <h1 class="status-title">Payment Status</h1>

                <span class="status-badge status-{{ $status }}">
                    {{ ucfirst($transaction->status) }}
                </span>
            </div>

            <div class="invoice-info">
                <div class="invoice-number">Invoice: {{ $transaction->invoice_number }}</div>
            </div>

            <div class="details-table">
                <table>
                    <thead>
                        <tr>
                            <th>Mobil</th>
                            <th>Tanggal Rental</th>
                            <th>Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaction->items as $item)
                            <tr>
                                <td>{{ $item->car->name ?? '-' }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->rental_date)->format('d M Y') }} -
                                    {{ \Carbon\Carbon::parse($item->return_date)->format('d M Y') }}
                                </td>
                                <td class="price-cell">Rp{{ number_format($item->total_price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="grand-total">
                <div class="grand-total-label">Grand Total</div>
                <div class="grand-total-amount">Rp{{ number_format($grandTotal, 0, ',', '.') }}</div>
            </div>

            @if ($status === 'paid')
                <div class="status-message success">
                    🎉 Pembayaran berhasil! Terima kasih atas kepercayaan Anda.
                </div>
                <div class="action-buttons">
                    <a href="{{ route('transaction.detail', $transaction->id) }}" class="btn btn-primary">
                        Lihat Detail Transaksi
                    </a>
                </div>
            @elseif ($status === 'pending')
                <div class="status-message warning">
                    ⏱️ Mohon segera transaksi!
                </div>
                <div class="action-buttons">
                    <a href="{{ route('invoice', $transaction->id) }}" class="btn btn-primary">
                        Pesan
                    </a>
                </div>
            @elseif ($status === 'expired' || $status === 'failed')
                <div class="status-message error">
                    ⚠️ Transaksi gagal atau telah kadaluarsa. Silakan coba lagi.
                </div>
                <div class="action-buttons">
                    <a href="{{ route('cars.index') }}" class="btn btn-danger">
                        Pesan Ulang
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
