<?php

namespace App\Traits;

use DB;

trait NotificationTrait{
    public static function sendOtpViaEmail(){}
    public static function sendOtpViaSms($phone = null, $user = null, $msgCode = null){
        try{
            $otpCode = rand(100000, 999999);
            $phone = preg_replace('/[^0-9]/', '', $phone);
            $formattedphone = ltrim($phone, '+');
            
            $name = $user->first_name . ' ' . $user->last_name;
            $encoded_message = urlencode($name);
            $encoded_message = str_replace("+","%20",$encoded_message);

            $curl = curl_init();
                curl_setopt_array($curl, array(
                CURLOPT_URL => "https://gateway.its.com.pk/api/otp?action=sendmessage&username=mp_abbott&password=@bBoTt123&originator=82668&otpcode=" . $otpCode . "&otptype=" . $msgCode . "&recipient=" . $formattedphone . "&param1=" . $encoded_message,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FAILONERROR => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
            ));

            $response = curl_exec($curl);
            if (curl_errno($curl)) {
                $error_msg = curl_error($curl);
            }
            curl_close($curl);

        }
        catch (\Exception $e) {
            
        }
    }
}