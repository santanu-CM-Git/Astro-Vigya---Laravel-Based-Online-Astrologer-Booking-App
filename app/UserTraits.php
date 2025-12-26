<?php

namespace App;
use App\Models\User;
use App\Models\User\SessionAstrologer;
use App\Models\Setting;

trait UserTraits
{
    //
    // public function user_have_free_minute($user_id) {
    //     $platform_free_minute = Setting::where(['name'=>'free_minute'])->value('value');
    //     $user_last_session = SessionAstrologer::where(['id'=>$user_id])->orderBy('created_at','desc')->first();
    //     if ($user_last_session) {
    //         // dd($user_last_session);
    //         $total_session_time = $user_last_session->total_session_time;
    //         $free_minute = $user_last_session->free_minute;
    //         if ($free_minute > 0 ) {
    //         $remaining = $free_minute - $total_session_time;
    //             if ($remaining > 0) {
    //                 $flag = 'over';
    //             } else {
    //                 $flag = 'not_over';
    //             }
    //         } else {
    //             $flag = 'over';
    //         }
    //     } else {
    //         $flag = 'not_over';
    //     }
        
    //         return $flag;
    // }
}
