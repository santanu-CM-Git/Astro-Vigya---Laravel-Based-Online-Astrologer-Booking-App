<?php

namespace App\Models\Astrologer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Astrologer\AstrologerDetails;

class AddressProof extends Model
{
    use HasFactory;
    //$table = 'address_proofs';
    protected $fillable = [
        'address_proof_name',
        'status',
        'created_at',
        'updated_at'
    ];


    # Astrologer Details
    public function astrologer_details_address_proof()
    {
        return $this->hasMany(AstrologerDetails::class);
    }
}
