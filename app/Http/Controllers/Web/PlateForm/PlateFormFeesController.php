<?php

namespace App\Http\Controllers\Web\PlateForm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User\FreeSessionTime;
use App\Models\Setting;

class PlateFormFeesController extends Controller
{
    # PLATE FORM FEES LIST PAGE
    // public  function plateFormFeesListPage()
    // {
    //     $sql = FreeSessionTime::whereIn('status', ['0', '1']);
    //     $count = $sql->count();
    //     $getPlateFormList = $sql->get();
    //     return view('plateformFee.plateformFeesList', compact('count', 'getPlateFormList'));
    // }

    # Add PLATE FORM FEES PAGE
    public function addPlateFormFeesPage()
    {   
        $platform_fees = Setting::where(['name'=>'platform_fees'])->value('value');
        $free_minute = Setting::where(['name'=>'free_minute'])->value('value');
        $gst = Setting::where(['name'=>'gst'])->value('value');
        $minimum_withdrawal_amount = Setting::where(['name'=>'minimum_withdrawal_amount'])->value('value');

        return view('plateformFee.addPlateformFees',compact('platform_fees','free_minute','gst','minimum_withdrawal_amount'));
    }

    # ADD PLATE FORM FEES
    public function addPlateFormFees(Request $request)
    {
        //dd($request->all());
        try {
            $request->validate([
                'free_session_min' => 'required',
                'platform_fees' => 'required',
                'gst' => 'required',
            ]);

            $count_fm = Setting::where(['name'=>'free_minute'])->count();
            if ($count_fm>0) {
                Setting::where(['name'=>'free_minute'])->update(['value'=>$request->free_session_min]);
            } else {
                Setting::create(['name'=>'free_minute','value'=>$request->free_session_min]);
            }

            $count_pf = Setting::where(['name'=>'platform_fees'])->count();
            if ($count_pf>0) {
                Setting::where(['name'=>'platform_fees'])->update(['value'=>$request->platform_fees]);
            } else {
                Setting::create(['name'=>'platform_fees','value'=>$request->platform_fees]);
            }

            $count_gst = Setting::where(['name'=>'gst'])->count();
            if ($count_gst>0) {
                Setting::where(['name'=>'gst'])->update(['value'=>$request->gst]);
            } else {
                Setting::create(['name'=>'gst','value'=>$request->gst]);
            }

            $minimum_withdrawal_amount_count = Setting::where(['name'=>'minimum_withdrawal_amount'])->count();
            if ($minimum_withdrawal_amount_count) {
                Setting::where(['name'=>'minimum_withdrawal_amount'])->update(['value'=>$request->minimum_withdrawal_amount]);
            } else {
                Setting::create(['name'=>'minimum_withdrawal_amount','value'=>$request->minimum_withdrawal_amount]);
            }

            
            return redirect()->route('platform.fees.add')->with('success', 'Settings Added Successfully');
        } catch (\Exception $e) {
            return redirect()->route('platform.fees.add')->with('error', $e->getMessage());
        }
    }

    # Add PLATE FORM FEES PAGE
    // public function editPlateFormFeesPage($plateform_id)
    // {
    //     $plateForm = FreeSessionTime::find($plateform_id);
        
    //     return view('plateformFee.editPlateformFees', compact('plateForm','platform_fees','free_minute'));
    // }


    # ADD PLATE FORM FEES
    // public function updatePlateFormFees(Request $request,$plateform_id)
    // {
    //     try {
    //         $request->validate([
    //             'free_session_min' => 'required',
    //             'plateform_fees' => 'required',
    //             'status' => 'required',
    //         ]);

    //         $plateFormFees = FreeSessionTime::find($plateform_id);
    //         $plateFormFees->free_session_min = $request->free_session_min;
    //         $plateFormFees->plateform_fees = $request->plateform_fees;
    //         $plateFormFees->fees_value = ($request->plateform_fees / 100);
    //         $plateFormFees->status = $request->status;
    //         $plateFormFees->update();
    //         return redirect()->route('plateform.fees.list')->with('success', 'Plateform Fees Update Successfully');
    //     } catch (\Exception $e) {
    //         return redirect()->route('plateform.fees.list')->with('error', $e->getMessage());
    //     }
    // }

    // # DELETE PLATE FORM FEES
    // public function deletePlateFormFees($plateform_id){
    //     $plateFormFees = FreeSessionTime::find($plateform_id);
    //     if($plateFormFees){
    //         $plateFormFees->status = '2';
    //         $plateFormFees->update();
    //         return redirect()->route('plateform.fees.list')->with('success', 'Plateform Fees Delete Successfully');
    //     } else {
    //         return redirect()->route('plateform.fees.list')->with('error', 'Plateform Fees not found');
    //     }
    // }
}
