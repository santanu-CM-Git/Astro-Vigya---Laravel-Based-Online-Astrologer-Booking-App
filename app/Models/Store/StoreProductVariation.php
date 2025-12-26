<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Model;

class StoreProductVariation extends Model
{
    //
    protected $fillable = ['store_products_id', 'variation_type_id', 'variation_attributes', 'price', 'stock', 'is_default', 'status']; //variation_type_id & variation_attributes array split

    // protected $casts = [
    //     'variation_attributes' => 'array', // For JSON handling
    // ];

    public function storeVariationType()
    {
        return $this->belongsTo(StoreVariationType::class,'variation_type_id');
    }
    
    public function storeProduct()
    {
        return $this->belongsTo(StoreProduct::class,'store_products_id');
    }
}
