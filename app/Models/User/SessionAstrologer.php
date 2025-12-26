<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\User\{FreeSessionTime};
use App\Models\Astrologer\{AstrologerDetails,AstrologerPlateformFee};
use App\Models\User\UserFreeMinute;
use App\Models\{User,Setting};
use App\Models\Wallet\{Transactions,Wallet};
use SebastianBergmann\Diff\Diff;
use Ramsey\Uuid\Uuid;
use App\AgoraToken;


class SessionAstrologer extends Model
{
    use HasFactory;
    use AgoraToken;

    protected $fillable = [
        'uuid',
        'user_id',
        'astrologer_id',
        'chat',
        'call',
        'free_minute',
        'user_available_balance',
        'service_rate',
        'available_min',

        'share_birth_id',
        'session_date',
        'session_request_dt',
        'session_start_dt',
        'session_end_dt',

        'session_status',
        'user_active',
        'astrologer_active',

        'agora_channel_id',
        'agora_token',

        'total_session_time',
        'cost',
        'platform_fees',
        'platform_commision',
        
        'created_at',
        'updated_at'
    ];

    # USER NAME
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function astrologer()
    {
        return $this->belongsTo(User::class, 'astrologer_id', 'id');
    }

    public function astrologer_details()
    {
        return $this->belongsTo(AstrologerDetails::class, 'user_id', 'user_id');
    }

    public function userName()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    # ASTROLOGER NAME
    public function astrologerName()
    {
        return $this->belongsTo(User::class, 'astrologer_id', 'id');
    }

    public function share_birth_details () {
        return $this->belongsTo(ShareBirthDetails::class,'share_birth_id','id');
    }


    # USE SESSION CONTROLLER (TIME CALCULATION)
    protected function timeToMinutes($time)
    {
        list($hours, $minutes, $seconds) = explode(':', $time);
        return $hours * 60 + $minutes + $seconds / 60;
    }

    # USE SESSION CONTROLLER (TOTAL FREE SESSION TIME GET)
    protected function totalFreeSessionTime($user_id)
    {
        $user_session = SessionAstrologer::where('user_id', $user_id);
        $user_count = $user_session->count();

        if ($user_count > 0) {
            $user_get = $user_session->select('total_session_time')->get();
            $totalTime = 0;
            foreach ($user_get as $user) {
                $totalTime = $totalTime + $this->timeToMinutes($user->total_session_time);
            }
        } else {
            $totalTime = Setting::where(['name'=>'free_minute'])->value('value');//FreeSessionTime::where('status', '1')->value('free_session_min');
        }

        return $totalTime;
    }

    # USE SESSION CONTROLLER (USER WALLET BALANCE CHECK)
    // protected function walletBalanceCheck($user_id)
    // {
    //     $sql = CustomerWalletRechargesDetails::where('user_id', $user_id);
    //     $user_wallet_balance = $sql->sum('available_price');
    //     $user_session_balance = $sql->sum('session_price');
    //     $user_available_balance = ($user_wallet_balance - $user_session_balance);

    //     return $user_available_balance;
    // }


    # USE SESSION CONTROLLER (SESSION SAVE)
    protected function save_session($data)
    {
        // $sql = SessionAstrologer::where('user_id', $data['user_id']);
        // $user_count = $sql->count();
        // if ($user_count > 0) {
        //     $free_time = Setting::where(['name'=>'free_minute'])->value('value');
        // }

        $free_time = UserFreeMinute::where(['user_id'=>$data['user_id']])->value('free_min');

        $add_session = new SessionAstrologer();
        $add_session->uuid = Uuid::uuid4()->toString();
        $add_session->user_id  = $data['user_id'];
        $add_session->astrologer_id = $data['astrologer_id'];
        $add_session->service_rate = $data['service_rate'];
        $add_session->chat = $data['chat'];
        $add_session->call = $data['call'];
        $add_session->share_birth_id = $data['share_birth_id'];
        $add_session->user_available_balance = $data['user_available_balance'];
        $add_session->session_date = $data['session_date'];
        $add_session->session_request_dt =  $data['session_request_dt'];
        $add_session->user_active =  $data['user_active'];
        $add_session->save();

        $session_data = SessionAstrologer::find($add_session->id);
        $session_data->free_minute = $free_time;
        $session_data->save();

        return $session_data;
    }

    # USE SESSION CONTROLLER ( SESSION START)
    protected function update_session_status($session_id)
    {
        $update_session = SessionAstrologer::with('user','astrologer')->find($session_id);
        $user_active = $update_session->user_active;
        if ($user_active == '1') {
            $update_session->astrologer_active = '1'; #astrologer active
            $update_session->session_status = '1'; # session ongoing
            $update_session->session_start_dt = Carbon::now()->format('Y-m-d H:i:s');
            // $update_session->session_end_dt = Carbon::now()->format('Y-m-d H:i:s');

            $plateform_fees = $update_session->astrologer->plateform_fees->fees_value;
            $update_session->platform_fees = $plateform_fees;

            $arora_token = $this->get_agora_token($session_id);
            $update_session->agora_channel_id = $arora_token['channel_id'];
            $update_session->agora_token = $arora_token['token'];

            $update_session->update();

            $astro_details = AstrologerDetails::where('user_id', $update_session->astrologer_id)->first();
            $astro_details->session_status = '1'; // astrologer on call
            $astro_details->update();

            return true;
        } else {
            return false;
        }
    }


    # USE SESSION CONTROLLER ( SESSION COMPLETE)
    protected function update_session_status_complete($data)
    {
        $update_session = SessionAstrologer::find($data['sesstion_id']);
        $user_id = $update_session->user_id;
        $astrologer_id = $update_session->astrologer_id;
        $free_minute = $update_session->free_minute;
        $user_available_balance = $update_session->user_available_balance;
        $service_rate = $update_session->service_rate;
        $available_min = $update_session->available_min;
        $session_date = $update_session->session_date;
        $session_request_dt = $update_session->session_request_dt;
        $session_start_dt = $update_session->session_start_dt;
        $session_status = $update_session->session_status;
        $user_active = $update_session->user_active;
        $astrologer_active = $update_session->astrologer_active;
        $plateform_fees = $update_session->platform_fees;
        // Safely access the platform fees
        // $plateform_fees = optional($update_session->user->plateform_fees)->fees_value;
        
        // dd($plateform_fees);
        // $total_session_time = $update_session->total_session_time;
        // $cost = $update_session->cost;

        

        if ($session_status=='1') {
            $update_session->session_end_dt = Carbon::now()->format('Y-m-d H:i:s');
            
            // Calculate the difference in minutes between session_request_dt and session_end_dt
            $start = Carbon::parse($session_start_dt);
            $end = Carbon::parse($update_session->session_end_dt);
            $total_min = $start->diffInMinutes($end);

            

            if ($free_minute>0) {
                if ($free_minute>=$total_min) {
                    $rest_free_min = ($free_minute - $total_min);
                    $cost_min = 0;
                    $cost = 0;
                    $platform_commision = $plateform_fees*$cost;
                    
                } else {
                    $rest_free_min = 0;
                    $cost_min = ($total_min - $free_minute);
                    $cost = ($cost_min * $service_rate);
                    $platform_commision = $plateform_fees*$cost;

                }
            } else {
                $rest_free_min = 0;
                $cost_min = 0;
                $cost = $total_min * $service_rate;
                $platform_commision = $plateform_fees*$cost;

            }

            #free min update
            $free_min_user = UserFreeMinute::where('user_id',$user_id)->firstOrFail();
            $free_min_user->free_min = $rest_free_min;
            $free_min_user->save();
            #wallet balance update
            $wallet = Wallet::where('user_id', $user_id)->firstOrFail();
            $newBalance = $wallet->balance - $cost;
            $wallet->update(['balance' => $newBalance]);
            #transaction entry
            Transactions::create(['user_id'=>$user_id,'wallet_id'=>$wallet->id,'transaction_type'=>'debit','amount'=>$cost,'gst'=>0.00,'gst_percentage'=>0,'description'=>'Session Cost']);
            #astrologer Active
            AstrologerDetails::where(['user_id'=>$astrologer_id])->update(['session_status'=>'0']);


            // Optionally store or use the calculated diff
            $update_session->total_session_time = $total_min;
            $update_session->cost = $cost;
            $update_session->platform_commision = $platform_commision;
            $update_session->session_status = '2'; # session completed
            $update_session->update();

            return true;
        } else {
            return false;
        }
    }

    #session birth details
    public function shareBirthDetails()
    {
        return $this->belongsTo(ShareBirthDetails::class, 'share_birth_id');
    }
}
