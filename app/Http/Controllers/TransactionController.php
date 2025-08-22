<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cars;
use Carbon\Carbon;
use App\Models\TransactionItem;
use Midtrans\Snap;
use App\Models\Transaction;
use Midtrans\Config;
use Illuminate\Support\Facades\Auth;
use App\Mail\TransactionPaidMail;
use Illuminate\Support\Facades\Mail;

class TransactionController extends Controller
{
    protected $dates = ['rental_date', 'return_date'];
    protected $rental_date;
    protected $return_date;
    protected $price;

    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function index()
    {
        $transactions = Transaction::with(['user', 'items.car'])->get();

        foreach ($transactions as $transaction) {
            foreach ($transaction->items as $item) {
                if ($item->rental_date && $item->return_date && $item->car) {
                    $start = Carbon::parse($item->rental_date);
                    $end = Carbon::parse($item->return_date);
                    $totalDays = $start->diffInDays($end) + 1;
                    $item->total_price = $totalDays * $item->car->price;
                } else {
                    $item->total_price = 0;
                }
            }
        }

        return view('transaction.index', compact('transactions'));
    }

    public function show($id, Request $request)
    {
        $car = Cars::findOrFail($id);

        $rentalDate = $request->input('rental_date');
        $returnDate = $request->input('return_date');
        $finalPrice = null;
        $totalDays = null;
        $allCars = Cars::where('status', 'available')->get();

        if ($rentalDate && $returnDate) {
            $start = Carbon::parse($rentalDate);
            $end = Carbon::parse($returnDate);

            if ($start->gt($end)) {
                return back()->with('error', 'Error');
            }

            $totalDays = $start->diffInDays($end) + 1;
            $finalPrice = $totalDays * $car->price;
        }

        return view('transaction.show', compact('car', 'finalPrice', 'totalDays', 'allCars'));
    }



    public function calculate($date)
    {
        $date = Carbon::parse($date);

        $rentalDays = Carbon::parse($this->rental_date)->diffInDays(Carbon::parse($this->return_date)) + 1;

        $basePrice = $rentalDays * $this->price;

        if ($date->between($this->rental_date, $this->return_date)) {
            $difference = Carbon::parse($this->rental_date)->diffInDays($date);
            $discountRate = $difference * 0.01;
            $discountedPrice = $basePrice * (1 - $discountRate);
            return max($discountedPrice, 0);
        }

        return $basePrice;
    }

    public function store(Request $request)
    {
        $request->validate([
            'cars'                          => 'required|array|min:1',
            'cars.*.car_id'                 => 'required|exists:cars,id',
            'cars.*.rental_date'            => 'required|date',
            'cars.*.return_date'            => 'required|date|after_or_equal:cars.*.rental_date',
        ]);

        $today = Carbon::today();

        $activeRental = Transaction::where('user_id', Auth::id())
            ->where('status', 'paid')
            ->whereHas('items', function ($q) use ($today) {
                $q->where('status', 'rented')
                    ->whereDate('return_date', '>=', $today);
            })
            ->exists();

        if ($activeRental) {
            return back()->with('error', 'You still have an active rental. Please return the car first.');
        }

        $totalPrice = 0;
        $itemsData  = [];

        foreach ($request->cars as $carData) {
            $start = Carbon::parse($carData['rental_date']);
            $end   = Carbon::parse($carData['return_date']);
            $days  = $start->diffInDays($end) + 1;

            $carBlocked = TransactionItem::where('car_id', $carData['car_id'])
                ->whereIn('status', ['reserved', 'rented'])
                ->where(function ($q) use ($start, $end) {
                    $q->whereBetween('rental_date', [$start, $end])
                        ->orWhereBetween('return_date', [$start, $end])
                        ->orWhere(function ($qq) use ($start, $end) {
                            $qq->where('rental_date', '<=', $start)
                                ->where('return_date', '>=', $end);
                        });
                })
                ->whereHas('transaction', function ($t) {
                    $t->whereIn('status', ['paid', 'pending', 'challenge']);
                })
                ->exists();

            if ($carBlocked) {
                return back()->with('error', "Car ID {$carData['car_id']} is not available for the selected dates.");
            }

            $car = Cars::findOrFail($carData['car_id']);
            $totalPrice += ($car->price * $days);

            $itemsData[] = [
                'car_id'      => $car->id,
                'price'       => $car->price,
                'rental_date' => $start,
                'return_date' => $end,
                'status'      => 'reserved',
            ];
        }

        $invoiceNumber = 'INV-' . strtoupper(uniqid());

        $transaction = Transaction::create([
            'user_id'        => Auth::id(),
            'total_price'    => $totalPrice,
            'status'         => 'pending',
            'invoice_number' => $invoiceNumber,
        ]);

        foreach ($itemsData as $item) {
            TransactionItem::create(array_merge($item, [
                'transaction_id' => $transaction->id
            ]));
        }

        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;

        $params = [
            'transaction_details' => [
                'order_id'     => $transaction->invoice_number,
                'gross_amount' => (int) $transaction->total_price,
            ],
            'customer_details' => [
                'first_name' => $transaction->user->name,
                'email'      => $transaction->user->email,
            ],
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        $transaction->update(['snap_token' => $snapToken]);

        return redirect()->route('invoice', $transaction->id);
    }

    public function detail($id)
    {
        $transaction = Transaction::with(['items.car', 'user'])->findOrFail($id);

        foreach ($transaction->items as $item) {
            if ($item->rental_date && $item->return_date && $item->car) {
                $start = Carbon::parse($item->rental_date);
                $end = Carbon::parse($item->return_date);
                $totalDays = $start->diffInDays($end) + 1;
                $item->total_price = $totalDays * $item->car->price;
            } else {
                $item->total_price = 0;
            }
        }

        return view('transaction.detail', compact('transaction'));
    }

    public function paymentStatus($invoice_number)
    {
        $transaction = Transaction::with(['items.car', 'user'])
            ->where('invoice_number', $invoice_number)
            ->firstOrFail();

        foreach ($transaction->items as $item) {
            if ($item->rental_date && $item->return_date && $item->car) {
                $start = \Carbon\Carbon::parse($item->rental_date);
                $end = \Carbon\Carbon::parse($item->return_date);
                $totalDays = $start->diffInDays($end) + 1;
                $item->total_price = $totalDays * $item->car->price;
            } else {
                $item->total_price = 0;
            }
        }

        $grandTotal = $transaction->items->sum('total_price');

        if ($transaction->status === 'paid') {
            Mail::to($transaction->user->email)
                ->send(new TransactionPaidMail($transaction));
        }

        return view('payment-status', compact('transaction', 'grandTotal'));
    }

    public function returnCar($id)
    {
        $transaction = Transaction::findOrFail($id);
        $returnDate = Carbon::parse($transaction->return_date);
        $actualReturn = Carbon::now();
        $finePerHour = 10000;

        if ($actualReturn->gt($returnDate)) {
            $lateHours = $returnDate->diffInHours($actualReturn);
            $lateFine = $lateHours * $finePerHour;

            $transaction->late_hours = $lateHours;
            $transaction->fine_amount = $lateFine;
            $transaction->save();

            return redirect()->route('transactions.fine', $transaction->id);
        }

        $transaction->status = 'returned';
        $transaction->car->update(['status' => 'available']);
        $transaction->save();

        return redirect()->route('transactions.index')->with('success', 'Car returned on time. No fine.');
    }

    public function fine($id)
    {
        $transaction = Transaction::with('items.car')->findOrFail($id);

        $lateItems = $transaction->items->filter(function ($item) {
            $returnDeadline = Carbon::parse($item->return_date);
            $actualReturn = Carbon::parse($item->updated_at);
            return $actualReturn->greaterThan($returnDeadline);
        });

        return view('transaction.fine', [
            'transaction' => $transaction,
            'lateItems'   => $lateItems,
        ]);
    }


    public function payFine($id)
    {
        $item = TransactionItem::with(['car', 'transaction.user'])->findOrFail($id);

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $orderId = 'FINE-' . $item->id . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $item->fine_amount,
            ],
            'customer_details' => [
                'first_name' => $item->transaction->user->name,
                'email'      => $item->transaction->user->email,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return view('transaction.pay-fine-snap', compact('item', 'snapToken'));
    }

    public function completeFine($id)
    {
        $item = TransactionItem::with('car', 'transaction')->findOrFail($id);

        $item->fine_paid = true;
        $item->status = 'returned';
        $item->save();

        if ($item->car) {
            $item->car->update(['available' => true]);
        }

        $allReturned = $item->transaction->items->every(fn($i) => $i->status === 'returned');
        if ($allReturned) {
            $item->transaction->update(['status' => 'returned']);
        }

        return redirect()->route('transaction.detail', $item->transaction->id)
            ->with('success', 'Fine paid. Car returned successfully.');
    }


    public function returnCarItem($id)
    {
        $item = TransactionItem::with('car', 'transaction')->findOrFail($id);

        $returnDeadline = Carbon::parse($item->return_date);
        $now = Carbon::now();
        $finePerHour = 10000;

        if ($now->greaterThan($returnDeadline)) {
            $lateMinutes = $returnDeadline->diffInMinutes($now);
            $lateHours = ceil($lateMinutes / 60);
            $fineAmount = $lateHours * $finePerHour;

            $item->late_hours = $lateHours;
            $item->fine_amount = $fineAmount;
            $item->status = 'rented';
            $item->save();

            return redirect()->route('transaction.fine', $item->transaction->id);
        }

        $item->status = 'returned';
        $item->late_hours = 0;
        $item->fine_amount = 0;
        $item->save();

        if ($item->car) {
            $item->car->update(['available' => true]);
        }

        $allReturned = $item->transaction->items->every(fn($i) => $i->status === 'returned');
        if ($allReturned) {
            $item->transaction->update(['status' => 'returned']);
        }

        return redirect()
            ->route('transaction.detail', $item->transaction_id)
            ->with('success', 'Car returned on time. No fine.');
    }
}
