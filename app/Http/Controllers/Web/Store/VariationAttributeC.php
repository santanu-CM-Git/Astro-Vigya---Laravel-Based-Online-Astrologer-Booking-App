<?php

namespace App\Http\Controllers\Web\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\StoreVariationAttributes as VariationAttributes;
use App\Models\Store\StoreVariationType as VariationType;
use Illuminate\Http\Request;

class VariationAttributeC extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = VariationAttributes::with('storeVariationType')->get();
        return view('store.varientionValue.list',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $variationTYpes = VariationType::where(['status'=>'1'])->get();
        return view('store.varientionValue.add',compact('variationTYpes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try {
            $request->validate([
                'variationType' => 'required',
                'attribute' => 'required',
                'status' => 'required'
            ]);
            $insert = VariationAttributes::create([
                'variation_type_id' => $request->variationType,
                'attribute' => $request->attribute,
                'status' => $request->status,
            ]);
            if ($insert) {
                return redirect()->route('store-variation-attributes.index')->with('success','Attribute Added Successfully');
            } else {
                return redirect()->route('store-variation-attributes.index')->with('failed','Something Went Wrong');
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
        $variationTYpes = VariationType::where(['status'=>'1'])->get();
        $data = VariationAttributes::where(['id'=>$id])->first();
        return view('store.varientionValue.edit',compact('variationTYpes','data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        try {
            $request->validate([
                'variationType' => 'required',
                'attribute' => 'required',
                'status' => 'required'
            ]);
            $update = VariationAttributes::where(['id'=>$id])->update([
                'variation_type_id' => $request->variationType,
                'attribute' => $request->attribute,
                'status' => $request->status,
            ]);
            if ($update) {
                return redirect()->route('store-variation-attributes.index')->with('success','Attribute Update Successfully');
            } else {
                return redirect()->route('store-variation-attributes.index')->with('failed','Something Went Wrong');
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
            $delete = VariationAttributes::where(['id'=>$id])->delete();
            return redirect()->route('store-variation-attributes.index')->with('success','Attribute Deleted Successfully');

        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
}
