<?php

namespace App\Http\Controllers\Api\V2;

use App\Models\City;
use App\Models\Country;
use App\Http\Resources\V2\AddressCollection;
use App\Models\Address;
use App\Http\Resources\V2\CitiesCollection;
use App\Http\Resources\V2\StatesCollection;
use App\Http\Resources\V2\CountriesCollection;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\State;

class NewAddressController extends Controller
{
    public function addresses($id)
    {
        return new AddressCollection(Address::where('user_id', $id)->get());
    }

    public function createShippingAddress(Request $request)
    {
        $address = new Address;
        $address->user_id = $request->user_id;
        $address->address = $request->address;
        $address->country_id = $request->country_id;
        $address->state_id = $request->state_id;
        $address->city_id = $request->city_id;
        $address->postal_code = $request->postal_code;
        $address->phone = $request->phone;
        $address->area_id = $request->area_id;
        $address->save();


        $carts = Cart::where('user_id', $request->user_id)->get();
        if($carts != null && count($carts) > 0){
            foreach ($carts as $key => $cartItem){
                if(get_setting('shipping_type') == 'division_wise_shipping'){
                    $cartItem['shipping_cost'] = 0;
                    $cartItem['shipping_cost'] = getShippingCost($carts, $key);
                }                
            }
        }

        return response()->json([
            'RESULT' => "Succeed",
            "STATUS_CODE" => "1",
            "STATUS_MESSAGE" => translate('Shipping information has been added successfully')
        ]);
    }

    public function updateShippingAddress(Request $request)
    {
        $address = Address::find($request->id);
        $address->address = $request->address;
        $address->country_id = $request->country_id;
        $address->state_id = $request->state_id;
        $address->city_id = $request->city_id;
        $address->postal_code = $request->postal_code;
        $address->phone = $request->phone;
        $address->area_id = $request->area_id;
        $address->save();

        $carts = Cart::where('user_id', $request->user_id)->get();
        if($carts != null && count($carts) > 0){
            foreach ($carts as $key => $cartItem){
                if(get_setting('shipping_type') == 'division_wise_shipping'){
                    $cartItem['shipping_cost'] = 0;
                    $cartItem['shipping_cost'] = getShippingCost($carts, $key);
                }                
            }
        }

        return response()->json([
            'RESULT' => "Succeed",
            "STATUS_CODE" => "1",
            "STATUS_MESSAGE" => translate('Shipping information has been updated successfully')
        ]);
    }

    public function updateShippingAddressLocation(Request $request)
    {
        $address = Address::find($request->id);
        $address->latitude = $request->latitude;
        $address->longitude = $request->longitude;
        $address->save();

        return response()->json([
            'RESULT' => "Succeed",
            "STATUS_CODE" => "1",
            "STATUS_MESSAGE" => translate('Shipping location in map updated successfully')
        ]);
    }

    public function deleteShippingAddress($userid,$id)
    {        
        $address = Address::where('id',$id)->where('user_id',$userid)->first();
        if($address == null) {
            return response()->json([
                'RESULT' => "Succeed",
                "STATUS_CODE" => "1",
                "STATUS_MESSAGE" => translate('Address not found')
            ]);
        }
        $address->delete();
        return response()->json([
            'RESULT' => "Succeed",
            "STATUS_CODE" => "1",
            "STATUS_MESSAGE" => translate('Shipping information has been deleted')
        ]);
    }

    public function makeShippingAddressDefault(Request $request)
    {
        Address::where('user_id', $request->user_id)->update(['set_default' => 0]); //make all user addressed non default first

        $address = Address::find($request->id);
        $address->set_default = 1;
        $address->save();
        return response()->json([
            'RESULT' => "Succeed",
            "STATUS_CODE" => "1",
            "STATUS_MESSAGE"  => translate('Default shipping information has been updated')
        ]);
    }

    public function updateAddressInCart(Request $request)
    {
        try {
            Cart::where('user_id', auth()->user()->id)->update(['address_id' => $request->address_id]);

        } catch (\Exception $e) {
            return response()->json([
                'RESULT' => "Succeed",
                "STATUS_CODE" => "1",
                "STATUS_MESSAGE" => translate('Could not save the address')
            ]);
        }
        return response()->json([
            'RESULT' => "Succeed",
            "STATUS_CODE" => "1",
            "STATUS_MESSAGE" => translate('Address is saved')
        ]);


    }

    public function getShippingInCart(Request $request)
    {
        $cart= Cart::where('user_id', auth()->user()->id)->first();

        $address = $cart->address;
        return new AddressCollection(Address::where('id', $address->id)->get());
        //    return  new AddressCollection($address);

    }

    public function updateShippingTypeInCart(Request $request)
    {
        try {
           $carts= Cart::where('user_id', auth()->user()->id)->get();


           foreach ($carts as $key => $cart) {

            $cart->shipping_cost = 0;
            
           if($request->shipping_type=="pickup_point"){
            $cart->shipping_type="pickup_point";
            $cart->pickup_point=$request->shipping_id;
            $cart->carrier_id=0;
           }
           else if($request->shipping_type=="home_delivery"){
            $cart->shipping_cost = getShippingCost($carts, $key);
            $cart->shipping_type="home_delivery";
            $cart->pickup_point=0;
            $cart->carrier_id=0;
           }
           else if($request->shipping_type=="carrier_base"){
            $cart->shipping_cost = getShippingCost($carts, $key,$cart->carrier_id);
            $cart->shipping_type="carrier";
            $cart->carrier_id=$request->shipping_id;
            $cart->pickup_point=0;
           }
           $cart->save();

        }

        } catch (\Exception $e) {
            return response()->json([
                'RESULT' => "Succeed",
                "STATUS_CODE" => "1",
                "STATUS_MESSAGE" => translate('Could not save the address')
            ]);
        }
        return response()->json([
            'RESULT' => "Succeed",
            "STATUS_CODE" => "1",
            "STATUS_MESSAGE" => translate('Delivery address is saved')
        ]);


    }

}