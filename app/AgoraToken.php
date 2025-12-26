<?php

namespace App;
use App\Agora\RtcTokenBuilder;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Traits\DetaTimeTrait;
use App\Agora\code2\RtcTokenBuilder2;


trait AgoraToken
{
    //
    public function get_agora_token ($session_id) {

        // Get the value of the environment variable AGORA_APP_ID.
        $appId = env('AGORA_APP_ID');
        // Get the value of the environment variable AGORA_APP_CERTIFICATE.
        $appCertificate = env('AGORA_APP_CERTIFICATE');
        $channelName = 'channel_'.time().'_'.Str::uuid()->toString();
        $uid = 0;
        $tokenExpirationInSeconds = 7 * 24 * 60 * 60; //valida for 7 days
        $currentTimestamp = now()->timestamp;//carbon::create($datetime)->timestamp;
        $privilegeExpirationInSeconds = $currentTimestamp + $tokenExpirationInSeconds;
        // Generate Token
        $agoraToken = RtcTokenBuilder2::buildTokenWithUid($appId, $appCertificate, $channelName, $uid, RtcTokenBuilder2::ROLE_PUBLISHER, $tokenExpirationInSeconds, $privilegeExpirationInSeconds);
        $return['channel_id'] = $channelName;
        $return['token'] = $agoraToken;
        return $return;

    }

}
