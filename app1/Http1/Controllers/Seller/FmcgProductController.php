<?php

    namespace App\Http\Controllers\Seller;

    use App\Http\Requests\ProductRequest;
    use App\Models\Product;
    use App\Models\ProductUser;
    use App\Models\Seller;
    use App\Models\Shop;
    use App\Models\User;
    use Auth;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\Validation\Rule;

    class FmcgProductController extends Controller
    {
        public function index()
        {
            $this->sellerPermissions('add-fmcg-products');
            $data['rows'] = ProductUser::where('user_id', Auth::id())
                ->with('product:id,unit_price,name,category_id')
                ->get();
            return view('seller.product.fmcg.index', $data);
        }

        public function create()
        {
            $this->sellerPermissions('add-fmcg-products');
            $data = [
                'row'       => new ProductUser(),
                'products'  => Product::where('is_fmcg', true)->with('sellerProduct')->get(['id','name','is_fmcg', 'unit_price']),
                'title' => 'Add new product'
            ];
            return view('seller.product.fmcg.detail', $data);
        }

        public function edit($id)
        {
            $this->sellerPermissions('add-fmcg-products');
            $row = ProductUser::where(['user_id' => Auth::id(), 'id' => $id])->with('product:id,unit_price,name,category_id')->first();
            if(empty($row)){
                return redirect()->back();
            }
            $data = [
                'row'       => $row,
                'products'  => Product::where('is_fmcg', true)->with('sellerProduct')->get(['id','name','is_fmcg', 'unit_price']),
                'title' => 'Add new product'
            ];
            return view('seller.product.fmcg.detail', $data);
        }

        public function store(Request $request, $id)
        {
            $this->sellerPermissions('add-fmcg-products');
            try {
                $request->validate(['product_id' => 'required', 'Price' => 'required,numeric']);
                    if( $id > 0 ) {
                        $row = ProductUser::where(['user_id' => Auth::id(), 'id' => $id])->first();
                        if( empty($row) ) {
                            abort(404);
                        }
                    } else {
                        $row = new ProductUser();
                    }
                    $row->user_id    = Auth::id();
                    $row->price      = $request->input('price');
                    $row->product_id = $request->input('product_id');
                    $row->status     = isset($request->status);
                    $row->save();
                flash(translate('Product has been added successfully'));
                return redirect()->route('seller.product.fmcg.index');
            }catch (\Exception $e){
                flash(translate($e->getMessage()))->error();
                return back()->withInput($request->input());
            }
        }
    }
