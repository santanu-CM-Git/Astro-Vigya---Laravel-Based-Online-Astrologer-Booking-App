<?php

namespace App\Http\Controllers\Web\PlateForm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User\{CustomerFeedbackForm,CustomerFeedback};

class Feedback extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = CustomerFeedback::all();
        return view('feedback.list',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('feedback.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try{
        $request->validate([
            'feedback' => 'required'
        ]);
        $feedback = $request->feedback;
        $status = $request->status;
        $data = CustomerFeedback::create(['feedback_name'=>$feedback,'status'=>$status]);
        if ($data) {
            return redirect()->route('feedback.create')->with('success','Feedback Added Successfully');
        } else {
            return redirect()->route('feedback.create')->with('error','Something Went wrong');
        }
        } catch (\Exception $e) {
            return redirect()->route('feedback.create')->with('error', $e->getMessage());
        } 
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $data = CustomerFeedback::where(['id'=>$id])->first();
        return view('feedback.edit',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        try {
            $request->validate([
                'feedback' => 'required',
                'status' => 'required'
            ]);
            $data = CustomerFeedback::where(['id'=>$id])->update(['feedback_name'=>$request->feedback,'status'=>$request->status]);
            if ($data) {
                return redirect()->route('feedback.index')->with('success','Feedback Updated Successfully');
            } else {
                return redirect()->route('feedback.index')->with('error','Something Went Wrong');
            }
        } catch (\Exception $e) {
            return redirect()->route('feedback.index')->with('error',$e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        try{
            $data = CustomerFeedback::find($id)->delete();
            // $data = CustomerFeedback::where(['id'=>$id])->update(['status'=>3]); //status = 3 is deleted
            if ($data) {
                return redirect()->route('feedback.index')->with('success','Feedback Deleted Successfully');
            } else {
                return redirect()->route('feedback.index')->with('error','Something Went Wrong');
            }
        } catch (\Exception $e) {
            return redirect()->route('feedback.index')->with('error',$e->getMessage());
        }
    }
}
