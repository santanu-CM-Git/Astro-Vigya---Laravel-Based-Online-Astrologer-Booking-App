<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Model;

class StoreProduct extends Model
{
    //
    protected $fillable = ['name', 'category_id', 'origin' ,'description', 'benefit', 'refund', 'max_price', 'price', 'images', 'is_varient', 'status',
     'sku' , 'hsn' , 'length' , 'breadth' , 'height' , 'weight'];

    public function getImagesAttribute($value)
    {
        if ($value) {
            $images = explode(',',$value);
            return array_map(function ($image) {
                return asset('storage/storeProduct/' . $image);
            }, $images);
        }
    
        // Return an empty array or default image if no images are set
        return [asset('images/avatar/default-user.png')];
    }

    public function storeCategory()
    {
        return $this->belongsTo(StoreCategory::class,'category_id','id');
    }
    
    public function storeVariations()
    {
        return $this->hasMany(StoreProductVariation::class,'store_products_id','id');
    }

}
