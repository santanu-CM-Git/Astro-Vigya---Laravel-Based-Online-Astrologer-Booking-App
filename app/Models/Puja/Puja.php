<?php

namespace App\Models\Puja;

use App\Models\Astrologer\PujaDate;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;

class Puja extends Model
{
    //
    use SoftDeletes;
    
    protected $fillable = [
        'name',
        'description',
        'min_amount',
        'about',
        'benefits',
        'images',
        'status',
        'created_at',
        'updated_at'
    ];

    public function getImagesAttribute($value)
{
    if ($value) {
        $images = explode(',',$value);
        return array_map(function ($image) {
            return asset('storage/pujaIMAGE/' . $image);
        }, $images);
    }

    // Return an empty array or default image if no images are set
    return [asset('images/avatar/default-user.png')];
}


    public function puja_dates () {
        return $this->hasMany(PujaDates::class,'puja_id','id')->orderBy('date', 'asc');
    }
}
