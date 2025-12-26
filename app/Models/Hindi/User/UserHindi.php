<?php

namespace App\Models\Hindi\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Stichoza\GoogleTranslate\GoogleTranslate;

class UserHindi extends Model
{

    use HasFactory;
    protected $translator;

    public function google_translate($language, $value)
    {
        $translator = new GoogleTranslate($language);
        if (isset($value) && is_string($value) && !is_null($value)) {
            return $translator->translate($value);
        }
        return $value;
    }


    # USE USER CONTROLLER
    protected function userInformations($language, $userDetails)
    {
        $data = array();
        $data = [
            'id' => $userDetails['id'],
            'language' => $userDetails['language'],
            'mobile' => $userDetails['mobile'],
            'email' => $userDetails['email'],
            'password' => $userDetails['password'],
            'email_verified_at' => $userDetails['email_verified_at'],
            'full_name' => $this->google_translate($language, $userDetails['full_name']),
            'display_name' => $this->google_translate($language, $userDetails['display_name']),
            'gender' => $this->google_translate($language, $userDetails['gender']),
            'dob' => $this->google_translate($language, $userDetails['dob']),
            'profile_pic' => asset('storage/user/' . $userDetails['profile_pic']),
            'status' => $userDetails['status'],
            'firebase_token' => $userDetails['firebase_token'],
            'device_id' => $userDetails['device_id'],
            'token' => $userDetails['token'],
            'open_app' => $userDetails['open_app'],
            'blocked_by_admin' => $userDetails['blocked_by_admin'],
            'remember_token' => $userDetails['remember_token'],

        ];

        return $data;
    }
}
