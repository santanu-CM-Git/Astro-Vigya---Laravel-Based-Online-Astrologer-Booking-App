<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User\CustomerFeedback;
use App\Models\User;
use App\Models\Astrologer\AstrologerDetails;
use DateTime;

class CustomerFeedbackForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'astrologer_id',
        'session_id',
        'astrologer_name',
        'customer_feedback_id',
        'feedback',
        'specification',
        'rating'
    ];

    # CUSTOMER FEEDBACK
    public function customer_feedback()
    {
        return  $this->belongsTo(CustomerFeedback::class, 'customer_feedback_id', 'id');
    }

    # USER NAME
    public function user_name()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    # ASTROLOGER NAME
    public function astrologerName()
    {
        return $this->belongsTo(User::class, 'astrologer_id', 'id');
    }

    # USE USER CONTROLLER
    protected function getCustomerFeedbackDetails($astrologer_id)
    {
        $customer_feedback = array();
        $feedback = CustomerFeedbackForm::where('astrologer_id', $astrologer_id)->with('customer_feedback', 'user_name', 'astrologerName')->get();
        // dd($feedback);
        foreach ($feedback as $key => $feedback) {
            $date = new DateTime($feedback->created_at);
            $formatted_date = $date->format('d F Y');

            $customer_feedback[$key] =
                [
                    'user_id' => $feedback->user_id,
                    'user_full_name' => $feedback->user_name->full_name ?? null,
                    'user_display_name' => $feedback->user_name->display_name ?? null,

                    'astrologer_id' => $feedback->astrologer_id,
                    'astrologer_full_name' => $feedback->astrologerName->full_name ? $feedback->astrologerName->full_name : '',
                    'astrologer_display_name' => $feedback->astrologerName->display_name ? $feedback->astrologerName->display_name : '',

                    'customer_feedback_id' => $feedback->customer_feedback_id ?? '',
                    'customer_feedback_name' => $feedback->customer_feedback->feedback_name ?? '',
                    'feedback' => $feedback->feedback ?? null,
                    'rating' => $feedback->rating ?? null,
                    'date' => $formatted_date
                ];
        }

        return $customer_feedback;
    }


    # USE PUJA CONTROLLER
    protected function addFeedbackForm($feedback_array)
    {
        //dd($feedback_array);
        $addFeedback = new CustomerFeedbackForm();
        $addFeedback->user_id = $feedback_array['user_id'];
        $addFeedback->astrologer_id = $feedback_array['astrologer_id'];
        $addFeedback->astrologer_name = $feedback_array['astrologer_name'];
        $addFeedback->customer_feedback_id = $feedback_array['customer_feedback_id'];
        $addFeedback->feedback = $feedback_array['feedback'];
        $addFeedback->rating = $feedback_array['rating'];
        $addFeedback->save();

        $updateSpecification = CustomerFeedbackForm::where('id', $addFeedback->id)->first();
        $updateSpecification->specification = 'puja';
        $updateSpecification->update();


        $avg_rating = CustomerFeedbackForm::where('astrologer_id', $feedback_array['astrologer_id'])->where('specification', 'puja')->avg('rating');
        $average_rating = number_format($avg_rating, 1);
        $astrologerUpdate = AstrologerDetails::where(['user_id' => $feedback_array['astrologer_id'], 'set_availability' => '1'])->first();
        $astrologerUpdate->puja_rating = $average_rating;
        $astrologerUpdate->update();

        return true;
    }
}
