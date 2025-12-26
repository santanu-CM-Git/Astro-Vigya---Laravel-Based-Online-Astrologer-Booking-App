<?php

namespace App\Http\Controllers\Web\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\StoreVariationType as StoreVariationType;
use Illuminate\Http\Request;

class VariationType extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = StoreVariationType::all();
        return view('store.variationType.list',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('store.variationType.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try {
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
                'status' => 'required'
            ]);
            $restore_variation = StoreVariationType::withTrashed()->where('slug',$request->slug)->first();
            if ($restore_variation) {
                $restore_variation->restore();
                return redirect()->route('store-variation-type.create')->with('success','Variation Restore Successfully');

            } else {
            $insert = StoreVariationType::create([
                'name' => $request->name,
                'slug' => $request->slug,
                'status' => $request->status
            ]);
                return redirect()->route('store-variation-type.create')->with('success','Variation Created Successfully');
                
            }
        } catch (\Exception $e) {
            dd($e->getMessage());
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
        $data = StoreVariationType::findorfail($id);
        return view('store.variationType.edit',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        try {
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
                'status' => 'required'
            ]);
            $update = StoreVariationType::where('id',$id)->update([
                'name' => $request->name,
                'slug' => $request->slug,
                'status' => $request->status
            ]);
            if($update) {
                return redirect()->route('store-variation-type.index')->with('success','Variation Created Successfully');
            } else {
                return redirect()->route('store-variation-type.index')->with('failed','Something Went Wrong');
            }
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
            $data = StoreVariationType::findorFail($id);
            $data->delete($id);
            return redirect()->route('store-variation-type.index')->with('success','Variation Deleted Successfully');
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
}
