<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StoreCategory extends Model
{
    //
    use SoftDeletes;

    protected $fillable = ['name', 'description','image','status'];

    
    public function getImageAttribute($value)
    {
        if ($value) {
            return asset('storage/storeCategory/' . $value); // Adjust the path based on your setup
        }
        // Return a default image if no image is set
        return asset('images/avatar/default-user.png');
    }

    public function storeVariationTypes () {
        return $this->belongsToMany(
            StoreVariationType::class, // Related model
            'store_category_variation', // Pivot table name
            'category_id', // Foreign key for the current model in the pivot table
            'variation_type_id' // Foreign key for the related model in the pivot table
        );
    }

    public function storeProducts()
    {
        return $this->hasMany(StoreProduct::class,'category_id','id');
    }
}
