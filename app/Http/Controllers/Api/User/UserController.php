<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User\{CustomerFeedbackForm, WalletPricePackage, WalletRecharge, ShareBirthDetails, CustomerWalletRechargesDetails, Lead, Tax, SessionAstrologer};
use App\Models\API\{AstrologerView};
use App\Models\Astrologer\{AstrologerDetails};
use App\Models\{User,Setting, State};
use App\Models\Wallet\{RechargePackages,Wallet,Transactions};
use DateTime;
use Illuminate\Support\Facades\Storage;
use Razorpay\Api\Api;
use App\{FinancialTrait,UserTraits};


class UserController extends Controller
{
    use FinancialTrait, UserTraits;

    protected $RAZORPAY_KEY = 'rzp_test_GwHRJMGrMgQai7';
    protected $RAZORPAY_SECRET = 'xbg7aSNwyz7mOZz8yiVN6R2A';

    # ORDER ID GENERATED
    public function getOrderId(Request $request)
    {
        return $this->generate_order_id($request);
    }

    



    # USER PROFILE UPDATE
    public function personalInformationUpdate(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $method = $request->method();

                //get
                if ($method === 'GET') {
                    $user_details = User::with('user_free_min')->find($user_id);
                    // $profile_pic = asset('storage/profile_pic/' . $user_details->profile_pic);
                    // $user_details['profile_pic'] = $profile_pic;

                    // $user_details['remaining_minutes_status'] = $this->user_have_free_minute($user_id);
                    
                    return response()->json(['response' => true, 'message' => __('message.user_information'), 'data' => $user_details], 200);
                } 
                //post

                else if ($method === 'POST') {

                    $request->validate([
                        'email' => 'email',
                        'mobile' => 'integer',
                        'full_name'=>'required|string:255',
                        'gender'=> 'required|string:20',
                        'dob' => 'required',
                        'dot' => '',
                        'pob' => '',
                        'merital_status' => ''
                    ]);
                    $updateUser = User::find($user_id);
                    $email = $request->email ?? $updateUser->email;
                    $mobile = $request->mobile ?? $updateUser->mobile;
                    $full_name = $request->full_name ?? $updateUser->full_name;
                    $gender = $request->gender ?? $updateUser->gender;
                    $dob = $request->dob ?? $updateUser->dob;
                    $dot = $request->dot ?? $updateUser->dot;
                    $pob = $request->pob ?? $updateUser->pob;
                    $merital_status = $request->merital_status ?? $updateUser->merital_status;

                    

                    $updateUser->mobile = $mobile;
                    $updateUser->email = $email;
                    $updateUser->full_name = $full_name;
                    $updateUser->gender = $gender;
                    $updateUser->dob = $dob;
                    $updateUser->dot = $dot;
                    $updateUser->pob = $pob;
                    $updateUser->merital_status = $merital_status;
                    $updateUser->update();

                    $user_details = User::where('id', $updateUser->id)->first();

                    return response()->json(['response' => true, 'message' => __('message.user_profile_update'), 'data' => $user_details], 200);
                } else {
                    return response()->json(['response' => false, 'message' => __('message.request_error'), 'data' => []], 301);
                }
            
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage(), 'data' => []], 500);
        }
    }


    public function profile_pic_update (Request $request) {
        try {
            $user_id = Auth::user()->id;

            if ($request->hasFile('profile_pic')) {
                $request->validate([
                    'profile_pic' => 'required|image|mimes:jpeg,png,jpg,gif', // max 2MB
                ]);
                
                $user = User::find($user_id);
                $profile_pic = time() . '.' . $request->profile_pic->extension();
                // $request->profile_pic->move(public_path('therapist_profile_pic'), $profile_pic);
                $request->file('profile_pic')->storeAs('public/profile_pic/', $profile_pic);
      
                $user->profile_pic = $profile_pic;
                $user->save();

                if ($user) {
                    return response()->json(['response'=>true,'message'=>__('message.profile_update')],200);
                }
              }

        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }



    # TOP & NEW ASTROLOGER LIST
    public function topAstrologerList(Request $request)
    {
        try {
            $userId = Auth::user()->id;
            $method = $request->method();
            //dd($method);

                if ($method === 'GET') {
                    $astrologer_details = AstrologerView::where(['show_status' => '1', 'role' => 'astrologer', 'active_status' => '1'])->where('rate_price','!=','NULL')->orderBy('rating', 'desc')->paginate();
                } else if ($method === 'POST' && $request->viewall) {
                    $skip = $request->skip;
                    $take = $request->take;
                    $astrologer_details = AstrologerView::where(['show_status' => '1', 'role' => 'astrologer','active_status' => '1'])->where('rate_price','!=','NULL')->orderBy('rating', 'desc')->skip($skip)->take($take)->get();
                } else {
                    return response()->json(['response' => false, 'message' => __('message.invalid_user'), 'data' => []], 404);
                    exit();
                }
                // dd($astrologer_details);
                $astrologer_details = AstrologerView::astrologerList($astrologer_details, $userId);

                if (!empty($astrologer_details)) {
                    return response()->json(['response' => true, 'message' => __('message.top_asstrologer'), 'data' => $astrologer_details], 200);
                } else {
                    return response()->json(['response' => false, 'message' => __('message.no_data_found'), 'data' => []], 200);
                }
            
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage(), 'data' => []], 500);
        }
    }

    # SEARCH TOP ASTROLOGERS
    public function searchTopAstrLogers(Request $request)
    {
        try {
            $search = $request->search;
            $userId = Auth::user()->id;
            $user_role = Auth::user()->role;
            $blocked_by_admin = Auth::user()->blocked_by_admin;
            $method = $request->method();
            $user_status = Auth::user()->status;

                if ($user_role === 'user') {
                    $astrologerDetails = AstrologerView::where(['show_status' => '1', 'role' => 'astrologer', 'active_status' => '1'])->orderBy('rating', 'desc')->get();
                    $astrologer_details = AstrologerView::astrologerList($astrologerDetails, $userId);

                    $filteredDataTop = array_filter($astrologer_details, function ($item) use ($search) {
                        $languageMatch = strpos($item['language'], $search) !== false;
                        $specializationMatch = strpos($item['specialization'], $search) !== false;
                        $fullNameMatch = strpos($item['full_name'], $search) !== false;
                        $displayNameMatch = strpos($item['display_name'], $search) !== false;
                        $yearOfExperienceNameMatch = strpos($item['year_of_experience'], $search) !== false;

                        return $languageMatch || $specializationMatch || $fullNameMatch || $displayNameMatch || $yearOfExperienceNameMatch;
                    });

                    if (!empty($filteredDataTop)) {
                        $search_data_count = collect($filteredDataTop)->count();
                        $topAstrologer = collect($filteredDataTop)->values()->all();
                        return response()->json(['response' => true, 'message' => __('message.astrologer_details'), 'search_data_count' => $search_data_count, 'data' => $topAstrologer], 200);
                    } else {
                        return response()->json(['response' => false, 'message' => __('message.no_data_found'), 'data' => []], 200);
                    }
                } else {
                    return response()->json(['response' => false, 'message' => __('message.invalid_user'), 'data' => []], 404);
                }
            
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage(), 'data' => []], 500);
        }
    }

    # TOP & NEW ASTROLOGER LIST
    public function newAstrologerList(Request $request)
    {
        try {
            $userId = Auth::user()->id;
            $user_role = Auth::user()->role;
            $method = $request->method();
            $blocked_by_admin = Auth::user()->blocked_by_admin;
            $user_status = Auth::user()->status;
        
            $astrologerDetails = AstrologerView::where(['show_status' => '1', 'role' => 'astrologer', 'active_status' => '1'])->orderBy('rating', 'desc')->get();
            // dd($astrologerDetails);
            $astrologer_details = AstrologerView::astrologerList($astrologerDetails, $userId);
            
                if ($method === 'GET' && $user_role === 'user') {
                    $newAstrologers  = collect($astrologer_details)->where('new_astrologer', true);
                    $new_astrologer = $newAstrologers->skip(0)->take(5)->values()->all();
                } else if ($method === 'POST' && $user_role === 'user' && $request->viewall) {
                    $skip = $request->skip;
                    $take = $request->take;
                    $newAstrologers  = collect($astrologer_details)->where('new_astrologer', true);
                    $new_astrologer = $newAstrologers->values()->skip($skip)->take($take)->values()->all();
                } else {
                    return response()->json(['response' => false, 'message' => __('message.invalid_user'), 'data' => []], 404);
                    exit();
                }


                if (!empty($astrologer_details)) {
                    return response()->json(['response' => true, 'message' => __('message.astrologer_details'), 'data' => $new_astrologer], 200);
                } else {
                    return response()->json(['response' => false, 'message' => __('message.no_data_found'), 'data' => []], 200);
                }
            
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage(), 'data' => []], 500);
        }
    }

    # SEARCH NEW ASTROLOGERS
    public function searchNewAstrLogers(Request $request)
    {
        try {
            $search = $request->search;
            $userId = Auth::user()->id;
            $user_role = Auth::user()->role;
            $method = $request->method();
            $blocked_by_admin = Auth::user()->blocked_by_admin;
            $user_status = Auth::user()->status;

                if ($user_role === 'user') {
                    $astrologerDetails = AstrologerView::where(['show_status' => '1', 'role' => 'astrologer', 'active_status' => '1'])->orderBy('rating', 'desc')->get();
                    $astrologer_details = AstrologerView::astrologerList($astrologerDetails, $userId);

                    $filteredDataTop = array_filter($astrologer_details, function ($item) use ($search) {
                        $languageMatch = strpos($item['language'], $search) !== false;
                        $specializationMatch = strpos($item['specialization'], $search) !== false;
                        $fullNameMatch = strpos($item['full_name'], $search) !== false;
                        $displayNameMatch = strpos($item['display_name'], $search) !== false;
                        $yearOfExperienceNameMatch = strpos($item['year_of_experience'], $search) !== false;

                        return $languageMatch || $specializationMatch || $fullNameMatch || $displayNameMatch || $yearOfExperienceNameMatch;
                    });

                    if (!empty($filteredDataTop)) {
                        $search_data_count = collect($filteredDataTop)->count();
                        $topAstrologer = collect($filteredDataTop)->where('new_astrologer', true)->values()->all();
                        return response()->json(['response' => true, 'message' => __('message.astrologer_details'), 'search_data_count' => $search_data_count, 'data' => $topAstrologer], 200);
                    } else {
                        return response()->json(['response' => false, 'message' => __('message.no_data_found'), 'data' => []], 200);
                    }
                } else {
                    return response()->json(['response' => false, 'message' => __('message.invalid_user'), 'data' => []], 404);
                }
            
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage(), 'data' => []], 500);
        }
    }



    


    # ASTROLOGER DETAILS
    public function astrologerDetails($astrologer_id)
    {
        try {
            $user_id = Auth::user()->id;
            $user_role = Auth::user()->role;
            $astro_details_count = AstrologerDetails::where('user_id', $astrologer_id)->count();
            if ($astro_details_count > 0) {
                $customer_feedback = CustomerFeedbackForm::getCustomerFeedbackDetails($astrologer_id);

                $sql_rating = CustomerFeedbackForm::where('astrologer_id', $astrologer_id)->select('rating');
                $rating_count = count($sql_rating->get());
                $avg_rating = $sql_rating->avg('rating');
                $average_rating = number_format($avg_rating, 1);

                $newAstrologer = array();
                $astrologer = AstrologerView::astrologerDetails($astrologer_id, $user_id);


                $newAstrologer['customer_review'] = $customer_feedback;
                $newAstrologer['customer_rating'] = $average_rating;
                $newAstrologer['total_customer_rating_count'] = $rating_count;
                


                $astrologer_details = array_merge($astrologer, $newAstrologer);
                // $free = true ? $astrologer_details['new_astrologer'] === true : false;
                // $astrologer_details['free'] = $free;

                return response()->json(['response' => true, 'message' => __('message.astrologer_details'), 'data' => $astrologer_details], 200);
            } else {
                return response()->json(['response' => false, 'message' => __('message.astrologer_not_valid'), 'data' => []], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function customer_reviews (Request $request) {
        try {
            $user_id = Auth::user()->id;
            $astrologer_id = $request->astrologer_id;
            $data = CustomerFeedbackForm::where(['astrologer_id'=>$astrologer_id])->with('customer_feedback','user_name')->paginate(5);
            return response()->json(['response'=>true,'message'=>__('message.customer_review'),'data'=>$data],200);
        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }

    # PRICE PACKAGE LIST
    public function packagePriceList()
    {
        $package_price_list = RechargePackages::select('id', 'package_price')->where('status', '1')->orderBy('package_price', 'asc')->get();
        return response()->json(['response' => true, 'message' => __('message.package_list'), 'data' => $package_price_list], 200);
    }


    # MY WALLET RECHARGE ADD 
    public function myWalletRecharge(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $method = $request->method();

                if ($method === 'GET') {
                    
                    // $wallet_available_balance = $this->walletBalanceCheck($user_id);//SessionAstrologer::walletBalanceCheck($user_id);
                    $wallet = Wallet::where(['user_id'=>$user_id])->first();

                    if ($wallet) {
                        return response()->json(['response' => true, 'message' => __('message.wallet_available_price'), 'data' => $wallet], 200);
                    } else {
                        return response()->json(['response' => true, 'message' => __('message.wallet_available_price'), 'data' => 0.00], 200);
                    }
                } else if ($method === 'POST') {
                    $validator = Validator::make($request->all(), [
                        // 'package_price_id' => 'nullable',
                        // 'package_price'   => 'nullable',
                        'customer_amount' => 'nullable',
                        'order_id' => 'required',
                        'transaction_id' => 'required',
                    ]);
                    if ($validator->fails()) {
                        return response()->json(['response' => false, 'message' => $validator->errors(), 'data' => []], 400);
                    } else {
                        if ($request->customer_amount && $request->customer_amount >= 100) {
                            $customer_amount = $request->customer_amount;
                            $tax_value = Setting::where('name', 'gst')->value('value');
                            $gst_price = ($customer_amount * $tax_value / 100);
                            // $purchase_price = ($gst_price + $customer_amount);
                        } else if ($request->customer_amount && $request->customer_amount < 100) {
                            return response()->json(['response' => false, 'message' => __('message.recharge_more'), 'data' => ''], 200);
                            exit();
                        } else {
                            $customer_amount = null;
                        }
                        $wallet = Wallet::firstOrCreate(
                            ['user_id' => $user_id],  // Search by user_id
                            ['balance' => 0]          // If not found, create with a balance of 0
                        );
                        
                        $wallet->balance += $customer_amount;  // Add customer amount to the existing balance
                        $wallet->save();  // Save the updated wallet balance

                        $data = array();
                        $data = [
                            'user_id' => $user_id,
                            'wallet_id' => $wallet->id,
                            'transaction_type'=> 'credit',
                            'amount' => $customer_amount,
                            'gst'=> $gst_price,
                            'gst_percentage'=>$tax_value,
                            'description' => 'Recharge Successfully'
                        ];
                        $addRecharge = Transactions::create($data); // transaction created
                        // $addRecharge = WalletRecharge::addRecharge($data);
                        if ($addRecharge == true) {
                            return response()->json(['response' => true, 'message' => __('message.recharge_added'), 'data' => $data], 200);
                        } else {
                            return response()->json(['response' => false, 'message' => __('message.something_went_wrong')], 500);
                        }
                    }
                } else {
                    return response()->json(['response' => false, 'message' => __('message.request_error'), 'data' => ''], 301);
                }
            
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }

    


    # SHARE BIRTH DETAILS USER
    public function shareBirthDetails(Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $user_role = Auth::user()->role;
            if ($user_role === 'user') {
                $validator = Validator::make($request->all(), [
                    'full_name' => 'required',
                    'gender' => 'required',
                    'date_of_birth' => 'required',
                    'time_of_birth' => 'required',
                    'place_of_birth' => 'required',
                    'martial_status' => 'nullable',
                    'occupation' => 'nullable',
                    'consult_id' => 'nullable',
                    'astrologer_id' => 'nullable'
                ]);

                if ($validator->fails()) {
                    return response()->json(['response' => false, 'message' => $validator->errors()], 403);
                } else {
                    $birth_details = [
                        'user_id' => $user_id,
                        'full_name' => $request->full_name,
                        'gender' => $request->gender,
                        'date_of_birth' => $request->date_of_birth,
                        'time_of_birth' => $request->time_of_birth,
                        'place_of_birth' => $request->place_of_birth,
                        'martial_status' => $request->martial_status ?? null,
                        'occupation' => $request->occupation ?? null,
                        'consult_id' => $request->consult_id,
                        'astrologer_id' => $request->astrologer_id ?? null,
                    ];

                    $shareBirthDetails = ShareBirthDetails::addshareBirthDetails($birth_details);

                    if (!empty($shareBirthDetails)) {
                        return response()->json(['response' => true, 'message' => __('message.birth_details_shared'), 'data' => $shareBirthDetails], 200);
                    } else {
                        return response()->json(['response' => true, 'message' => __('message.bithdetailsnotshared'), 'data' => ''], 200);
                    }
                }
            }
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }


    public function user_delete_account () {
        try {
            $user_id = Auth::user()->id;
            $user = User::where(['id'=>$user_id])->first();
            if ($user) {
                User::where('id',$user_id)->update(['status'=>'4']);
                return response()->json(['response'=>true,'message'=>'User Deleted/Inactived Successfully'],200);
            } else {
                return response()->json(['response'=>true,'message'=>'No Data Found'],200);
            }
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }




    #========================================================================================#

    /** Razor Payment Order-id Generate  */
    private function generate_order_id($request)
    {

        $url = url('/');
        $key = '';
        $value = '';

        if ($url == 'http://127.0.0.1:8000') {
            $key = $this->RAZORPAY_KEY;
            $value = $this->RAZORPAY_SECRET;
        } else {
            $key = $this->RAZORPAY_KEY;
            $value = $this->RAZORPAY_SECRET;
        }
        $amount = $request->get('amount');

        $api = new Api($key, $value);
        // $api = new Api('rzp_live_P8FSPnk2ZVE4Qc', '5qaIEherXo0itGtx3WHdTmWj');

        $order = $api->order->create(array('receipt' => '123', 'amount' => $amount * 100, 'currency' => 'INR'));
        $orderId = $order['id'];

        return response()->json(['response' => true, 'message' => __('message.orderid_generate'), 'amount' => $amount, 'data' => $orderId], 200);
    }


    # Wallet Recharge Order generated
    public function generate_my_wallet_order_id($amount)
    {
        $url = url('/');
        $key = '';
        $value = '';


        if ($url == 'http://127.0.0.1:8000') {
            $key = $this->RAZORPAY_KEY;
            $value = $this->RAZORPAY_SECRET;
        } else {
            $key = $this->RAZORPAY_KEY;
            $value = $this->RAZORPAY_SECRET;
        }

        $api = new Api($key, $value);

        $order = $api->order->create(array('receipt' => '123', 'amount' => $amount * 100, 'currency' => 'INR'));
        $orderId = $order['id'];

        return response()->json(['response' => true, 'message' => 'Wallet Recharge order id generated', 'amount' => $amount, 'data' => $orderId,], 200);
    }


    public function states () {
        $data = State::where(['status'=>'1'])->get();
        return response()->json(['response'=>true,'message'=>__('message.state'),'data'=>$data],200);
    }
}
