<?php

namespace App\Http\Controllers\Web\Puja;

use App\Events\AstrologerStatusUpdated;
use App\Events\DashboardUpdated;
use App\Http\Controllers\Controller;
use App\Models\Astrologer\AstrologerDetails;
use App\Models\Puja\{Puja, PujaAvailabilities, PujaDates, PujaBooking};
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
// use Google\Client;
// use Google\Service\Calendar;
// use Google\Service\Calendar\Event;
// use Google\Service\Calendar\EventDateTime;
// use Google\Service\Calendar\ConferenceData;
// use Google\Service\Calendar\CreateConferenceRequest;
// use Google\Service\Calendar\ConferenceSolutionKey;
use Illuminate\Support\Facades\Storage;
use Google\Client;
use Illuminate\Support\Facades\Cache;
use Spatie\GoogleCalendar\Event;

# this class use (active)
class PujaC extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // echo 1;
        $getPujaCount = 0;
        $data = Puja::all();
        return view('puja.pujaList',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('puja.addPuja');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // dd($request->all());
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'min_amount' => 'required|numeric|min:0',
                'description' => 'required|string',
                'about' => 'nullable|string',
                'benefits' => 'nullable|string',
                'status' => 'required',
                'puja_image.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048' // Validate each image
            ]);
            $filenames = []; // Array to store image filenames

            if ($request->hasFile('puja_image')) {
                foreach ($request->file('puja_image') as $image) {
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $image->storeAs('public/pujaIMAGE', $filename); // Store each image
                    $filenames[] = $filename; // Add filename to array
                }
            }

            $images = implode(',', $filenames); // Convert filenames array to a string
            
            $created = Puja::create([
                'name' => $request->name,
                'min_amount' => $request->min_amount,
                'description' => $request->description,
                'about' => $request->about,
                'benefits' => $request->benefits,
                'status' => $request->status,
                'images' => $images
            ]);
            
            // dd($created);
            if ($created) {
                return redirect()->route('remedies.index')->with('success', 'Added Successfully');
            } else {
                echo 'error';
            }
        } catch (\Exception $e) {
            // echo $e->getMessage();
            return abort(404);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $puja = Puja::find($id);
        return view('puja.pujaView',compact('puja'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $puja = Puja::findOrFail($id);

        return view('puja.editPuja', compact('puja'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'min_amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'about' => 'nullable|string',
            'benefits' => 'nullable|string',
            'status' => 'required|boolean',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $puja = Puja::findOrFail($id);

        // Update basic details
        $puja->name = $request->input('name');
        $puja->min_amount = $request->input('min_amount');
        $puja->description = $request->input('description');
        $puja->about = $request->input('about');
        $puja->benefits = $request->input('benefits');
        $puja->status = $request->input('status');

        
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filename = time() . '_' . $image->getClientOriginalName();
                $image->storeAs('public/pujaIMAGE', $filename); // Store each image
                $filenames[] = $filename; // Add filename to array
            }
            $puja->images = implode(',', $filenames); // Convert filenames array to a string
        }

        $puja->save();

        return redirect()->route('remedies.show', $id)->with('success', 'Puja updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $data = Puja::find($id)->delete();
        return redirect()->route('remedies.index')->with('success','Puja Deleted Successfully');
    }

    public function puja_dates_add () {
        $pujas = Puja::where(['status'=>'1'])->get();
        return view('puja.puja_dates.add',compact('pujas'));
    }

    public function puja_dates_push (Request $request) {
        try {
            $request->validate([
                'puja_id' => 'required|integer',
                'dates*' => 'date'
            ]);
            // dd($request->dates[0]);
            $dates = explode(',',$request->dates[0]);
            // dd($dates);
            $puja_id = $request->puja_id;
            foreach ($dates as $date) {
                $pd = Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');

                if (!PujaDates::where('puja_id', $puja_id)->where('date', $pd)->exists()) {
                    // If date is unique, add it
                    PujaDates::create(['puja_id' => $puja_id, 'date' => $pd]);
                    $addedDates[] = $pd;
                } else {
                    // Track duplicate date
                    $duplicateDates[] = $pd;
                }
            }
            return redirect()->route('remedies.dates.add')->with('success','Puja Dates Cretaed');

        } catch (\Exception $e) {
            return abort(404);
        }
        
    }

    public function puja_dates_upcomming ($id) {
        $cdate = Carbon::now()->format('Y-m-d');
        
        try {
            $puja = Puja::where('id',$id)->first();
            $dates = PujaDates::where('puja_id', $id)
                        ->orderBy('date','asc')
                        ->whereDate('date', '>=', $cdate)
                        ->get();

            return view('puja.puja_dates.puja-list',compact('puja','dates'));

        } catch (\Exception $e) {
            return abort(404);
        }
    }

    public function puja_dates_delete ($id,$puja_id) {
        try {
            $date = PujaDates::findOrFail($id); // This will throw an error if the record does not exist

            // Proceed to delete
            $date->delete();

            return redirect()->route('remedies.dates.upcoming',$puja_id);

        } catch (\Exception $e) {
            abort(404);
        }
    }


    public function puja_remedies_booking (Request $request) {
        try {
            $s_date = $request->s_date;
            $e_date = $request->e_date;
            $query = PujaBooking::orderBy('created_at','desc')->with('user','astrologer','puja','PujaDates','puja_availability');

            if ($s_date!='' && $e_date!='') {
                $query->whereHas('PujaDates', function ($query) use ($s_date, $e_date) {
                    $query->whereBetween('date', [$s_date, $e_date]);
                });
            }
            $booking_data = $query->get();
            // dd($booking_data);
            return view('puja.puja_booking',compact('booking_data','s_date','e_date'));
        } catch (\Exception $e) {
            \Log::error('Error fetching Puja bookings: ' . $e->getMessage());
            abort(404);
        }
    }

    public function availability_remedies_booking (Request $request) {
        try {
            $avilabilities = PujaAvailabilities::with('puja','puja_dates','puja_booking','astrologer')->orderBy('created_at','desc')->get();
            // dd($avilabilities);
            return view('puja.availability_and_booking',compact('avilabilities'));
        } catch (\Exception $e) {
            \Log::error('Error fetching Puja Availability: ' .$e->getMessage());
        }
    }

    

    public function api_spatie_event () {
        
        // $events = Event::get(); // Fetches events from the primary calendar
        // dd($events);

        // create a new event
        $event = new Event;

        $event->name = 'AstroVigya Meeting for Puja';
        $event->description = 'Event description';
        $event->startDateTime = Carbon::now();
        $event->endDateTime = Carbon::now()->addHour();
        $event->addAttendee([
            'email' => 'dev.astrovigya@gmail.com',
            'name' => 'Astrovigya',
            'comment' => 'Astrology Remedies',
            'responseStatus' => 'needsAction',
        ]);
        $event->addAttendee(['email' => 'subhabrata.paul@thecodersmind.com']);
        $event->addAttendee(['email' => 'sourav.dutta@thecodersmind.com']);
        $event->addAttendee(['email' => 'subham.halder@thecodersmind.com']);
        $event->addMeetLink(); // optionally add a google meet link to the event

        $event->save();

    }

    public function event_all () {
        $events = Event::get();
        dd($events);
    }


    public function tokenhandel (Request $request) {
        // Initialize the Google Client
        $client = new Client();
        $client->setAuthConfig(storage_path('app/google-calendar/oauth-credentials.json'));
        $client->setRedirectUri(route('oauth2callback')); // Ensure this matches your redirect URI
        $client->addScope('https://www.googleapis.com/auth/calendar');
        $client->setAccessType('offline');

        // Check if authorization code exists
        if ($request->has('code')) {
            // Exchange the authorization code for an access token
            $authCode = $request->get('code');
            $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);

            if (isset($accessToken['error'])) {
                return response()->json(['error' => $accessToken['error']], 400);
            }

            // Store the access token for future use
            Storage::put('google-calendar/oauth-token.json', json_encode($accessToken));

            return response()->json(['message' => 'Token stored successfully'], 200);
        }

        return response()->json(['error' => 'Authorization code not found'], 400);
    }



public function updateAstrologerStatus()
{
    $online = rand(5, 15); // Replace with real logic
    $busy = rand(2, 8);    // Replace with real logic
    $data = ['online' => $online, 'busy' => $busy];
    event(new AstrologerStatusUpdated($data));

    return response()->json(['status' => 'success', 'online' => $online, 'busy' => $busy]);
}


}
