<?php
namespace App\Http\Controllers\Api\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\StoreAddress;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class ShipRocketC extends Controller
{
    public function authenticate()
    {
        try {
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

            $responseData = json_decode($response->getBody(), true);

            if (isset($responseData['token'])) {
                return $responseData['token'];
            }

            throw new \Exception('Authentication failed. No token returned.');
        } catch (\Exception $e) {
            throw new \Exception('Authentication failed: ' . $e->getMessage());
        }
    }

    public function shipping_charge_estimate(Request $request)
    {
        // Validate incoming request data
        $request->validate([
            'address_id' => 'required|numeric',
            'weight' => 'required|numeric|min:0.1',
            'cod' => 'required|boolean',
        ]);

        try {

            $address = StoreAddress::where(['id'=>$request->address_id])->first();
            $delivery_postcode = $address->pincode;

            // Authenticate and retrieve the token
            $token = $this->authenticate();

            // Create the HTTP client for Shiprocket
            $client = new Client([
                'base_uri' => env('SHIPROCKET_API_URL'),
                'headers' => [
                    'Authorization' => "Bearer $token",
                    'Accept' => 'application/json',
                ],
            ]);

            // Send the shipping charge estimate request
            $response = $client->get('courier/serviceability', [
                'json' => [
                    'pickup_postcode' => env('SHIPROCKET_PINCODE_PRIMARY'),
                    'delivery_postcode' => $delivery_postcode,
                    'weight' => $request->weight,
                    'cod' => $request->cod,
                ],
            ]);

            // Decode the response
            $responseData = json_decode($response->getBody(), true);

            // Return the response to the client
            return response()->json([
                'response' => true,
                'message' => 'Shipping Charges',
                'address'=> $address,
                'data' => $responseData['data']['available_courier_companies'][0],
            ]);

        } catch (\GuzzleHttp\Exception\ClientException $e) {
            // Handle client-side errors
            $errorResponse = json_decode($e->getResponse()->getBody()->getContents(), true);
            return response()->json([
                'error' => true,
                'message' => $errorResponse['message'] ?? 'Client error occurred.',
            ]);

        } catch (\Exception $e) {
            // Handle general errors
            \Log::error('Error in shipping_charge_estimate: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'An error occurred while estimating shipping charges.',
            ]);
        }
    }

    public function track_status (Request $request) {
        $shipping_id = $request->shipping_id;
        try {
            $token = $this->authenticate();

            $client = new Client([
                'base_uri' => env('SHIPROCKET_API_URL'),
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);

            $response = $client->get('courier/track/shipment/'.$shipping_id);

            $responseData = json_decode($response->getBody(), true);
            return response()->json(['response'=>true,'message'=>$responseData]);

        } catch (\Exception $e) {
            return response()->json(['response'=>false,'message'=>$e->getMessage()]);
        }
    }
}
