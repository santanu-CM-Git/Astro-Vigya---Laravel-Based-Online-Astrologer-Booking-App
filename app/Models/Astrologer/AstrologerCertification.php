<?php

namespace App\Models\Astrologer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class AstrologerCertification extends Model
{
    use HasFactory;
    //$table = 'astrologer_certifications';
    protected $fillable = [
        'user_id',
        'certification_name',
        'certification_pic',
        'status',
        'created_at',
        'updated_at'
    ];

    public function astrologer_certification()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    # Use AstrologerController
    protected function getCertificationName($astrologer_id){
        $astro_certification = array();
        $certification = AstrologerCertification::where('user_id', $astrologer_id)->get();
        foreach ($certification as $key => $astro) {
            $astro_certification[$key] = [
                'certification_name' => $astro->certification_name , 
                'certification_pic' => asset('storage/document/certification/'.$astro->certification_pic)
            ];
        }
        return $astro_certification;

    }

    
    # Use AstrologerController
    protected function saveAstrologerCertification($certificate, $user_id)
    {
        $document = $certificate;
        foreach ($document as $key => $doc) {

            $image = $doc['certification_pic'];
            return $image;
            $govt_image = date('Y-m-d-H-i-s') . rand(1000, 9999) . '.' . $image->getClientOriginalName();
            $ext =  $image->getClientOriginalExtension();
            $image->storeAs('public/document/certification', $govt_image);
            $certification_pic = $govt_image;

            $certificate = AstrologerCertification::create([
                'user_id' => $user_id,
                'certification_name' => $doc['certification_name'],
                'certification_pic' => $certification_pic
            ]);

        }

        return true;
    }

    # Use AstrologerController
    protected function updateAstrologerCertification($certificate, $user_id)
    {
        $document = $certificate;
        $delete = AstrologerCertification::where('user_id',$user_id)->delete();
        foreach ($document as $key => $doc) {

            if ($doc['certification_pic'] && Storage::exists('public/document/certification/' . $doc['certification_pic'])) {
                Storage::delete('public/document/certification/' . $doc['certification_pic']);
            }

            $image = $doc['certification_pic'];
            $govt_image = date('Y-m-d-H-i-s') . rand(1000, 9999) . '.' . $image->getClientOriginalName();
            $ext =  $image->getClientOriginalExtension();
            $image->storeAs('public/document/certification', $govt_image);
            $certification_pic = $govt_image;

            $certificate = AstrologerCertification::create([
                'user_id' => $user_id,
                'certification_name' => $doc['certification_name'],
                'certification_pic' => $certification_pic
            ]);
        }

        return true;
    }
}
