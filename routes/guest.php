<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GenericLoginController;

Route::group(['prefix' => 'app/generic-login'], function () {
  Route::post('/send-otp', [GenericLoginController::class, 'sendOtp'])->name('generic.sendOtp');
  Route::post('/confirm-otp', [GenericLoginController::class, 'confirmOtp'])->name('generic.confirmOtp');
});
