<?php

namespace App\Models\Astrologer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Astrologer\{GovermentProof, AddressProof, AstrologerBankDetails, AstrologerService};
use App\Models\User\CustomerFeedbackForm;

class AstrologerDetails extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'astrologer_id',
        'year_of_experience',
        'short_bio',
        'goverment_id',
        'goverment_id_proof_pic',
        'address_proof_id',
        'address_proof_pic',
        'facebook_link',
        'instagram_link',
        'linkedin_link',
        'youtube_link',
        'call_consultancy',
        'chat_consultancy',
        'session_for_free',
        'plateform_fees',
        'created_at',
        'updated_at'
    ];

    
    #USER NAME
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function astrologer_feedback () {
        return $this->belongsToMany(CustomerFeedbackForm::class,'user_id');
    }


    // public function astrologer_details()
    // {
    //     return $this->belongsTo(User::class, 'user_id', 'id');
    // }

    # GOVT PROOF ID
    public function astrologer_details_govt_proof()
    {
        return $this->belongsTo(GovermentProof::class, 'goverment_id', 'id');
    }


    public function astrologer_details_address_proof()
    {
        return $this->belongsTo(AddressProof::class, 'address_proof_id', 'id');
    }

    # USE ASTROLOGER CONTROLLER
    protected function showStatus($user_id)
    {
        $astrologer_bank_count = AstrologerBankDetails::where('user_id', $user_id)->count();
        $astrologer_service_count = AstrologerService::where('user_id', $user_id)->count();
        if ($astrologer_bank_count === $astrologer_service_count) {
            $updateAstro = AstrologerDetails::where('user_id', $user_id)->first();
            $updateAstro->show_status = '1';
            $updateAstro->update();

            return true;
        } else {
            return false;
        }
    }



    # USE ASTROLOGER CONTROLLER
    protected function setAvailabilityPuja($user_id)
    {
        $sql = AstrologerDetails::where('user_id', $user_id);
        $count = $sql->count();
        if ($count > 0) {
            $update =  $sql->first();
            $update->set_availability = '1';
            $update->update();
        }

        return true;
    }


    # USE ASTROLOGER CONTROLLER
    protected function updateSetAvailabilityPuja($user_id)
    {
        $sql = AstrologerDetails::where('user_id', $user_id);
        $count = $sql->count();
        if ($count > 0) {
            $update =  $sql->first();
            $update->set_availability = '0';
            $update->update();
        }

        return true;
    }
}
