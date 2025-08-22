@extends('layouts.app')

@section('content')
    <style>
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .invoice-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .invoice-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .invoice-number {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 300;
        }

        .invoice-body {
            padding: 40px 30px;
        }

        .info-section {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 0 8px 8px 0;
        }

        .info-title {
            color: #495057;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-item {
            margin-bottom: 8px;
            color: #6c757d;
        }

        .info-label {
            font-weight: 600;
            color: #495057;
            display: inline-block;
            width: 80px;
        }

        .invoice-table {
            border: none;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .invoice-table thead {
            background: #495057;
            color: white;
        }

        .invoice-table thead th {
            border: none;
            padding: 15px 12px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .invoice-table tbody td {
            padding: 15px 12px;
            border-bottom: 1px solid #e9ecef;
            vertical-align: middle;
        }

        .invoice-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .invoice-table tfoot {
            background: #f8f9fa;
        }

        .invoice-table tfoot td {
            border: none;
            padding: 20px 12px;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .total-amount {
            color: #28a745;
            font-size: 1.3rem;
        }

        .payment-section {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px dashed #dee2e6;
        }

        .btn-pay {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
            transition: all 0.3s ease;
        }

        .btn-pay:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }

        .btn-detail {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(23, 162, 184, 0.3);
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .status-paid {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        @media print {
            .payment-section {
                display: none;
            }

            .invoice-container {
                box-shadow: none;
            }
        }

        @media (max-width: 768px) {
            .invoice-container {
                margin: 10px;
            }

            .invoice-header {
                padding: 30px 20px;
            }

            .invoice-body {
                padding: 30px 20px;
            }

            .invoice-title {
                font-size: 2rem;
            }

            .invoice-table {
                font-size: 0.9rem;
            }

            .invoice-table thead th,
            .invoice-table tbody td,
            .invoice-table tfoot td {
                padding: 10px 8px;
            }
        }
    </style>

    <div class="container py-4">
        <div class="invoice-container">
            <!-- Invoice Header -->
            <div class="invoice-header">
                <h1 class="invoice-title">INVOICE</h1>
                <p class="invoice-number">Invoice No: {{ $transaction->invoice_number }}</p>
                <div class="mt-3">
                    <span
                        class="status-badge 
                        @if ($transaction->status == 'pending') status-pending 
                        @elseif($transaction->status == 'paid') status-paid 
                        @else bg-secondary text-white @endif">
                        {{ ucfirst($transaction->status) }}
                    </span>
                </div>
            </div>

            <!-- Invoice Body -->
            <div class="invoice-body">
                <!-- Customer Information -->
                <div class="info-section">
                    <h5 class="info-title">Informasi Pelanggan</h5>
                    <div class="info-item">
                        <span class="info-label">Nama:</span>
                        <span>{{ $transaction->user->name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span>{{ $transaction->user->email }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Tanggal:</span>
                        <span>{{ $transaction->created_at->format('d M Y') }}</span>
                    </div>
                </div>

                <!-- Order Details -->
                <div class="mb-4">
                    <h5 class="info-title mb-3">Detail Pemesanan</h5>

                    @php
                        $grandTotal = 0;
                        foreach ($transaction->items as $item) {
                            if ($item->rental_date && $item->return_date && $item->car) {
                                $start = \Carbon\Carbon::parse($item->rental_date);
                                $end = \Carbon\Carbon::parse($item->return_date);
                                $totalDays = $start->diffInDays($end) + 1;
                                $item->total_price = $totalDays * $item->car->price;
                            } else {
                                $item->total_price = 0;
                            }
                            $grandTotal += $item->total_price;
                        }

                        // cek expired (24 jam setelah dibuat)
                        $expiredAt = $transaction->created_at->addHours(24);
                        $isExpired = now()->greaterThan($expiredAt) && $transaction->status == 'pending';
                    @endphp

                    <table class="table invoice-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Kendaraan</th>
                                <th>Mulai</th>
                                <th>Selesai</th>
                                <th>Hari</th>
                                <th>Harga/Hari</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaction->items as $index => $item)
                                @php
                                    $start = \Carbon\Carbon::parse($item->rental_date);
                                    $end = \Carbon\Carbon::parse($item->return_date);
                                    $totalDays = $start->diffInDays($end) + 1;
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $item->car->name ?? '-' }}</strong>
                                        @if ($item->car->brand ?? false)
                                            <br><small class="text-muted">{{ $item->car->brand }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $start->format('d M Y') }}</td>
                                    <td>{{ $end->format('d M Y') }}</td>
                                    <td class="text-center">{{ $totalDays }} hari</td>
                                    <td>Rp{{ number_format($item->car->price, 0, ',', '.') }}</td>
                                    <td><strong>Rp{{ number_format($item->total_price, 0, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="6" class="text-end">
                                    <strong>TOTAL PEMBAYARAN</strong>
                                </td>
                                <td class="total-amount">
                                    <strong>Rp{{ number_format($grandTotal, 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Payment Section -->
                <div class="payment-section">
                    @if ($isExpired)
                        <div class="alert alert-danger mb-3">
                            <strong>Transaksi Expired!</strong> Invoice sudah kadaluarsa.
                        </div>
                        <a href="{{ route('transactions.create') }}" class="btn btn-primary">
                            Buat Pesanan Baru
                        </a>
                    @elseif ($transaction->status == 'pending')
                        <h5 class="mb-3 text-muted">Selesaikan Pembayaran Anda</h5>
                        <button id="pay-button" class="btn btn-success btn-pay">
                            <i class="fas fa-credit-card me-2"></i> Bayar Sekarang
                        </button>
                    @elseif ($transaction->status == 'paid')
                        <h5 class="mb-3 text-success">Pembayaran Berhasil!</h5>
                        <a href="/transaction/{{ $transaction->id }}/detail" class="btn btn-info btn-detail">
                            <i class="fas fa-eye me-2"></i> Lihat Detail Transaksi
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}">
    </script>
    <script>
        @if ($transaction->status == 'pending' && !$isExpired)
            document.getElementById('pay-button').addEventListener('click', function() {
                window.snap.pay('{{ $transaction->snap_token }}', {
                    onSuccess: function(result) {
                        window.location.href =
                            "{{ route('payment.status', $transaction->invoice_number) }}";
                    },
                    onPending: function(result) {
                        window.location.href =
                            "{{ route('payment.status', $transaction->invoice_number) }}";
                    },
                    onError: function(result) {
                        window.location.href =
                            "{{ route('payment.status', $transaction->invoice_number) }}";
                    },
                    onClose: function() {
                        window.location.href =
                            "{{ route('payment.status', $transaction->invoice_number) }}";
                    }
                });
            });
        @endif
    </script>
@endsection
