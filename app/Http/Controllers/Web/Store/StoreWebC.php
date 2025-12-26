<?php

namespace App\Http\Controllers\Web\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\StoreOrder;
use Illuminate\Http\Request;

class StoreWebC extends Controller
{
    //
    public function orders () {
        $data = StoreOrder::with(['user','storeProduct','storeProductVarient','orders','orders.shippingAddress'])->orderBy('id','desc')->paginate();
        // dd($data);
        return view('store.order.list',compact('data'));
    }

    public function order_details ($id) {
        $data = StoreOrder::where(['id'=>$id])->with('user','storeProduct','storeProductVarient','orders.shippingAddress')->first();
        // dd($data->storeProduct->images);
        return view('store.order.details',compact('data'));
    }

    public function user_orders ($user_id) {
        $data = StoreOrder::where(['user_id'=>$user_id])->with('user','storeProduct','storeProductVarient','orders','orders.shippingAddress')->orderBy('id','desc')->paginate();
        return view('store.order.user_order',compact('data'));
    }
}
