<?php

namespace App\Models\Puja;

use App\Models\API\AstrologerView;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class PujaAvailabilities extends Model
{
    //
    protected $fillable = [
        'user_id',
        'puja_id',
        'puja_date_id',
        'date',
        'st',
        'et',
        'booking_status',
        'created_at',
        'updated_at'
    ];

    public function astrologer () {
        return $this->belongsTo(User::class,'user_id','id');
    }
    public function astrologer_details ($astrolger_id) {
        return AstrologerView::astrologerDetails($astrolger_id);
    }

    public function puja () {
        return $this->belongsTo(Puja::class,'puja_id','id');
    }

    public function puja_dates () {
        return $this->belongsTo(PujaDates::class,'puja_date_id','id');
    }

    public function puja_booking () {
        return $this->hasOne(PujaBooking::class,'puja_available_id','id');
    }
    
    public function puja_availability()
    {
        return $this->hasOne(PujaAvailabilities::class, 'puja_date_id', 'id');
    }
    
}
