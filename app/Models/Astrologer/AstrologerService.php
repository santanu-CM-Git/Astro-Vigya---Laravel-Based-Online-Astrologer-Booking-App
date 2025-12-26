<?php

namespace App\Models\Astrologer;

use App\Models\Puja\Puja;
use App\Models\Puja\PujaAvailabilities;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Puja\PujaDates;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AstrologerService extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'consultation',
        'rate_price',
        'remedies_service',
        'created_at',
        'updated_at'
    ];

    public function astrologer () {
        return $this->hasOne(User::class,'user_id','id');
    }

    public function consultation()
    {
        return $this->hasOne(Puja::class, 'id', 'consultation');
    }

    public function puja_dates1 () {
        return $this->hasMany(PujaDates::class,'puja_id','consultation')->orderBy('date', 'asc');
    }

    public function puja_dates()
    {
        return $this->hasMany(PujaDates::class, 'puja_id', 'consultation')
            ->orderBy('date', 'asc')
            ->with('puja_availability');  // Include availability for each date
    }
    


}
