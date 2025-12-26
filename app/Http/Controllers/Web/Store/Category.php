<?php

namespace App\Http\Controllers\Web\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\StoreCategory as StoreCategory;
use App\Models\Store\StoreVariationType as VariationType;
use Illuminate\Http\Request;

class Category extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = StoreCategory::all();
        return view('store.category.category',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $variationTypes = VariationType::Where(['status'=>'1'])->get();
        return view('store.category.add',compact('variationTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try {
            $request->validate([
                'category_name'=>'required',
                'category_image'=>'required|image|mimes:jpeg,png,jpg,gif',
                'status'=>'required',
                'variation_types' => 'nullable',
                'variation_types' => 'nullable|exists:store_variation_types,id',
            ]);

            if ($request->hasFile('category_image')) {
                $category_image = time() . '.' . $request->category_image->extension();
                $request->file('category_image')->storeAs('public/storeCategory', $category_image);
            }
            // dd($category_image);
            // StoreCategory();
            $insert = StoreCategory::create([
                'name'=>$request->category_name,
                'image'=>$category_image,
                'status'=>$request->status,
                // 'variation_types' => $request->variation_types
            ]);
            if ($request->variation_types!=null) {
                $insert->storeVariationTypes()->sync($request->variation_types); // Sync variation types
            }

            if ($insert) {
                return redirect()->route('store-category.create')->with('success','Category Added Successfully');
            } else {
                return redirect()->route('store-category.create')->with('failed','Something went Wrong');
            }
        } catch (\Exception $e) {
            dd($e->getMessage());
            abort(404);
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
        $variationTypes = VariationType::Where(['status'=>'1'])->get();
        $data = StoreCategory::where(['id'=>$id])->first();
        return view('store.category.edit',compact('data','variationTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        try {
            $request->validate([
                'category_name'=>'required',
                'status'=>'required',
                'variation_types' => 'nullable',
                'variation_types' => 'nullable|exists:store_variation_types,id',
                'category_image' => 'nullable|image',
            ]);
             // Fetch the existing record
        $storeCategory = StoreCategory::findOrFail($id);
        
        if ($request->hasFile('category_image')) {
            // Delete old image
            $oldImagePath = $storeCategory->getAttributes()['image'];
            if ($oldImagePath && \Storage::exists('public/storeCategory/' . $oldImagePath)) {
                \Storage::delete('public/storeCategory/' . $oldImagePath);
            }

            // Store new image
            $newImageName = time() . '.' . $request->category_image->extension();
            $request->file('category_image')->storeAs('public/storeCategory', $newImageName);

            // Update the image field
            $image = $newImageName; // Store only the filename
        } else {
            $image = $storeCategory->getAttributes()['image']; // Store only the filename
        }
        
            $update = $storeCategory->update([
                'name'=>$request->category_name,
                'image'=>$image,
                'status'=>$request->status
            ]);
            if ($request->variation_types!=null) {
                $storeCategory->storeVariationTypes()->sync($request->variation_types); // Sync variation types
            }else {
                // Unsync all variation types if none are provided
                $storeCategory->storeVariationTypes()->sync([]);
            }
                return redirect()->route('store-category.index')->with('success','Category Updated Successfully');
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
            // Fetch the category record
            $storeCategory = StoreCategory::findOrFail($id);
    
            // Delete the associated image from storage
            if ($storeCategory->image && \Storage::exists('public/storeCategory/' . $storeCategory->image)) {
                \Storage::delete('public/storeCategory/' . $storeCategory->image);
            }
            $storeCategory->variationTypes()->detach();
            // Delete the category record
            $storeCategory->delete();
    
            return redirect()->route('store-category.index')->with('success', 'Category Deleted Successfully');
        } catch (\Exception $e) {
            return redirect()->route('store-category.index')->with('failed', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
