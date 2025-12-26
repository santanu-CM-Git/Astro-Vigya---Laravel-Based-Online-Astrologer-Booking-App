<?php

namespace App\Http\Controllers\Web\YearOfExprience;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Astrologer\{YearOfExprience};

class YearOfExprienceController extends Controller
{
    # YEAR OF EXPIRENCE LISTING
    public function yearOfExprienceListPage()
    {
        $yoe = YearOfExprience::whereIn('status', ['0', '1'])->get();
        $yoe_count  = count($yoe);
        return view('yearOfExprience.yoeList', compact('yoe', 'yoe_count'));
    }

    # ADD YEAR OF EXPERIENCE PAGE
    public function addYearOfExpriencePage()
    {
        return view('yearOfExprience.addYoe');
    }

    # ADD YEAR OF EXPERIENCE
    public function addYearOfExprience(Request $request)
    {
        try {
            $request->validate([
                'expriences_years' => 'required|string|max:255',
                'status' => 'required',
            ]);

            $addYoe = new YearOfExprience;
            $addYoe->expriences_years = $request->expriences_years;
            $addYoe->save();

            $updateYoe = YearOfExprience::where('id', $addYoe->id)->first();
            $updateYoe->status = $request->status;
            $updateYoe->update();

            return redirect()->route('year-of-exprience.list')->with('success', 'Year of Exprience added successfully!');
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }

    # EDIT YEAR OF EXPERIENCE PAGE
    public function editYearOfExpriencePage($yoe_id){
        $yoe = YearOfExprience::where('id', $yoe_id)->first();
        return view('yearOfExprience.editYoe', compact('yoe'));
    }

    # EDIT YEAR OF EXPERIENCE
    public function updateYearOfExprience(Request $request ,$yoe_id)
    {
        try {
            $request->validate([
                'expriences_years' => 'required|string|max:255',
                'status' => 'required',
            ]);

            $updateYoe = YearOfExprience::where('id', $yoe_id)->first();
            $updateYoe->expriences_years = $request->expriences_years;
            $updateYoe->status = $request->status;
            $updateYoe->update();

            return redirect()->route('year-of-exprience.list')->with('success', 'Year of Exprience update successfully!');
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }

    # DELETE YEAR OF EXPIRENCE
    public function deleteYearOfExprience($yoe_id)
    {
        $deleteCourse = YearOfExprience::find($yoe_id);
        if ($deleteCourse) {
            $deleteCourse->status = '2';
            $deleteCourse->update();
            return redirect()->route('year-of-exprience.list')->with('success', 'Year of Exprience deleted successfully!');
        }
    }

}
