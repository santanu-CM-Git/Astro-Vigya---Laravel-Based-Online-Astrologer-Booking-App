<?php

namespace App\Models\Astrologer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AstrologerFeedbackForm extends Model
{
    use HasFactory;
    protected $fillable = [
        'astrologer_id',
        'user_id',
        'session_id',
        'feedback',
        'rating'
    ];
}
