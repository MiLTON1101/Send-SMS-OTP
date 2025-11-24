<?php

namespace App\Http\Controllers;

use App\Models\Sms;
use Illuminate\Http\Request;

class SmsController extends Controller
{
    public function sms_form()
    {
        return view('sms_form');
    }

    public function sms_send(Request $request)
    {
        // $phone = $request->phone;
        // $message = $request->message;
        // Sms::send_sms($phone, $message);
        // return back();
    }

    public function send_otp(Request $request)
    {
        // For Using OTP 
        $phone = $request->phone;
        $otp = rand(10000, 99999);

        // Message including OTP
        // $message = "Your login OTP code is: $otp \nDon't share with anyone";

        $message = "Your bKash verification code is $otp. The code will expire in 2 minutes. Please do NOT share your OTP or PIN with others.";
        
        // Send SMS
        Sms::send_sms($phone, $message);
        return back();

    }

    

}



















