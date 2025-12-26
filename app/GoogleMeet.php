<?php

namespace App;
use Illuminate\Support\Facades\Storage;
use Google\Client;
use Illuminate\Support\Carbon;
use Spatie\GoogleCalendar\Event;

trait GoogleMeet
{
    //
    public function generate_meeting_link ($puja,$date,$st,$et,$user_email,$astrologer_email) {
        $event = new Event;

        $event->name = 'AstroVigya Remedies Service for '.$puja;
        $event->description = $puja;
        $startDateTime = Carbon::createFromFormat('Y-m-d H:i:s', "{$date} {$st}");
        $endDateTime = Carbon::createFromFormat('Y-m-d H:i:s', "{$date} {$et}");
 
        $event->startDateTime = $startDateTime;
        $event->endDateTime = $endDateTime;
        $event->addAttendee([
            'email' => 'dev.astrovigya@gmail.com',
            'name' => 'Admin',
            'comment' => 'Admin',
            'responseStatus' => 'needsAction',
        ]);
        $event->addAttendee(['email' => $user_email]);
        $event->addAttendee(['email' => $astrologer_email]);
        $event->addMeetLink(); // optionally add a google meet link to the event


        // Save the event with conference data
        $event->save();
        // get the id of the first upcoming event in the calendar.
        $event = Event::get()->first();
        $event_id = $event->googleEvent->id ?? null;
        $meetLink = $event->googleEvent->hangoutLink ?? null;
        $event = ['event_id'=>$event_id,'meetLink'=>$meetLink];
        return $event;
    }
}
