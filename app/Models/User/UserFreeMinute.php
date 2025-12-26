<?php

namespace App\Models\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserFreeMinute extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'user_id',
        'free_min',
        'created_at',
        'updated_at'
    ];

    public function user () {
        return $this->belongsTo(User::class,'user_id','id');
    }
}
