<?php

namespace App\Models\Puja;

use Illuminate\Database\Eloquent\Model;

class PujaDates extends Model
{
    //
    protected $fillable = [
        'puja_id',
        'date',
        'created_at',
        'updated_at'
    ];

    public function puja () {
        return $this->belongsTo(Puja::class,'puja_id','id');
    }
    public function puja_availability()
    {
        return $this->hasOne(PujaAvailabilities::class, 'puja_date_id', 'id');
    }
}
