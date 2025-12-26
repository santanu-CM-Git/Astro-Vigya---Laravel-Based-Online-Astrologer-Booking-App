<?php

namespace App\Http\Controllers\Api\Login;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\User\UserFreeMinute;
use App\Models\Astrologer\{AstrologerDetails, AstrologerSpecializations, AstrologerCertification, AstrologerLanguage, Language,AstrologerPlateformFee};
use Illuminate\Support\Facades\Storage;
use App\Models\API\{AstrologerView, AstrologerSpecializationView};
use App\Models\Setting;
use App\SMSGateway;

class LoginController extends Controller
{
    use SMSgateway;

    # LOGIN OR REGISTRATION SENT OTP
    public function loginOrRegistrationOtp(Request $request)
    {
        try {
            if (!empty($request->mobile)) {
                $validator = Validator::make($request->all(), [
                    'mobile' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10|max:15'
                ]);

                if ($validator->fails()) {
                    return response()->json(['response' => false, 'message' => 'Validation error :' . ' ' . $validator->errors(), 'data' => ''], 403);
                } else {
                    if ($request->mobile == '7003473919') {
                        $otp = 1234;
                    } else {
                        $otp = rand(1000, 9999);
                    }                    
                    $this->send_sms($request->mobile,$otp);
                    return response()->json(['response' => true, 'message' => __('message.otp_sent'), 'data' => $otp], 200);
                }
            } 
            else {
                return response()->json(['response' => false, 'message' => __('message.invalid_credential'), 'data' => ''], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }

    # USER LOGIN OR REGISTRATION
    public function userLoginOrRegister(Request $request)
    {
        try {
            if (!empty($request->mobile)) {
                return $this->handleMobileLoginOrRegister($request,'user');
            } elseif (!empty($request->email)) {
                return $this->handleEmailLoginOrRegister($request,'user');
            } else {
                return response()->json(['response' => false, 'message' => __('message.invalid_credential'), 'data' => ''], 401);
            }
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage(), 'data' => []], 500);
        }
    }



    # ASTROLOGER LOGIN OR REGISTRATION
    public function astrologerLoginOrRegister(Request $request)
    {
       
        try {
            
            if (!empty($request->mobile)) {
                $request->validate([
                    'mobile' => 'required|integer|regex:/^\d{10}$/'
                ]);
                $mobile = $request->mobile;
                $firebase_token = $request->firebase_token;

                $astro_user = User::where(['mobile' => $mobile,'role'=>'astrologer','login_via'=>'mobile'])->first();
                if ($astro_user) {
                    if($astro_user->status==4) {
                        return response()->json(['response' => false, 'message' => __('message.block')], 200);
                    }
                    if($astro_user->status==3) {
                        return response()->json(['response' => false, 'message' => __('message.reject')], 200);
                    }
                    if($astro_user->status==2) {
                        return response()->json(['response' => false, 'message' => __('message.hold')], 200);
                    }

                    $astro_user->firebase_token = $firebase_token;
                    $token = $astro_user->createToken('Astrologer-Login-Astrovigya-App'.$mobile)->plainTextToken;
                    $astro_user->open_app = 'repeat';
                    $astro_user->update();
                    $astro = User::where(['id'=>$astro_user->id])->with('astrologer_details')->get();

                    return response()->json(['response' => true, 'message' => __('message.login_successfully'), 'data' => $astro, 'token' => $token], 200);
                } else {
                    
                    $astro_user = new User();
                    $astro_user->role = 'astrologer';
                    $astro_user->mobile = $mobile;
                    $astro_user->login_via = 'mobile';
                    $astro_user->firebase_token = $firebase_token;
                    $astro_user->open_app = 'first';
                    $astro_user->status = '0';
                    $astro_user->save();
                    $token = $astro_user->createToken('Astrologer-Login-Astrovigya-App'.$mobile)->plainTextToken;

                    $updatePlateForm = new AstrologerPlateformFee;
                    $updatePlateForm->user_id = $astro_user->id;
                    $updatePlateForm->save();
                    
                    $astro = User::find($astro_user->id);

                    return response()->json(['response' => true, 'message' => __('message.registration_successfully'), 'data' => $astro, 'token' => $token], 200);
                    
                }
            } else if (!empty($request->email)) {

                $request->validate([
                    'email' => 'required|email',
                    'password' => 'required',
                ]);

                $email = $request->email;
                $password = $request->password;
                $enc_password = bcrypt($password);
                $firebase_token = $request->firebase_token;

                $astro_user = User::where(['email' => $request->email,'role'=>'astrologer','login_via'=>'email'])->first();
                if ($astro_user) {
                    if($astro_user->status==4) {
                        return response()->json(['response' => false, 'message' => __('message.block')], 200);
                    }
                    if($astro_user->status==3) {
                        return response()->json(['response' => false, 'message' => __('message.reject')], 200);
                    }
                    if($astro_user->status==2) {
                        return response()->json(['response' => false, 'message' => __('message.hold')], 200);
                    }
                    
                    if (Hash::check($password, $astro_user->password)) {
                        $token = $astro_user->createToken('Astrologer-Login-Astrovigya-App'.$email)->plainTextToken;
                        $astro_user->firebase_token = $firebase_token;
                        $astro_user->open_app = 'repeat';
                        $astro_user->update();
                        
                        $otp = rand(1000, 9999);
                        $astro = User::where(['id'=>$astro_user->id])->with('astrologer_details')->get();
                        return response()->json(['response' => true, 'message' => __('message.login_successfully'), 'data' => $astro, 'otp' => $otp, 'token' => $token], 200);
                    } else {
                        return response()->json(['response'=>false,'message'=>__('message.password_mistmatch')],301);
                    }

                } else {
                   
                    $astro_user = new User;
                    $astro_user->role = 'astrologer';
                    $astro_user->email = $email;
                    $astro_user->password = $enc_password;
                    $astro_user->login_via = 'email';
                    $astro_user->firebase_token = $firebase_token;
                    $astro_user->open_app = 'first';
                    $astro_user->status = '0';
                    $astro_user->save();
                    $token = $astro_user->createToken('Astrologer-Login-Astrovigya-App'.$email)->plainTextToken;
                                        
                    $otp = rand(1000, 9999);
                    $astro = User::find($astro_user->id);
                    return response()->json(['response' => true, 'message' => __('message.registration_successfully'), 'data' => $astro, 'otp' => $otp, 'token' => $token], 200);
                }
            } else {
                return response()->json(['response' => false, 'message' => __('message.invalid_credential'), 'data' => ''], 401);
            }
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage(), 'data' => []], 500);
        }
    }



    #==================================================================================================#


    # USER LOGIN OR REGISTRATION WITH MOBILE
    private function handleMobileLoginOrRegister($request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required|integer|regex:/^\d{10}$/',
            'firebase_token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['response' => false, 'message' => 'Validation error: ' . $validator->errors(), 'data' => ''], 403);
        }

        $mobile = $request->mobile;
        $firebase_token = $request->firebase_token;

        $user = User::where(['mobile'=>$mobile,'login_via'=>'mobile','role'=>'user'])->first();

        if ($user) {
            if($user->status==4) {
                return response()->json(['response' => false, 'message' => __('message.block')], 200);
            }
            if($user->status==3) {
                return response()->json(['response' => false, 'message' => __('message.reject')], 200);
            }
            if($user->status==2) {
                return response()->json(['response' => false, 'message' => __('message.hold')], 200);
            }
            $user->firebase_token = $firebase_token;
            $user->open_app = 'second';
            $user->save();
            $token = $user->createToken('User-Login-Astrovigya-App'.$mobile)->plainTextToken;
            $udata = User::find($user->id);
            return response()->json(['response' => true, 'message' => __('message.login_successfully'), 'data' => $udata, 'token' => $token], 200);
        } else {
            $free_min = Setting::where(['name'=>'free_minute'])->value('value');
            $user = User::create([
                'role' => 'user',
                'open_app' => 'first',
                'mobile' => $mobile,
                'login_via'=> 'mobile',
                'status' => '1',
                'firebase_token' => $firebase_token,
            ]);
            UserFreeMinute::create([
                'user_id'=>$user->id,
                'free_min' => $free_min
            ]);
            $token = $user->createToken('User Login')->plainTextToken;
            $udata = User::with('user_free_min')->find($user->id);
            return response()->json(['response' => true, 'message' => __('message.registration_successfully'), 'data' => $udata, 'token' => $token], 200);
        }
    }

    # USER LOGIN OR REGISTRATION WITH EMAIL ID
    private function handleEmailLoginOrRegister($request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
            'firebase_token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['response' => false, 'message' => 'Validation error: ' . $validator->errors(), 'data' => ''], 403);
        }


        $email = $request->email;
        $password = $request->password;
        $enc_password = bcrypt($password);
        $firebase_token = $request->firebase_token;

        $user = User::where(['email'=>$email,'login_via'=>'email','role'=>'user'])->with('astrologer_details')->first();

        if ($user) {
            if($user->status==4) {
                return response()->json(['response' => false, 'message' => __('message.block')], 200);
            }
            if($user->status==3) {
                return response()->json(['response' => false, 'message' => __('message.reject')], 200);
            }
            if($user->status==2) {
                return response()->json(['response' => false, 'message' => __('message.hold')], 200);
            }

            if (Hash::check($password, $user->password)) {
            
            $token = $user->createToken('User-Login-Astrovigya-App'.$email)->plainTextToken;
            $user->firebase_token = $firebase_token;
            $user->open_app = 'second';
            $user->save();
            $udata = User::find($user->id);
                return response()->json(['response' => true, 'message' => __('message.login_successfully'), 'data' => $udata, 'token' => $token], 200);
            } else {
                return response()->json(['response'=>false,'message'=>__('message.password_mistmatch')],301);
            }
        } else {
            $free_min = Setting::where(['name'=>'free_minute'])->value('value');
            $user = User::create([
                'role' => 'user',
                'open_app' => 'first',
                'email' => $email,
                'password' => $enc_password,
                'login_via'=>'email',
                'status' => '1',
                'firebase_token' => $firebase_token,
            ]);
            UserFreeMinute::create([
                'user_id'=>$user->id,
                'free_min' => $free_min
            ]);
            $token = $user->createToken('User-Login-Astrovigya-App'.$email)->plainTextToken;
            $udata = User::with('user_free_min')->find($user->id);
            return response()->json(['response' => true, 'message' => __('message.registration_successfully'), 'data' => $udata, 'token' => $token], 200);
        }
    }
}
