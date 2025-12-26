<?php

namespace App\Models\Wallet;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RechargePackages extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'package_price',
        'status',
        'created_at',
        'updated_at'
    ];
}
