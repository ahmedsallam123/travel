<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

trait WhatsAppOtpSender
{
    public function sendWhatsAppOtp($to, $otpMessage)
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://waapi.octopusteam.net/api/create-message',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => [
                'appkey' => 'd1015351-1aac-4334-ad3d-0d7113da6513',
                'authkey' => '3nrM9NSMpJSnVZcZqieEGCRWBkHFK6xlwoRwQV4ZJmkIyMFYID',
                'to' => $to,
                'message' => $otpMessage,
                'sandbox' => 'false'
            ],
        ]);

        $response = curl_exec($curl);
        Log::info("WhatsApp OTP Response: " . $response);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            // Optional: log the error
            \Log::error("WhatsApp OTP Error: " . $err);
            return false;
        }


        return json_decode($response, true);
    }
}
