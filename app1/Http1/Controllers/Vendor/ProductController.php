<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor\VendorBid;
use Exception;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $seller = User::find(auth()->user()->seller_id);
        if($seller){

            $products = auth()->user()->vendorProducts()->paginate(15);

            foreach ($products as $product){
                $product->biddings = VendorBid::where([
                    'product_id' => $product->id,
                    'vendor_id' => auth()->id(),
                ])->get();
            }

            return view('seller_vendor.products.index', compact('products'));
        }
        return redirect()->back();
    }

    public function bid(Request $request)
    {
        $rules = [
            'product_id' => 'required',
            'amount' => 'required',
            'quantity' => 'required',
        ];
        if((boolean)$request->is_variation){
            $rules['variation'] = 'required';
        }
        $request->validate($rules);
        try{

            VendorBid::create([
                'product_id' => $request->product_id,
                'variation' => $request->variation,
                'vendor_id' => auth()->id(),
                'amount' => $request->amount,
                'quantity' => $request->quantity,
                'notes' => $request->notes ?? '',
            ]);

            return response()->json([
                'message' => 'Bid sent successfully',
                'status' => true
            ]);

        }catch(Exception $e){
            info(print_r($e, 1));
            return response()->json([
                'message' => 'Internal error!',
                'status' => false
            ]);
        }

    }

    public function destroyBid(Request $request)
    {
        $request->validate([
            'bidding_id' => 'required'
        ]);

        try{

            $bid = VendorBid::find($request->bidding_id);
            if($bid && !$bid->accepted){
                $bid->delete();
                return response()->json([
                    'message' => 'Bid deleted successfully',
                    'status' => true
                ]);
            }

            return response()->json([
                'message' => 'Something went wrong!',
                'status' => false
            ]);

        }catch(Exception $e){
            info(print_r($e, 1));
            return response()->json([
                'message' => 'Something went wrong!',
                'status' => false
            ]);
        }

    }


}
