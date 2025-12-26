<?php

namespace App\Jobs;

use App\Mail\sendPujaDetails;
use App\Models\Puja\PujaBooking;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class eventMeetingLinkSend implements ShouldQueue
{
    use Queueable;
    public $pujaBookingId;

    /**
     * Create a new job instance.
     */
    public function __construct($pujaBookingId)
    {
        //
        $this->pujaBookingId = $pujaBookingId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
{
    $puja = PujaBooking::where('id', $this->pujaBookingId)->with('user', 'astrologer', 'puja', 'puja_availability')->firstOrFail();

    // Prepare common details
    $details = [
        'puja' => $puja->puja->name,
        'date' => $puja->puja_availability->date,
        'time' => $puja->puja_availability->st . ' - ' . $puja->puja_availability->et,
        'astrologer' => $puja->astrologer->display_name,
        'meetLink' => $puja->meetLink,
    ];

    // Send email to user
    Mail::to($puja->user->email)->send(new sendPujaDetails(array_merge($details, [
        'name' => $puja->user->full_name,
        'recipientType' => 'user',
    ])));

    // Send email to astrologer
    Mail::to($puja->astrologer->email)->send(new sendPujaDetails(array_merge($details, [
        'name' => $puja->astrologer->full_name,
        'recipientType' => 'astrologer',
    ])));
}

}
