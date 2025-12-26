<?php

namespace App\Http\Controllers\Web\Store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Store\StoreCategory as Category;
use App\Models\Store\StoreCategory;
use App\Models\Store\StoreProduct;
use App\Models\Store\StoreProductVariation;
use App\Models\Store\StoreVariationType as VariationType;
use App\Models\Store\StoreVariationAttributes as VariationAttributes;
use App\Models\Store\StoreVariationAttributes;
use Illuminate\Validation\Rule;

class Product extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = StoreProduct::where(['status'=>'1'])->with('storeCategory')->get();
        return view('store.product.list',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $categories = Category::where(['status'=>'1'])->get();
        // dd($categories);
        return view('store.product.add',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try {
            $request->validate([
                'name' => 'required|string:255',
                'category_id' => 'required|integer',
                'origin' => 'required|string',
                'description' => 'required',
                'benefit' => 'required',
                'refund' => 'required',
                'max_price' => 'required|integer',
                'price' => 'required|integer',
                'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'is_varient' => 'required',
                'status' => 'required',
                'sku'       => 'required|unique:store_products,sku',
                'hsn'       => 'required|unique:store_products,hsn',
                'length'    => 'required',
                'breadth'   => 'required',
                'height'    => 'required',
                'weight'    => 'required',
            ]);

            $filenames = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    // dd(1);
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $image->storeAs('public/storeProduct', $filename); // Store each image
                    $filenames[] = $filename; // Add filename to array
                }
            }
            $images = implode(',', $filenames);

            $insert = StoreProduct::create([
                'name' => $request->name,
                'category_id' => $request->category_id,
                'origin' => $request->origin,
                'description' => $request->description,
                'benefit' => $request->benefit,
                'refund' => $request->refund,
                'max_price' => $request->max_price,
                'price' => $request->price,
                'images' => $images,
                'is_varient' => $request->is_varient,
                'status' => $request->status,
                'sku' => $request->sku,
                'hsn' => $request->hsn,
                'length' => $request->length,
                'breadth' => $request->breadth,
                'height' => $request->height,
                'weight' => $request->weight
            ]);
            return redirect()->route('store-product.index')->with('success','Product Added Successfully');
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
        $categories = Category::where(['status'=>'1'])->get();
        $data = StoreProduct::where(['id'=>$id])->with('storeVariations','storeCategory.storeVariationTypes')->first();
        // Check if the product has variation types
        $hasVariationTypes = $data->storeCategory->storeVariationTypes->isNotEmpty();
        return view('store.product.edit',compact('data','categories','id','hasVariationTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        try {
            $request->validate([
                'name' => 'required|string:255',
                'category_id' => 'required|integer',
                'origin' => 'required|string',
                'description' => 'required',
                'benefit' => 'required',
                'refund' => 'required',
                'max_price' => 'required|integer',
                'price' => 'required|integer',
                'is_varient' => 'required',
                'status' => 'required',
                'sku'       => 'required',Rule::unique('store_products', 'sku')->ignore($id),
                'hsn'       => 'required',Rule::unique('store_products', 'hsn')->ignore($id),
                'length'    => 'required',
                'breadth'   => 'required',
                'height'    => 'required',
                'weight'    => 'required'
            ]);

            $product = StoreProduct::findorfail($id);

            if ($request->hasFile('images')) {
                $request->validate([
                    'images.*' => 'image'
                ]);
                foreach ($request->file('images') as $image) {
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $image->storeAs('public/storeProduct', $filename); // Store each image
                    $filenames[] = $filename; // Add filename to array
                }
                $product->images = implode(',', $filenames);
            }

            $product->name = $request->name;
            $product->category_id = $request->category_id;
            $product->origin = $request->origin;
            $product->description = $request->description;
            $product->benefit = $request->benefit;
            $product->refund = $request->refund;
            $product->max_price = $request->max_price;
            $product->price = $request->price;
            $product->is_varient = $request->is_varient;
            $product->status = $request->status;
            $product->sku = $request->sku;
            $product->hsn = $request->hsn;
            $product->length = $request->length;
            $product->breadth = $request->breadth;
            $product->height = $request->height;
            $product->weight = $request->weight;
            

            $product->save();

            return redirect()->route('store-product.edit',['store_product'=>$id])->with('success','Product Updated Successfully');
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
    }




    // Fetch variation types by category
    public function getVariationTypes($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        // Get related variation types
        $variationTypes = $category->variationTypes()->where('status', '1')->get();

        return response()->json($variationTypes);
    }

    // Fetch variation attributes by variation type
    public function getVariationAttributes($typeId)
    {
        $variationType = VariationType::findOrFail($typeId);
        // dd($variationType);
        // Get related attributes
        $attributes = $variationType->variationAttribute()->where('status', '1')->get();

        return response()->json($attributes);
    }

    public function add_varient ($id) {
        $product = StoreProduct::findorfail($id);
        $category_id = $product->category_id;
        $category_types = StoreCategory::where('id', $category_id)
        ->with([
            'storeVariationTypes', // Fetch variation types
            'storeVariationTypes.storeVariationAttributes' // Fetch variation attributes for each variation type
        ])
        ->first();
        return view('store.product.addVarient',compact('product','category_id','category_types'));
    }

    public function storeVariant(Request $request)
    {
        // Validate the input
        $validated = $request->validate([
            'product_id' => 'required|exists:store_products,id',
            'variation_attributes' => 'required|array',
            'variation_attributes.*' => 'exists:store_variation_attributes,id',
            'price' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
        ]);
        // dd(json_encode($validated['variation_attributes']));
        // Save the variant with JSON-encoded attributes
        $variant = StoreProductVariation::create([
            'store_products_id' => $validated['product_id'],
            'variation_attributes' => json_encode($validated['variation_attributes']),
            'price' => $validated['price'],
            'stock' => $validated['stock'],
        ]);

        return redirect()->back()->with('success', 'Variant added successfully!');
    }

    public function showVariants($productId)
    {
        $product = StoreProduct::with('storeProductVariations')->findOrFail($productId);

        return view('store.product.variants', compact('product'));
    }

    public function editVarient ($id) {
        $product = StoreProductVariation::with('storeProduct')->where(['id'=>$id])->first();
        // $product = StoreProduct::findorfail($id);
        $category_id = $product->storeProduct->category_id;
        $category_types = StoreCategory::where('id', $category_id)
        ->with([
            'storeVariationTypes', // Fetch variation types
            'storeVariationTypes.storeVariationAttributes' // Fetch variation attributes for each variation type
        ])
        ->first();
        return view('store.product.editVarient',compact('product','category_id','category_types'));
    }

    public function updateVarient (Request $request, $id) {
        try {
        $validated = $request->validate([
            'product_id' => 'required|exists:store_products,id',
            'variation_attributes' => 'required|array',
            'variation_attributes.*' => 'exists:store_variation_attributes,id',
            'price' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
        ]);
        // dd(json_encode($validated['variation_attributes']));
        // Save the variant with JSON-encoded attributes
        $variant = StoreProductVariation::where(['id'=>$id])->update([
            // 'store_products_id' => $validated['product_id'],
            'variation_attributes' => json_encode($validated['variation_attributes']),
            'price' => $validated['price'],
            'stock' => $validated['stock'],
        ]);

        return redirect()->back()->with('success', 'Variant added successfully!');
        } catch (\Exception $e) {
            dd($e->getMessage());
        } 
    }

    public function destroyVarient () {

    }




}
