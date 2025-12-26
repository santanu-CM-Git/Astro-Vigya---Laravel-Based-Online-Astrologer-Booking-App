<?php

namespace App\Console\Commands;

use App\Models\Astrologer\AstrologerDetails;
use App\Models\User\CustomerFeedbackForm;
use Illuminate\Console\Command;

class AstologerRatingGenerator extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:astologer-rating-generator';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Schedule for Astrologer rating generate';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        try {
            $all_astrologer = AstrologerDetails::all();
            foreach ($all_astrologer as $astro) {
                $rating = CustomerFeedbackForm::where(['astrologer_id'=>$astro->user_id])->avg('rating');

                $astro->rating = $rating ?? 0;
                $astro->save();
            }
        } catch (\Exception $e) {
            $this->error('Error occurred: ' . $e->getMessage());
        }
    }
}
