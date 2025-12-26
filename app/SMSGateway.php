<?php

namespace App;

trait SMSGateway
{
    //
    public function send_sms ($mobile,$otp) {
        $message = 'Dear astrologer, your OTP for login is {#var#}. Do not share this OTP with anyone. - AstroVigya';
        
        $encode_message = urlencode($message);
        $url = 'https://www.fast2sms.com/dev/bulkV2?authorization='.env('sms_auth').'&sender_id='.env('sms_sender_id').'&message=189501&variables_values='.$otp.'&route=dlt&numbers='. $mobile ;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_URL, $url);
        $res = curl_exec($ch);
        return $res;
    }


    public function send_sms_puja_book ($user_mobile,$astrologer_mobile,$user_name,$astrologer_name,$puja_name,$puja_date,$st,$et,$meetLink) {
        $datetime = $puja_date.' '.$st.'-'.$et;
        // $puja_date = "2025-07-30 18:30:00-19:30:00";
        // $user_name = "Subhabrata Paul";
        // $puja_name = "Kali Puja";
        
        $user_name = $user_name ?? 'Unknown';
//  dd($puja_name.' - '.$user_name.' - '.$datetime);
        $message = 'Your Puja - {#var#} is confirmed for {#var#} with {#var#}. Meeting link is added to your Google Calendar. - AstroVigya';
        $encode_message = urlencode($message);
        $url = 'https://www.fast2sms.com/dev/bulkV2?authorization='.env('sms_auth').'&sender_id='.env('sms_sender_id').'&message=189793&variables_values='.urlencode ($puja_name.'|'.$puja_date.'|'.$astrologer_name) .'&route=dlt&numbers='. $user_mobile ;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_URL, $url);
        $res = curl_exec($ch);
        //  return $res;

        $message1 = 'You have a new Puja: {#var#}, booked by {#var#} for {#var#}. Check your Google Calendar for meeting details. - AstroVigya';
        $encode_message1 = urlencode($message1);
        $url = 'https://www.fast2sms.com/dev/bulkV2?authorization='.env('sms_auth').'&sender_id='.env('sms_sender_id').'&message=189796&variables_values=' . urlencode($puja_name . '|' . $user_name . '|' . $datetime) .'&route=dlt&numbers='. $astrologer_mobile ;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_URL, $url);
        $res = curl_exec($ch);
        // if ($res === false) {
        //     dd('Curl error: ' . curl_error($ch));
        // }
        // dd($res);
    }
    
    public function sms_order_place ($user,$order_id) {
        $message = 'Dear {#var#}, your order #{#var#} has been placed successfully. You’ll receive an update once your order is processed. - AstroVigya';
        $encode_message = urlencode($message);
        $url = 'https://www.fast2sms.com/dev/bulkV2?authorization='.env('sms_auth').'&sender_id='.env('sms_sender_id').'&message=189795&variables_values='.urlencode ($user->full_name.'|'.$order_id) .'&route=dlt&numbers='. $user->mobile ;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_URL, $url);
        $res = curl_exec($ch);
    }
    
}
