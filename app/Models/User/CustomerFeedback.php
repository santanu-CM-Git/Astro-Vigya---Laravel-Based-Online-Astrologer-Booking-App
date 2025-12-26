<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User\CustomerFeedbackForm;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerFeedback extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'feedback_name',
        'status'
    ];

    # Customer Feedback
    public function customer_feedback()
    {
        return  $this->hasMany(CustomerFeedbackForm::class);
    }
}
