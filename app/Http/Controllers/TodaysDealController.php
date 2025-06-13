<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TodayDeal;
use App\Models\TodayDealProduct;
use App\Models\FlashDealTranslation;
use App\Models\FlashDealProduct;
use App\Models\Product;
use Illuminate\Support\Str;

class TodaysDealController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $sort_search = null;
        $today_deals = TodayDeal::orderBy('created_at', 'desc');
        if ($request->has('search')){
            $sort_search = $request->search;
            $today_deals = $today_deals->where('title', 'like', '%'.$sort_search.'%');
        }
        $today_deals = $today_deals->paginate(15);
        return view('backend.marketing.today_deals.index', compact('today_deals', 'sort_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.marketing.today_deals.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $today_deals = new TodayDeal;
        $today_deals->title = $request->title;
        $today_deals->text_color = $request->text_color;

        $date_var               = explode(" to ", $request->date_range);
        $today_deals->start_date = strtotime($date_var[0]);
        $today_deals->end_date   = strtotime( $date_var[1]);

        $today_deals->background_color = $request->background_color;
        $today_deals->slug = Str::slug($request->title).'-'.Str::random(5);
        $today_deals->banner = $request->banner;
        if($today_deals->save()){
            foreach ($request->products as $key => $product) {
                $today_deal_product = new TodayDealProduct;
                $today_deal_product->today_deals_id = $today_deals->id;
                $today_deal_product->product_id = $product;
                $today_deal_product->save();

                $root_product = Product::findOrFail($product);
                $root_product->discount = $request['discount_'.$product];
                $root_product->discount_type = $request['discount_type_'.$product];
                $root_product->discount_start_date = strtotime($date_var[0]);
                $root_product->discount_end_date   = strtotime( $date_var[1]);
                $root_product->save();
            }

            // $today_deals = FlashDealTranslation::firstOrNew(['lang' => env('DEFAULT_LANGUAGE'), 'flash_deal_id' => $flash_deal->id]);
            // $flash_deal_translation->title = $request->title;
            // $flash_deal_translation->save();

            flash(translate('Todays Deal has been inserted successfully'))->success();
            return redirect()->route('today_deals.index');
        }
        else{
            flash(translate('Something went wrong'))->error();
            return back();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $lang           = $request->lang;
        $today_deals = TodayDeal::findOrFail($id);
        return view('backend.marketing.today_deals.edit', compact('today_deals','lang'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $today_deals = TodayDeal::findOrFail($id);
        $today_deals->text_color = $request->text_color;

        $date_var               = explode(" to ", $request->date_range);
        $today_deals->start_date = strtotime($date_var[0]);
        $today_deals->end_date   = strtotime( $date_var[1]);

        $today_deals->background_color = $request->background_color;

        if($request->lang == env("DEFAULT_LANGUAGE")){
          $today_deals->title = $request->title;
          if (($today_deals->slug == null) || ($today_deals->title != $request->title)) {
              $today_deals->slug = strtolower(str_replace(' ', '-', $request->title) . '-' . Str::random(5));
          }
        }

        $today_deals->banner = $request->banner;

        foreach ($today_deals->todays_deal_products as $key => $today_deal_product) {
            $today_deal_product->delete();
        }
      
        if($today_deals->save()){
            foreach ($request->products as $key => $product) {
                $today_deal_product = new TodayDealProduct;
                $today_deal_product->today_deals_id	 = $today_deals->id;
                $today_deal_product->product_id = $product;
                $today_deal_product->save();
                $root_product = Product::findOrFail($product);
                $root_product->discount = $request['discount_'.$product];
                $root_product->discount_type = $request['discount_type_'.$product];
                $root_product->discount_start_date = strtotime($date_var[0]);
                $root_product->discount_end_date   = strtotime( $date_var[1]);
                $root_product->save();
            }

            // $sub_category_translation = FlashDealTranslation::firstOrNew(['lang' => $request->lang, 'flash_deal_id' => $today_deals->id]);
            // $sub_category_translation->title = $request->title;
            // $sub_category_translation->save();

            flash(translate('Todays Deal has been updated successfully'))->success();
            return back();
        }
        else{
            flash(translate('Something went wrong'))->error();
            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $today_deal = TodayDeal::findOrFail($id);
        $today_deal->todays_deal_products()->delete();
        // $today_deal->flash_deal_translations()->delete();

        TodayDeal::destroy($id);
        flash(translate('Todays has been deleted successfully'))->success();
        return redirect()->route('today_deals.index');
    }

    public function update_status(Request $request)
    {
        $today_deal = TodayDeal::findOrFail($request->id);
        $today_deal->status = $request->status;
        if($today_deal->save()){
            flash(translate('Today deal status updated successfully'))->success();
            return 1;
        }
        return 0;
    }

    public function update_featured(Request $request)
    {
        foreach (TodayDeal::all() as $key => $today_deal) {
            $today_deal->featured = 0;
            $today_deal->save();
        }
        $today_deal = TodayDeal::findOrFail($request->id);
        $today_deal->featured = $request->featured;
        if($today_deal->save()){
            flash(translate('Todays deal status updated successfully'))->success();
            return 1;
        }
        return 0;
    }

    public function product_discount(Request $request){
        $product_ids = $request->product_ids;
        return view('backend.marketing.today_deal.today_deal_discount', compact('product_ids'));
    }

    public function product_discount_edit(Request $request){
        $product_ids = $request->product_ids;
        $flash_deal_id = $request->flash_deal_id;
        return view('backend.marketing.flash_deals.today_deal_discount_edit', compact('product_ids', 'flash_deal_id'));
    }
}
