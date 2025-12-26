<?php

namespace App\Models\Store;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class StoreAddress extends Model
{
    //
    protected $fillable = [
        'user_id',
        'title',
        'name',
        'mobile_no',
        'pincode',
        'city',
        'state',
        'flat_no',
        'area',
        'landmark',
        'created_at',
        'updated_at'
    ];

    public function user () {
        return $this->belongsTo(User::class,'user_id');
    }
}
