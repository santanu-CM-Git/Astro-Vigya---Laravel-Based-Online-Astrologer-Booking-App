<?php

namespace App\Models\User;

use App\Http\Middleware\User;
use App\Models\User as ModelsUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User\Consults;
use DateTime;

class ShareBirthDetails extends Model
{
    use HasFactory;
    protected $table = 'share_birth_details';
    protected $fillable = [
        'id',
        'user_id',
        'full_name',
        'gender',
        'date_of_birth',
        'time_of_birth',
        'place_of_birth',
        'martial_status',
        'occupation',
        'consult_id',
        'created_at',
        'updated_at'
    ];

    public function user () {
        return $this->belongsTo(ModelsUser::class,'user_id','id');
    }

    
    public function sessionAstrologers()
    {
        return $this->hasMany(SessionAstrologer::class, 'share_birth_id');
    }

    # Consult Name
    public function consultName(){
        return $this->belongsTo(Consults::class,'consult_id','id');
    }

    public function session () {
        return $this->hasMany(SessionAstrologer::class,'share_birth_id','id');
    }


    protected function addshareBirthDetails($birth_details){

        $shareBirthDetails = new ShareBirthDetails();
        $shareBirthDetails->user_id = $birth_details['user_id'];
        $shareBirthDetails->full_name = $birth_details['full_name'];
        $shareBirthDetails->gender = $birth_details['gender'];
        $shareBirthDetails->date_of_birth = $birth_details['date_of_birth'];
        $shareBirthDetails->time_of_birth = $birth_details['time_of_birth'];
        $shareBirthDetails->place_of_birth = $birth_details['place_of_birth'];
        $shareBirthDetails->martial_status = $birth_details['martial_status'];
        $shareBirthDetails->occupation = $birth_details['occupation'];
        $shareBirthDetails->consult_id = $birth_details['consult_id'];
        $shareBirthDetails->astrologer_id = $birth_details['astrologer_id'];
        $shareBirthDetails->save();

        $birth_details = ShareBirthDetails::where('id',$shareBirthDetails->id)->first();

        $formate = new DateTime($birth_details->date_of_birth);
        $dob = $formate->format('j F Y');

        $time_of_birth = DateTime::createFromFormat('H:i', $birth_details->time_of_birth);
        $tob = $time_of_birth->format('h:i A');

        $data = array();
        $data['id'] = $birth_details->id;
        $data['name'] = $birth_details->full_name;
        $data['gender'] = $birth_details->gender;
        $data['dob'] = $dob;
        $data['tob'] = $tob;
        $data['place_of_birth'] = $birth_details->place_of_birth;
        $data['martial_status'] = $birth_details->martial_status;
        $data['occupation'] = $birth_details->occupation;
        $data['consult_name'] = $birth_details->consult_id;

        return $data;
    }
}
