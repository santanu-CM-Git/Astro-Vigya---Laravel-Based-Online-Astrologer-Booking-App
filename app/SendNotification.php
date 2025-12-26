<?php

namespace App;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Factory;
use Illuminate\Support\Facades\Log;

trait SendNotification
{
    //
    public function user_to_astrologer ($astrologer_token, $title, $body, $image, $cta,$timing,$data) {
        $credentialsPath = base_path(env('FIREBASE_CREDENTIALS'));

        $firebase = (new Factory)->withServiceAccount($credentialsPath);
        $messaging = $firebase->createMessaging();
    
        $message = CloudMessage::fromArray([
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
            'data' => [
                'data' => $data,
                'screen' => $cta,
                'flag' => 1
                // 'timing' => $timing
            ],
            'android' => [
                'priority' => 'high',
                'notification' => [
                    'image'=> '',//'https://th-i.thgim.com/public/news/national/1flnfh/article68460471.ece/alternates/LANDSCAPE_1200/2024-07-12T061207Z_1704646941_RC2Y28A5H637_RTRMADP_3_INDIA-ELECTION-KEJRIWAL.JPG',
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
            'token' => $astrologer_token,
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

    public function astrloger_to_user ($user_firebase_token,$title,$body,$image ,$cta,$timing,$data) {
        $credentialsPath = base_path(env('FIREBASE_CREDENTIALS'));

        $firebase = (new Factory)->withServiceAccount($credentialsPath);
        $messaging = $firebase->createMessaging();
    
        $message = CloudMessage::fromArray([
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
            'data' => [
                'data' => $data,
                'screen' => $cta,
                // 'timing' => $timing
            ],
            'android' => [
                'priority' => 'high',
                'notification' => [
                    'image'=> '',//'https://th-i.thgim.com/public/news/national/1flnfh/article68460471.ece/alternates/LANDSCAPE_1200/2024-07-12T061207Z_1704646941_RC2Y28A5H637_RTRMADP_3_INDIA-ELECTION-KEJRIWAL.JPG',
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
            'token' => $user_firebase_token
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


    public function bothGetMessage($user_firebase_token, $astrologer_firebase_token, $title, $body, $image, $cta, $timing, $data) {
        $credentialsPath = base_path(env('FIREBASE_CREDENTIALS'));
        $firebase = (new Factory)->withServiceAccount($credentialsPath);
        $messaging = $firebase->createMessaging();
    
        $messageData = [
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
            'data' => [
                'data' => $data,
                'screen' => $cta,
            ],
            'android' => [
                'priority' => 'high',
                'notification' => [
                    'image' => $image,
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
        ];
    
        // Send the message to both tokens separately
        $tokens = [$user_firebase_token, $astrologer_firebase_token];
    
        foreach ($tokens as $token) {
            try {
                $message = CloudMessage::fromArray(array_merge($messageData, ['token' => $token]));
                $response = $messaging->send($message);
                Log::info('Notification Response: ' . json_encode($response));
            } catch (\Kreait\Firebase\Exception\MessagingException $e) {
                Log::error("Failed to send message to token {$token}: " . $e->getMessage());
            } catch (\Kreait\Firebase\Exception\FirebaseException $e) {
                Log::error("Firebase error for token {$token}: " . $e->getMessage());
            }
        }
    }
    

}
