<?php

namespace App\Http\Controllers\Api\Store;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Store\Cart;
use App\Models\Store\StoreAddress;
use Exception;
use Illuminate\Http\Request;

class CartC extends Controller
{
    //
    public function add_to_cart (Request $request) {
        $user_id = Auth::user()->id;
        if ($request->method()=='GET'){
            $cart = Cart::where(['user_id'=>$user_id])->with('storeProduct','storeProductVarient')->get();
            return response()->json(['response'=>true,'message'=>__('message.cart'),'data'=>$cart],200);
        } else {
            try {
                $request->validate([
                    'store_products_id' => 'required|integer|exists:store_products,id',
                    'store_product_variations_id' => 'nullable|integer|exists:store_product_variations,id',
                    'price' => 'required|numeric',
                    // 'qty' => 'nullable|integer'
                ]);
                $store_products_id = $request->store_products_id;
                $store_product_variations_id = $request->store_product_variations_id;
                $price = $request->price;
                // $qty = $request->qty;
                // if ($qty=='') {$qty=1;}
                $count = Cart::where(['store_products_id'=>$store_products_id,'store_product_variations_id'=>$store_product_variations_id,'user_id'=>$user_id])->count();
                if ($count>0) {
                    if ( $store_products_id!='' && $store_product_variations_id!='') {
                        Cart::where(['store_products_id'=>$store_products_id,'store_product_variations_id'=>$store_product_variations_id,'user_id'=>$user_id])->increment('qty',1); //qty increment
                    } else {
                        Cart::where(['store_products_id'=>$store_products_id])->increment('qty',1); //qty increment
                    }
                } else {
                    $insert = Cart::create([
                        'user_id'=> $user_id,
                        'store_products_id'=>$store_products_id,
                        'store_product_variations_id'=>$store_product_variations_id,
                        'price'=>$price,
                        // 'qty'=>$qty
                    ]);
                }
                return response()->json(['response'=>true,'message'=>__('message.cart_successfully')],200);

            } catch (Exception $e) {
                return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
            }
        }
    }


    public function cart_item_delete (Request $request) {
        $user_id = Auth::user()->id;
        try {
            $request->validate([
                'cart_id'=>'required|integer|exists:carts,id'
            ]);
            $cart_id = $request->cart_id;
            Cart::where(['id'=>$cart_id,'user_id'=>$user_id])->delete();
            return response()->json(['response'=>true,'message'=>__('message.cart_delete')],200);
        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }

    public function cart_qty_update (Request $request) {
        $user_id = Auth::user()->id;
        try {
            $request->validate([
                'cart_id'=>'required|integer|exists:carts,id',
                'qty' => 'required|integer'
            ]);
            $cart_id = $request->cart_id;
            $qty = $request->qty;

            $update = Cart::where(['id'=>$cart_id,'user_id'=>$user_id])->update(['qty'=>$qty]);
            return response()->json(['response'=>true,'message'=>__('message.qty_update')],200);
        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }

    public function address (Request $request) {
        $user_id = Auth::user()->id;
        try {
            $data = StoreAddress::where(['user_id'=>$user_id])->orderBy('id','desc')->get();
            return response(['response'=>true,'message'=>__('message.data'),'data'=>$data],200);
        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }

    public function save_address(Request $request)
    {
        try {
            $user_id = Auth::id();
            // Validation
            $request->validate([
                'title'     => 'nullable|string|max:255',
                'name'      => 'required|string|max:255',
                'mobile_no' => 'required|digits:10',
                'pincode'   => 'required|digits:6',
                'city'      => 'required|string|max:255',
                'state'     => 'required|string|max:255',
                'flat_no'   => 'required|string|max:255',
                'area'      => 'required|string|max:255',
                'landmark'  => 'nullable|string|max:255',
            ]);

        

            // Save the address to the database
            $address = StoreAddress::create([
                'user_id'   => $user_id,
                'title'     => $request->title ?? null, // Handle nullable fields
                'name'      => $request->name,
                'mobile_no' => $request->mobile_no,
                'pincode'   => $request->pincode,
                'city'      => $request->city,
                'state'     => $request->state,
                'flat_no'   => $request->flat_no,
                'area'      => $request->area,
                'landmark'  => $request->landmark ?? null, // Handle nullable fields
            ]);

            // Return success response
            return response()->json([
                'response' => true,
                'message'  => __('message.address_saved'),
                'data'     => $address,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'response' => false,
                'message'  => __('message.address_failed'),
            ], 500);
        }
    }


}
