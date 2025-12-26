<?php

namespace App\Models\Astrologer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class AstrologerBankDetails extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'account_holder_name',
        'bank_name',
        'account_number',
        'conform_account_number',
        'ifsc_code',
        'passbook_pic',
        'created_at',
        'updated_at'
    ];

    # Astrologer Bank Details
    public function user () {
        return $this->belongsTo(User::class,'user_id','id');
    }
}
