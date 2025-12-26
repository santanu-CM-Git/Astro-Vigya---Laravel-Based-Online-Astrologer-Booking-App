<?php

namespace App\Http\Controllers\Api\Astrologer;

use App\Events\AstrologerStatusUpdated;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Astrologer\{AstrologerDetails, AstrologerSpecializations, AstrologerCertification, AstrologerLanguage, AstrologerBankDetails, AstrologerRemediesService, Withdrawal};
use App\Models\Astrologer\{YearOfExprience, Specializations, Language, GovermentProof, AddressProof, AstrologerService, AstrologerPlateformFee,MinimumWithdrawalAmount};
use App\Models\Puja\{Puja,PujaDates, PujaBooking};
use Illuminate\Support\Facades\Storage;
use App\Models\API\{AstrologerView, AstrologerSpecializationView};
use App\Models\User\{OnlinePujaBooking, SessionAstrologer, CustomerFeedbackForm, Tax, FreeSessionTime};
use DateTime;
use Carbon\Carbon;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Factory;
use App\BroadcastingTrait;

use Illuminate\Support\Facades\Log;

use function PHPSTORM_META\type;

class AstrologerController extends Controller
{
    use BroadcastingTrait;




    # YEAR OF EXPRIENCE
    public function yearOfExprience()
    {
        $yoe = [];
        $yoe = YearOfExprience::select('id', 'expriences_years')->where('status', '1')->get();
        return response()->json(['response' => true, 'message' => __('message.yop_list'), 'data' => $yoe], 200);
    }

    # SPECIALIZATION LIST
    public function specialization()
    {
        $spe = [];
        $spe = Specializations::where('status', '1')->select('id', 'specializations_name as name')->get();
        return response()->json(['response' => true, 'message' => __('message.specialization_list'), 'data' => $spe], 200);
    }

    # LANGUAGE LIST
    public function language()
    {
        $lang = [];
        $lang = Language::where('status', '1')->select('id', 'lang_name as name')->get();
        return response()->json(['response' => true, 'message' => __('message.languages_list'), 'data' => $lang], 200);
    }

    # GOVERNMENT ID PROOF LIST
    public function government_proof()
    {
        $govt = [];
        $govt = GovermentProof::where('status', '1')->select('id', 'govt_proof_name')->get();
        return response()->json(['response' => true, 'message' => __('message.government_proof'), 'data' => $govt], 200);
    }

    # ADDRESS PROOF LIST
    public function address_proof()
    {
        $address = [];
        $address = AddressProof::where('status', '1')->select('id', 'address_proof_name')->get();
        return response()->json(['response' => true, 'message' => __('message.address_proof'), 'data' => $address], 200);
    }


    # REGISTATION FIRST (ADD , UPDATE & FETCH)
    public function astrologerRegistrationFirst(Request $request)
    {
        
        try {

            $user_id = Auth::user()->id;
            $method = $request->method();
            
                    //get
                    if ($method === 'GET') {
                        $astrologerDetails = User::find($user_id);
                        $astrologerDetails['blocked_by_admin'] = $astrologerDetails->blocked_by_admin === '0' ? false : true;
                        return response()->json(['response' => true, 'message' => __('message.astrologer_profile'), 'data' => $astrologerDetails], 200);
                    } 
                    //post
                    else if ($method === 'POST') {

                        $request->validate([
                            'email' => 'required|email',
                            'mobile' => 'required|integer',
                            'full_name'=>'required|string:255',
                            'display_name'=> 'required|string:100',
                            'gender'=> 'required|string:20',
                            'dob' => 'required',
                            'profile_pic' => 'required|image'
                        ]);


                        $updateUser = User::where(['id' => $user_id])->first();
                        $full_name = $request->full_name ?? $updateUser->full_name;
                        $display_name = $request->display_name ?? $updateUser->display_name;
                        $mobile = $request->mobile ?? $updateUser->mobile;
                        $gender = $request->gender ?? $updateUser->gender;
                        $dob = $request->dob ?? $updateUser->dob;
                        $email = $request->email ?? $updateUser->email;
                        $profile_pic = $updateUser->profile_pic;
                        
                        if ($request->hasFile('profile_pic')) {
                            $profile_pic = time() . '.' . $request->profile_pic->extension();
                            $request->file('profile_pic')->storeAs('public/profile_pic', $profile_pic);
                            $updateUser->profile_pic = $profile_pic;
                          } else {

                          }
                        
                        $updateUser->full_name     = $full_name;
                        $updateUser->display_name  = $display_name;
                        $updateUser->mobile        = $mobile;
                        $updateUser->gender        = $gender;
                        $updateUser->dob           = $dob;
                        $updateUser->email         = $email;
                        $updateUser->profile_pic   = $profile_pic;
                        $updateUser->status        = '0';
                        $updateUser->update();

                        $data = User::find($updateUser->id);
                        // $data->profile_pic = asset('storage/profile_pic/'.$data->profile_pic);

                        return response()->json(['response' => true, 'message' => __('message.astrologer_profile_update'), 'data' => $data], 200);
                    }
                
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }


    # REGISTATION SECOND (ADD , UPDATE & FETCH)
    public function astrologerRegistrationSecond(Request $request)
{
    try {
        $user_id = Auth::user()->id;
        $method = $request->method();
        $user_status = Auth::user()->status;

        $sql = AstrologerDetails::with('user')->where('user_id', $user_id);

        if (in_array($user_status, ['0', '1', '3'])) {

            // GET Request - Retrieve astrologer details
            if ($method === 'GET') {
                $astrologerDetails = $sql->first();
                if ($astrologerDetails) {
                    $astrologer_details = AstrologerView::astrologerDetails($user_id);
                    return response()->json(['response' => true, 'message' =>  __('message.astrologer_profile'), 'data' => $astrologer_details], 200);
                } else {
                    $allAstrologerDetails = User::find($user_id);
                    return response()->json(['response' => true, 'message' =>  __('message.astrologer_profile'), 'data' => $allAstrologerDetails], 200);
                }
            }
            // POST Request - Update or create astrologer details
            elseif ($method === 'POST') {
                $user_count = $sql->count();

                // Validator with conditional fields
                $validator = Validator::make($request->all(), [
                    'year_of_experience' => $user_count == 0 ? 'required' : 'nullable',
                    'specializations' => $user_count == 0 ? 'required' : 'nullable',
                    'certificate' => $user_count == 0 ? 'nullable' : 'nullable',
                    'languages' => $user_count == 0 ? 'required' : 'nullable',
                    'short_bio' => $user_count == 0 ? 'required' : 'nullable',
                ]);

                if ($validator->fails()) {
                    return response()->json(['response' => false, 'message' => 'Validation error :' . $validator->errors(), 'data' => ''], 403);
                }

                $nextAstroId = $this->getNextAstroId();
                $customAstroId = $this->generateCustomId($nextAstroId);
                $year_of_experience = $request->year_of_experience ?? null;
                $short_bio = $request->short_bio ?? null;

                // Use `firstOrNew` to get the astrologer record, or create a new one
                $addAstrologer = $sql->firstOrNew(['user_id' => $user_id]);
                $addAstrologer->astrologer_id = $customAstroId;
                $addAstrologer->year_of_experience = $year_of_experience;
                $addAstrologer->short_bio = $short_bio;

                // Handle specializations and languages
                $specializations_arr = explode(',', $request->specializations);
                $languages_arr = explode(',', $request->languages);

                // Save specializations and languages
                $specializations = AstrologerSpecializations::saveAstrologerSpecializations($specializations_arr, $user_id);
                $languages = AstrologerLanguage::saveAstrologerLanguage($languages_arr, $user_id);

                // Handle certifications
                if ($request->has('certificate')) {
                    $certificates = $request->input('certificate');
                    foreach ($certificates as $index => $certificate) {
                        $certification_name = $certificate['certification_name'] ?? null;
                        if ($request->hasFile("certificate.$index.certification_pic")) {
                            $image = $request->file("certificate.$index.certification_pic");
                            $imageName = date('Y-m-d-H-i-s') . rand(1000, 9999) . '.' . $image->getClientOriginalExtension();
                            $image->storeAs('public/document/certification', $imageName);
                            $certification_pic = $imageName;

                            // Save certification
                            AstrologerCertification::create([
                                'user_id' => $user_id,
                                'certification_name' => $certification_name,
                                'certification_pic' => $certification_pic
                            ]);
                        }
                    }
                }

                // Save the astrologer details with specializations and languages
                $addAstrologer->language = json_encode($languages);
                $addAstrologer->specialization = json_encode($specializations);
                $addAstrologer->save(); // Save the new or updated record

                // Update user status
                $updateUser = User::where(['id' => $user_id])->first();
                $updateUser->status = '0';
                $updateUser->save();

                // Retrieve and return astrologer details
                $astrologer_details = AstrologerView::astrologerDetails($user_id);
                return response()->json(['response' => true, 'message' =>  __('message.astrologer_profile_update'), 'data' => $astrologer_details], 200);
            }
            // If request method is invalid
            else {
                return response()->json(['response' => false, 'message' => __('message.astrologer_not_valid')], 404);
            }
        } else {
            return response()->json(['response' => false, 'message' => __('message.astrologer_not_approved'), 'data' => []], 403);
        }
    } catch (\Exception $e) {
        return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
    }
}




    # REGISTRATION THIRD (ADD , UPDATE & FETCH)
    public function astrologerRegistrationThird(Request $request)
    {
        //dd($request->all());
        $user_id = Auth::user()->id;
        $method = $request->method();

        try {
                    //get
                    if ($method === 'GET') {
                        $astrologer_details = AstrologerView::astrologerDetails($user_id);
                        return response()->json(['response' => true, 'message' => __('message.astrologer_profile'), 'data' => $astrologer_details], 200);
                    }
                    
                    //post
                    else if ($method === 'POST') {
                        $validator = Validator::make($request->all(), [
                            'goverment_id'           => 'nullable',
                            'goverment_id_proof_pic' => 'nullable|mimes:jpg,jpeg,png,webp',
                            'address_proof_id'       => 'nullable',
                            'address_proof_pic'      => 'nullable|mimes:jpg,jpeg,png,webp',
                            'facebook_link'          => 'nullable',
                            'instagram_link'         => 'nullable',
                            'linkedin_link'          => 'nullable',
                            'youtube_link'           => 'nullable',
                        ]);

                        if ($validator->fails()) {
                            return response()->json(['response' => false, 'message' => 'Validation error :' . '' . $validator->errors(), 'data' => ''], 403);
                        } else {
                            $sql = AstrologerDetails::where('user_id', $user_id);
                            $updateAstrologer = $sql->first();


                            # Government Id Proof
                            if ($request->hasFile('goverment_id_proof_pic')) {
                                if ($updateAstrologer->goverment_id_proof_pic && Storage::exists('public/document/government/' . $updateAstrologer->goverment_id_proof_pic)) {
                                    Storage::delete('public/document/government/' . $updateAstrologer->goverment_id_proof_pic);
                                }

                                $image = $request->file('goverment_id_proof_pic');
                                $govt_image = date('Y-m-d-H-i-s') . rand(1000, 9999);
                                $ext =  $image->getClientOriginalExtension();
                                $image->storeAs('public/document/government', $govt_image);
                                $government_pic = $govt_image;
                            } else {
                                $government_pic = $updateAstrologer->goverment_id_proof_pic;
                            }

                            # Address Id Proof
                            if ($request->hasFile('address_proof_pic')) {
                                if ($updateAstrologer->goverment_id_proof_pic && Storage::exists('public/document/address/' . $updateAstrologer->address_proof_pic)) {
                                    Storage::delete('public/document/address/' . $updateAstrologer->address_proof_pic);
                                }

                                $image1 = $request->file('address_proof_pic');
                                $address_image = date('Y-m-d-H-i-s') . rand(1000, 9999);
                                $ext =  $image->getClientOriginalExtension();
                                $image1->storeAs('public/document/address', $address_image);
                                $address_pic = $address_image;
                            } else {
                                $address_pic = $updateAstrologer->address_proof_pic;
                            }

                            $goverment_id = $request->goverment_id  ?? $updateAstrologer->goverment_id;
                            $address_proof_id = $request->address_proof_id  ?? $updateAstrologer->address_proof_id;
                            $facebook_link = $request->facebook_link  ?? $updateAstrologer->facebook_link;
                            $instragram_link = $request->instragram_link  ?? $updateAstrologer->instragram_link;
                            $linkedin_link = $request->linkedin_link  ?? $updateAstrologer->linkedin_link;
                            $youtube_link = $request->youtube_link  ?? $updateAstrologer->youtube_link;
                            $session_for_free = $request->session_for_free  ?? '1';
                            $plateform_fees = $request->plateform_fees  ?? '1';

                            $updateAstrologer->goverment_id           = $goverment_id;
                            $updateAstrologer->goverment_id_proof_pic = $government_pic;
                            $updateAstrologer->address_proof_id       = $address_proof_id;
                            $updateAstrologer->address_proof_pic      = $address_pic;
                            $updateAstrologer->facebook_link          = $facebook_link;
                            $updateAstrologer->instragram_link        = $instragram_link;
                            $updateAstrologer->linkedin_link          = $linkedin_link;
                            $updateAstrologer->youtube_link           = $youtube_link;
                            $updateAstrologer->session_for_free       = $session_for_free;
                            $updateAstrologer->plateform_fees         = $plateform_fees;
                            $updateAstrologer->update();

                            $updateUser = User::where(['id' => $user_id])->first();
                            $updateUser->status = '0';
                            $updateUser->update();

                            $astrologer_details = AstrologerView::astrologerDetails($user_id);

                            return response()->json(['response' => true, 'message' => __('message.astrologer_profile_update'), 'data' => $astrologer_details], 200);
                        }
                    } else {
                        return response()->json(['response' => false, 'message' => __('message.astrologer_not_valid')], 404);
                    }
                
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }


    public function profile (Request $request) {
     
        try{

            $astro_id = Auth::user()->id;
            
            $user = User::where(['id'=>$astro_id])->first();
            $user_dtl = AstrologerView::astrologerDetails($user->id);
            return response()->json(['response'=>true,'message'=>__('message.astrologer_profile'),'data'=>$user_dtl],200);

        } catch(\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }



    # ASTROLOGER ONLINE OR OFFLINE
    public function astrologerOnlineOffline(Request $request)
    {
        try {
            $user_id = Auth::user()->id;

                $validator = Validator::make($request->all(), [
                    'online_offline' => 'required',
                ]);

                if ($validator->fails()) {
                    return response()->json(['response' => false, 'message' => $validator->errors(), 'data' => ''], 422);
                } else {
                    $active_time = Carbon::now();
                    $sql = AstrologerDetails::where('user_id', $user_id);
                    $updateAstrologer = $sql->first();
                    $updateAstrologer->active_status = $request->online_offline;
                    $updateAstrologer->active_time = $active_time;
                    $updateAstrologer->update();

                    $this->graph_update();

                    return response()->json(['response' => true, 'message' => __('message.astrologer_status_update')], 200);
                }
            
        } catch (\Exception $e) {
        }
    }

    # SRVICE (ADD , FETCH ,UPDATE )
    public function astrolgerService(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $method = $request->method();

                if ($method === 'POST') {
                    $request->validate([
                        'rate_price' => 'required'
                    ]);
                    // dd(count($request->remedies));
                    #service delete.
                    AstrologerService::where(['user_id'=>$user_id])->delete();
                    #service Astrology price Set.
                    AstrologerService::create(['user_id'=>$user_id,'consultation'=>'Astrology','rate_price'=>$request->rate_price]);
                    #Other Remedies service Add Here.
                    if (isset($request->remedies) && count($request->remedies)>0) {
                        foreach ($request->remedies as $val) {
                            $astrologer_name = Puja::where(['id'=>$val['puja_id']])->value('name');
                            AstrologerService::create([
                                'user_id' => $user_id,
                                'consultation' => $val['puja_id'],
                                'rate_price' => $val['consultation_cost'],
                                'remedies_service' => '1',
                            ]);
                        }
                    }
                    return response()->json(['response' => true, 'message' => __('message.astrologer_service_update'), 'data' => ""], 200);
                    
                } else if ($method === 'GET') {
                    $astrology = AstrologerService::where(['user_id'=>$user_id])->where('remedies_service','0')->first();
                    
                    $remedies = AstrologerService::where(['user_id'=>$user_id])->where('remedies_service','1')->with('consultation')->get();
                    return response()->json(['response' => true, 'message' => __('message.astrologer_service'),'astrology'=>$astrology, 'data' => $remedies], 200);

                } else {
                    return response()->json(['response' => false, 'message' => __('message.astrologer_not_valid'), 'data' => ''], 401);
                }
            
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }



    # BANK ACCOUNT DETAILS (ADD)
    public function bank_details_update(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $user_role = Auth::user()->role;
            $user_status = Auth::user()->status;
            $blocked_by_admin = Auth::user()->blocked_by_admin;

            if ($request->method()=='GET') {
                $bank_accDetails = AstrologerBankDetails::where('user_id', $user_id)->first();
                return response(['response'=>true,'message'=> __('message.astrologer_bank_details'),'data'=>$bank_accDetails],200);

            } else if ($request->method()=='POST') {
                $validator = Validator::make($request->all(), [
                    'full_name' => 'required',
                    'bank_name' => 'required',
                    'account_number' => 'required',
                    'ifsc_code' => 'required',
                    'upi_id' => 'required',
                ]);
    
                if ($validator->fails()) {
                    return response()->json(['response' => false, 'message' => $validator->errors(), 'data' => ''], 422);
                } else {
                    if ($blocked_by_admin === '0' && $user_status === '1') {
                        if ($user_role === 'astrologer') {
                            $bank_accDetails = AstrologerBankDetails::where('user_id', $user_id)->first();
                            if ($bank_accDetails) {
                                
                                // update
                                $bank_accDetails->full_name  = $request->full_name;
                                $bank_accDetails->bank_name  = $request->bank_name;
                                $bank_accDetails->account_number = $request->account_number;
                                $bank_accDetails->ifsc_code  = $request->ifsc_code;
                                $bank_accDetails->upi_id  = $request->upi_id;
                                $bank_accDetails->update();
    
                                return response()->json(['response' => true, 'message' => __('message.astrologer_bank_update'), 'data' => $bank_accDetails], 200);
                                
                            } else {
                                
                                // add
                                $bankDetails = new AstrologerBankDetails;
                                $bankDetails->user_id  = $user_id;
                                $bankDetails->full_name  = $request->full_name;
                                $bankDetails->bank_name  = $request->bank_name;
                                $bankDetails->account_number = $request->account_number;
                                $bankDetails->ifsc_code  = $request->ifsc_code;
                                $bankDetails->upi_id  = $request->upi_id;
                                $bankDetails->save();
    
                                return response()->json(['response' => true, 'message' => __('message.astrologer_bank_update'), 'data' => $bankDetails], 200);
                            }
                        } else {
                            return response()->json(['response' => false, 'message' => __('message.astrologer_not_valid'), 'data' => []], 200);
                        }
                    } else {
                        return response()->json(['response' => false, 'message' => __('message.astrologer_not_approved'), 'data' => []], 403);
                    }
                }
            } 

            
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }


    # CALL OR CHAT AVAILABLE (UPDATE)
    public function updateCallOrChatAvailability(Request $request)
    {
        try {
            $user_id = Auth::user()->id;

            $astrologer = AstrologerDetails::where(['user_id' => $user_id])->first();

                    $call_consultancy = $request->call_consultancy ?? $astrologer->call_consultancy;
                    $chat_consultancy = $request->chat_consultancy ?? $astrologer->chat_consultancy;

                    $astrologer->call_consultancy = $call_consultancy;
                    $astrologer->chat_consultancy = $chat_consultancy;
                    $astrologer->update();

                    return response()->json(['response' => true, 'message' => __('message.astrologer_availability_update'), 'data' => $astrologer], 200);
               
        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }


    # ALL ASTROLOGY LISTS
    public function astrologerAllAstrologyLists()
    {
        $user_id = Auth::user()->id;
        $user_role = Auth::user()->role;
        $session_data = array();
        $user_status = Auth::user()->status;
        $blocked_by_admin = Auth::user()->blocked_by_admin;

        if ($blocked_by_admin === '0' || $user_status === '1') {
            if ($user_role === 'astrologer') {
                $sessionList = SessionAstrologer::where('astrologer_id', $user_id)->select('id', 'user_id', 'astrologer_id', 'total_session_time', 'created_at', 'total_price')
                    ->whereIn('session_status', ['1', '2'])->orderBy('id','desc')->get();
                if ($sessionList) {
                    foreach ($sessionList as $session) {

                        $date = DateTime::createFromFormat('Y-m-d H:i:s', $session->created_at);
                        $booking_date = $date->format('d F Y');
                        $dateTime = new DateTime($session->created_at);
                        $booking_time = $dateTime->format('h:i A');
                        $user_details = User::find($session->user_id);

                        $session_data[] = [
                            'session_id' => $session->id,
                            'user_id' => $session->user_id,
                            'user_name' => $user_details->full_name,
                            'astrologer_id' => $session->astrologer_id,
                            'profile_img' => $user_details->profile_pic,
                            'total_session_time' => round($this->timeToMinutes($session->total_session_time)) . ' minutes',
                            'date' => $booking_date . ',' . $booking_time,
                            'total_price' => $session->total_price
                        ];
                    }

                    return response()->json(['response' => true, 'message' => __('message.astrology_list'), 'data' => $session_data], 200);
                } else {
                    return response()->json(['response' => false, 'message' => __('message.no_data_found'), 'data' => []], 404);
                }
            } else {
                return response()->json(['response' => false, 'message' => __('message.astrologer_not_valid'), 'data' => []], 404);
            }
        } else {
            return response()->json(['response' => false, 'message' => __('message.astrologer_not_approved'), 'data' => []], 403);
        }
    }

    # ASTROLOGY DETAILS
    public function astrologyDetails($seesion_id)
    {
        $user_id = Auth::user()->id;

        $user_role = Auth::user()->role;
        $user_status = Auth::user()->status;
        $blocked_by_admin = Auth::user()->blocked_by_admin;

        if ($blocked_by_admin === '0' && $user_status === '1') {
            if ($user_role === 'astrologer') {
                $session_details = SessionAstrologer::where('astrologer_id', $user_id)->select('id', 'user_id', 'astrologer_id', 'total_session_time', 'created_at', 'total_price')
                    ->whereIn('session_status', ['1', '2'])->where('id', $seesion_id)->first();
                if ($session_details) {
                    $date = DateTime::createFromFormat('Y-m-d H:i:s', $session_details->created_at);
                    $booking_date = $date->format('d F Y');
                    $dateTime = new DateTime($session_details->created_at);
                    $booking_time = $dateTime->format('h:i A');
                    $user_details = User::find($session_details->user_id);

                    $tax = AstrologerPlateformFee::where('user_id', $user_id)->value('fees_value');
                    $plateform_fee = ($session_details->total_price * $tax);
                    $net_earnings = $session_details->total_price - $plateform_fee;


                    $session_data = [
                        'session_id' => $session_details->id,
                        'user_id' => $session_details->user_id,
                        'user_name' => $session_details->full_name,
                        'astrologer_id' => $session_details->astrologer_id,
                        'profile_img' => $user_details->profile_pic,
                        'astrologer_id' => $session_details->astrologer_id,
                        'total_session_time' => round($this->timeToMinutes($session_details->total_session_time)) . ' minutes',
                        'date' => $booking_date . ',' . $booking_time,
                        'gross_earring' => $session_details->total_price,
                        'plateform_fee' => number_format($plateform_fee, 2),
                        'net_earnings' => number_format($net_earnings, 2),
                    ];


                    return response()->json(['response' => true, 'message' => __('message.astrology_details'), 'data' => $session_data], 200);
                } else {
                    return response()->json(['response' => false, 'message' => __('message.no_data_found'), 'data' => []], 404);
                }
            } else {
                return response()->json(['response' => false, 'message' => __('message.astrologer_not_valid'), 'data' => []], 404);
            }
        } else {
            return response()->json(['response' => false, 'message' => __('message.astrologer_not_approved'), 'data' => []], 403);
        }
    }

    


    


    # ASTROLOGER WITHDRAWALS AMOUNT
    public function astrologerWithdrawalsRequest(Request $request)
    {
        $astrolger_id = Auth::user()->id;
        $method = $request->method();
        // dd($astrolger_id);
        if ($method=='GET') {

            $main = [];
            $sql = SessionAstrologer::select('cost','platform_commision')->where('astrologer_id', $astrolger_id);
            $session_details = $sql->get();

            //session
            $cost = $sql->sum('cost');
            $platform_commision = $sql->sum('platform_commision');
            $balance = $cost - $platform_commision;

            //puja
            $p_amount = PujaBooking::where(['astrologer_id'=>$astrolger_id])->with('transaction')->get()->pluck('transaction')->flatten()->sum('amount');
            $amount = $p_amount * 50/100;

            //withdrawal
            $withdrawal_amount = Withdrawal::where(['user_id'=>$astrolger_id])->sum('withdrawal_amount');
            $bal = $balance + $amount - $withdrawal_amount; 

            $main['available_amount'] = $bal;

            $main['bank_details'] = AstrologerBankDetails::where(['user_id'=>$astrolger_id])->first();

            return response()->json(['reponse'=>true,'message'=>__('message.available_amount'),'data'=>$main],200);
        } else {


            try {
                $validate = Validator::make($request->all(), [
                    'withdrawal_amount' => 'required',
                ]);

                if ($validate->fails()) {
                    return response()->json(['response' => false, 'message' => $validate->errors()->first(), 'data' => []], 422);
                } else {

                    $sql = SessionAstrologer::select('cost','platform_commision')->where('astrologer_id', $astrolger_id);
                    $session_details = $sql->get();

                    //session
                    $cost = $sql->sum('cost');
                    $platform_commision = $sql->sum('platform_commision');
                    $balance = $cost - $platform_commision;

                    //puja
                    $p_amount = PujaBooking::where(['astrologer_id'=>$astrolger_id])->with('transaction')->get()->pluck('transaction')->flatten()->sum('amount');
                    $amount = $p_amount * 50/100;

                    //withdrawal
                    $withdrawal_amount = Withdrawal::where(['user_id'=>$astrolger_id])->sum('withdrawal_amount');
                    $bal = $balance + $amount - $withdrawal_amount; 



                    // dd($main['available_amount']);
                     // Check if withdrawal amount is valid
                    if ($request->withdrawal_amount > $bal) {
                        return response()->json([
                            'response' => false,
                            'message' => __('message.insaficient_bal'),
                            'data' => []
                        ], 400);
                    }

                    // Create a new withdrawal record
                    $withdrawal = new Withdrawal();
                    $withdrawal->user_id = $astrolger_id;
                    $withdrawal->withdrawl_date = Carbon::now();
                    $withdrawal->withdrawal_amount = $request->withdrawal_amount;
                    $withdrawal->description = $request->input('description', '');
                    $withdrawal->status = '0';  // Pending status
                    $withdrawal->save();

                    return response()->json([
                        'response' => true,
                        'message' => __('message.withdrawal_request'),
                        'data' => $withdrawal
                    ], 200);
                    
                    if ($withdrawal) {
                        return response()->json(['response'=>true,'message'=>__('message.data'),'data'=>$withdrawal],500);
                    } else {
                        return response()->json(['response'=>false,'message'=>__('message.something_went_wrong')],500);
                    }
                }
            } catch (\Exception $e) {
                return response()->json(['response' => false, 'message' => $e->getMessage(), 'data' => []], 500);
            }
        }
        
    }


    public function astrologer_withdrawl_list (Request $request) {
        try{
            $astrologer_id = Auth::user()->id;
            $data = Withdrawal::where(['user_id'=>$astrologer_id])->orderBy('id','desc')->get();
            return response()->json(['response'=>false,'message'=>__('message.data'),'data'=>$data],200);
        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }


    public function astrologer_delete_account () {
        try {
            $astrologer_id = Auth::user()->id;
            $user = User::where(['id'=>$astrologer_id])->first();
            if ($user) {
                User::where('id',$astrologer_id)->update(['status'=>'4']);
                return response()->json(['response'=>true,'message'=>'Astrologer Deleted/Inactived Successfully'],200);
            } else {
                return response()->json(['response'=>true,'message'=>'No Data Found'],200);
            }
        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }

    #------------------------------------------------------------------------------------#


    # ASTROLOGER ID CREATION
    private function generateCustomId($id, $prefix = 'ASTRO-', $length = 4)
    {
        // Pad the number with leading zeros
        $paddedNumber = str_pad($id, $length, '0', STR_PAD_LEFT);
        // Return the custom ID with the prefix
        return $prefix . $paddedNumber;
    }


    # ASTROLOGER ID CREATION
    private function getNextAstroId()
    {
        // Get the last invoice record
        $lastInvoice = AstrologerDetails::orderBy('id', 'desc')->first();
        if (!$lastInvoice) {
            return 1;
        }
        return $lastInvoice->id + 1;
    }


        

    # MINUTE COVERT
    private function timeToMinutes($time)
    {
        list($hours, $minutes, $seconds) = explode(':', $time);
        return $hours * 60 + $minutes + $seconds / 60;
    }

    # MINUTE TO TIME CONVERT 
    private function minutesToTime($minutes)
    {
        $hours = floor($minutes / 60); // Calculate the number of hours
        $remainingMinutes = $minutes % 60; // Calculate the remaining minutes
        $seconds = 0; // Since the input is in minutes, seconds start at 0

        return sprintf('%02d:%02d:%02d', $hours, $remainingMinutes, $seconds);
    }

    public function noti () {

        $credentialsPath = base_path(env('FIREBASE_CREDENTIALS'));
        // dd($credentialsPath);
        $firebase = (new Factory)->withServiceAccount($credentialsPath);
        $messaging = $firebase->createMessaging();
    
        $message = CloudMessage::fromArray([
            'notification' => [
                'title' => 'Hello AstroVigya',
                'body' => 'Hello Subham',
            ],
            // 'data' => [
            //     'screen' => '',
            // ],
            // 'android' => [
            //     'priority' => 'high',
            //     'notification' => [
            //         'image'=> '',//'https://th-i.thgim.com/public/news/national/1flnfh/article68460471.ece/alternates/LANDSCAPE_1200/2024-07-12T061207Z_1704646941_RC2Y28A5H637_RTRMADP_3_INDIA-ELECTION-KEJRIWAL.JPG',
            //         // 'sound' => env('NOTIFICATION_SOUND', 'custom_sound.wav'),
            //         'defaultSound' => false,
            //         'channel_id' => 'patientapp_notify_ch1',
            //     ],
            // ],
            // 'apns' => [
            //     'payload' => [
            //         'aps' => [
            //             'sound' => 'default',
            //             'badge' => 2,
            //         ],
            //     ],
            // ],
            'token' => 'f2mi4NBER0eOxhXfNS-NME:APA91bH8uns_M2LqV-ukvMuD6CDRyWXWnXiipXzErASx8pzm2Ap-dqfNCuZdnhjehSFJcYqY97ljx07JrrSDYjesrcRJCFJ3L_mfzFIFIh8fh8WHn_W5iABW7e8rSpDEheo7qdBeYy8N',
            // 'token' => 'ckapIC6iQ5OQma62Kc8bWi:APA91bEGrhWxW7ENNIn5ALsPAyBUsLCYk2t3X0a8NaihepOzh09azhEl2gfYxD58nRyJ-_eFW2k1ZSiBbpPvgUdUoXlcEKK-YJzQwiwnBmqTIofvy2tMm8_9lag2D6rOVQq5w-rcdeZu'
        ]);
    
        try {
            $response = $messaging->send($message);
            Log::info('Notification Response: ' . json_encode($response));
        } catch (\Kreait\Firebase\Exception\MessagingException $e) {
            Log::error("Failed to send message: " . $e->getMessage());
        } catch (\Kreait\Firebase\Exception\FirebaseException $e) {
            Log::error("Firebase error: " . $e->getMessage());
        }
    }

    

}
