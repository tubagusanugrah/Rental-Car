<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarsController;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\AdminReportController;

Route::get('/', function () {
    return view('dashboard');
});

Route::controller(AuthController::class)->group(function () {
    Route::get('/register', 'register')->name('register');
    Route::post('/store', 'store')->name('store');
    Route::get('/login', 'login')->name('login');
    Route::post('/authenticate', 'authenticate')->name('authenticate');
    Route::get('/home', 'home')->name('home');
    Route::post('/logout', 'logout')->name('logout');
});

Route::group(['middleware' => ['auth']], function () {
    Route::resource('/cars', CarsController::class);
    Route::resource('/transaction', TransactionController::class);
});


Route::get('/cars', [CarsController::class, 'index'])->name('cars.index');
Route::get('/cars/create', [CarsController::class, 'create'])->name('cars.create');
Route::post('/cars/store', [CarsController::class, 'store'])->name('cars.store');
Route::get('/cars/{id}/edit', [CarsController::class, 'edit'])->name('cars.edit');
Route::get('cars/{id}/show', [CarsController::class, 'show'])->name('cars.show');
Route::put('/cars/{id}', [CarsController::class, 'update'])->name('cars.update');
Route::delete('/cars/{id}', [CarsController::class, 'destroy'])->name('cars.destroy');

Route::get('/transactions', [TransactionController::class, 'index'])->name('transaction.index');
Route::post('/transaction', [TransactionController::class, 'store'])->name('transaction.store');
Route::get('/transaction/{id}/detail', [TransactionController::class, 'detail'])->name('transaction.detail')->middleware('auth');
Route::post('/transaction/{id}/return', [TransactionController::class, 'returnCar'])->name('transaction.return');
Route::post('/transaction-item/{id}/return', [TransactionController::class, 'returnCarItem'])->name('transaction.returnItem');
Route::post('/transactions/{id}/return', [TransactionController::class, 'returnCar'])->name('transactions.return');
Route::get('/transactions/{id}/fine', [TransactionController::class, 'fine'])->name('transaction.fine');
Route::post('/transactions/{id}/fine/pay', [TransactionController::class, 'payFine'])->name('transaction.fine.pay');
Route::get('/transaction/fine/complete/{item}', [TransactionController::class, 'completeFine'])->name('transaction.fine.complete');
Route::get('/invoice/{id}', [MidtransController::class, 'showInvoice'])->name('invoice');
Route::post('/midtrans/notification', [MidtransController::class, 'notification']);
Route::get('/payment/status/{invoice_number}', [TransactionController::class, 'paymentStatus'])->name('payment.status');

Route::get('/admin/monthly-income', [AdminReportController::class, 'monthlyIncome'])
    ->name('admin.monthly-income')
    ->middleware('auth');
Route::get('/reports/most-rented', [AdminReportController::class, 'mostRented'])
    ->name('admin.mostRented');
Route::get('/reports/denda', [AdminReportController::class, 'denda'])->name('admin.denda');

Route::get('/qrcode/cars', function () {
    $url = route('cars.index');
    return QrCode::size(300)->generate($url);
});

Route::get('/qrcode/car/{id}', function ($id) {
    $url = route('cars.show', $id);
    return QrCode::size(300)->generate($url);
});
