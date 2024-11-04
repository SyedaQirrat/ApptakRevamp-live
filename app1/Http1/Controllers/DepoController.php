<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\DepoRequest;
use App\Models\DepoModel as Depo;
use App\Models\Area;
use App\Models\City;

class DepoController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        $this->middleware(['permission:manage_depo'])->only('index','create','edit','destroy');
    }

    public function index(Request $request)
    {
        $depos = Depo::when($request->input('search_depo'), function ($query) use ($request) {
            return $query->where('pickuppoint_name_ldesc','like','%'.$request->search_depo.'%')->orWhere('pickuppoint_id','like','%'.$request->search_depo.'%');
        })->latest();
        $depos = $depos->paginate(10);
        return view('backend.setup_configurations.depo.index', compact('depos'));
    }


    public function create()
    {
        $countries = Area::where('status', 1)->get();
        $cities = City::where('status', 1)->get();
        return view('backend.setup_configurations.depo.create', compact('countries', 'cities'));
    }


    public function store(Request $request)
    {
        $depo = Depo::create($request->only(['name', 'status', 'city_id', 'area', 'pickuppoint_name_sdesc','pickuppoint_name_ldesc', 'contact_person', 'contact_no', 'emailid', 'longitude', 'latitude', 'seller', 'dsl', 'courier_map_id', 'zone']));

        flash(translate('Depo has been created successfully'))->success();
        return redirect()->route('depo.index');
    }

    public function edit($id)
    {
        $depo = Depo::findOrFail($id);
        $countries = Area::where('status', 1)->get();
        $cities = City::where('status', 1)->get();
        return view('backend.setup_configurations.depo.edit', compact('countries', 'depo', 'cities'));
    }


    public function update(Request $request, $id)
    {
        $depo = Depo::where('id', $id)->first();
        $depo->update($request->only(['name', 'status', 'city_id', 'area', 'pickuppoint_name_sdesc','pickuppoint_name_ldesc', 'contact_person', 'contact_no', 'emailid', 'longitude', 'latitude', 'seller', 'dsl', 'courier_map_id', 'zone']));

        flash(translate('Depo has been update successfully'))->success();
        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $depo = Depo::findOrFail($id);
        Depo::destroy($id);
        flash(translate('Depo has been deleted successfully'))->success();
        return redirect()->route('depo.index');
    }
}
