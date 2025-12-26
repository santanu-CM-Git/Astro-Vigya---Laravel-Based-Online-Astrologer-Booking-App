<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    //
    protected $fillable = ['user_id','store_products_id','store_product_variations_id','price','qty'];

    public function storeProduct()
    {
        return $this->belongsTo(StoreProduct::class,'store_products_id');
    }
    public function storeProductVarient()
    {
        return $this->belongsTo(StoreProductVariation::class,'store_product_variations_id','id');
    }
}
