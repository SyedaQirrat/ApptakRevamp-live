<?php

namespace App\Http\Controllers;

use Auth;
use Hash;
use Mail;
use Cache;
use Cookie;
use App\Models\Cart;
use App\Models\Page;
use App\Models\Shop;
use App\Models\User;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Division;
use App\Models\Category;
use App\Models\FlashDeal;
use App\Models\PickupPoint;
use App\Models\ParentCategory;
use Illuminate\Support\Str;
use App\Models\ProductQuery;
use Illuminate\Http\Request;
use App\Models\AffiliateConfig;
use App\Models\CustomerPackage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Response;
use Illuminate\Auth\Events\PasswordReset;
use App\Mail\SecondEmailVerifyMailManager;
use App\Mail\EmailManager;
use App\Utility\NotificationUtility;
use App\Models\Principal;

use App\Utility\SmsUtility;
use Notification;

class HomeController extends Controller
{
    /**
     * Show the application frontend home.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $todays_deal_products = Cache::rememberForever('todays_deal_products', function () {
            return filter_products(Product::where('published', 1)->where('todays_deal', '1'))->get();
        });
        $newest_products = Cache::remember('newest_products', 3600, function () {
            return filter_products(Product::latest()->where('thumbnail_img','!=',null)->inRandomOrder())->limit(12)->get();
        });
        $featured_categories = Cache::rememberForever('featured_categories', function () {
            return Category::where('featured', 1)->get();
        });
        
        $parent_Categories = Division::get();

        $topcategories = Category::where('top_homepage', 1)->limit(10)->get();

        return view('frontend.index', compact('featured_categories', 'todays_deal_products', 'parent_Categories','newest_products', 'topcategories'));
    }

    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('frontend.user_login');
    }
    
    public function forgetpassword()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('frontend.user_forgot_pass');
    }

    public function registration(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        if ($request->has('referral_code') && addon_is_activated('affiliate_system')) {
            try {
                $affiliate_validation_time = AffiliateConfig::where('type', 'validation_time')->first();
                $cookie_minute = 30 * 24;
                if ($affiliate_validation_time) {
                    $cookie_minute = $affiliate_validation_time->value * 60;
                }

                Cookie::queue('referral_code', $request->referral_code, $cookie_minute);
                $referred_by_user = User::where('referral_code', $request->referral_code)->first();

                // $affiliateController = new AffiliateController;
                // $affiliateController->processAffiliateStats($referred_by_user->id, 1, 0, 0, 0);
            } catch (\Exception $e) {
            }
        }
        return view('frontend.user_registration');
    }

    public function cart_login(Request $request)
    {
        try{
            $user = null;
            if ($request->get('phone') != null) {
                $user = User::whereIn('user_type', ['customer', 'seller'])->where('phone', "+{$request['country_code']}{$request['phone']}")->first();
            } elseif ($request->get('email') != null) {
                $user = User::whereIn('user_type', ['customer', 'seller'])->where('email', $request->email)->first();
            }

            if ($user != null) {
                if (Hash::check($request->password, $user->password)) {
                    if ($request->has('remember')) {
                        auth()->login($user, true);
                    } else {
                        auth()->login($user, false);
                    }
                    $temp_user_id = $request->session()->get('temp_user_id');
                    if($temp_user_id != null){
                        $carts = Cart::where('temp_user_id', $temp_user_id)->get();
                        if(count($carts) > 0){
                            Cart::where('temp_user_id', $temp_user_id)->update(['user_id'=>$user->id]);
                        }
                    }
                
                } else {
                    flash(translate('Invalid email or password!'))->warning();
                }
            } else {
                flash(translate('Invalid email or password!'))->warning();
            }
            return back();
        }
        catch (\Exception $e){
            return $e->getMessage();
        }
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the customer/seller dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function dashboard()
    {
        if (Auth::user()->user_type == 'seller') {
            return redirect()->route('seller.dashboard');
        } elseif (Auth::user()->user_type == 'customer') {
            return view('frontend.user.customer.dashboard');
        } elseif (Auth::user()->user_type == User::USER_TYPE_VENDOR) {
            return redirect()->route('vendor.dashboard');
        } elseif (Auth::user()->user_type == 'delivery_boy') {
            return view('delivery_boys.frontend.dashboard');
        } else {
            abort(404);
        }
    }

    public function profile(Request $request)
    {
        if (Auth::user()->user_type == 'seller') {
            return redirect()->route('seller.profile.index');
        } elseif (Auth::user()->user_type == 'delivery_boy') {
            return view('delivery_boys.frontend.profile');
        } else {
            return view('frontend.user.profile');
        }
    }

    public function userProfileUpdate(Request $request)
    {
        if (env('DEMO_MODE') == 'On') {
            flash(translate('Sorry! the action is not permitted in demo '))->error();
            return back();
        }

        $user = Auth::user();
        $user->name = $request->name;
        $user->address = $request->address;
        $user->country = $request->country;
        $user->city = $request->city;
        $user->postal_code = $request->postal_code;
        $user->phone = $request->phone;

        if ($request->old_password != null && $request->new_password != null && ($request->new_password == $request->confirm_password)) {
            if(Hash::check($request->old_password,$user->password)){
            $user->password = Hash::make($request->new_password);
            }else{
                flash(translate('Your Current Password Is InCorrect!'))->error();
                return back();
            }
        }
        $user->avatar_original = $request->photo;
        $user->save();

        flash(translate('Your Profile has been updated successfully!'))->success();
        return back();
    }

    public function flash_deal_details($slug)
    {
        $flash_deal = FlashDeal::where('slug', $slug)->first();
        if ($flash_deal != null)
            return view('frontend.flash_deal_details', compact('flash_deal'));
        else {
            abort(404);
        }
    }

    public function load_featured_section()
    {
        return view('frontend.partials.featured_products_section');
    }

    public function load_best_selling_section()
    {
        return view('frontend.partials.best_selling_section');
    }

    public function load_auction_products_section()
    {
        if (!addon_is_activated('auction')) {
            return;
        }
        return view('auction.frontend.auction_products_section');
    }

    public function load_home_categories_section()
    {
        return view('frontend.partials.home_categories_section');
    }

    public function load_best_sellers_section()
    {
       // return view('frontend.partials.best_sellers_section');
    }

    public function trackOrder(Request $request)
    {
        // try{
        //     // Initialize a cURL session
        //     $curl = curl_init();
    
        //     // Set the URL for the cURL request
        //     $url = "https://43.231.62.110:8888";
    
        //     // Set the cURL options
        //     curl_setopt($curl, CURLOPT_URL, $url);
        //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);  // Return the response as a string
    
        //     // Execute the cURL request
        //     $response = curl_exec($curl);
    
        //     // Check for any errors
        //     if ($response === false) {
        //         $error = curl_error($curl);
        //         echo "cURL Error: $error";
        //     } else {
        //         // Display the response
        //         echo "Response: $response";
        //     }
    
        //     // Close the cURL session
        //     curl_close($curl);
    
        //     return 'Process Done';
        // }
        // catch (\Exception $e){
        //     return $e->getMessage();
        // }
        if ($request->has('order_code')) {
            $order = Order::where('code', $request->order_code)->first();
            if ($order != null) {
                return view('frontend.track_order', compact('order'));
            }
        }
        return view('frontend.track_order');
    }

    public function product(Request $request, $slug)
    {
        $detailedProduct  = Product::with('reviews', 'brand', 'stocks', 'user', 'user.shop')->where('auction_product', 0)->where('slug', $slug)->where('approved', 1)->first();
        if($detailedProduct != null){
            $product_queries  = ProductQuery::where('product_id', $detailedProduct->id)->where('customer_id', '!=', Auth::id())->latest('id')->paginate(10);
            $total_query      = ProductQuery::where('product_id', $detailedProduct->id)->count();
            // Pagination using Ajax
            if (request()->ajax()) {
                return Response::json(View::make('frontend.partials.product_query_pagination', array('product_queries' => $product_queries))->render());
            }
            // End of Pagination using Ajax
            if ($detailedProduct != null && $detailedProduct->published) {
                if ($request->has('product_referral_code') && addon_is_activated('affiliate_system')) {
                    $affiliate_validation_time = AffiliateConfig::where('type', 'validation_time')->first();
                    $cookie_minute = 30 * 24;
                    if ($affiliate_validation_time) {
                        $cookie_minute = $affiliate_validation_time->value * 60;
                    }
                    Cookie::queue('product_referral_code', $request->product_referral_code, $cookie_minute);
                    Cookie::queue('referred_product_id', $detailedProduct->id, $cookie_minute);

                    $referred_by_user = User::where('referral_code', $request->product_referral_code)->first();

                    // $affiliateController = new AffiliateController;
                    // $affiliateController->processAffiliateStats($referred_by_user->id, 1, 0, 0, 0);
                }
                if ($detailedProduct->digital == 1) {
                    return view('frontend.digital_product_details', compact('detailedProduct', 'product_queries', 'total_query'));
                } else {
                    return view('frontend.product_details', compact('detailedProduct', 'product_queries', 'total_query'));
                }
            }
        }
        // if($detailedProduct->is_fmcg == 0 || ($detailedProduct->is_fmcg && count($detailedProduct->sellerProducts) > 0)){
    
        //     $product_queries  = ProductQuery::where('product_id', $detailedProduct->id)->where('customer_id', '!=', Auth::id())->latest('id')->paginate(10);
        //     $total_query      = ProductQuery::where('product_id', $detailedProduct->id)->count();
        //     // Pagination using Ajax
        //     if (request()->ajax()) {
        //         return Response::json(View::make('frontend.partials.product_query_pagination', array('product_queries' => $product_queries))->render());
        //     }
        //     // End of Pagination using Ajax
        //     if ($detailedProduct != null && $detailedProduct->published) {
        //         if ($request->has('product_referral_code') && addon_is_activated('affiliate_system')) {
        //             $affiliate_validation_time = AffiliateConfig::where('type', 'validation_time')->first();
        //             $cookie_minute = 30 * 24;
        //             if ($affiliate_validation_time) {
        //                 $cookie_minute = $affiliate_validation_time->value * 60;
        //             }
        //             Cookie::queue('product_referral_code', $request->product_referral_code, $cookie_minute);
        //             Cookie::queue('referred_product_id', $detailedProduct->id, $cookie_minute);

        //             $referred_by_user = User::where('referral_code', $request->product_referral_code)->first();

        //             // $affiliateController = new AffiliateController;
        //             // $affiliateController->processAffiliateStats($referred_by_user->id, 1, 0, 0, 0);
        //         }
        //         if ($detailedProduct->digital == 1) {
        //             return view('frontend.digital_product_details', compact('detailedProduct', 'product_queries', 'total_query'));
        //         } else {
        //             return view('frontend.product_details', compact('detailedProduct', 'product_queries', 'total_query'));
        //         }
        //     }
        // }
        // abort(404);
    }

    public function shop($slug)
    {
        $shop  = Shop::where('slug', $slug)->first();
        if ($shop != null) {
            if ($shop->verification_status != 0) {
                return view('frontend.seller_shop', compact('shop'));
            } else {
                return view('frontend.seller_shop_without_verification', compact('shop'));
            }
        }
        abort(404);
    }

    public function filter_shop($slug, $type)
    {
        $shop  = Shop::where('slug', $slug)->first();
        if ($shop != null && $type != null) {
            return view('frontend.seller_shop', compact('shop', 'type'));
        }
        abort(404);
    }

    public function all_categories(Request $request)
    {
        $categories = Category::where('level', 0)->orderBy('order_level', 'desc')->get();
        return view('frontend.all_category', compact('categories'));
    }

    public function all_brands(Request $request)
    {
        $principals = Principal::paginate(15);
        return view('frontend.all_brand', compact('principals'));
    }
    public function all_principals(Request $request)
    {
        $categories = Principal::where('featured',1)->paginate(15);
        return view('frontend.all_principal', compact('categories'));
    }

    public function home_settings(Request $request)
    {
        return view('home_settings.index');
    }

    public function top_10_settings(Request $request)
    {
        foreach (Category::all() as $key => $category) {
            if (is_array($request->top_categories) && in_array($category->id, $request->top_categories)) {
                $category->top = 1;
                $category->save();
            } else {
                $category->top = 0;
                $category->save();
            }
        }

        foreach (Brand::all() as $key => $brand) {
            if (is_array($request->top_brands) && in_array($brand->id, $request->top_brands)) {
                $brand->top = 1;
                $brand->save();
            } else {
                $brand->top = 0;
                $brand->save();
            }
        }

        flash(translate('Top 10 categories and brands have been updated successfully'))->success();
        return redirect()->route('home_settings.index');
    }

    public function variant_price(Request $request)
    {
        try{
            $product = Product::find($request->id);
            $product_user_id = null;
            $str = '';
            $quantity = 0;
            $tax = 0;
            $max_limit = 0;
            
            
            if ($request->has('color')) {
                $str = $request['color'];
            }
            if (json_decode($product->choice_options) != null) {
                foreach (json_decode($product->choice_options) as $key => $choice) {
                    if ($str != null) {
                        $str .= '-' . str_replace(' ', '', $request['attribute_id_' . $choice->attribute_id]);
                    } else {
                        $str .= str_replace(' ', '', $request['attribute_id_' . $choice->attribute_id]);
                    }
                }
            }

            $product_stock = $product->stocks->where('variant', $str)->first();
            
            if(isset($product_stock)){
                $price = $product_stock->price;
                $quantity = $product_stock->qty + get_vendor_quantity($product, $str);
                $max_limit = $product_stock->qty + get_vendor_quantity($product, $str);
            }
            else{
                $price = 0;
                $quantity = 0;
                $max_limit = 0;
            }


            if ($product->wholesale_product) {
                $wholesalePrice = $product_stock->wholesalePrices->where('min_qty', '<=', $request->quantity)->where('max_qty', '>=', $request->quantity)->first();
                if ($wholesalePrice) {
                    $price = $wholesalePrice->price;
                }
            }

            

            if ($quantity >= 1 && $product->min_qty <= $quantity) {
                $in_stock = 1;
            } else {
                $in_stock = 0;
            }

            //Product Stock Visibility
            if ($product->stock_visibility_state == 'text') {
                if ($quantity >= 1 && $product->min_qty < $quantity) {
                    $quantity = translate('In Stock');
                } else {
                    $quantity = translate('Out Of Stock');
                }
            }

            else {
                if( $product->is_fmcg && count($product->sellerProducts)>0 ) {
                    $price = $product->sellerProducts->find($request->seller_product_id)->price;
                    $product_user_id = $request->seller_product_id;
                } else {
                    //discount calculation
                    // $discount_applicable = false;

                    // if( $product->discount_start_date == null ) {
                    //     $discount_applicable = true;
                    // } else if( strtotime(date('d-m-Y H:i:s'))>=$product->discount_start_date && strtotime(date('d-m-Y H:i:s'))<=$product->discount_end_date ) {
                    //     $discount_applicable = true;
                    // }

                    // if( $discount_applicable ) {
                    //     if( $product->discount_type == 'percent' ) {
                    //         $price -= ($price * $product->discount) / 100;
                    //     } else if( $product->discount_type == 'amount' ) {
                    //         $price -= $product->discount;
                    //     }
                    // }
                    $oldPrice = $price; 
                    if( $product->discount_type == 'percent' ) {
                        $price -= ($price * $product->discount) / 100;
                    } else if( $product->discount_type == 'amount' ) {
                        $price -= $product->discount;
                    }
                }
            }

            // taxes
            foreach ( $product->taxes as $product_tax ) {
                if( $product_tax->tax_type == 'percent' ) {
                    $tax += ($price * $product_tax->tax) / 100;
                } else if( $product_tax->tax_type == 'amount' ) {
                    $tax += $product_tax->tax;
                }
            }
            $price += $tax;
            return array(
                'price' => single_price($price * $request->quantity),
                'oldPrice' => single_price($oldPrice * $request->quantity),
                'quantity' => $quantity,
                'digital' => $product->digital,
                'variation' => $str,
                'max_limit' => $max_limit,
                'in_stock' => $in_stock,
                'product_user_id' => $product_user_id
            );
        }
        catch (\Exception $e){
            return ['erorr'=>$e->getMessage(),'trace'=>$e->getTraceAsString()];
        }
    }

    public function sellerpolicy()
    {
        $page =  Page::where('type', 'seller_policy_page')->first();
        return view("frontend.policies.sellerpolicy", compact('page'));
    }

    public function returnpolicy()
    {
        $page =  Page::where('type', 'return_policy_page')->first();
        return view("frontend.policies.returnpolicy", compact('page'));
    }

    public function supportpolicy()
    {
        $page =  Page::where('type', 'support_policy_page')->first();
        return view("frontend.policies.supportpolicy", compact('page'));
    }

    public function terms()
    {
        $page =  Page::where('type', 'terms_conditions_page')->first();
        return view("frontend.policies.terms", compact('page'));
    }

    public function privacypolicy()
    {
        $page =  Page::where('type', 'privacy_policy_page')->first();
        return view("frontend.policies.privacypolicy", compact('page'));
    }

    public function get_pick_up_points(Request $request)
    {
        $pick_up_points = PickupPoint::all();
        return view('frontend.partials.pick_up_points', compact('pick_up_points'));
    }

    public function get_category_items(Request $request)
    {
        $category = Category::findOrFail($request->id);
        return view('frontend.partials.category_elements', compact('category'));
    }

    public function premium_package_index()
    {
        $customer_packages = CustomerPackage::all();
        return view('frontend.user.customer_packages_lists', compact('customer_packages'));
    }

    // public function new_page()
    // {
    //     $user = User::where('user_type', 'admin')->first();
    //     auth()->login($user);
    //     return redirect()->route('admin.dashboard');

    // }


    // Ajax call
    public function new_verify(Request $request)
    {
        $email = $request->email;
        if (isUnique($email) == '0') {
            $response['status'] = 2;
            $response['message'] = 'Email already exists!';
            return json_encode($response);
        }

        $response = $this->send_email_change_verification_mail($request, $email);
        return json_encode($response);
    }


    // Form request
    public function update_email(Request $request)
    {
        $email = $request->email;
        $user = Auth::user();
        if (isUnique($email)) {
            $user->verification_code = rand(100000, 999999);
            $user->save();
            NotificationUtility::update_email_verification($user,$email);
            
            // $this->send_email_change_verification_mail($request, $email);
            flash(translate('A verification code has been sent to the mail you provided us with.'))->success();
            return view('otp_systems.frontend.user_verification')->with(['verify_type'=>'update','new_email'=>$email]);
        }

        flash(translate('Email already exists!'))->warning();
        return back();
    }

    public function update_phone(Request $request)
    {
        $phone = $request->phone;
        $user = Auth::user();
        if (isUniquePhone($phone)) {
            $user->verification_code = rand(100000, 999999);
            $user->save();
            try{
                SmsUtility::update_phone($user,$phone);
            }
            catch (\Exception $e){
                \Log::error($e->getMessage());
            }
            return view('otp_systems.frontend.user_verification')->with(['verify_type'=>'update','new_phone'=>$phone]);
        }
        flash(translate('Phone No. already exists!'))->warning();
        return back();
    }

    public function send_email_change_verification_mail($request, $email)
    {
        $response['status'] = 0;
        $response['message'] = 'Unknown';

        $verification_code = Str::random(32);

        $array['subject'] = 'Email Verification';
        $array['from'] = env('MAIL_FROM_ADDRESS');
        $array['content'] = 'Verify your account';
        $array['link'] = route('email_change.callback') . '?new_email_verificiation_code=' . $verification_code . '&email=' . $email;
        $array['sender'] = Auth::user()->name;
        $array['details'] = "Email Second";

        $user = Auth::user();
        $user->new_email_verificiation_code = $verification_code;
        $user->save();

        try {
            Mail::to($email)->queue(new SecondEmailVerifyMailManager($array));

            $response['status'] = 1;
            $response['message'] = translate("Your verification mail has been Sent to your email.");
        } catch (\Exception $e) {
            // return $e->getMessage();
            $response['status'] = 0;
            $response['message'] = $e->getMessage();
        }

        return $response;
    }

    public function email_change_callback(Request $request)
    {
        if ($request->has('new_email_verificiation_code') && $request->has('email')) {
            $verification_code_of_url_param =  $request->input('new_email_verificiation_code');
            $user = User::where('new_email_verificiation_code', $verification_code_of_url_param)->first();

            if ($user != null) {

                $user->email = $request->input('email');
                $user->new_email_verificiation_code = null;
                $user->save();

                auth()->login($user, true);

                flash(translate('Email Changed successfully'))->success();
                if ($user->user_type == 'seller') {
                    return redirect()->route('seller.dashboard');
                }
                return redirect()->route('dashboard');
            }
        }

        flash(translate('Email was not verified. Please resend your mail!'))->error();
        return redirect()->route('dashboard');
    }

    public function reset_password_with_code(Request $request)
    {
        $user = null;
        if ($request->has('email')) {
            $user = User::where('email', $request->email)->where('verification_code', $request->code)->first();
        }
        else if($request->has('phone')){
            $phone = str_replace(" ","","+{$request->country_code}{$request->phone}");
            $user = User::where('phone', $phone)->where('verification_code', $request->code)->first();
        }
        
        if ($user != null) {
            if ($request->password == $request->password_confirmation) {
                $user->password = Hash::make($request->password);
                $user->email_verified_at = date('Y-m-d h:m:s');
                $user->save();
                event(new PasswordReset($user));
                auth()->login($user, true);

                flash(translate('Password updated successfully'))->success();

                if (auth()->user()->user_type == 'admin' || auth()->user()->user_type == 'staff') {
                    return redirect()->route('admin.dashboard');
                }
                return redirect()->route('home');
            } else {
                flash("Password and confirm password didn't match")->warning();
                return view('auth.passwords.reset');
            }
        } else {
            flash("Verification code or Email or Phone number mismatch")->error();
            return view('auth.passwords.reset');
        }
    }
    public function open_faqs()
    {
        return view('frontend.partials.faqs');
    }

    public function all_flash_deals()
    {
        $today = strtotime(date('Y-m-d H:i:s'));

        $data['all_flash_deals'] = FlashDeal::where('status', 1)
            ->where('start_date', "<=", $today)
            ->where('end_date', ">", $today)
            ->orderBy('created_at', 'desc')
            ->get();

        return view("frontend.flash_deal.all_flash_deal_list", $data);
    }

    public function all_seller(Request $request)
    {
        $shops = Shop::whereIn('user_id', verified_sellers_id())
            ->paginate(15);

        return view('frontend.shop_listing', compact('shops'));
    }

    public function all_coupons(Request $request)
    {
        $coupons = Coupon::where('start_date', '<=', strtotime(date('d-m-Y')))->where('end_date', '>=', strtotime(date('d-m-Y')))->paginate(15);
        return view('frontend.coupons', compact('coupons'));
    }

    public function inhouse_products(Request $request)
    {
        $products = filter_products(Product::where('added_by', 'admin'))->with('taxes')->paginate(12)->appends(request()->query());
        return view('frontend.inhouse_products', compact('products'));
    }
    public function contactus(Request $request){
        return 'a';
    }
}
