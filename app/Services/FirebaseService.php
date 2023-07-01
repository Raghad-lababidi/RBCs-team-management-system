<?php

namespace App\Services;

use App\Models\Notification;

class FirebaseService
{
     public static function sendNotification($users, $title, $body, $additional_data = [])
    {
        $url = 'https://fcm.googleapis.com/fcm/send';
        
        // server key
        $serverKey = env('FCM_SERVER_KEY');

        //array of token
        $fcmTokens = $users->pluck('fcm_token')->all();
        // $fcmTokens = ["ezIAY0ZqSTCSizjk5b1Mm-:APA91bGSFjf7KKHG5vLNUYLTDew23Ulh6bVGyRfrpVuF2BPjtXYo3mippE-7jsU4RMwS0oQBCbrsytVzScHLRLEz73gWWS7aD8vZRj4Fx-EfjWq5w40f3jnHpye_lkLnyQfcGnsFVKxQ"];
 
        $data = [
            "registration_ids" => $fcmTokens,
            "notification" => [
                "title" => $title,
                "body" => $body,
                "data" => $additional_data
            ],
            
        ];

        $encodedData = json_encode($data);
        $headers = [
            'Authorization:key=' . $serverKey,
            'Content-Type: application/json',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);
     return   $result = curl_exec($ch);
        if ($result === FALSE) {
            die('Curl failed: ' . curl_error($ch));
        }
        curl_close($ch);
    //    dd($result);
        return "send notification";
    }
}
