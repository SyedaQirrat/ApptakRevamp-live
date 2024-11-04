<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Principal;
use App\Models\Product;
use App\Models\CategoryTranslation;
use App\Utility\CategoryUtility;
use Illuminate\Support\Str;
use Cache;

class PrincipalController extends Controller
{
    public function __construct()
    {
        // Staff Permission Check
        $this->middleware(['permission:view_product_principals'])->only('index');
        $this->middleware(['permission:add_principals'])->only('create');
        $this->middleware(['permission:edit_principals'])->only('edit');
        $this->middleware(['permission:delete_principals'])->only('destroy');
    }

    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $sort_search = null;

        $principals = Principal::orderBy('created_at', 'desc');

        if ($request->has('search')) {
            $sort_search = $request->search;
            $principals->where(function ($q) use ($sort_search) {
                $q->where('name', 'like', '%' . $sort_search . '%');
            });
        }

        $principals = $principals->paginate(15);

        return view('backend.product.principals.index', compact('principals', 'sort_search'));
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $principal = Principal::findOrFail($id);
        return view('backend.product.principals.edit', compact('principal'));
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
        $principal = Principal::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:principals,slug,' . $principal->id,
        ]);

        $principal->name = $request->name;
        $principal->slug = $request->slug;
        $principal->save();

        flash(translate('Manufecturer has been updated successfully'))->success();
        return redirect()->route('principals.index')->with('success', 'Principal updated successfully.');
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.product.principals.create');
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:principals',
        ]);

        $principal = new Principal();
        $principal->name = $request->name;
        $principal->slug = $request->slug;

        $principal->save();

        flash(translate('Manufecturer has been created successfully'))->success();

        return redirect()->route('principals.index')->with('success', 'Principal created successfully.');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $principal = Principal::findOrFail($id);

        $principal->delete();

        flash(translate('Manufecturer has been deleted successfully'))->success();

        return redirect()->route('principals.index');
    }


    public function bulk_delete(Request $request) {
        if ($request->id) {
            foreach ($request->id as $principal_id) {
                $principal = Principal::findOrFail($principal_id);
                $principal->delete();  
            }
        }
        flash(translate('Manufecturers have been deleted successfully'))->success();
        return response()->json(1);  
    }
    
}






