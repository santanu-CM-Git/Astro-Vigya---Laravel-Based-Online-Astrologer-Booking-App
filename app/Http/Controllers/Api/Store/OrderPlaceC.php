<?php

namespace App\Http\Controllers\Api\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\Cart;
use App\Models\Store\StoreBilling;
use App\Models\Store\StoreOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Events\OrderPlaceEvent;
use App\Jobs\OrderCreateShipment;
use App\Models\Store\StoreProduct;
use App\Models\Store\StoreProductReview;
use App\SMSGateway;

class OrderPlaceC extends Controller
{
    use SMSGateway;
    
    //
    public function order_place (Request $request) {
        $user_id = Auth::user()->id;

        try {
            $request->validate([
                'gst' => 'required',
                'coupon' => 'nullable',
                'coupon_discount' => 'nullable',
                'shipping_address_id'=>'required|integer',
                'shipping_cost' => 'nullable',
                'payment_method' => 'nullable|string',
                'payment_gateway' => 'nullable|string',
                'payment_gateway_order_id' => 'nullable|string',
                'transaction_id' => 'nullable|string',
                'payment_status' => 'string',
                'shipping_track_link' => 'nullable',
                
            ]);

            // DB::beginTransaction();
            $group_id = StoreOrder::max('group_id') + 1;

            
            $cartItems = Cart::where(['user_id'=>$user_id])->get();
            if ($cartItems->isEmpty()) {
                return response()->json(['response'=>false,'message'=>__('message.cart_empty')],400);
            }
            // dd($cartItems);
            $totalAmount = 0;

            foreach ($cartItems as $cart) {
                $order = StoreOrder::create([
                    'group_id' => $group_id,
                    'user_id' => $user_id,
                    'store_product_id' => $cart->store_products_id,
                    'store_product_variation_id' => $cart->store_product_variations_id,
                    'price' => $cart->price,
                    'qty' => $cart->qty
                ]);
                $orderIds[] = $order->id;
                $totalAmount += $cart->price * $cart->qty;

                
            }
            

            $billing = StoreBilling::create([
                'group_id' => $group_id,
                'user_id' =>  $user_id,
                'subtotal' => $totalAmount ?? 0.00,
                'coupon' => $request->coupon ?? '',
                'coupon_discount' => $request->coupon_discount ?? 0.00,
                'gst_amount' => $request->gst,
                'shipping_address_id' => $request->shipping_address_id,
                'shipping_cost' => $request->shipping_cost ?? 0.00,
                'payment_method' => $request->payment_method ?? 'cod',
                'total_amount' => $totalAmount + $request->shipping_cost ?? 0.00,
                'payment_gateway' => $request->payment_gateway ?? '',
                'payment_gateway_order_id' => $request->payment_gateway_order_id ?? '',
                'transaction_id' => $request->transaction_id ?? '',
                'payment_status' => $request->payment_status ?? 'paid',
                'shipping_track_link' => $request->shipping_track_link ?? '',
            ]);

            $billing->orders()->attach($orderIds);
            
            event(new OrderPlaceEvent($user_id));

            dispatch(new OrderCreateShipment($group_id));
            $this->sms_order_place(Auth::user(),$group_id);

            return response()->json([
                'response' => true,
                'message' => __('message.order_placed'),
                'billing_id' => $billing->id,
            ], 200);

        } catch (\Exception $e) {
            // DB::rollBack();
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }

    public function my_order (Request $request) {
        $user_id = Auth::user()->id;
        try {
            $order = StoreOrder::orderBy('created_at','desc')->where('user_id',$user_id)->with('storeProduct','storeProductVarient','orders','orders.shippingAddress')->paginate();
            // dd($order);
            // Add the 'order_group_id' dynamically to each order
            $order->transform(function ($order) {
                $order->order_group_id = 'ASTRO-ORD-' . $order->group_id;
                return $order;
            });

            return response()->json(['response'=>true,'message'=>__('message.order_list'),'data'=>$order],200);

        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
        }
    }

    public function product_review (Request $request) {
        $user_id = Auth::user()->id;
        if ($request->method()==='GET') {
            $request->validate([
                'store_product_id' => 'required|integer'
            ]);
            $reviews = StoreProductReview::where(['store_product_id'=>$request->store_product_id])->with('user')->paginate();
            return response()->json(['response'=>true,'message'=>__('message.all_review'),'data'=>$reviews],200);

        } else if ($request->method()==='POST') {
            
            try {
                $request->validate([
                    'store_product_id' => 'required|integer',
                    'star' => 'required|integer',
                    'comment' => 'nullable|string'
                ]);
                $review = new StoreProductReview();
                $review->user_id = $user_id;
                $review->store_product_id = $request->store_product_id;
                $review->star = $request->star;
                $review->comment = $request->comment;
                $review->save();
    
                return response()->json(['response'=>true,'message'=>__('message.product_review')],200);
    
            } catch (\Exception $e) {
                return response()->json(['response'=>false,'message'=>$e->getMessage()],500);
            }
        }
    }
}
