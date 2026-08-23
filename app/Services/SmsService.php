<?php

namespace App\Services;

class SmsService
{
    public function send(string $mobile, string $message): array
    {
        $url = 'https://japi.instaalerts.zone/httpapi/QueryStringReceiver?ver=1.0&key=yyBY673SB67Tz4R4joGgRA==&dest='
            . $mobile
            . '&send=GOADIP&text='
            . rawurlencode($message);

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
        ]);

        $response = curl_exec($curl);

        if (curl_errno($curl)) {
            $error = curl_error($curl);
            curl_close($curl);

            return [
                'success' => false,
                'message' => $error,
            ];
        }

        curl_close($curl);

        return [
            'success' => true,
            'response' => $response,
        ];
    }

    public function sendOtp(string $mobile, string $otp, int $validMinutes = 5): array
    {
        $message = "Your OTP is {$otp}. Valid for {$validMinutes} minutes.";

        return $this->send($mobile, $message);
    }
}