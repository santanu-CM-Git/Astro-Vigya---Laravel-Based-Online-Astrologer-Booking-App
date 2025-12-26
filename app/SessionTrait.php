<?php

namespace App;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Factory;

use Illuminate\Support\Facades\Log;

trait SessionTrait
{
    //
    private function sendPushNotificationPatient($firebase_token, $title, $body, $image, $cta)
{
    $credentialsPath = base_path(env('FIREBASE_CREDENTIALS'));

    $firebase = (new Factory)->withServiceAccount($credentialsPath);
    $messaging = $firebase->createMessaging();

    $message = CloudMessage::fromArray([
        'notification' => [
            'title' => $title,
            'body' => $body,
        ],
        'data' => [
            'screen' => 'ScheduleScreen',
        ],
        'android' => [
            'priority' => 'high',
            'notification' => [
                'image'=> $image,//'https://th-i.thgim.com/public/news/national/1flnfh/article68460471.ece/alternates/LANDSCAPE_1200/2024-07-12T061207Z_1704646941_RC2Y28A5H637_RTRMADP_3_INDIA-ELECTION-KEJRIWAL.JPG',
                'sound' => env('NOTIFICATION_SOUND', 'custom_sound.wav'),
                'defaultSound' => false,
                'channel_id' => 'patientapp_notify_ch1',
            ],
        ],
        'apns' => [
            'payload' => [
                'aps' => [
                    'sound' => 'default',
                    'badge' => 2,
                ],
            ],
        ],
        'token' => $firebase_token,
    ]);

    try {
        $response = $messaging->send($message);
        Log::info('Notification Response: ' . json_encode($response));
    } catch (\Kreait\Firebase\Exception\MessagingException $e) {
        Log::error("Failed to send message: " . $e->getMessage());
    } catch (\Kreait\Firebase\Exception\FirebaseException $e) {
        Log::error("Firebase error: " . $e->getMessage());
    }
}


}
