<?php

namespace App\Http\Controllers\Api\Astrologer;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Astrologer\AstrologerDetails;
use Illuminate\Support\Facades\DB;
use App\Models\Astrologer\Withdrawal;
use App\Models\Puja\PujaBooking;
use Illuminate\Http\Request;
use App\Models\User\SessionAstrologer;
use App\Models\Wallet\{RechargePackages,Wallet,Transactions};

class WalletC extends Controller
{
    //
    public function wallet_transactions (Request $request) {
        try {
            $userid = Auth::user()->id;
            $data = Transactions::where(['user_id'=>$userid])->orderBy('id','desc')->where('amount','>',0.00)->paginate(10);
            // dd($data);
            if ($data) {
                return response()->json(['response'=>true,'message'=>__('message.data'),'data'=>$data],200);
            } else {
                return response()->json(['response'=>false,'message'=>__('message.something_went_wrong')],500);
            }

        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }

    public function session_history (Request $request) {
        try {
            $data = [];
            $user_id = Auth::user()->id;
            $data = SessionAstrologer::with(['user', 'astrologer'])
                ->where('user_id', $user_id)
                ->whereIn('session_status', ['1', '2'])
                ->orderBy('id','desc')
                ->paginate(10);
                return response()->json(['response'=>true,'message'=>__('message.data'),'data'=>$data],200);
            
        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }

    public function astrologer_earnning (Request $request) {
        try {
            $main = [];
            $astrologer_id = Auth::user()->id;
            $sdate = $request->sdate. ' 00:00:00';
            $edate = $request->edate. ' 23:59:59';

            # session astrologer
            $sessionAstrologers = SessionAstrologer::with('user', 'astrologer')
            ->where('astrologer_id', $astrologer_id)
            ->where('session_status', '2')
            ->whereBetween('session_start_dt', [$sdate, $edate])
            ->get();

            $sessionTotalCost = $sessionAstrologers->sum('cost');
            $sessionTotalCommission = $sessionAstrologers->sum('platform_commision');
            $session_earnning = $sessionTotalCost - $sessionTotalCommission;


            # Puja Earnings
                $pujaQuery = PujaBooking::with('user', 'astrologer', 'puja', 'PujaDates', 'puja_availability', 'transaction')
                ->whereHas('puja_availability', function ($query) use ($sdate, $edate) {
                    $query->whereBetween('date', [$sdate, $edate]);
                });

            $pujaBookings = $pujaQuery->get();

            // Clone query for earning calculations
            $pujaEarnings = $pujaQuery->get()->pluck('transaction')->flatten()->sum('amount');
            $gstEarnings = $pujaQuery->get()->pluck('transaction')->flatten()->sum('gst');
            $pujaCommission = $pujaEarnings * 50 / 100;

            $main['gross_earnning'] = $sessionTotalCost + $pujaEarnings;
            $main['platform_commission'] = $sessionTotalCommission + $pujaCommission;
            $main['net_earning'] = $main['gross_earnning'] - $main['platform_commission'];


        
            return response()->json(['response'=>true,'message'=>__('message.data'),'data'=>$sessionAstrologers,'puja'=>$pujaBookings,'main'=>$main],200);

        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }

    public function reporting_counter (Request $request) {
        try {
            $main = [];
            $astrologer_id = Auth::user()->id;
            // dd($astrologer_id);
            $sdate = $request->sdate. ' 00:00:00';
            $edate = $request->edate. ' 23:59:59';


            /******** Astrologer earnning  ***********/

            # session astrologer
            $query = SessionAstrologer::select('cost','platform_commision','session_date','session_start_dt','session_end_dt','total_session_time',
            DB::raw('TIMESTAMPDIFF(MINUTE, session_start_dt, session_end_dt) as duration_minutes')
            )->with('user', 'astrologer')
            ->where('astrologer_id', $astrologer_id)
            ->where('session_status', '2')
            ->whereBetween('session_start_dt', [$sdate, $edate]);
            
            $sessionAstrologers = $query->get();

            $sessionTotalCost = $sessionAstrologers->sum('cost');
            $sessionTotalCommission = $sessionAstrologers->sum('platform_commision');
            $session_earnning = $sessionTotalCost - $sessionTotalCommission;


            # Puja Earnings
                $pujaQuery = PujaBooking::with('user', 'astrologer', 'puja', 'PujaDates', 'puja_availability', 'transaction')
                ->whereHas('puja_availability', function ($query) use ($sdate, $edate) {
                    $query->whereBetween('date', [$sdate, $edate]);
                });

            $pujaBookings = $pujaQuery->get();

            // Clone query for earning calculations
            $pujaEarnings = $pujaQuery->get()->pluck('transaction')->flatten()->sum('amount');
            $gstEarnings = $pujaQuery->get()->pluck('transaction')->flatten()->sum('gst');
            $pujaCommission = $pujaEarnings * 50 / 100;

            $main['gross_earnning'] = $sessionTotalCost + $pujaEarnings;
            $main['platform_commission'] = $sessionTotalCommission + $pujaCommission;
            $main['net_earning'] = $main['gross_earnning'] - $main['platform_commission'];

            /*********** End Astrologer Earnning **********/

            $main['no_of_session'] = $query->count();

            $main['no_of_remedies'] = $pujaQuery->count();

            $main['duration_minutes'] = number_format($sessionAstrologers->sum('total_session_time'), 2, '.', '');

            $main['rating'] = AstrologerDetails::where(['user_id'=>$astrologer_id])->value('rating');


            return response()->json(['response'=>true,'message'=>__('message.data'),'data'=>$main],200);

        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }
}
