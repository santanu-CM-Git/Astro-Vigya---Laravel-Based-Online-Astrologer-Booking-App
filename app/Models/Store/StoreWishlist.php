<?php

namespace App\Models\Store;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class StoreWishlist extends Model
{
    //
    protected $fillable = ['user_id','store_products_id'];

    public function user () {
        return $this->belongsTo(User::class,'user_id');
    }

    public function storeProduct()
    {
        return $this->belongsTo(StoreProduct::class,'store_products_id');
    }

}
