<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cars;
use Illuminate\Support\Facades\Storage;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;

class CarsController extends Controller
{
    protected $dates = ['rental_date', 'return_date'];
    protected $rental_date;
    protected $return_date;
    protected $price;


    public function index()
    {
        $today = Carbon::today();

        $cars = Cars::orderBy('name')->get();

        $rentedCarIds = TransactionItem::query()
            ->where(function ($q) use ($today) {
                $q->whereDate('rental_date', '<=', $today)
                    ->whereDate('return_date', '>=', $today);
            })
            ->whereHas('transaction', function ($t) {
                $t->whereIn('status', ['paid', 'pending', 'challenge']);
            })
            ->whereIn('status', ['rented', 'reserved'])
            ->pluck('car_id')
            ->unique()
            ->toArray();

        return view('cars.index', compact('cars', 'rentedCarIds'));
    }


    public function show($id, Request $request)
    {
        $car = Cars::findOrFail($id);

        session(['redirect_after_register' => url()->current()]);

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

        return view('cars.show', compact('car', 'finalPrice', 'totalDays', 'allCars'));
    }


    public function create()
    {
        return view('cars.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'status' => 'required',
            'plate_number' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $image = $request->file('image');
        $image->storeAs('public/cars', $image->hashName());

        $cars = Cars::create([
            'name' => $request->name,
            'price' => $request->price,
            'plate_number' => $request->plate_number,
            'status' => $request->status,
            'description' => $request->description,
            'image' => $image->hashName(),
        ]);

        if ($cars) {
            return redirect()->route('cars.index')->with(['success' => 'Data berhasil Disimpan!']);
        } else {
            return redirect()->route('cars.index')->with(['error' => 'Data gagal Disimpan!']);
        }
    }

    public function edit($id)
    {
        $car = Cars::findOrFail($id);
        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'name' => 'required',
            'price' => 'required',
            'status' => 'required',
            'description' => 'required',
        ]);

        $car = Cars::findOrFail($id);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $image->storeAs('public/cars', $image->hashName());

            Storage::delete('public/cars/' . $car->image);

            $car->update([
                'image' => $image->hashName(),
                'name' => $request->name,
                'price' => $request->price,
                'status' => $request->status,
                'description' => $request->description
            ]);
        } else {
            $car->update([
                'name' => $request->name,
                'price' => $request->price,
                'status' => $request->status,
                'description' => $request->description
            ]);
        }

        return redirect()->route('cars.index')
            ->withSuccess('Car updated successfully');
    }

    public function destroy($id)
    {
        $car = Cars::findOrFail($id);

        Storage::delete('public/cars/' . $car->image);

        $car->delete();

        return redirect()->route('cars.index');
    }
}
