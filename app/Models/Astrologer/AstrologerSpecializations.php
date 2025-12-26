<?php

namespace App\Models\Astrologer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Astrologer\Specializations;

class AstrologerSpecializations extends Model
{
    use HasFactory;
    //$table = 'astrologer_specializations';
    protected $fillable = [
        'user_id',
        'specialization_id',
        'created_at',
        'updated_at'
    ];

    public function astrologer_specialization () {
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function specialization () {
        return $this->belongsTo(Specializations::class,'specialization_id','id');
    }

    # use AstrologerController
    protected function saveAstrologerSpecializations($specializations ,$user_id){
        $count = AstrologerSpecializations::where(['user_id'=>$user_id])->count();
        if ($count>0) {
            AstrologerSpecializations::where(['user_id'=>$user_id])->delete();
        }
        foreach ($specializations as $key => $specialization) {
           $add_spe =  AstrologerSpecializations::create(['user_id' => $user_id, 'specialization_id' => $specialization]);
            $spe_name = AstrologerSpecializations::with('specialization')->where(['id'=>$add_spe->id,'user_id' => $user_id])->first();
            $specializationsName[] = $spe_name->specialization->specializations_name;
        }
        return $specializationsName;
    }

    # use AstrologerController
    protected function updateAstrologerSpecializations($specializations ,$user_id){
        $delete = AstrologerSpecializations::where('user_id', $user_id)->delete();
        foreach ($specializations as $key => $specialization) {
            $update_spe = AstrologerSpecializations::create(['user_id' => $user_id, 'specialization_id' => $specialization]);
            $spe_name = AstrologerSpecializations::with('specialization')->where(['id'=>$update_spe->id,'user_id' => $user_id])->first();
            $specializationsName[] = $spe_name->specialization->specializations_name;
        }
        return $specializationsName;
    }

    public function specification_arr ($user_id) {
        $data = AstrologerSpecializations::where(['user_id'=>$user_id])->with('specialization')->get();
        foreach ($data as $val) {
            $specializations_name[] = $val->specialization->specializations_name;
        }
        return implode(',',$specializations_name);
    }
}

