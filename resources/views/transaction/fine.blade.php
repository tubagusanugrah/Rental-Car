@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-body">
                <h3 class="text-danger fw-bold mb-4 text-center">Late Return Fine</h3>

                @if ($lateItems->isEmpty())
                    <div class="alert alert-success text-center">
                        All cars have been returned on time. No fines!
                    </div>
                @else
                    @foreach ($lateItems as $item)
                        <div class="border rounded-3 p-3 mb-3" style="background-color: #f8f9fa;">
                            <p class="mb-1"><strong>Car:</strong> {{ $item->car->name ?? 'Unknown Car' }}</p>
                            <p class="mb-1"><strong>Return Deadline:</strong>
                                {{ \Carbon\Carbon::parse($item->return_date)->format('d-m-Y H:i') }}</p>
                            <p class="mb-1"><strong>Actual Return:</strong>
                                {{ \Carbon\Carbon::parse($item->updated_at)->format('d-m-Y H:i') }}</p>

                            @php
                                $deadline = \Carbon\Carbon::parse($item->return_date);
                                $actual = \Carbon\Carbon::parse($item->updated_at);
                                $diffInMinutes = $deadline->diffInMinutes($actual);
                                $hours = floor($diffInMinutes / 60);
                                $minutes = $diffInMinutes % 60;
                                $fine = $item->fine_amount;

                                // Generate Snap Token
                                $orderId = 'FINE-' . $item->id . '-' . time();
                                $params = [
                                    'transaction_details' => [
                                        'order_id' => $orderId,
                                        'gross_amount' => $fine,
                                    ],
                                    'customer_details' => [
                                        'first_name' => $item->transaction->user->name,
                                        'email' => $item->transaction->user->email,
                                    ],
                                ];
                                $snapToken = \Midtrans\Snap::getSnapToken($params);
                            @endphp

                            <p class="mb-1"><strong>Late:</strong> {{ $hours }} hour(s) {{ $minutes }}
                                minute(s)</p>
                            <p class="mb-1"><strong>Fine Amount:</strong> <span
                                    class="text-danger fw-bold">Rp{{ number_format($fine, 0, ',', '.') }}</span></p>

                            <div class="text-center mt-3">
                                <button class="btn btn-success fw-bold"
                                    onclick="payFine('{{ $snapToken }}', {{ $item->id }})">
                                    Pay Fine & Return Car
                                </button>
                            </div>
                        </div>
                    @endforeach
                @endif

                <div class="text-center mt-4">
                    <a href="{{ route('transaction.detail', $transaction->id) }}"
                        class="btn btn-secondary btn-lg fw-bold">Back to Transaction</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}">
    </script>
    <script>
        function payFine(snapToken, itemId) {
            window.snap.pay(snapToken, {
                onSuccess: function(result) {
                    window.location.href = '/transaction/fine/complete/' + itemId;
                },
                onPending: function(result) {
                    alert('Menunggu pembayaran...');
                },
                onError: function(result) {
                    alert('Pembayaran gagal!');
                },
                onClose: function() {
                    alert('Popup ditutup tanpa membayar');
                }
            });
        }
    </script>
@endsection
