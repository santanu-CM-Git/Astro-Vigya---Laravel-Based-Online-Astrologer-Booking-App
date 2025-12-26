<?php

namespace App\Models\Astrologer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Astrologer\AstrologerDetails;

class GovermentProof extends Model
{
    use HasFactory;
    //$table = 'goverment_proofs';
    protected $fillable = [
        'govt_proof_name',
        'status',
        'created_at',
        'updated_at'
    ];

    # Astrologer Details
    public function astrologer_details_govt_proof()
    {
        return $this->hasMany(AstrologerDetails::class);
    }
}

