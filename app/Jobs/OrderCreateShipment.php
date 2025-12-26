<?php

namespace App\Jobs;

use App\Models\Store\StoreBilling;
use App\Models\Store\StoreOrder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Carbon;

class OrderCreateShipment implements ShouldQueue
{
    use Queueable;
    public $order_group_id;
    /**
     * Create a new job instance.
     */
    public function __construct($order_group_id)
    {
        //
        $this->order_group_id = $order_group_id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        $orders = [];

        $rows = StoreOrder::where(['group_id'=>$this->order_group_id])->with('user','storeProduct','storeProduct.storeVariations','orders','orders.shippingAddress')->get();
        foreach ($rows as $row) {
            $id = $row->id;
            $billing_id = $row->orders[0]->id;
            $total_amount = $row->orders[0]->total_amount;
            $user_id            = $row->user_id;
            $store_product_id   = $row->store_product_id;
            $store_product_variation_id = $row->store_product_variation_id;
            $price      = $row->price;
            $qty        = $row->qty;
            $created_at = $row->created_at;
            $pname       = $row->storeProduct->name;
            $sku        = $row->storeProduct->sku;
            $hsn        = $row->storeProduct->hsn;
            $length     = $row->storeProduct->length;
            $breadth    = $row->storeProduct->breadth;
            $height     = $row->storeProduct->height;
            $weight     = $row->storeProduct->weight;
            $sku        = $sku.'-'.$store_product_variation_id;

            $full_name = $row->user->full_name;
            $email     = $row->user->email;
            $mobile    = $row->user->mobile;


            

            if (!empty($row->orders)) {
                $pivot = $row->orders[0]->pivot;
                $shippingAddress = $row->orders[0]->shippingAddress;
                
                $shipname = $shippingAddress->name ?? '';
                $exp_name = explode(' ', $shipname);

                $firstname = $exp_name[0] ?? ''; // First part of the name
                $lastname = isset($exp_name[1]) ? $exp_name[1] : '';

                $shipmobile_no = $shippingAddress->mobile_no ?? '';
                $pincode = $shippingAddress->pincode ?? '';
                $city = $shippingAddress->city ?? '';
                $state = $shippingAddress->state ?? '';
                $flat_no = $shippingAddress->flat_no ?? '';
                $area = $shippingAddress->area ?? '';
                $landmark = $shippingAddress->landmark ?? '';
            
            }

            $orders_items[] = [
                "name" => $pname,
                "sku" => $sku,
                "units" => $qty,
                "selling_price" => $price,
                "discount" => "",
                "tax" => "",
                "hsn" => $hsn
                ];

        }
        $orders_items = json_encode($orders_items);
        \Log::info("Order List :". $orders_items);
            

            $client = new Client([
                'base_uri' => env('SHIPROCKET_API_URL'),
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
            ]);

            $response = $client->post('auth/login', [
                'json' => [
                    'email' => env('SHIPROCKET_EMAIL'),
                    'password' => env('SHIPROCKET_PASSWORD'),
                ],
            ]);

            $res = json_decode($response->getBody(), true);
            $token = $res['token'];

            


            $payload = [
                "order_id" => time() . '-' . $this->order_group_id,
                "order_date" => $created_at,
                "pickup_location" => "Primary",
                "channel_id" => env('SHIPROCKET_CHANEL_ID'),
                "comment" => "",
                "reseller_name" => "",
                "company_name" => "",
                "billing_customer_name" => $firstname,
                "billing_last_name" => $lastname,
                "billing_address" => $flat_no . ' ' . $area,
                "billing_address_2" => $landmark,
                "billing_isd_code" => '+91',
                "billing_city" => $city,
                "billing_pincode" => $pincode,
                "billing_state" => $state,
                "billing_country" => "India",
                "billing_email" => $email,
                "billing_phone" => $shipmobile_no,
                "billing_alternate_phone" => '',
                "shipping_is_billing" => true,
                "shipping_customer_name" => "",
                "shipping_last_name" => "",
                "shipping_address" => "",
                "shipping_address_2" => "",
                "shipping_city" => "",
                "shipping_pincode" => "",
                "shipping_country" => "",
                "shipping_state" => "",
                "shipping_email" => "",
                "shipping_phone" => "",
                "order_items" => json_decode($orders_items),
                "payment_method" => "Prepaid",
                "shipping_charges" => 0,
                "giftwrap_charges" => 0,
                "transaction_charges" => 0,
                "total_discount" => 0,
                "sub_total" => $total_amount,
                "length" => $length,
                "breadth" => $breadth,
                "height" => $height,
                "weight" => $weight,
                "ewaybill_no" => "",
                "customer_gstin" => "",
                "invoice_number" => "",
                "order_type" => ""
            ];
                        
            // Create the HTTP client for Shiprocket
            $client = new Client([
                'base_uri' => env('SHIPROCKET_API_URL'),
                'headers' => [
                    'Authorization' => "Bearer $token",
                    'Accept' => 'application/json',
                ],
            ]);
            
            try {
                // Send the shipping charge estimate request
                $response = $client->post('orders/create/adhoc', [
                    'json' => $payload
                ]);
            
                // Decode the response
                $responseData = json_decode($response->getBody(), true);
            
                // Log the response
                \Log::info('Response from Shiprocket Adhoc Order:', $responseData);

                StoreBilling::where(['id'=>$billing_id])->update([
                    'shipping_order_id' => $responseData['order_id'],
                    'shipping_chanel_id' => $responseData['channel_order_id'],
                    'shipping_id' => $responseData['shipment_id']
                ]);
                
            
            } catch (RequestException $e) {
                // Log the error for debugging
                \Log::error('Error in Shiprocket Adhoc Order:', [
                    'message' => $e->getMessage(),
                    'response' => $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : null
                ]);
            }

            






        
    }
}
