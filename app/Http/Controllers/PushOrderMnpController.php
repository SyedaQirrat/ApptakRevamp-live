<?php

namespace App\Http\Controllers;

use App\Utility\PayfastUtility;
use App\Mail\GuestAccountOpeningMailManager;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Address;
use App\Models\Carrier;
use App\Models\CombinedOrder;
use App\Models\Product;
use App\Models\Conversion;
use App\Models\Division;
use App\Models\User;
use App\Utility\PayhereUtility;
use Illuminate\Support\Facades\Validator;
use App\Utility\NotificationUtility;
use Session;
use Auth;
use Hash;
use Mail;

class PushOrderMnpController extends Controller
{
    public function postordermnp($combined_order = null,$cartItems = [],$shipping_address = null,$request = null){
        $combined_order = 20241010-11364890;
        // try{
        //     \Log::error('Start Posting Order to MNP');
        //     $jwtToken = get_token_post_mnp();
        //     \Log::error('MNP Token:'. $jwtToken);
        //     if($jwtToken != null){
        //         $address = '';
        //         $mnp_depo = '';
                
        //         $addressDetail = Address::where('id', $cartItems->first()->address_id)->first();
        //         if ($shipping_address != null) {
        //             $address = $shipping_address['address'].', '.$shipping_address['city'].', '.$shipping_address['state'].', '.$shipping_address['country'];
        //             $mnp_depo = $shipping_address['depo_id'];
        //         }
                
        //         $order_products = [];
                
        //         $sub_total = 0.0;
        //         $tax = 0.0;
        //         $shipping = 0.0;
        //         $net_total = 0.0;
        //         foreach ($cartItems as $item) {
        //             $product = Product::find($item['product_id']);
        //             $product_stock = ProductStock::where('product_id',$item['product_id'])->where('variant',$item['variation'])->first();
        //             $product_qty = (int) ($item['quantity'] ?? '1');
        //             $product_unit_price = cart_product_price($item, $product, false, false);
        //             $product_price = $product_unit_price * $product_qty;
        //             $product_unit_discount = cart_product_discount($item, $product);
        //             $product_discount = $product_unit_discount * $product_qty;
        //             $sub_total += $product_price;
        //             $tax += cart_product_tax($item, $product, false) * $product_qty;
        //             $shipping += $item['shipping_cost'];
        //             $order_products[] = [
        //                 "sku"=> $product_stock->sku,
        //                 "prodID"=> $product_stock->sku,
        //                 "prodName"=> $product->name,
        //                 "buName"=> "",
        //                 "pspPrice"=> $product_unit_price,
        //                 "units"=> $product_qty,
        //                 "freeUnits"=> 0,
        //                 "amount"=> $product_price,
        //                 "discount"=> $product_discount,
        //                 "priceOn"=> "",
        //                 "discountPer"=> $product_unit_discount,
        //                 "prodGroupID"=> ""
        //             ];
        //         }

        //         // $user = Auth::user();
        //         // $carts = Cart::where('user_id', $user->id)->get();
        //         // $prodIds = $carts->pluck('product_id');
        //         // $prodDivIds = Product::whereIn('id',$prodIds)->pluck('division_id');
        //         // $divCharges = Division::whereIn('id',$prodDivIds)->pluck('delivery_charges')->toArray();
        //         // if(count($divCharges) > 1){
        //         //     $shipping = max($divCharges);
        //         // }
        //         // else{
        //         //     $shipping = $divCharges[0];
        //         // }

        //         $net_total = $sub_total + $tax + $shipping;

        //         $payload = [
        //             "distributor"=> strval($mnp_depo),
        //             "orderNumber"=> strval($combined_order->id),
        //             "orderDate"=> $combined_order->created_at->format('Y-m-d\TH:i:s'),
        //             "orderTrackingNo"=> "",
        //             "callID"=> 0,
        //             "patientID"=> "",
        //             "patientName"=> $shipping_address['name'],
        //             "primaryMobileNumber"=> $shipping_address['phone'],
        //             "secondaryMobileNumber"=> "",
        //             "cnicNo"=> "",
        //             "emailID"=> $shipping_address['email'],
        //             "address"=> $address,
        //             "areaID"=> $mnp_depo,
        //             "provinceID"=> $addressDetail->state->id,
        //             "cityID"=> $addressDetail->city->id,
        //             "cityName"=> $shipping_address['city'],
        //             "pspTerritoryName"=> "",
        //             "territoryName"=> "",
        //             "netAmount"=> $net_total,
        //             "status"=> 0,
        //             "orderNature"=> "",
        //             "doctorID"=> 0,
        //             "doctorName"=> "",
        //             "pspRef"=> "",
        //             "clinicName"=> "",
        //             "division"=> "",
        //             "userEntry"=> strval($combined_order->user_id),
        //             "comments"=> "",
        //             "pspTerritoryID"=> "",
        //             "requiredBy"=> "2024-10-11T13:09:00",
        //             "programCode"=> "",
        //             "prescription_tag"=> "N",
        //             "delivery_charges"=> 0,
        //             "orderDetails"=> $order_products,
        //         ];
                
        //         $jsonData = json_encode($payload, JSON_UNESCAPED_UNICODE);
                
        //         $curl = curl_init();
        //         curl_setopt_array($curl, array(
        //             CURLOPT_URL => 'https://mnpapps-dev-pspapi.azurewebsites.net/api/Orders/PushOrder',
        //             CURLOPT_RETURNTRANSFER => true,
        //             CURLOPT_ENCODING => '',
        //             CURLOPT_MAXREDIRS => 10,
        //             CURLOPT_TIMEOUT => 0,
        //             CURLOPT_FOLLOWLOCATION => true,
        //             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //             CURLOPT_CUSTOMREQUEST => 'POST',
        //             CURLOPT_POSTFIELDS => $jsonData,
        //             CURLOPT_HTTPHEADER => array(
        //                 'Authorization: Bearer '. $jwtToken,
        //                 'Accept: application/json',
        //                 'Content-Type: application/json'
        //             ),
        //         ));
        //         $response = curl_exec($curl);
        //         curl_close($curl);
                
        //         $apiResponse = json_decode($response, true);
        //         if (isset($apiResponse['responseCode']) && $apiResponse['responseCode'] == 100) {
        //             $mnpId = $apiResponse['responseData'];
        //             $combined_order->update([                        
        //                 'mnp_id' => $mnpId,
        //             ]);
        //         }

        //         $combined_order->update([                        
        //             "mnp_payload" => $jsonData,
        //             "mnp_response" => $apiResponse,
        //         ]);
        //     }
        //     \Log::error('End Posting Order to MNP');
        // }
        // catch(\Exception $e){
        //     \Log::error('Error in post_order_on_mnp: '. $e->getMessage());
        //     return $e->getMessage();
        // }
    
    }
}