<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Model;

class StoreVariationAttributes extends Model
{
    //
    protected $fillable = ['variation_type_id','attribute','status'];

    public function storeVariationType() {
        return $this->belongsTo(StoreVariationType::class,'variation_type_id','id');
    }
}
