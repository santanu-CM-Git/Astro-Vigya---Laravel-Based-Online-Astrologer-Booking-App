<?php

namespace App\Models\Puja;

use App\Models\Astrologer\AstrologerDetails;
use App\Models\User;
use App\Models\Wallet\Transactions;
use Illuminate\Database\Eloquent\Model;

class PujaBooking extends Model
{
    //
    protected $fillable = [
        'user_id',
        'astrologer_id',
        'puja_id',
        'puja_date_id',
        'puja_available_id',
        'transaction_id',
        'created_at',
        'updated_at'
    ];

    public function user () {
       return $this->belongsTo(User::class,'user_id','id'); 
    }
    public function astrologer () {
        return $this->belongsTo(User::class,'astrologer_id','id');
    }
    public function astrologer_details () {
        return $this->belongsTo(AstrologerDetails::class,'astrologer_id','user_id');
    }
    public function puja() {
        return $this->belongsTo(Puja::class,'puja_id','id');
    }
    public function PujaDates () {
        return $this->belongsTo(PujaDates::class,'puja_date_id','id');
    }
    public function puja_availability () {
        return $this->belongsTo(PujaAvailabilities::class,'puja_available_id','id');
    }
    public function transaction() {
        return $this->belongsTo(Transactions::class,'transaction_id','id');
    }

}
