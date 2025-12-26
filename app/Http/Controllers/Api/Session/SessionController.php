<?php

namespace App\Http\Controllers\Api\Session;

use App\Events\AstrologerStatusUpdated;
use App\Events\DashboardUpdated;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use DateTime;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\User\{SessionAstrologer, WalletPricePackage, WalletRecharge, CustomerWalletRechargesDetails, CustomerFeedback, CustomerFeedbackForm, FreeSessionTime};
use App\Models\User;
use App\Models\Astrologer\{AstrologerDetails,AstrologerService,AstrologerFeedbackForm};
use App\Models\Wallet\Wallet;
use App\SendNotification;
use App\BroadcastingTrait;

class SessionController extends Controller
{
    use SendNotification;
    use BroadcastingTrait;

    public function timeToMinutes($time)
    {
        list($hours, $minutes, $seconds) = explode(':', $time);
        return $hours * 60 + $minutes + $seconds / 60;
    }

    

    # SAVE NEW SESSION
    public function addSession(Request $request)
    {
        $user_id = Auth::user()->id;
        $method = $request->method();

        try {
            $user_id = Auth::user()->id;
            $method = $request->method();

            $validate = Validator::make($request->all(), [
                'astrologer_id' => 'required',
                'chat' => 'nullable',
                'call' => 'nullable',
                'share_birthdetails_id' => 'nullable'
            ]);
            if ($validate->fails()) {
                return response()->json(['response' => false, 'message' => $validate->errors(), 'data' => ''], 422);
            } else {
                        $user_d = User::find($user_id);

                        $astrologer_id = $request->astrologer_id;

                        ## astrologer on call/chat checking.....
                        $invalid_count = AstrologerDetails::where(['user_id'=>$astrologer_id,'active_status'=>0,'session_status'=>1])->count();
                        if ($invalid_count > 0) {
                            return response()->json(['response'=>false,'message'=>__('message.session_not_ready')],400);
                            exit;
                        }
                        $astro_d = User::find($astrologer_id);                        
                        $chat = $request->chat === '1' ? '1' : '0';
                        $call = $request->call === '1' ? '1' : '0';
                        if ($chat==1) {$mode_of_session='Chat';} else {$mode_of_session='Call';}
                        $service_rate = AstrologerService::where('user_id', $astrologer_id)->value('rate_price');

                        // $user_available_balance = SessionAstrologer::walletBalanceCheck($user_id);
                        $user_available_balance = Wallet::where(['user_id'=>$user_id])->value('balance');

                        $data = [
                            'user_id' => $user_id,
                            'astrologer_id' => $astrologer_id,
                            'service_rate' => $service_rate,
                            'chat' => $chat,
                            'call' => $call,
                            'share_birth_id' => $request->share_birthdetails_id,
                            'user_available_balance' => $user_available_balance,
                            'session_date' => Carbon::now()->format('Y-m-d'), 
                            'session_request_dt' => Carbon::now()->format('Y-m-d H:i:s'),
                            'user_active' => '1'
                        ];

                        if ($user_available_balance > $service_rate) {
                        $session_data = SessionAstrologer::save_session($data);

                                //session time based on user wallet
                                $sql = SessionAstrologer::where(['id' => $session_data->id, 'user_id' => $user_id])->with('shareBirthDetails','user','astrologer');
                                $get_session_data = $sql->first();
                                
                                    // $specializations = $get_session_data->astrologer->astrologer_specializations;
                                
                                    foreach ($get_session_data->astrologer->astrologer_specializations as $specialization) {
                                        $spc[] =  $specialization->specialization->specializations_name;
                                    }
                                    $get_session_data->astrologer->specialization = implode(',',$spc);
                                
                                
                                if ($get_session_data) {
                                    


                                    $free_session_time = $get_session_data->free_minute;
                                    $service_rate = $get_session_data->service_rate;
                                    // $userWalletBalnce = SessionAstrologer::walletBalanceCheck($user_id);
                                    $userWalletBalnce = Wallet::where(['user_id'=>$user_id])->value('balance');
                                    $timeOfSession = round($userWalletBalnce / $service_rate);
                                    // dd($timeOfSession);
                                    $hours = floor($timeOfSession / 60);
                                    $remainingMinutes = floor($timeOfSession % 60);
                                    $seconds = round(($timeOfSession - floor($timeOfSession)) * 60);

                                    $hrs = str_pad($hours, 2, '0', STR_PAD_LEFT);
                                    $min = str_pad($remainingMinutes, 2, '0', STR_PAD_LEFT);
                                    $sec = str_pad($seconds, 2, '0', STR_PAD_LEFT);
                                    $totalMin = $min + $free_session_time;

                                    $total_timing = $hrs . ':' . $totalMin . ':' . $sec;
                                    $timing = ['free_minute' => $free_session_time, 'total_minute' => $total_timing];

                                    $available_min = ($hours * 60) + $remainingMinutes + floor($seconds / 60) + $free_session_time;

                                    $get_session_data->available_min = $available_min; //in munite
                                    $get_session_data->save();
                                }




                            ///notification 
                            $title = __('alert.session_notification.session_request_n_title',['user'=>$user_d->full_name ?? 'Unknown']);//$user_d->name ?? 'Unknown';
                            $body = __('alert.session_notification.session_request_n_body',['mode_of_session'=>$mode_of_session]);//'Wants to connect you with the '. $mode_of_session;
                            $this->user_to_astrologer($astro_d->firebase_token,$title,$body,'','Session',$timing,$get_session_data); //notification

                            if ($get_session_data) {
                                return response()->json(['response' => true, 'message' => __('message.session_new'), 'data' => $get_session_data,'time'=>$timing], 200);
                            } else {
                                return response()->json(['response' => false, 'message' => __('message.something_went_wrong'), 'data' => []], 500);
                            }
                        } else {
                            return response()->json(['response' => false, 'message' => __('message.insaficient_bal'), 'data' => []], 200);
                        }
                    
            }
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage(), 'data' => []], 500);
        }
    }

    #  SESSION TIME OUT
    /*
    public function sessionTimeout(Request $request)
    {
        $user_id = Auth::user()->id;
        // dd($user_id);
        $session_id = $request->session_id;

            $sql = SessionAstrologer::where(['id' => $session_id, 'user_id' => $user_id]);
            $get_session_data = $sql->first();
            if ($get_session_data) {
                $free_session_time = $get_session_data->free_minute;
                $service_rate = $get_session_data->service_rate;
                $userWalletBalnce = SessionAstrologer::walletBalanceCheck($user_id);
                $timeOfSession = round($userWalletBalnce / $service_rate);
                // dd($timeOfSession);
                $hours = floor($timeOfSession / 60);
                $remainingMinutes = floor($timeOfSession % 60);
                $seconds = round(($timeOfSession - floor($timeOfSession)) * 60);

                $hrs = str_pad($hours, 2, '0', STR_PAD_LEFT);
                $min = str_pad($remainingMinutes, 2, '0', STR_PAD_LEFT);
                $sec = str_pad($seconds, 2, '0', STR_PAD_LEFT);
                $totalMin = $min + $free_session_time;

                $total_timing = $hrs . ':' . $totalMin . ':' . $sec;
                $data = ['free_minute' => $free_session_time, 'total_minute' => $total_timing];
                return response()->json(['response' => true, 'message' => 'Session timeout', 'data' => $data], 200);
            } else {
                return response()->json(['response' => false, 'message' => 'Right session id select', 'data' => ""], 200);
            }
    }
    */

    # ACTIVE USER FOE SESSION
    /*
    public function activeUser(Request $request)
    {
        $user_id = Auth::user()->id;
            $session_id  = $request->session_id;
            $user_active = $request->user_active === '1' ? '1' : '0';

            $add_session = SessionAstrologer::where('id', $session_id)->where('session_status', '0')->first();
            if ($add_session) {
                $add_session->user_active = $user_active;
                $add_session->update();
                return response()->json(['response' => true, 'message' => 'User active for session', 'data' => ''], 200);
            } else {
                return response()->json(['response' => false, 'message' => 'Right session id select', 'data' => ""], 400);
            }
        
    }
    */


    #  ACTIVE ASTROLOGER FOE SESSION
    /*
    public function activeAstrologer(Request $request)
    {
        $user_id = Auth::user()->id;
        $user_role = Auth::user()->role;
        $user_status = Auth::user()->status;
        $blocked_by_admin = Auth::user()->blocked_by_admin;
        if ($blocked_by_admin === '0' && $user_status === '1') {
            if ($user_role === 'astrologer') {
                $session_id  = $request->session_id;
                $astrologer_active = $request->astrologer_active === '1' ? '1' : '0';
                $add_session = SessionAstrologer::where('id', $session_id)->where('session_status', '0')->first();

                if ($add_session) {
                    $add_session->astrologer_active = $astrologer_active;
                    $add_session->update();
                    return response()->json(['response' => true, 'message' => 'Astrologer active for session', 'data' => ''], 200);
                } else {
                    return response()->json(['response' => false, 'message' => 'Right session id select', 'data' => ""], 400);
                }
            } else {
                return response()->json(['response' => false, 'message' => 'You are not a astrologer', 'data' => []], 404);
            }
        } else {
            return response()->json(['response' => false, 'message' => 'You are blocked by admin', 'data' => []], 403);
        }
    }
    */

    public function sessionCancel (Request $request) {
        try {
            $astro_id = Auth::user()->id;
            $request->validate([
                'session_id' => 'required'
            ]);
            $session_id = $request->session_id;
            $data = SessionAstrologer::where(['session_status'=>1])->with('user','astrologer','share_birth_details')->findOrFail($session_id);

            foreach ($data->astrologer->astrologer_specializations as $specialization) {
                $spc[] =  $specialization->specialization->specializations_name;
            }
            $data->astrologer->specialization = implode(',',$spc);

            $user_firebase_token = $data->user->firebase_token;
            $astrologer_firebase_token = $data->astrologer->firebase_token;

            $data->session_status = '3';
            $data->save();

            $title = __('alert.session_notification.session_cancel_n_title');//'Astrologer Accept the session';
            $body = __('alert.session_notification.session_cancel_n_body');//'Call Start';
            // dd($data->user->firebase_token);
            $return = $this->astrloger_to_user($user_firebase_token,$title,$body,'','Session','',$data); //notification
            return response()->json(['response'=>true,'message'=>__('message.cancel_request'),'data'=>$data],200);

        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }

    # SESSION STARTING DATE & TIME
    public function sessionStartingDateTime(Request $request)
    {
        $astro_id = Auth::user()->id;

        try {
            $validate = Validator::make($request->all(), [
                'session_id' => 'required',
            ]);
            if ($validate->fails()) {
                return response()->json(['response' => false, 'message' => $validate->errors(), 'data' => []], 422);
            } else {
                
                $session_details = SessionAstrologer::where('id', $request->session_id)->where('session_status', '0')->count();
                if ($session_details > 0) {
                    $session_id  = $request->session_id;

                    $update_status = SessionAstrologer::update_session_status($session_id);
                    // dd($update_status);
                    if ($update_status === true) {

                        $data = SessionAstrologer::with('user','astrologer','share_birth_details')->findOrFail($session_id);

                        foreach ($data->astrologer->astrologer_specializations as $specialization) {
                            $spc[] =  $specialization->specialization->specializations_name;
                        }
                        $data->astrologer->specialization = implode(',',$spc);

                        $user_firebase_token = $data->user->firebase_token;
                        $astrologer_firebase_token = $data->astrologer->firebase_token;

                        $title = __('alert.session_notification.session_accept_n_title');//'Astrologer Accept the session';
                        $body = __('alert.session_notification.session_accept_n_body');//'Call Start';
                        // dd($data->user->firebase_token);
                        $this->astrloger_to_user($user_firebase_token,$title,$body,'','Session','',$data); //notification

                        //Dashboard Event
                        $this->graph_update();

                        return response()->json(['response' => true, 'message' => __('message.session_started'), 'data' => $data], 200);
                    } else if ($update_status === false) {
                        return response()->json(['response' => false, 'message' => __('message.user_not_active'), 'data' => []], 500);
                    }
                } else {
                    return response()->json(['response' => false, 'message' => __('message.cannot_join_call'), 'data' => []], 500);
                }
               
            }
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage(), 'data' => []], 500);
        }
        
    }


    # SESSION ENDING DATE & TIME
    public function sessionEndingDateTime(Request $request)
    {
        $user_id = Auth::user()->id;
        $user_role = Auth::user()->role;
        $user_status = Auth::user()->status;
        $blocked_by_admin = Auth::user()->blocked_by_admin;
        try {
            $validate = Validator::make($request->all(), [
                'session_id' => 'required',
            ]);
            if ($validate->fails()) {
                return response()->json(['response' => false, 'message' => $validate->errors(), 'data' => []], 422);
            } else {
                
                    if ($user_role === 'user' ||  $user_role === 'astrologer') {
                        $session_details = SessionAstrologer::where('id', $request->session_id)->where('session_status', '1')->count();
                        if ($session_details > 0) {
                            $session_id  = $request->session_id;
                            $data = [
                                'sesstion_id' => $session_id
                            ];
                            
                            $update_status = SessionAstrologer::update_session_status_complete($data);
                            if ($update_status === true) {

                                $data = SessionAstrologer::with('user','astrologer','share_birth_details')->findOrFail($session_id);
                                foreach ($data->astrologer->astrologer_specializations as $specialization) {
                                    $spc[] =  $specialization->specialization->specializations_name;
                                }
                                $data->astrologer->specialization = implode(',',$spc);
                                // $data->astrologer->specification($data->user->id);
                                $data['userWallet'] = Wallet::where(['user_id'=>$data->user->id])->first();
                                $user_firebase_token = $data->user->firebase_token;
                                $astrologer_firebase_token = $data->astrologer->firebase_token;

                                $title = __('alert.session_notification.session_end_n_title');
                                $body = __('alert.session_notification.session_end_n_body');
                                // dd($data->user->firebase_token);
                                $this->bothGetMessage($user_firebase_token,$astrologer_firebase_token,$title,$body,'','Session End','',$data); //notification

                                //Dashboard Event
                                $this->graph_update();

                                return response()->json(['response' => true, 'message' => __('message.session_end'), 'data' => $data], 200);
                            } else if ($update_status === false) {
                                return response()->json(['response' => false, 'message' => __('message.not_active'), 'data' => []], 500);
                            }
                        } else {
                            return response()->json(['response' => false, 'message' => __('message.invalid_session'), 'data' => ""], 200);
                        }
                    }
                
            }
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage(), 'data' => []], 500);
        }
    }

    #feedback string 
    public function feedback_string (Request $request) {
        try {
            $data = [];
            $data = CustomerFeedback::where(['status'=>'1'])->get();
            if ($data) {
                return response()->json(['response'=>true,'message'=>__('message.data'),'data'=>$data]);
            } else {
                return response()->json(['response'=>false,'message'=>__('message.no_data_found'),'data'=>$data]);
            }
        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()]);
        }
    }

    # CUSTOMER FEEDBACK FORM
    public function addCustomerFeedbackForm(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $user_role = Auth::user()->role;
            $blocked_by_admin = Auth::user()->blocked_by_admin;

                    $validator = Validator::make($request->all(), [
                        'astrologer_id' => 'required',
                        'customer_feedback_id' => 'nullable',
                        'session_id' => 'required',
                        'feedback' => 'nullable',
                        'rating' => 'nullable',
                    ]);

                    if ($validator->fails()) {
                        return response()->json(['response' => false, 'message' => $validator->errors()], 400);
                    } else {
                        $sql = User::where(['id' => $request->astrologer_id, 'role' => 'astrologer']);
                        $user_count = $sql->count();
                        //dd($user_count);
                        if ($user_count > 0) {
                            $astrologer_name = $sql->value('display_name');
                            $customer_feedback_id = $request->customer_feedback_id ?? null;
                            $feedback = $request->feedback ?? null;
                            $rating = $request->rating ?? null;

                            $addFeedback = new CustomerFeedbackForm();
                            $addFeedback->user_id = $user_id;
                            $addFeedback->astrologer_id = $request->astrologer_id;
                            $addFeedback->session_id = $request->session_id;
                            $addFeedback->astrologer_name = $astrologer_name;
                            $addFeedback->customer_feedback_id = $customer_feedback_id;
                            $addFeedback->feedback = $feedback;
                            $addFeedback->rating = $rating;
                            $addFeedback->save();

                            $avg_rating = CustomerFeedbackForm::where(['astrologer_id' => $request->astrologer_id])->avg('rating');
                            $average_rating = number_format($avg_rating, 1);

                            $astrologerUpdate = AstrologerDetails::where('user_id', $request->astrologer_id)->first();
                            $astrologerUpdate->rating = $average_rating;
                            $astrologerUpdate->update();

                            return response()->json(['response' => true, 'message' => __('message.feedback_added_successfully'), 'data' => ''], 200);
                        } else {
                            return response()->json(['response' => false, 'message' => __('message.astrologer_not_found'), 'data' => ''], 404);
                        }
                    }
                
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }


    public function submitFeedbackFormAstrologer (Request $request) {
        try {
            $astrologer_id = Auth::user()->id;
            $user_role = Auth::user()->role;
            $blocked_by_admin = Auth::user()->blocked_by_admin;

            $request->validate([
                'user_id' => 'required',
                'session_id' => 'required',
                'feedback' => 'nullable',
                'rating' => 'nullable'
            ]);
            $create = AstrologerFeedbackForm::create([
                'astrologer_id'=>$astrologer_id,
                'user_id'=>$request->user_id,
                'session_id'=>$request->session_id,
                'feedback'=>$request->feedback,
                'rating'=>$request->rating
            ]);
            if ($create) {
                return response()->json(['response'=>true,'message'=>__('message.feedback_added_successfully')],200);
            } else {
                return response()->json(['response'=>false,'message'=>__('message.something_went_wrong')],500);
            }
        } catch(\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }


    public function session_history (Request $request) {
        try {
            $astrologer_id = Auth::user()->id;
            $data = SessionAstrologer::where(['astrologer_id'=>$astrologer_id])->with('user','astrologer','share_birth_details')->orderby('id','desc')->paginate();
            return response()->json(['response'=>true,'message'=>__('message.session_data'),'data'=>$data],200);

        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }



}
