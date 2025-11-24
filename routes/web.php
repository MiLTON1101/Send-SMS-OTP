<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SmsController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::controller(SmsController::class)->group(function (){
    Route::get('/', 'sms_form')->name('sms.form');
    // Route::post('/sms-send', 'sms_send')->name('sms.send');
    Route::post('/sms-otp', 'send_otp')->name('sms.send');
    Route::post('/verify-otp', 'verify_otp')->name('verify.otp');
});
