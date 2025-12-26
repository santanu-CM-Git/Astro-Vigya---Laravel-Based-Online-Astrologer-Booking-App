<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Astrologer\Specializations;

class SpecializationController extends Controller
{
    # Specialization List Page
    public function specializationPage()
    {
        $sql = Specializations::orderBy('id', 'desc')->whereIn('status',['0','1']);
        $specilzationCount = $sql->count();
        $specilizationList = $sql->get();

        return view('specialization.specializationList', compact('specilzationCount', 'specilizationList'));
    }

    # Add Specialization Page
    public function addSpecializationPage()
    {
        return view('specialization.addSpecialization');
    }

    # Add Specialization
    public function addSpecialization(Request $request)
    {
        try {
            $request->validate([
                'specializations_name' => 'required|string|max:255',
                'status' => 'required|in:1,0',
            ]);

            $specialization = new Specializations;
            $specialization->specializations_name = $request->specializations_name;
            $specialization->status = $request->status;
            $specialization->save();
           
            return redirect()->route('specialization.list')->with('success', 'Specialization added successfully!');
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }

    # Edit Specialization
    public function editSpecialization($specialization_id){
        $specialization = Specializations::find($specialization_id);
        //dd($specialization);
        return view('specialization.editSpecialization',compact('specialization'));
    }

    # Update Specialization
    public function updateSpecialization(Request $request, $specialization_id){
        try {
            $request->validate([
                'specializations_name' => 'required|string|max:255',
                'status' => 'required|in:1,0',
            ]);
            $specialization = Specializations::find($specialization_id);
            $specialization->specializations_name = $request->specializations_name;
            $specialization->status = $request->status;
            $specialization->update();
            return redirect()->route('specialization.list')->with('success', 'Specialization updated successfully!');
        } catch (\Exception $e) {   
            return response()->json(['response' => false,'message' => $e->getMessage()], 500);
        }
    }

    # Delete Specialization
    public function deleteSpecialization($specialization_id){
        $deleteSpecialization = Specializations::where('id',$specialization_id)->first();
        if($deleteSpecialization){
            $deleteSpecialization->status = '2';
            $deleteSpecialization->update();
            return redirect()->route('specialization.list')->with('success', 'Specialization deleted successfully!');
        }
    }

}
