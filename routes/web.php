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
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/inventory', [\App\Http\Controllers\UserItemController::class, 'index'])->name('inventory.index');
    Route::get('/items', [\App\Http\Controllers\ItemController::class, 'index'])->name('items.index');
    Route::get('/trade/create', [\App\Http\Controllers\TradeController::class, 'create'])->name('trade.create');
    Route::post('/trade', [\App\Http\Controllers\TradeController::class, 'store'])->name('trade.store');
        Route::post('/trade/{trade}/offer', [\App\Http\Controllers\TradeController::class, 'offer'])->name('trade.offer');
        Route::post('/trade/{trade}/accept', [\App\Http\Controllers\TradeController::class, 'accept'])->name('trade.accept');
        Route::post('/trade/{trade}/decline', [\App\Http\Controllers\TradeController::class, 'decline'])->name('trade.decline');
        Route::get('/trade/{trade}', [\App\Http\Controllers\TradeController::class, 'show'])->name('trade.show');
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
});
require __DIR__.'/auth.php';
