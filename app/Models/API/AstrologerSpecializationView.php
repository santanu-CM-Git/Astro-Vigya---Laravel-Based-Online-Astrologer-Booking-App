<?php

namespace App\Models\API;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AstrologerSpecializationView extends Model
{
    use HasFactory;

    protected $table = "astroSpecializationView";


    # Use UserController
    protected function getSpecializationsName($astrologer_id)
    {
        $astrologer_specialization = array();
        $astro_spe = AstrologerSpecializationView::where('astrologer_specialization_user_id', $astrologer_id)->select('specializations_name')->get();
        foreach ($astro_spe as $key => $astro) {
            $astrologer_specialization[$key] = $astro;
        }
        return $astrologer_specialization;
    }
}