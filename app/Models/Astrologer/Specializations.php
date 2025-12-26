<?php

namespace App\Models\Astrologer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Astrologer\AstrologerSpecializations;

class Specializations extends Model
{
    use HasFactory;
    //$table = 'specializations';
    protected $fillable = [
        'specializations_name',
        'status',
        'created_at',
        'updated_at'
    ];

    # Astrologer Specialization
    public function specialization()
    {
        return $this->hasMany(AstrologerSpecializations::class,'specialization_id','id');
    }
}

