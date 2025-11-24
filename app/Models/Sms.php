<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sms extends Model
{
    public static function send_sms($phone, $message)
    {
        $number = $phone;
        $message = $message;
        $api_key = "uZFfhRhEUvm4d7z18bAf";
        $senderid = "8809648904991";
        $url = "http://bulksmsbd.net/api/smsapi";

        $data = [
            "number" => $number,
            "message" => $message,
            "api_key" => $api_key,
            "senderid" => $senderid,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
    
        // curl_close($ch);
        // return $response;
    }
}
