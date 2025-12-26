<?php

namespace App\Models\API;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Astrologer\{AstrologerDetails, AstrologerSpecializations, AstrologerCertification, AstrologerLanguage, AstrologerBankDetails};
use App\Models\API\{AstrologerSpecializationView};
use App\Models\User\{OnlinePujaBooking, Lead, SessionAstrologer};

class AstrologerView extends Model
{
    use HasFactory;

    protected $table = "astrologerView";


    # USE USERCONTROLLER
    protected function astrologerDetails($astrologer_id)
    {

        $language = AstrologerLanguage::getLanguageName($astrologer_id);
        $astrologer_specialization = AstrologerSpecializationView::getSpecializationsName($astrologer_id);
        $astrologer_certification = AstrologerCertification::getCertificationName($astrologer_id);
        $astrologer_bank_details = AstrologerBankDetails::where('user_id', $astrologer_id)->first();

        $astrologer = array();
        $astrodetails = AstrologerView::where('astrologer_details_user_id', $astrologer_id)->first();

        $astrologer['id']                        = $astrodetails->user_id;
        //$astrologer['language']                  = $astrodetails->language;
        $astrologer['role']                      = $astrodetails->role;
        $astrologer['mobile']                    = $astrodetails->mobile;
        $astrologer['email']                     = $astrodetails->email;
        $astrologer['password']                  = $astrodetails->password;
        $astrologer['full_name']                 = $astrodetails->full_name;
        $astrologer['display_name']              = $astrodetails->display_name;
        $astrologer['gender']                    = $astrodetails->gender;
        $astrologer['dob']                       = $astrodetails->dob;
        $astrologer['profile_pic']               = asset('storage/profile_pic/' . $astrodetails->profile_pic);
        $astrologer['status']                    = $astrodetails->status;
        $astrologer['firebase_token']            = $astrodetails->firebase_token;
        $astrologer['device_id']                 = $astrodetails->device_id;
        $astrologer['token']                     = $astrodetails->token;
        $astrologer['open_app']                  = $astrodetails->open_app;
        $astrologer['blocked_by_admin']          = $astrodetails->blocked_by_admin;
        $astrologer['remember_token']            = $astrodetails->remember_token;
        $astrologer['language']                  = implode(",", json_decode($astrodetails->astro_language, true));
        $astrologer['specialization']            = implode(",", json_decode($astrodetails->specialization, true));
        $astrologer['year_of_experience']        = $astrodetails->year_of_experience_name;
        $astrologer['short_bio']                 = $astrodetails->short_bio;
        $astrologer['goverment_id']              = $astrodetails->govt_proof_name;
        $astrologer['goverment_id_proof_pic']    = asset('storage/document/government/' . $astrodetails->goverment_id_proof_pic);
        $astrologer['address_proof_id']          = $astrodetails->address_proof_name;
        $astrologer['address_proof_pic']         = asset('storage/document/address/' . $astrodetails->address_proof_pic);
        $astrologer['facebook_link']             = $astrodetails->facebook_link;
        $astrologer['instragram_link']           = $astrodetails->instragram_link;
        $astrologer['linkedin_link']             = $astrodetails->linkedin_link;
        $astrologer['youtube_link']              = $astrodetails->youtube_link;
        $astrologer['call_consultancy']          = $astrodetails->call_consultancy === '1' ? true : false;
        $astrologer['chat_consultancy']          = $astrodetails->chat_consultancy === '1' ? true : false;
        $astrologer['session_for_free']          = $astrodetails->session_for_free;
        $astrologer['plateform_fees']            = $astrodetails->plateform_fees;
        $astrologer['set_availability']          = $astrodetails->set_availability === '1' ? true : false;
        $astrologer['show_status']               = $astrodetails->show_status === '1' ? true : false;
        $astrologer['active_status']             = $astrodetails->active_status;
        $astrologer['session_status']            = $astrodetails->session_status;
        $astrologer['rating']                    = $astrodetails->rating;
        $astrologer['puja_rating']               = $astrodetails->puja_rating;
        $astrologer['consultation']              = $astrodetails->consultation;
        $astrologer['rate_price']                = $astrodetails->rate_price;
        $astrologer['astrologer_bank_details']   = $astrologer_bank_details;
        $astrologer['astrologer_language']       = $language;
        $astrologer['astrologer_certification']  = $astrologer_certification;
        $astrologer['astrologer_specialization'] = $astrologer_specialization;

        return $astrologer;
    }

    # USE USERCONTROLLER
    protected function astrologerList($astrologer_details, $userId)
    {
        if ($astrologer_details) {
            $astrologer = array();
            foreach ($astrologer_details as $key => $astro) {
                if ($astro->blocked_by_admin === '0' && $astro->status === '1') {
                    $astro_count = SessionAstrologer::where(['astrologer_id' => $astro->user_id])->whereIn('session_status', ['1', '2'])->count();
                    $astrologer_type = $astro_count === 0 ? true : false;

                    $user_count = SessionAstrologer::where(['user_id' => $userId])->whereIn('session_status', ['1', '2'])->orderByDesc('id')->value('free_minute');
                    $user_type =  $user_count === 0 ? false : true;

                    $astrologer[$key] =
                        [
                            'new_astrologer' => $astrologer_type,
                            'free' => $user_type,
                            'id' => $astro->user_id,
                            'role' => $astro->role,
                            'full_name' => $astro->full_name,
                            'display_name' => $astro->display_name,
                            'gender' => $astro->gender,
                            'image' => asset('storage/astrologer/' . $astro->profile_pic),
                            'language' => implode(",", json_decode($astro->astro_language, true)),
                            'specialization' => implode(",", json_decode($astro->specialization, true)),
                            'astrologer_language' => AstrologerLanguage::getLanguageName($astro->user_id),
                            'astrologer_specialization' => AstrologerSpecializationView::getSpecializationsName($astro->user_id),
                            'year_of_experience' => $astro->year_of_experience_name,
                            'call_consultancy' => $astro->call_consultancy === '1' ? true : false,
                            'chat_consultancy' => $astro->chat_consultancy === '1' ? true : false,
                            'consultation' => $astro->consultation,
                            'rate_price' => $astro->rate_price,
                            'rating'  => $astro->rating,
                            'puja_rating' => $astro->puja_rating,
                            'show_status' => $astro->show_status,
                            'set_availability' => $astro->set_availability === '1' ? true : false,
                            'session_status'  => $astro->session_status === '0' ? false : true,
                            'active_status'  => $astro->active_status === '1' ? 'online' : 'offline',
                        ];
                }
            }
            return $astrologer;
        } else {
            return null;
        }
    }


    # USE PUJA CONTROLLER
    protected function pujaAstrologerList($user_id)
    {
        // dd($user_id);
        $astrologer = array();
        $astro = AstrologerView::where(['show_status' => '1', 'role' => 'astrologer', 'set_availability' => '1', 'user_id' => $user_id])->orderBy('puja_rating', 'desc')->first();
        $astrologer =
            [
                'id' => $astro->user_id,
                'role' => $astro->role,
                'full_name' => $astro->full_name,
                'display_name' => $astro->display_name,
                'gender' => $astro->gender,
                'image' => asset('storage/astrologer/' . $astro->profile_pic),
                'astrologer_language' => AstrologerLanguage::getLanguageName($astro->user_id),
                'astrologer_specialization' => AstrologerSpecializationView::getSpecializationsName($astro->user_id),
                'year_of_experience' => $astro->year_of_experience_name,
                'call_consultancy' => $astro->call_consultancy,
                'chat_consultancy' => $astro->chat_consultancy,
                'consultation' => $astro->consultation,
                'rate_price' => $astro->rate_price,
                'rating'  => $astro->rating,
                'puja_rating' => $astro->puja_rating,
                'show_status' => $astro->show_status,
                'set_availability' => $astro->set_availability === '1' ? true : false,
            ];

        return $astrologer;
    }
}