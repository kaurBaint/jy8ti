<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SanctuaryActionController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::post('/bookings', [SanctuaryActionController::class, 'storeBooking'])->name('bookings.store');
Route::post('/trials', [SanctuaryActionController::class, 'storeTrial'])->name('trials.store');
Route::post('/freebies', [SanctuaryActionController::class, 'storeFreebie'])->name('freebies.store');
Route::post('/concierge', [SanctuaryActionController::class, 'storeConcierge'])->name('concierge.store');
Route::post('/newsletter', [SanctuaryActionController::class, 'storeNewsletter'])->name('newsletter.store');
Route::post('/checkout', [SanctuaryActionController::class, 'storeCheckout'])->name('checkout.store');
