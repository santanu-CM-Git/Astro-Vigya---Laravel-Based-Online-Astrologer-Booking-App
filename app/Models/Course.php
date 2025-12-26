<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    //
    protected $fillable = ['course_name','thumbnail','video_link','status'];
    
    public function getThumbnailAttribute($value)
    {
        if ($value) {
            return asset('storage/course/' . $value);
        }
    
        // Return an empty array or default image if no images are set
        return [asset('images/avatar/default-user.png')];
    }
}
