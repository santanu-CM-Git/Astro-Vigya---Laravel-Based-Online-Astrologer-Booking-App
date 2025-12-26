<?php

namespace App\Models\Wallet;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'user_id',
        'wallet_id',
        'transaction_type',
        'amount',
        'gst',
        'gst_percentage',
        'description',
        'transaction_for',
        'created_at',
        'updated_at'
    ];

    
    public function user () {
        return $this->belongsTo(User::class,'user_id','id');
    }
    public function wallet () {
        return $this->belongsTo(Transactions::class,'user_id','id');
    }

    public static function boot()
    {
        parent::boot();

        static::saving(function ($transaction) {
            // Enforce logic: wallet_id should be null if transaction_for is 'puja'
            if ($transaction->transaction_for === 'puja') {
                $transaction->wallet_id = null;
            }
        });
    }


}
