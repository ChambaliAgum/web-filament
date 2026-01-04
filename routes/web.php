<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/komunitas/create', [KomunitasController::class, 'create'])
        ->name('komunitas.create');

    Route::post('/komunitas', [KomunitasController::class, 'store'])
        ->name('komunitas.store');
});


require __DIR__.'/auth.php';
require __DIR__.'/profile.php';
