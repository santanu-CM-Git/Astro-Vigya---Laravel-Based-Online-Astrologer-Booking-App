<?php

namespace App\Models\Store;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class StoreProductReview extends Model
{
    //
    protected $fillable = [
        'store_product_id',
        'user_id',
        'star',
        'comment'
    ];

    public function user () {
        return $this->belongsTo(User::class,'user_id');
    }

    public function product () {
        return $this->belongsTo(StoreProduct::class,'store_product_id');
    }
}
