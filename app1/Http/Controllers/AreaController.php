<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\DepoRequest;
use App\Models\Area as Area;
use App\Models\City;
use App\Models\State;
use App\Models\Country;

class AreaController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        $this->middleware(['permission:manage_areas'])->only('index','create','edit','destroy');
    }

    public function index()
    {
        $areas = Area::latest()->paginate(10);
        return view('backend.setup_configurations.area.index', compact('areas'));
    }


    public function create()
    {
        $countries = Country::where('status', 1)->where('is_shown',1)->get();
        $cities = City::where('status', 1)->whereHas('state',  function($q){
            $q->where('country_id', 166);
        })->get();
        $states = State::where('status', 1)->get();
        return view('backend.setup_configurations.area.create', compact('countries', 'states', 'cities'));
    }


    public function store(Request $request)
    {
        $area = Area::create($request->only(['name', 'status', 'city_id', 'state_id', 'country_id']));

        flash(translate('Area has been created successfully'))->success();
        return redirect()->route('area.index');
    }

    public function edit($id)
    {
        $area = Area::findOrFail($id);
        $countries = Country::where('status', 1)->get();
        $cities = City::where('status', 1)->whereHas('state',  function($q){
            $q->where('country_id', 166);
        })->get();
        $states = State::where('status', 1)->get();
        return view('backend.setup_configurations.area.edit', compact('countries', 'states','cities','area'));
    }


    public function update(Request $request, $id)
    {
        $area = Area::where('id', $id)->first();
        $area->update($request->only(['name', 'city_id']));

        flash(translate('Area has been update successfully'))->success();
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
        $area = Area::findOrFail($id);
        Country::where('zone_id', $area->id)->update(['zone_id' => 0]);
        Area::destroy($id);
        flash(translate('Area has been deleted successfully'))->success();
        return redirect()->route('area.index');
    }
}
