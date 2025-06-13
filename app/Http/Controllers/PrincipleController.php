<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Principal;
use App\Models\Product;
use Illuminate\Support\Str;
use Cache;

class PrincipleController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        $this->middleware(['permission:view_all_principles'])->only('index');
        $this->middleware(['permission:add_principle'])->only('create');
        $this->middleware(['permission:edit_principle'])->only('edit');
        $this->middleware(['permission:delete_principle'])->only('destroy');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {        
        $sort_search =null;
        $principles = Principal::orderBy('name', 'asc');
        if ($request->has('search')){
            $sort_search = $request->search;
            $principles = $principles->where('name', 'like', '%'.$sort_search.'%')->where('status','1');
        }
        $principles = $principles->paginate(15);
        return view('backend.product.principles.index', compact('principles', 'sort_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $principle = new Principal();
        $principle->image = $request->image;
        $principle->name = $request->name;
        if ($request->slug != null) {
            $principle->slug = str_replace(' ', '-', $request->slug);
        }
        else {
            $principle->slug = preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', $request->name)).'-'.Str::random(5);
        }

        $principle->save();

        if($request->call_type == 'ajax'){
            return response()->json(['status' => true, 'msg'=>'Principle has been created successfully', 'data'=>$principle]);
        }
        else{   
            flash(translate('Principle has been inserted successfully'))->success();
            return redirect()->route('principles.index');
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
        $lang   = $request->lang;
        $principle  = Principal::findOrFail($id);
        return view('backend.product.principles.edit', compact('principle','lang'));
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
        $principle = Principal::findOrFail($id);
        if($request->lang == env("DEFAULT_LANGUAGE")){
            $principle->name = $request->name;
        }
        $principle->image = $request->image;
        if ($request->slug != null) {
            $principle->slug = strtolower($request->slug);
        }
        else {
            $principle->slug = preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', $request->name)).'-'.Str::random(5);
        }
        $principle->save();

        flash(translate('Principle has been updated successfully'))->success();
        return redirect()->route('principles.index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $principle = Principal::findOrFail($id);
        // Product::where('brand_id', $brand->id)->delete();
        // foreach ($brand->brand_translations as $key => $brand_translation) {
        //     $brand_translation->delete();
        // }
        Principal::destroy($id);

        flash(translate('Principle has been deleted successfully'))->success();
        return redirect()->route('principles.index');

    }
    public function updateFeatured(Request $request)
    {
        $principle = Principal::findOrFail($request->id);
        $principle->featured = $request->status;
        $principle->save();
        
        return 1;
        Cache::forget('principles.featured');

    }
}
