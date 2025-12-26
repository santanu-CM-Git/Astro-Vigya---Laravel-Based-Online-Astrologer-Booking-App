<?php

namespace App\Models\Store;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class StoreOrder extends Model
{
    //
    protected $fillable = ['id','group_id','user_id','store_product_id','store_product_variation_id','price','qty'];

    public function user () {
        return $this->belongsTo(User::class,'user_id');
    }

    public function storeProduct()
    {
        return $this->belongsTo(StoreProduct::class,'store_product_id');
    }
    public function storeProductVarient()
    {
        return $this->belongsTo(StoreProductVariation::class,'store_product_variation_id','id');
    }

    public function orders () {
        return $this->belongsToMany(
            StoreBilling::class,
            'store_order_billings', // pivot table
            'store_order_id',     // pivot table forign key id
            'store_billing_id'        // pivot table forign key id
        );
    }
    
}
