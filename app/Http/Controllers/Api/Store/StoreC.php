<?php

namespace App\Http\Controllers\Api\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\Cart;
use App\Models\Store\StoreCategory;
use App\Models\Store\StoreProduct;
use App\Models\Store\StoreProductReview;
use App\Models\Store\StoreWishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreC extends Controller
{
    //
    public function category (Request $request) {
        try {
            $user_id = Auth::user()->id;
            $categories = StoreCategory::where(['status'=>'1'])->get();
            
            return response()->json(['response'=>true,'message'=>__('message.category_data'),'data'=>$categories]);

        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }

    public function category_product(Request $request)
    {
        try {
            $user_id = Auth::user()->id;

            // Validate input
            $request->validate([
                'category_id' => 'required|integer',
                'price_order' => 'nullable|string|in:asc,desc',
                's_price' => 'nullable|integer',
                'e_price' => 'nullable|integer',
                'search' => 'nullable|string',
            ]);

            $category_id = $request->category_id;
            $price_order = $request->price_order;
            $s_price = $request->s_price;
            $e_price = $request->e_price;
            $search = $request->search;


            // Fetch products with relationships and apply filters
            $query = StoreProduct::with(['storeCategory', 'storeVariations.storeVariationType'])
            ->where('category_id', $category_id) // Filter by category_id
            ->where('status', '1'); // Filter active products

            // Apply price ordering
            if ($price_order) {
            $query->orderBy('price', $price_order);
            }

            // Apply price range filter
            if ($s_price !== null && $e_price !== null) {
            $query->whereBetween('price', [$s_price, $e_price]);
            }

            // Apply search filter
            if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%$search%")
                    ->orWhere('description', 'LIKE', "%$search%");
            });
            }

            // Fetch the data
            $data = $query->paginate();

            // Process each product's variations
            $data->map(function ($product) use ($user_id) {
                $wishlistCount = StoreWishlist::where(['user_id'=>$user_id,'store_products_id'=>$product->id])->count();
                if ($wishlistCount>0) {
                    $product->is_wishlist = true;
                } else {
                    $product->is_wishlist = false;
                }

                if ($product->storeVariations) {
                    foreach ($product->storeVariations as $variation) {
                        // Decode variation_attributes
                        $attributeIds = json_decode($variation->variation_attributes);

                        // Fetch attributes and attach them to the variation
                        if (is_array($attributeIds)) {
                            $variation->attributes = \App\Models\Store\StoreVariationAttributes::whereIn('id', $attributeIds)
                                ->with('storeVariationType') // Eager load type
                                ->get()
                                ->map(function ($attribute) {
                                    return [
                                        'attribute' => $attribute->attribute,
                                        'type' => $attribute->storeVariationType->name ?? null,
                                    ];
                                });
                        }
                    }
                }
                return $product;
            });

            return response()->json(['response' => true, 'message' => __('message.product'), 'data' => $data], 200);
        } catch (\Exception $e) {
            return response()->json(['response' => false, 'message' => $e->getMessage()], 500);
        }
    }
   
    public function product_details (Request $request) {
        try {
            $user_id = Auth::user()->id;
            $request->validate([
                'store_product_id'=>'required|integer'
            ]);
            $store_product_id = $request->store_product_id;
            $data = StoreProduct::where(['id' => $store_product_id])->with(['storeCategory', 'storeVariations.storeVariationType'])->first();

                $wishlistCount = StoreWishlist::where(['user_id'=>$user_id,'store_products_id'=>$store_product_id])->count();
                if ($wishlistCount>0) {
                    $data->is_wishlist = true;
                } else {
                    $data->is_wishlist = false;
                }

                if ($data->storeVariations) {
                    foreach ($data->storeVariations as $variation) {
                        // Decode variation_attributes
                        $attributeIds = json_decode($variation->variation_attributes);

                        // Fetch attributes and attach them to the variation
                        if (is_array($attributeIds)) {
                            $variation->attributes = \App\Models\Store\StoreVariationAttributes::whereIn('id', $attributeIds)
                                ->with('storeVariationType') // Eager load type
                                ->get()
                                ->map(function ($attribute) {
                                    return [
                                        'attribute' => $attribute->attribute,
                                        'type' => $attribute->storeVariationType->name ?? null,
                                    ];
                                });
                        }
                    }
                }
                

            return response()->json(['response'=>true,'message'=>__('message.data'),'data'=>$data],200);

        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }

}
