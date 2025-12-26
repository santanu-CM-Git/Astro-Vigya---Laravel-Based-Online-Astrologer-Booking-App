<?php

namespace App\Http\Controllers;

use App\Models\Course as ModelsCourse;
use Illuminate\Http\Request;

class Course extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $course = ModelsCourse::paginate(10);
        return view('course.list',['courses'=>$course]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('course.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try {
            $request->validate([
                'course_name'=>'required|string:255',
                'thumbnail'=>'required|image',
                'video_link'=>'required|url',
                'status'=>'required'
            ]);

            if ($request->hasFile('thumbnail')) {
                $thumbnail = time() . '.' . $request->thumbnail->extension();
                $request->file('thumbnail')->storeAs('public/course', $thumbnail);
            }
            // dd($category_image);
            // StoreCategory();
            $insert = ModelsCourse::create([
                'course_name'=>$request->course_name,
                'thumbnail'=>$thumbnail,
                'video_link'=>$request->video_link,
                'status'=>$request->status
            ]);

            if ($insert) {
                return redirect()->route('course.create')->with('success','Course Added Successfully');
            } else {
                return redirect()->route('course.create')->with('failed','Something went Wrong');
            }

        } catch (\Exception $e) {
            // dd($e->getMessage());
            return redirect()->route('course.create')->with('failed',$e->getMessage());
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
        $course = ModelsCourse::find($id);
        return view('course.edit',compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        try{
            $request->validate([
                'course_name' => 'required',
                'thumbnail' => 'image',
                'video_link' => 'required|url',
                'status' => 'required'
            ]);

                 // Fetch the existing record
            $course = ModelsCourse::findOrFail($id);
            
            if ($request->hasFile('thumbnail')) {
                // Delete old image
                $oldImagePath = $course->getAttributes()['thumbnail'];
                if ($oldImagePath && \Storage::exists('public/course/' . $oldImagePath)) {
                    \Storage::delete('public/course/' . $oldImagePath);
                }

                // Store new image
                $newImageName = time() . '.' . $request->thumbnail->extension();
                $request->file('thumbnail')->storeAs('public/course', $newImageName);

                // Update the image field
                $thumbnail = $newImageName; // Store only the filename
            } else {
                $thumbnail = $course->getAttributes()['thumbnail']; // Store only the filename
            }
        
            $update = $course->update([
                'course_name'=>$request->course_name,
                'thumbnail'=>$thumbnail,
                'video_link'=>$request->video_link,
                'status'=>$request->status
            ]);
            
            return redirect()->route('course.index')->with('success','Course Updated Successfully');

        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        try {
            $course = ModelsCourse::find($id);

            // Delete the associated image from storage
            if ($course->thumbnail && \Storage::exists('public/course/' . $course->thumbnail)) {
                \Storage::delete('public/course/' . $course->thumbnail);
            }

            $delete = $course->delete();
            return redirect()->route('course.index')->with('success','Course Deleted Successfully');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->route('course.index')->with('failed',$e->getMessage());
        }
    }

    public function course () {
        $course = ModelsCourse::where(['status'=>'1'])->orderBy('id','desc')->paginate(10);
        return response()->json(['response'=>true,'message'=>__('message.data'),'data'=>$course],200);
    }

}
