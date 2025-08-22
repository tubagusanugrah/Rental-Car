@extends('layouts.app')

@section('content')
    <style>
        .transaction-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .page-header {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(30, 41, 59, 0.3);
            text-align: center;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
        }

        .transaction-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .transaction-table {
            width: 100%;
        }

        .transaction-table thead {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }

        .transaction-table th,
        .transaction-table td {
            text-align: center;
            padding: 1rem;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-rented {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: white;
        }

        .status-returned {
            background: linear-gradient(135deg, #16a34a, #15803d);
            color: white;
        }

        .status-na {
            background: #6b7280;
            color: white;
        }

        .payment-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .payment-paid {
            background: linear-gradient(135deg, #16a34a, #15803d);
            color: white;
        }

        .payment-pending {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .payment-failed,
        .payment-expired {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: white;
        }

        .price-cell {
            font-weight: 700;
            color: #059669;
        }

        .btn-return {
            background: linear-gradient(135deg, #16a34a, #15803d);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
        }

        .alert-expired {
            margin-top: 1.5rem;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            font-weight: 600;
            border-left: 4px solid #dc2626;
        }
    </style>

    <div class="container py-4 transaction-container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Transaction Detail</h1>
        </div>

        <!-- Success -->
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Table -->
        <div class="transaction-card">
            <div class="table-container">
                <table class="table transaction-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Vehicle</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $grandTotal = 0; @endphp
                        @foreach ($transaction->items as $index => $item)
                            @php $grandTotal += $item->total_price; @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $transaction->user->name ?? 'Unknown User' }}</td>
                                <td>{{ $item->car->name ?? 'Unknown Car' }}</td>

                                {{-- Car Status --}}
                                <td>
                                    @php
                                        $statusLabel = 'N/A';
                                        $statusClass = 'status-na';

                                        if ($transaction->status === 'paid' && $item->status === 'rented') {
                                            $statusLabel = 'Active';
                                            $statusClass = 'status-rented';
                                        } elseif ($transaction->status === 'paid' && $item->status === 'returned') {
                                            $statusLabel = 'Returned';
                                            $statusClass = 'status-returned';
                                        } elseif (in_array($transaction->status, ['expired', 'failed'])) {
                                            $statusLabel = 'N/A';
                                            $statusClass = 'status-na';
                                        }
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                                </td>

                                {{-- Payment Status --}}
                                <td>
                                    @php
                                        $payLabel = ucfirst($transaction->status);
                                        $payClass = 'payment-' . $transaction->status;
                                    @endphp
                                    <span class="payment-badge {{ $payClass }}">{{ $payLabel }}</span>
                                </td>

                                <td>{{ \Carbon\Carbon::parse($item->rental_date)->format('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->return_date)->format('d M Y') }}</td>
                                <td class="price-cell">Rp{{ number_format($item->total_price, 0, ',', '.') }}</td>

                                <td>
                                    @if ($transaction->status === 'paid' && $item->status === 'rented')
                                        <form action="{{ route('transaction.returnItem', $item->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn-return">Return</button>
                                        </form>
                                    @else
                                        <span class="status-badge status-na">N/A</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <td colspan="7"><strong>GRAND TOTAL</strong></td>
                            <td><strong>Rp{{ number_format($grandTotal, 0, ',', '.') }}</strong></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Expired Alert --}}
        @if ($transaction->status === 'expired')
            <div class="alert-expired">
                <i class="fas fa-exclamation-triangle"></i>
                Transaksi ini sudah <strong>kadaluarsa</strong>. Silakan lakukan order ulang untuk mendapatkan invoice baru.
            </div>
        @endif
    </div>
@endsection
