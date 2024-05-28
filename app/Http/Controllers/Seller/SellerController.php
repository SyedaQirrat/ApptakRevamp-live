<?php

namespace App\Http\Controllers\Seller;

use App\Models\Seller;
use App\Models\Shop;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
class SellerController extends Controller
{
    public function index(){
        $this->sellerPermissions('sub-sellers');
        $data = ['sellers' => Seller::where(['parent_id' => Auth::user()->seller->id, 'create_user' => Auth::id()])->latest()->paginate(15)];
        return view('seller.sellers.index', $data);
    }

    public function create(){
        $this->sellerPermissions('sub-sellers');
        $data['row'] = new User();
        return view('seller.sellers.detail', $data);
    }

    public function edit($id){
        $this->sellerPermissions('sub-sellers');
        $row = User::find($id);
        if (empty($row)) {
            return redirect()->back();
        }
        $data['row'] = $row;
        return view('seller.sellers.detail', $data);
    }

    public function store(Request $request, $id){
        $this->sellerPermissions('sub-sellers');
        try {
            DB::transaction(function () use ($request, $id) {
                if( $id > 0 ) {
                    $row = User::where(['id' => $id, 'create_user' => Auth::id()])->first();
                    if( empty($row) ) {
                        abort(404);
                    }
                    $request->validate(['shop_name' => 'required', 'name' => 'required', 'type' => 'required', 'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($row->id)]]);
                    $row->update_user = Auth::id();
                } else {
                    $check = Validator::make($request->input(), ['shop_name' => 'required', 'name' => 'required', 'type' => 'required', 'email' => ['required', 'email', 'max:255', Rule::unique('users')]]);
                    if( !$check->validated() ) {
                        flash(translate('Something went wrong'))->error();
                        return back()->withInput($request->input());
                    }
                    $row = new User();
                    $row->email = $request->input('email');
                    $row->create_user = Auth::id();
                }
                $row->name  = $request->input('name');
                $row->email = $request->input('email');
                $row->email_verified_at = now();
                $row->user_type = "seller";
                if( !empty($password = $request->input('password')) ) {
                    $row->password = bcrypt($password);
                }
                if( $row->save() ) {
                    $seller = new Seller();
                    if( $id > 0 ) {
                        $seller = Seller::where('user_id', $row->id)->first();
                    }
                    $seller->user_id              = $row->id;
                    $seller->type                 = $request->type;
                    $seller->parent_id            = Auth::user()->seller->id;
                    $seller->verification_status  = true;

                    if( $seller->save() ) {
                        $shop           = new Shop();
                        $shop->user_id  = $row->id;
                        $shop->name     = $request->shop_name;
                        $shop->save();
                    }
                }
            });
            flash(translate('Seller has been added successfully'));
            return redirect(route('seller.sellers.index'));
        }catch (\Exception $e){
            flash(translate($e->getMessage()))->error();
            return back()->withInput($request->input());
        }
    }

    /**
     * Display a listing of the vendors resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function indexVendor(Request $request)
    {
        $vendors = User::where('user_type', User::USER_TYPE_VENDOR)->where('seller_id', auth()->id())->paginate(15);
        return view('backend.sellers.vendors.index', compact('vendors'));
    }

    /**
     * Display a listing of the vendors resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function createVendor(Request $request)
    {
        return view('backend.sellers.vendors.create');
    }

    /**
     * store a listing of the vendors resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function storeVendor(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required | unique:users',
            'password' => 'required | confirmed',
            'address' => 'required',
        ]);

        try{
            User::create([
                'user_type' => User::USER_TYPE_VENDOR,
                'seller_id' => auth()->id(),
                'name' => $request->name,
                'email' => $request->email,
                'email_verified_at' => now(),
                'password' => bcrypt($request->password),
                'address' => $request->address,
            ]);

            $request->flash('success', 'Vendor Created Successfully');
            return redirect()->route('seller.vendors.index');
        }catch(Exception $e){
            $message = $e->getMessage();
            $request->flash('error', $message);
        }

    }

    /**
     * destroy a listing of the vendors resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroyVendor(Request $request, User $vendor)
    {
        try{
            if($vendor){
                $vendor->delete();
                $request->flash('success', 'Vendor Deleted Successfully');
            }
            return redirect()->route('seller.vendors.index');
        }catch(Exception $e){
            $message = $e->getMessage();
            $request->flash('error', $message);
        }

    }

    /**
     * edit a listing of the vendors resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function editVendor(Request $request, User $vendor)
    {
        return view('backend.sellers.vendors.edit', compact('vendor'));
    }

    /**
     * store a listing of the vendors resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function updateVendor(Request $request, User $vendor)
    {
        $rules = [
            'name' => 'required',
            'email' => 'required | unique:users,id,'.$vendor->id,
            'address' => 'required',
        ];
        if(!empty($request->password)){
            $rules['password'] = 'confirmed';
        }

        $request->validate($rules);

        try{

            $update = [
                'name' => $request->name,
                'email' => $request->email,
                'address' => $request->address,
            ];

            if(!empty($request->password)){
                $update['password'] = bcrypt($request->password);
            }

            $vendor->update($update);

            $request->flash('success', 'Vendor Updated Successfully');

            return redirect()->route('seller.vendors.index');
        }catch(Exception $e){
            $message = $e->getMessage();
            $request->flash('error', $message);
        }

    }

}
