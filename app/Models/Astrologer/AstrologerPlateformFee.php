<?php

namespace App\Models\Astrologer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class AstrologerPlateformFee extends Model
{
    use HasFactory;
    // protected $table = 'astrologer_plateform_fees';

    protected $fillable = [
        'user_id',
        'plateform_fees',
        'fees_value',
        'created_at',
        'updated_at'
    ];

    public function user() {
        return $this->belongsTo(User::class,'user_id','id');
    }
}
