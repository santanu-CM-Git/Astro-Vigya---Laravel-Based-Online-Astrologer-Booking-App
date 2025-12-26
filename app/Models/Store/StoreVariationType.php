<?php

namespace App\Models\Store;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Model;

class StoreVariationType extends Model
{
    //
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'status'];

    public function storeVariationAttributes () {
        return $this->hasMany(StoreVariationAttributes::class,'variation_type_id','id');
    }

    public function storeCategories()
    {
        return $this->belongsToMany(
            StoreCategory::class, // Related model
            'store_category_variation', // Pivot table name
            'variation_type_id', // Foreign key for the current model in the pivot table
            'category_id' // Foreign key for the related model in the pivot table
        );
    }

    public function storeProductVariations()
    {
        return $this->hasMany(StoreProductVariation::class);
    }
}
