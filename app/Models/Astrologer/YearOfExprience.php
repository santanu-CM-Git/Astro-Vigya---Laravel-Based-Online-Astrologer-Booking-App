<?php

namespace App\Models\Astrologer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YearOfExprience extends Model
{
    use HasFactory;
    //$table = 'year_of_expriences';

    protected $fillable = [
        'expriences_years',
        'status',
    ];

}

