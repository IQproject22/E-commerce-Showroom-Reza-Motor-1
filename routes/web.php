<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EcommerController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\BrandmobilController;
use App\Http\Controllers\ModelmobilController;
use App\Http\Controllers\DatacustomerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
*/


Route::get('/home', [EcommerController::class, 'index'])->name('home'); // Rute Beranda
Route::get('/daftar-mobil', [EcommerController::class, 'daftarMobil'])->name('cars.listing');
Route::get('/detail/{id}', [EcommerController::class, 'detail'])->name('detail');
Route::get('/filter-cars', [EcommerController::class, 'daftarMobil'])->name('filter.cars');

// Arahkan halaman utama ke halaman publik /home
Route::get('/', function () {
    return redirect()->route('home');
});


// RUTE UNTUK YANG TIDAK LOGIN ALIAS PUBLIK
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticating']);
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerProcess']);
});





// RUTE YANG MEMBUTUHKAN LOGIN (Auth Middleware)
Route::middleware('auth')->group(function() {
    // Rute Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    //fitur chat
    Route::prefix('chat')->name('chat.')->group(function() {
        Route::post('/start', [ChatController::class, 'startOrShow'])->name('start');
        Route::get('/inbox', [ChatController::class, 'inbox'])->name('inbox');
        Route::get('/{conversation}', [ChatController::class, 'show'])->name('show');
        Route::post('/{conversation}/messages', [ChatController::class, 'store'])->name('store');
        Route::delete('/message/{id}', [ChatController::class, 'destroyMessage'])->name('message.destroy');
    });


    // RUTE KHUSUS ADMIN (Middleware: admin)
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [LaporanController::class, 'dashboard'])->name('dashboard');

        // Resource untuk Admin
        Route::resource('customer', DatacustomerController::class);
        Route::get('/brandmobil/{brandId}/models', [DatacustomerController::class, 'getModels']);
        Route::get('/modelmobil/{modelId}/details', [DatacustomerController::class, 'getModelDetails']);
        Route::get('/brandmobil/{brandId}/models', [DatacustomerController::class, 'getAvailableModelsByBrand'])->name('models.by_brand');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::put('/users/{id}/update-role', [UserController::class, 'updateRole'])->name('users.updateRole');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/laporan/penjualan', [LaporanController::class, 'penjualan'])->name('laporan.penjualan');

        Route::resource('brandmobil', BrandmobilController::class);
        Route::resource('modelmobil', ModelmobilController::class);
    });

    // RUTE KHUSUS MARKETING (Middleware: marketing)
    Route::middleware('marketing')->group(function () {
        Route::get('/stokmobil', [StokController::class, 'index'])->name('stok.index');

    });
});
