<?php

namespace App\Http\Controllers\Web\Document;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Astrologer\{GovermentProof, AddressProof};
use Exception;
use Illuminate\Support\Facades\Validator;

class DocumentController extends Controller
{
    # Goverment Proof List
    public function governmentproofPage()
    {
        $sql = GovermentProof::whereIn('status', ['0','1']);
        $govermentProofList = $sql->get();
        $govermentCount = $sql->count();
        return view('document.govermentProofList', compact('govermentProofList', 'govermentCount'));
    }

    # Goverment Proof add Page
    public function addGovernmentproofPage()
    {
        return view('document.addGovermentProof');
    }

    # Add Goverment Proof
    public function addGovernmentproof(Request $request)
    {
        // dd($request->all());
        try {

            $request->validate([
                'govt_proof_name' => 'required|string|max:255',
                'status' => 'required',
            ]);

            $govermentProof = new GovermentProof();
            $govermentProof->govt_proof_name = $request->govt_proof_name;
            $govermentProof->status = $request->status;
            $govermentProof->save();

            return redirect()->route('government.proof.list')->with('success', 'added successfully!');
        } catch (\Exception $e) {
            return redirect()->route('government.proof.list')->with('error', $e->getMessage());
        }
    }

    # Goverment Proof Edit
    public function editGovernmentproofPage($govt_proof_id)
    {
        $govermentProof = GovermentProof::find($govt_proof_id);
        return view('document.editGovermentProof', compact('govermentProof'));
    }

    # Goverment Proof Update Page
    public function updateGovernmentproof(Request $request, $govt_proof_id)
    {
        //  dd($request->all());
        try {
            $request->validate([
                'govt_proof_name' => 'required|string|max:255',
                'status' => 'required',
            ]);

            $govermentProof = GovermentProof::find($govt_proof_id);
            $govermentProof->govt_proof_name = $request->govt_proof_name;
            $govermentProof->status = $request->status;
            $govermentProof->update();
            return redirect()->route('government.proof.list')->with('success', 'updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('government.proof.list')->with('error', $e->getMessage());
        }
    }

    # Delete goverment proof
    public function deleteGovernmentproof($govt_proof_id){
        $govtProof = GovermentProof::find($govt_proof_id);
        if($govtProof){
            $govtProof->status = '2';
            $govtProof->update();
            return redirect()->route('government.proof.list')->with('success', 'Government Proof deleted successfully!');
        }
        return redirect()->route('government.proof.list')->with('error', 'Government Proof not found!');
    }

    
    ////////////////////////////////////////////////////////////////////////



    # Address Proof List
    public function addressproofPage()
    {
        $sql = AddressProof::whereIn('status', ['0','1']);
        $addressProofList = $sql->get();
        $addressCount = $sql->count();
        return view('document.addressProofList', compact('addressProofList', 'addressCount'));
    }

    # Address Proof add Page
    public function addAddressproofPage()
    {
        return view('document.addAddressProof');
    }

    # Add Address Proof
    public function addAddressproof(Request $request)
    {
        try {

            $request->validate([
                'address_proof_name' => 'required|string|max:255',
                'status' => 'required',
            ]);

            $addressProof = new AddressProof();
            $addressProof->address_proof_name = $request->address_proof_name;
            $addressProof->status = $request->status;
            $addressProof->save();

            return redirect()->route('address.proof.list')->with('success', 'added successfully!');
        } catch (\Exception $e) {
            return redirect()->route('address.proof.list')->with('error', $e->getMessage());
        }
    }

    # Address Proof Edit
    public function editAddressproofPage($address_proof_id)
    {
        $addressProof = AddressProof::find($address_proof_id);
        return view('document.editAddressProof', compact('addressProof'));
    }

    # Address Proof Update Page
    public function updateAddressproof(Request $request, $address_proof_id)
    {
        //  dd($request->all());
        try {
            $request->validate([
                'address_proof_name' => 'required|string|max:255',
                'status' => 'required',
            ]);

            $addressProof = AddressProof::find($address_proof_id);
            $addressProof->address_proof_name = $request->address_proof_name;
            $addressProof->status = $request->status;
            $addressProof->update();
            return redirect()->route('address.proof.list')->with('success', 'updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('address.proof.list')->with('error', $e->getMessage());
        }
    }

    # Delete address proof
    public function deleteAddressproof($address_proof_id){
        $addressProof = AddressProof::find($address_proof_id);
        if($addressProof){
            $addressProof->status = '2';
            $addressProof->update();
            return redirect()->route('address.proof.list')->with('success', 'Address Proof deleted successfully!');
        }
        return redirect()->route('address.proof.list')->with('error', 'Address Proof not found!');
    }
}
