<?php
namespace App\Agora;

use Exception;
use stdClass;

class RtcTokenBuilder
{
    const RolePublisher = 1;
    const RoleSubscriber = 2;

    public static function buildTokenWithUid($appID, $appCertificate, $channelName, $uid, $role, $privilegeExpireTimestamp)
    {
        $token = new AccessToken($appID, $appCertificate, $channelName, $uid);
        $token->addPrivilege(AccessToken::Privileges["kJoinChannel"], $privilegeExpireTimestamp);

        if ($role == self::RolePublisher) {
            $token->addPrivilege(AccessToken::Privileges["kPublishAudioStream"], $privilegeExpireTimestamp);
            $token->addPrivilege(AccessToken::Privileges["kPublishVideoStream"], $privilegeExpireTimestamp);
            $token->addPrivilege(AccessToken::Privileges["kPublishDataStream"], $privilegeExpireTimestamp);
        }

        return $token->build();
    }
}

class AccessToken
{
    const Privileges = [
        "kJoinChannel" => 1,
        "kPublishAudioStream" => 2,
        "kPublishVideoStream" => 3,
        "kPublishDataStream" => 4,
    ];

    private $appID;
    private $appCertificate;
    private $channelName;
    private $uid;
    private $salt;
    private $ts;
    private $message;
    private $signature;
    private $crcChannelName;
    private $crcUid;
    private $privileges = [];

    public function __construct($appID, $appCertificate, $channelName, $uid)
    {
        $this->appID = $appID;
        $this->appCertificate = $appCertificate;
        $this->channelName = $channelName;
        $this->uid = $uid;
        $this->salt = rand(1, 99999999);
        $this->ts = time() + 24 * 3600;
    }

    public function addPrivilege($privilege, $expireTimestamp)
    {
        $this->privileges[$privilege] = $expireTimestamp;
    }

    public function build()
    {
        $this->message = $this->generateMessage();
        $this->signature = $this->generateSignature();
        $rawToken = $this->appID . $this->signature . $this->message;
        return base64_encode($rawToken); // Encode the token in base64
    }

    // public function build_old()
    // {
    //     $this->message = $this->generateMessage();
    //     $this->signature = $this->generateSignature();
    //     return $this->appID . $this->signature . $this->message;
    // }

    private function generateMessage()
    {
        $msg = new stdClass();
        $msg->salt = $this->salt;
        $msg->ts = $this->ts;
        $msg->privileges = $this->privileges;
        return json_encode($msg);
    }

    private function generateSignature()
    {
        $msg = $this->appID . $this->appCertificate . $this->channelName . $this->uid . $this->message;
        return hash_hmac('sha256', $msg, $this->appCertificate);
    }
}
