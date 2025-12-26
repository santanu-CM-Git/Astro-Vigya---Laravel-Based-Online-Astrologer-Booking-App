<?php

namespace App\Models\Store;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class StoreBilling extends Model
{
    //
    protected $fillable = [
        'id',
        'group_id',
        'user_id',
        'subtotal',
        'coupon',
        'coupon_discount',
        'gst_amount',
        'shipping_address_id',
        'shipping_cost',
        'payment_method',
        'total_amount',
        'payment_gateway',
        'payment_gateway_order_id',
        'transaction_id',
        'payment_status',
        'shipping_track_link'
    ];

    public function user () {
        return $this->belongsTo(User::class,'user_id','id');
    }
    public function shippingAddress () {
        return $this->belongsTo(StoreAddress::class,'shipping_address_id');
    }
    public function orders () {
        return $this->belongsToMany(
            StoreOrder::class,
            'store_order_billings', // pivot table
            'store_billing_id',     // pivot table forign key id
            'store_order_id'        // pivot table forign key id
        );
    }
}
