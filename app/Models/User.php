<?php
  
namespace App\Models;
  
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Astrologer\{AstrologerDetails,AstrologerPlateformFee, AstrologerLanguage,AstrologerCertification, AstrologerRemediesService, AstrologerService, AstrologerSpecializations,AstrologerBankDetails};
use App\Models\User\{UserFreeMinute,SessionAstrologer,CustomerWalletRechargesDetails, ShareBirthDetails};
use App\Models\Wallet\Transactions;
use App\Models\Wallet\Wallet;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
  
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        // 'name',
        // 'email',
        // 'password',

        'language',
        'role',
        'mobile',
        'email',
        'password',
        'login_via',
        'email_verified_at',
        'full_name',
        'display_name',
        'gender',
        'dob',
        'profile_pic',
        'merital_status',
        'status',
        'firebase_token',
        'device_id',
        'token',
        'open_app',
        'blocked_by_admin'
    ];
  
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
  
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getProfilePicAttribute($value)
    {
        if ($value) {
            return asset('storage/profile_pic/' . $value);
        } 
        // Return a default image or null if no profile picture is set
        return asset('images/avatar/default-user.png');
    }


    public function user_free_min () {
        return $this->hasOne(UserFreeMinute::class,'user_id','id');
    }

    public function wallet() {
        return $this->hasOne(Wallet::class,'user_id','id');
    }

    public function transactions () {
        return $this->hasMany(Transactions::class,'user_id','id');
    }
    
    public function astrologer_details() {
        return $this->hasOne(AstrologerDetails::class,'user_id','id');
    }

    public function astrologer_language () {
        return $this->hasMany(AstrologerLanguage::class,'user_id','id');
    }
    public function astrologer_certifications () {
        return $this->hasMany(AstrologerCertification::class,'user_id','id');
    }
    public function astrologer_specializations () {
        return $this->hasMany(AstrologerSpecializations::class,'user_id','id');
    }

    public function astrologer_bank_details () {
        return $this->hasOne(AstrologerBankDetails::class,'user_id','id');
    }

    public function astrologer_service () {
        return $this->hasOne(AstrologerService::class,'user_id','id');
    }

    public function sessions () {
        return $this->hasMany(SessionAstrologer::class,'user_id','id');
    }

    # PLATE FORM FEES
    public function plateform_fees() {
        return $this->hasOne(AstrologerPlateformFee::class, 'user_id', 'id');
    }

    public function user_birth_details () {
        return $this->hasMany(ShareBirthDetails::class,'user_id','id');
    }
}