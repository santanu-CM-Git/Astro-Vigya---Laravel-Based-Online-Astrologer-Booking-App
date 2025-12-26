<?php

namespace App\Http\Controllers\Api\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\StoreWishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistC extends Controller
{
    //
    public function wishlist (Request $request) {
        $user_id = Auth::user()->id;

        if ($request->method()=='GET') {
            $data = StoreWishlist::where(['user_id'=>$user_id])->with('storeProduct')->get();
            return response()->json(['response'=>true,'message'=>__('message.wishlist'),'data'=>$data],200);
        } else if ($request->method()=='POST') {
            try {
                $request->validate([
                    'store_products_id' => 'required|integer'
                ]);
                $store_products_id = $request->store_products_id;

                $count = StoreWishlist::where(['user_id'=>$user_id,'store_products_id'=>$store_products_id])->count();
                if ($count > 0) {
                    $data = StoreWishlist::where(['user_id'=>$user_id,'store_products_id'=>$store_products_id])->delete();
                    return response()->json(['response'=>true,'message'=>__('message.wishlist_delete'),'data'=>$data],200);
                } else {
                    $data = StoreWishlist::create(['user_id'=>$user_id,'store_products_id'=>$store_products_id]);
                    return response()->json(['response'=>true,'message'=>__('message.wishlist_added'),'data'=>$data],200);
                }
                
            } catch (\Exception $e) {
                return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
            }
        }
    }

   
}
