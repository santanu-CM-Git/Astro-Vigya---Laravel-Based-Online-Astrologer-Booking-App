<?php

namespace App\Models\Astrologer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Astrologer\AstrologerLanguage;

class Language extends Model
{
    use HasFactory;
    //$table = 'languages';
    protected $fillable = [
        'lang_name',
        'status',
        'created_at',
        'updated_at'
    ];

    # Astrologer Language
    public function language()
    {
        return $this->hasMany(AstrologerLanguage::class,'language_id','id');
    }
}
