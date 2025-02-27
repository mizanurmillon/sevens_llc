<?php

use App\Http\Controllers\Payment\StripePaymentController;
use Illuminate\Support\Facades\Route;
 

Route::get('stripe/checkout', [StripePaymentController::class, 'checkout'])->name('stripe.checkout'); //->middleware('jwt.verify')

Route::get('stripe/success', [StripePaymentController::class, 'success'])->name('stripe.success');

Route::get('stripe/cancel', [StripePaymentController::class, 'cancel'])->name('stripe.cancel');