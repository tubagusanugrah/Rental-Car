<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use App\Models\TransactionItem;
use Carbon\Carbon;

class AdminReportController extends Controller
{
    public function monthlyIncome()
    {
        Carbon::setLocale('id');

        $transactions = Transaction::with('items.car')
            ->where('status', 'returned')
            ->get();

        $monthlyIncome = [];

        foreach ($transactions as $transaction) {
            foreach ($transaction->items as $item) {
                if ($item->rental_date && $item->return_date && $item->car) {
                    $days = Carbon::parse($item->rental_date)->diffInDays(Carbon::parse($item->return_date)) + 1;
                    $totalPrice = $days * $item->car->price;
                } else {
                    $totalPrice = 0;
                }

                $year = Carbon::parse($item->rental_date)->year;
                $month = Carbon::parse($item->rental_date)->month;

                if (!isset($monthlyIncome[$year])) $monthlyIncome[$year] = [];
                if (!isset($monthlyIncome[$year][$month])) $monthlyIncome[$year][$month] = [
                    'total' => 0,
                    'transactions' => [],
                ];

                $monthlyIncome[$year][$month]['total'] += $totalPrice;
                $monthlyIncome[$year][$month]['transactions'][] = (object)[
                    'date' => $item->rental_date,
                    'amount' => $totalPrice,
                ];
            }
        }

        $monthlyIncomeCollection = collect();
        foreach ($monthlyIncome as $year => $months) {
            foreach ($months as $month => $data) {
                $monthlyIncomeCollection->push((object)[
                    'year' => $year,
                    'month' => $month,
                    'total' => $data['total'],
                    'transactions' => $data['transactions'],
                ]);
            }
        }

        $monthlyIncomeCollection = $monthlyIncomeCollection
            ->sortByDesc('year')
            ->sortByDesc('month')
            ->values();

        return view('admin.monthly-income', compact('monthlyIncomeCollection'));
    }


    public function mostRented()
    {
        $mostRented = DB::table('transaction_items')
            ->selectRaw('
            cars.id as car_id,
            cars.name as car_name,
            COUNT(transaction_items.id) as total_rents,
            SUM((DATEDIFF(transaction_items.return_date, transaction_items.rental_date) + 1) * cars.price) as total_income
        ')
            ->join('cars', 'transaction_items.car_id', '=', 'cars.id')
            ->groupBy('cars.id', 'cars.name')
            ->orderByDesc('total_rents')
            ->get();

        $labels = $mostRented->pluck('car_name');
        $dataRents = $mostRented->pluck('total_rents');
        $dataIncome = $mostRented->pluck('total_income'); // baru

        return view('admin.most-rented', compact('mostRented', 'labels', 'dataRents', 'dataIncome'));
    }

    public function denda()
    {
        $fines = TransactionItem::with(['transaction.user', 'car'])
            ->where('fine_amount', '>', 0)
            ->get();

        return view('admin.denda', compact('fines'));
    }
}
