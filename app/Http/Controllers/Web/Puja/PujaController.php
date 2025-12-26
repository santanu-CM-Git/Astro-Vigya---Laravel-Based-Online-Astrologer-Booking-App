<?php

namespace App\Http\Controllers\Web\Puja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Astrologer\{Puja, PujaBenefits, Month};
use Illuminate\Support\Facades\Storage;
use App\Models\User\OnlinePujaBooking;
use Carbon\Carbon;


class PujaController extends Controller
{
    # Puja List
    public function pujaList()
    {
        $sql = Puja::whereIn('status', ['1', '0'])->with('puja_benefit')->orderBy('id', 'desc');
        $getPujaCount = $sql->count();
        $getPujaList = $sql->get();

        // $puja_months = $sql->select('months')->get();
        // $months = json_decode($puja_months, true);
        // foreach ($months as $month) {
        //     $month_name[] = Month::where('id', $month->months)->value('month_name');
        // }

        $getBenefitList = PujaBenefits::where('status', '1')->get();
        // dd($getPujaList);
        return view('puja.pujaList', compact('getPujaList', 'getBenefitList', 'getPujaCount'));
    }

    # Puja add page
    public function addPujaPage()
    {
        $month = Month::select('id', 'month_name')->get();
        return view('puja.addPuja', compact('month'));
    }


    # Add Puja
    public function addPuja(Request $request)
    {
        // dd($request->all());
        try {
            $validator = Validator::make($request->all(), [
                'puja_name' => 'required|string|max:255',
                'puja_price' => 'required|numeric|min:0',
                'puja_title' => 'required|string|max:255',
                'puja_description' => 'required|string',
                'field' => 'required|array',
                'field.*' => 'string|max:255',
                'status' => 'required|in:1,0',
                'months' => 'required'
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                if ($request->puja_image) {
                    $image = $request->file('puja_image');
                    $imageName = date('Y-m-d-H-i-s') . rand(1000, 9999) . '.' . $image->getClientOriginalName();
                    $ext =  $image->getClientOriginalExtension();
                    $image->storeAs('public/puja-image', $imageName);
                    $puja_img = $imageName;
                }

                $date = json_encode($request->field);
                $months = json_encode($request->months);

                $addPuja = new Puja;
                $addPuja->puja_name   = $request->puja_name;
                $addPuja->price       = $request->puja_price;
                $addPuja->title       = $request->puja_title;
                $addPuja->description = $request->puja_description;
                $addPuja->months      = $months;
                $addPuja->date        = $date;
                $addPuja->image       = $puja_img;
                $addPuja->status      = $request->status;
                $addPuja->save();

                return redirect()->route('puja.list')->with('success', 'Puja added successfully!');
            }
        } catch (\Exception $e) {
            return redirect()->route('puja.list')->with('error', $e->getMessage());
        }
    }


    # PUJA DELETED
    public function pujaDelete($puja_id)
    {
        // dd($puja_id);
        $pujaDetails = Puja::whereIn('status', ['1', '0'])->where('id', $puja_id)->first();
        if (!empty($pujaDetails)) {
            $benefits = PujaBenefits::where('puja_id', $puja_id)->first();
            $benefits->status = '2';
            $benefits->update();

            $pujaDetails->status = '2';
            $pujaDetails->update();

            return redirect()->back()->with('success', 'Puja deleted successfully!');
        }
    }

    # PUJA EDIT
    public function pujaEdit($puja_id)
    {
        $pujaDetails = Puja::where('id', $puja_id)->first();
        $month = Month::select('id', 'month_name')->get();
        $puja_month = json_decode($pujaDetails->months);

        return view('puja.editPuja', ['pujaDetails' => $pujaDetails, 'month' => $month, 'puja_month' => $puja_month]);
    }

    # Puja Update
    public function pujaUpdate(Request $request, $puja_id)
    {
        //dd($request->all());
        try {
            $request->validate([
                'puja_name' => 'required|string|max:255',
                'puja_price' => 'required|numeric|min:0',
                'puja_title' => 'required|string|max:255',
                'puja_description' => 'required|string',
                'field' => 'required|array',
                'field.*' => 'string|max:255',
                'status' => 'required|in:1,0',
                 'months' => 'required'
            ]);


            $updatePuja = Puja::where('id', $puja_id)->first();

            if ($request->hasFile('puja_image')) {

                if ($updatePuja->image && Storage::exists('public/puja-image/' . $updatePuja->image)) {
                    Storage::delete('public/puja-image/' . $updatePuja->image);
                }

                $image = $request->file('puja_image');
                $imageName = date('Y-m-d-H-i-s') . rand(1000, 9999) . '.' . $image->getClientOriginalName();
                $ext =  $image->getClientOriginalExtension();
                $image->storeAs('public/puja-image', $imageName);
                $puja_img = $imageName;
            } else {
                $puja_img = $updatePuja->image;
            }

            $date = json_encode($request->field);
            $months = json_encode($request->months);


            $updatePuja->puja_name   = $request->puja_name;
            $updatePuja->price       = $request->puja_price;
            $updatePuja->title       = $request->puja_title;
            $updatePuja->description = $request->puja_description;
            $updatePuja->date        = $date;
            $updatePuja->months      = $months;
            $updatePuja->image       = $puja_img;
            $updatePuja->status      = $request->status;

            $updatePuja->update();

            //  dd($addPuja);

            return redirect()->route('puja.list')->with('success', 'Puja updates successfully!');
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }



    # Puja Benefit List
    public function pujaBenefitList()
    {
        return view('pujaBenefitList');
    }

    #Puja Add Benefit Page
    public function addPujaBenefitPage($puja_id)
    {
        $pujaDetails = Puja::where('id', $puja_id)->first();
        // dd($pujaDetails);
        return view('puja.benefit.addBenefits', compact('pujaDetails'));
    }

    # Puja Add Benefits
    public function addPujaBenefits(Request $request, $puja_id)
    {
        //dd($puja_id);
        try {
            $request->validate([
                'puja_description' => 'required',
            ]);

            // $benefits_header = json_encode($request->header);
            // $benefits_description = json_encode($request->title);

            $addBenefits = new PujaBenefits;
            $addBenefits->puja_id              = $puja_id;
            // $addBenefits->benefits_header      = $benefits_header;
            $addBenefits->benefits_description = $request->puja_description;
            $addBenefits->save();

            return redirect()->route('puja.list')->with('success', 'Benefit added successfully!');
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }

        //return view('addBenefits', compact('pujaDetails'));
    }

    # Edit Puja Benefits
    public function editPujaBenefits($puja_id)
    {
        $benefitDetails = PujaBenefits::with('puja_benefit')->where('puja_id', $puja_id)->first();
        return view('puja.benefit.editBenefits', compact('benefitDetails'));
    }

    # Update Puja Benefits
    public function updatePujaBenefits(Request $request, $benefit_id)
    {
        //dd($request->all());
        try {
            $request->validate([
                'puja_description' => 'required',
                
            ]);

            $updateBenefits = PujaBenefits::where('id', $benefit_id)->first();
            // $header = json_encode($request->header);
            // $title = json_encode($request->title);

          //  $updateBenefits->benefits_header      = $header;
            $updateBenefits->benefits_description = $request->puja_description;;
            $updateBenefits->update();
            return redirect()->route('puja.list')->with('success', 'Benefit updated successfully!');
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }

    # Puja Booking Page
    public function pujaBookingPage()
    {
        $booking_date = Carbon::now()->format('d-m-Y');
        $pujaDetails = OnlinePujaBooking::where('booking_date', '=', $booking_date)->with('userName', 'astrologerName', 'pujaName')->count();
        //dd($pujaDetails);
        return view('puja.bookingPujaList', compact('pujaDetails'));
    }
}
