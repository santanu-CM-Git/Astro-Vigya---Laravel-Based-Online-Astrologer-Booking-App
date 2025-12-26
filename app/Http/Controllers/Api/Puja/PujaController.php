<?php

namespace App\Http\Controllers\Api\Puja;

use App\Events\DashboardUpdated;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Puja\{Puja, PujaAvailabilities, PujaBooking, PujaDates};
// use App\Models\Astrologer\{Puja, PujaBenefits, Month, SetAvailablibityPuja, AstrologerDetails, AstrologerRemediesService};
use App\Models\User\{CustomerFeedbackForm, SessionAstrologer, Tax};
use App\Models\API\{AstrologerView};
use App\Models\Astrologer\AstrologerService;
use App\Models\Setting;
use DateTime;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User\OnlinePujaBooking;
use App\Models\Wallet\Transactions;
use App\GoogleMeet;
use App\Jobs\eventMeetingLinkSend;
use App\Models\Store\StoreProduct;
use App\SMSGateway;

class PujaController extends Controller
{

#new puja api (active)

use GoogleMeet;
use SMSGateway;

public function puja (Request $request) {
    try {
        $user_id = Auth::user()->id;
        $data = Puja::where('status','1')->with('puja_dates')->paginate();
        return response()->json(['response'=>true,'message'=>__('message.puja_list'),'data'=>$data],200);

    } catch (\Exception $e) {
        return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
    }
    
}

#new puja dates (active)
public function puja_dates (Request $request) {
    try {
        $request->validate([
            'puja_id' => 'required|numeric',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date'
        ]);
        $puja_id = $request->puja_id;
        $c_date = Carbon::now()->toDateString(); // Current date in 'Y-m-d' format
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        // If $c_date is greater than $start_date, set $start_date to $c_date
        if ($start_date && $c_date > $start_date) {
            $start_date = $c_date;
        }

        $puja_dates = PujaDates::where(['puja_id'=>$puja_id])->whereBetween('date',[$start_date,$end_date])->orderBy('date','ASC')->get();
        // $puja_dates->with('puja');
        return response()->json(['response'=>true,'message'=>$puja_dates],200);

    } catch (\Exception $e) {
        return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
    }
}

#astrologer puja dropdown list (active)
public function getPujaName () {
    try {
        $data = Puja::select('id','name','min_amount')->where(['status'=>'1'])->get();
        return response()->json(['response'=>false,'message'=>__('message.data'),'data'=>$data],200);
    } catch (\Exception $e) {
        return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
    }
}

#astrologer puja details (active)
public function getPujaDetails (Request $request) {
    try {
        $request->validate([
            'id'=>'required'
        ]);
        $data = Puja::where(['id'=>$request->id])->first();
        return response()->json(['response'=>true,'message'=>__('message.data'),'data'=>$data],200);
    } catch (\Exception $e) {
        return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
    }
}

#astrologer availabilities (active)
public function availabilities (Request $request) {
    $astrologer_id = Auth::user()->id;

    try {
        $request->validate([
            's_date' => 'date|required',
            'e_date' => 'date|required'
        ]);
        $c_date = Carbon::now();
        $s_date = $request->s_date;
        $e_date = $request->e_date;

        $data = AstrologerService::where(['user_id'=>$astrologer_id,'remedies_service'=>'1'])
        ->with([
            'consultation',
            'puja_dates' => function ($query) use ($s_date,$e_date,$c_date) {
                    $query->whereBetween('date',[$s_date,$e_date])
                    ->whereDate('date', '>=', $c_date);  
            },
            'puja_dates.puja_availability' => function ($query) use ($astrologer_id) {
                    $query->where('user_id', $astrologer_id);
            }
        ])
        ->orderBy('id','desc')->get();
        return response()->json(['response'=>true,'message'=>__('message.data'),'data'=>$data],200);

    } catch (\Exception $e) {
        return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
    }
}

#astrologer set availabilities (active)
public function set_availabilities (Request $request) {
    $astrologer_id = Auth::user()->id;
    try {
        $request->validate([
            'puja_id' => 'required|integer',
            'puja_date_id' => 'required|integer',
            'date' => 'required|date|nullable',
            'st' => 'required',
            'et' => 'required'
        ]);
        $puja_id = $request->puja_id;
        $puja_date_id = $request->puja_date_id;
        $date = $request->date;
        $st = $request->st;
        $et = $request->et;

        $insert = PujaAvailabilities::updateOrCreate(
            [
                'user_id' => $astrologer_id,
                'puja_id' => $puja_id,
                'puja_date_id' => $puja_date_id,
            ],
            [
                'date' => $date,
                'st' => $st,
                'et' => $et
            ]
        );

        if ($insert) {
            return response()->json(['response'=>true,'message'=>__('message.availability_set_successfully')],200);
        } else {
            return response()->json(['response'=>false,'message'=>__('message.something_went_wrong')],422);
        }

    } catch (\Exception $e) {
        return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
    }
}

#delete availabilities (active)
public function delete_availabilities(Request $request) {
    try {
        $astrologer_id = Auth::user()->id;
        $request->validate([
            'puja_availability_id' => 'required|integer'
        ]);
        $puja_availability_id = $request->input('puja_availability_id');

        $delete = PujaAvailabilities::where([
            'id' => $puja_availability_id,
            'user_id' => $astrologer_id
        ])->delete();

        if ($delete) {
            return response()->json(['response' => true, 'message' => __('message.availability_deleted')], 200);
        } else {
            return response()->json(['response' => false, 'message' => __('message.availability_not_found')], 404);
        }
    } catch (\Exception $e) {
        return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
    }
}


#puja astrloger use for user (active)
public function puja_astrologer (Request $request) {
    try{
        $user_id = Auth::user()->id;
        $puja_id = $request->puja_id;
        $date = $request->date;

        $availabilities = PujaAvailabilities::where(['date'=>$date,'puja_id'=>$puja_id,'booking_status'=>'0'])->get();
        $availabilities = $availabilities->map(function($availability) {
            $availability->astrologer_details = $availability->astrologer_details($availability->user_id);
            // dd($puja_id);
            $availability->rate_price = AstrologerService::where(['consultation'=>$availability->puja_id,'user_id'=>$availability->user_id,'remedies_service'=>'1'])->value('rate_price');
            return $availability;
        });

        return response()->json(['response'=>true,'message'=>__('message.available_astrologer_data'),'data'=>$availabilities],200);

    } catch (\Exception $e) {
        return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
    }
}

#puja booking (active)
public function puja_booking (Request $request) {
    try {
        $user_id = Auth::user()->id;
        $request->validate([
            'astrologer_id' => 'required|integer',
            'puja_id' => 'required|integer',
            'puja_date_id' => 'required|integer',
            'puja_available_id' => 'required|integer',
            'amount' => 'required',
            'gst' => 'required'
        ]);
        $astrologer_id = $request->astrologer_id;
        $puja_id = $request->puja_id;
        $puja_date_id = $request->puja_date_id;
        $puja_available_id = $request->puja_available_id;
        $amount = $request->amount;
        $gst = $request->gst;
        $gst_percentage = Setting::where(['name'=>'gst'])->value('value');
        
        $transaction = Transactions::create(['user_id'=>$user_id,'transaction_type'=>'debit','amount'=>$amount,'gst'=>$gst,'gst_percentage'=>$gst_percentage,
        'description'=>'Remedies','transaction_for'=>'puja']);
        $booking = PujaBooking::create([
            'user_id'=>$user_id,
            'astrologer_id'=>$astrologer_id,
            'puja_id'=>$puja_id,
            'puja_date_id'=>$puja_date_id,
            'puja_available_id' => $puja_available_id,
            'transaction_id'=>$transaction->id,
        ]);
        PujaAvailabilities::where(['id'=>$booking->id])->update(['booking_status'=>'1']);

        $puja = PujaBooking::with(['user','astrologer','astrologer_details','puja','PujaDates','puja_availability'])->find($booking->id);
        $user_email = $puja->user->email;
        $astrologer_email = $puja->astrologer->email;
        $puja_name = $puja->puja->name;
        $puja_date = $puja->puja_availability->date;
        $st = $puja->puja_availability->st;
        $et = $puja->puja_availability->et;
        $event = $this->generate_meeting_link($puja_name,$puja_date,$st,$et,$user_email,$astrologer_email);
        $puja->event_id = $event['event_id'] ?? '';
        $puja->meetLink = $event['meetLink'] ?? '';
        $puja->save();

        dispatch(new eventMeetingLinkSend($puja->id));
        // dd($puja->meetLink);
        $this->send_sms_puja_book($puja->user->mobile,$puja->astrologer->mobile,$puja->user->full_name,$puja->astrologer->display_name,$puja_name,$puja_date,$st,$et,$puja->meetLink);

        return response()->json(['response'=>true,'message'=>__('message.puja_booking'),'data'=>$puja,'event_data'=>$event],200);
    
    } catch (\Exception $e) {
        return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
    }
}



#user puja Booking history (in-active)
public function puja_booking_history (Request $request) {
    try {
        $user_id = Auth::user()->id;
        $data = PujaBooking::where(['user_id'=>$user_id])->with(['user','astrologer','astrologer_details','puja','PujaDates','puja_availability'])->get();
        return response()->json(['response'=>true,'message'=>__('message.data'),'data'=>$data]);

    } catch (\Exception $e) {
        return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
    }
}

#user puja Booking history (active)
public function puja_booking_history_upcomming (Request $request)
{
    try {
        $user_id = Auth::id(); // Shortened Auth call
        $date = Carbon::now()->format('Y-m-d');
        $time = Carbon::now()->format('H:i:s');

        $query = PujaBooking::where('user_id', $user_id)
            ->with(['user', 'astrologer', 'astrologer_details', 'puja', 'PujaDates', 'puja_availability'])
            ->whereHas('PujaDates', function ($query) use ($date) {
                $query->whereDate('date', '>=', $date); // Upcoming dates
            })
            ->whereHas('puja_availability', function ($query) use ($date, $time) {
                $query->where(function ($q) use ($date, $time) {
                    $q->whereDate('st', '>', $time)->whereDate('date', $date) // Today's upcoming times
                        ->orWhereDate('date', '>', $date); // Future dates
                });
            });

        $data = $query->get();

        return response()->json(['response' => true, 'message' => __('message.upcomming_booking'), 'data' => $data]);
    } catch (\Exception $e) {
        return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
    }
}


public function puja_booking_history_previous(Request $request)
{
    try {
        $user_id = Auth::id();
        $date = Carbon::now()->format('Y-m-d');
        $time = Carbon::now()->format('H:i:s');

        $query = PujaBooking::where('user_id', $user_id)
            ->with(['user', 'astrologer', 'astrologer_details', 'puja', 'PujaDates', 'puja_availability'])
            ->whereHas('PujaDates', function ($query) use ($date) {
                $query->whereDate('date', '<=', $date); // Past or current dates
            })
            ->whereHas('puja_availability', function ($query) use ($date, $time) {
                $query->where(function ($q) use ($date, $time) {
                    $q->whereDate('st', '<', $time)->whereDate('date', $date) // Today's past times
                        ->orWhereDate('date', '<', $date); // Past dates
                });
            });

        $data = $query->get();

        return response()->json(['response' => true, 'message' => __('message.previous_booking'), 'data' => $data]);
    } catch (\Exception $e) {
        return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
    }
}


public function puja_booked_history (Request $request) {
    try {
        $astrologer_id = Auth::user()->id;
        $data = PujaBooking::where(['astrologer_id'=>$astrologer_id])->with(['user','astrologer','astrologer_details','puja','PujaDates','puja_availability'])->get();
        return response()->json(['response'=>true,'message'=>__('message.data'),'data'=>$data]);
    } catch (\Exception $e) {
        return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
    }
}

#astrologer puja Bokking history (active)
public function puja_bboked_history_upcomming (Request $request)
{
    try {
        $astrologer_id = Auth::id(); // Shortened Auth call
        $date = Carbon::now()->format('Y-m-d');
        $time = Carbon::now()->format('H:i:s');

        $query = PujaBooking::where('astrologer_id', $astrologer_id)
            ->with(['user', 'astrologer', 'astrologer_details', 'puja', 'PujaDates', 'puja_availability', 'transaction'])
            ->whereHas('PujaDates', function ($query) use ($date) {
                $query->whereDate('date', '>=', $date); // Upcoming dates
            })
            ->whereHas('puja_availability', function ($query) use ($date, $time) {
                $query->where(function ($q) use ($date, $time) {
                    $q->whereDate('st', '>', $time)->whereDate('date', $date) // Today's upcoming times
                        ->orWhereDate('date', '>', $date); // Future dates
                });
            });

        $data = $query->get();

        return response()->json(['response' => true, 'message' => __('message.upcomming_booking'), 'data' => $data]);
    } catch (\Exception $e) {
        return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
    }
}


public function puja_bboked_history_previous(Request $request)
{
    try {
        $astrologer_id = Auth::id();
        $date = Carbon::now()->format('Y-m-d');
        $time = Carbon::now()->format('H:i:s');

        $query = PujaBooking::where('astrologer_id', $astrologer_id)
            ->with(['user', 'astrologer', 'astrologer_details', 'puja', 'PujaDates', 'puja_availability', 'transaction'])
            ->whereHas('PujaDates', function ($query) use ($date) {
                $query->whereDate('date', '<=', $date); // Past or current dates
            })
            ->whereHas('puja_availability', function ($query) use ($date, $time) {
                $query->where(function ($q) use ($date, $time) {
                    $q->whereDate('st', '<', $time)->whereDate('date', $date) // Today's past times
                        ->orWhereDate('date', '<', $date); // Past dates
                });
            });

        $data = $query->get();

        return response()->json(['response' => true, 'message' => __('message.previous_booking'), 'data' => $data]);
    } catch (\Exception $e) {
        return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
    }
}


#new puja api end



}
