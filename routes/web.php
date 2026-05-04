<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PerangkoController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DetailTransaksiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/actionlogin', [LoginController::class, 'actionLogin'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| REDIRECT AWAL
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| SETELAH LOGIN
|--------------------------------------------------------------------------
*/
Route::middleware(['admin'])->group(function () {

    Route::get('/dashboard', function () {
        return view('home.dashboard');
    })->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('admin', AdminController::class);
    Route::resource('perangko', PerangkoController::class);
    Route::resource('transaksi', TransaksiController::class);

    // 🔥 DETAIL TRANSAKSI
   Route::get('/detail/{id}', [DetailTransaksiController::class, 'index'])->name('detail.index');

    Route::post('/detail/store', [DetailTransaksiController::class, 'store'])->name('detail.store');

    Route::delete('/detail/{id}', [DetailTransaksiController::class, 'destroy'])->name('detail.destroy');
Route::get('/struk/{id}', [TransaksiController::class, 'struk'])->name('transaksi.struk');
});