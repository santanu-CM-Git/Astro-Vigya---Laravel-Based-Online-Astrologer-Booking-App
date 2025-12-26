<?php

namespace App\Models\Wallet;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'user_id',
        'balance',
        'created_at',
        'updated_at'
    ];

    public function transactions () {
        return $this->hasMany(Transactions::class,'wallet_id','id');
    }

    public function user () {
        return $this->belongsTo(User::class,'user_id','id');
    }
}
