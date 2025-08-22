<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Midtrans\Snap;
use Illuminate\Support\Carbon;

class MidtransController extends Controller
{
    public function showInvoice($id)
    {
        $transaction = Transaction::with('user')->findOrFail($id);
        return view('invoice', compact('transaction'));
    }

    public function notification(Request $request)
    {
        try {
            \Midtrans\Config::$serverKey    = config('midtrans.server_key');
            \Midtrans\Config::$isProduction = config('midtrans.is_production');
            \Midtrans\Config::$isSanitized  = true;
            \Midtrans\Config::$is3ds        = true;

            $notif = new \Midtrans\Notification();

            $transactionStatus = $notif->transaction_status;
            $paymentType       = $notif->payment_type;
            $orderId           = $notif->order_id;
            $fraudStatus       = $notif->fraud_status ?? null;

            Log::info('Midtrans Notification Received', [
                'order_id'           => $orderId,
                'transaction_status' => $transactionStatus,
                'payment_type'       => $paymentType,
                'fraud_status'       => $fraudStatus,
                'raw_request'        => $request->all(),
            ]);

            $transaction = Transaction::with('items')->where('invoice_number', $orderId)->first();

            if (!$transaction) {
                Log::warning('Transaction not found in DB', ['order_id' => $orderId]);
                return response()->json(['status' => 'not_found'], 404);
            }

            $oldStatus = $transaction->status;
            $newStatus = $oldStatus;

            switch ($transactionStatus) {
                case 'capture':
                    if ($paymentType == 'credit_card') {
                        $newStatus = ($fraudStatus == 'accept') ? 'paid' : 'challenge';
                    } else {
                        $newStatus = 'paid';
                    }
                    break;

                case 'settlement':
                    $newStatus = 'paid';
                    break;

                case 'pending':
                    $newStatus = 'pending';
                    break;

                case 'deny':
                case 'cancel':
                    $newStatus = 'failed';
                    break;

                case 'expire':
                    $newStatus = 'expired';
                    break;

                default:
                    Log::warning('Unhandled transaction status from Midtrans', [
                        'order_id'           => $orderId,
                        'transaction_status' => $transactionStatus,
                    ]);
                    break;
            }

            if ($newStatus !== $oldStatus) {
                DB::transaction(function () use ($transaction, $newStatus) {
                    $transaction->update(['status' => $newStatus]);

                    if ($newStatus === 'paid') {
                        foreach ($transaction->items as $item) {
                            $item->status = 'rented';
                            $item->save();
                        }
                    } elseif (in_array($newStatus, ['failed', 'expired'])) {
                        foreach ($transaction->items as $item) {
                            $item->status = 'returned';
                            $item->save();
                        }
                    } elseif (in_array($newStatus, ['pending', 'challenge'])) {
                        foreach ($transaction->items as $item) {
                            if ($item->status !== 'rented') {
                                $item->status = 'reserved';
                                $item->save();
                            }
                        }
                    }
                });

                Log::info('Transaction Status Updated', [
                    'order_id'   => $orderId,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                ]);
            } else {
                Log::info('No Status Change', [
                    'order_id'           => $orderId,
                    'status'             => $oldStatus,
                    'transaction_status' => $transactionStatus,
                ]);
            }

            return response()->json(['status' => 'ok']);
        } catch (\Exception $e) {
            Log::error('Midtrans Notification Error', [
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function generateSnapToken($id)
    {
        $transaction = Transaction::with(['user', 'items.car'])->findOrFail($id);

        $items = [];
        $grossAmount = 0;

        foreach ($transaction->items as $item) {
            if ($item->rental_date && $item->return_date && $item->car) {
                $start = Carbon::parse($item->rental_date);
                $end = Carbon::parse($item->return_date);
                $days = $start->diffInDays($end) + 1;

                $itemTotal = $days * $item->car->price;
                $grossAmount += $itemTotal;

                $items[] = [
                    'id'       => $item->car->id,
                    'price'    => $item->car->price,
                    'quantity' => $days,
                    'name'     => $item->car->name,
                ];
            }
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $transaction->invoice_number,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => $transaction->user->name,
                'email'      => $transaction->user->email,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        $transaction->snap_token = $snapToken;
        $transaction->save();

        return redirect()->route('invoice', $transaction->id);
    }
}
