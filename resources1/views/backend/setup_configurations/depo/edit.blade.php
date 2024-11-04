@extends('backend.layouts.app')

@section('content')
    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">{{ translate('Edit Depo') }}</h1>
            </div>
            <div class="col-md-6 text-md-right">
                <a href="{{ route('depo.index') }}" class="btn btn-primary">
                    <span>{{ translate('Back') }}</span>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('Depo Information') }}</h5>
                </div>

                <form action="{{ route('depo.update', $depo->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label>{{ translate('Name') }}</label>
                            <input type="text" name="pickuppoint_name_sdesc" value="{{ $depo->pickuppoint_name_sdesc }}" class="form-control" placeholder="{{ translate('Depo Name') }}">

                            @error('pickuppoint_name_sdesc')
                                <span class="text-danger"> {{ $message }}</span>
                            @enderror

                        </div>
                        <div class="form-group">
                            <label>{{ translate('Pick Point Name') }}</label>
                            <input type="text" name="pickuppoint_name_ldesc" value="{{ $depo->pickuppoint_name_ldesc }}" class="form-control" placeholder="{{ translate('Pick Point Name') }}">

                            @error('pickuppoint_name_ldesc')
                                <span class="text-danger"> {{ $message }}</span>
                            @enderror

                        </div>
                        <div class="form-group">
                            <label>{{ translate('Contact Person Name') }}</label>
                            <input type="text" name="contact_person" value="{{ $depo->contact_person }}" class="form-control" placeholder="{{ translate('Contact Person Name') }}">

                            @error('contact_person')
                                <span class="text-danger"> {{ $message }}</span>
                            @enderror

                        </div>
                        <div class="form-group">
                            <label>{{ translate('Contact No') }}</label>
                            <input type="text" name="contact_no" value="{{ $depo->contact_no }}" class="form-control" placeholder="{{ translate('Contact No') }}">

                            @error('contact_no')
                                <span class="text-danger"> {{ $message }}</span>
                            @enderror

                        </div>

                        <div class="form-group">
                            <label>{{ translate('Email') }}</label>
                            <input type="text" name="emailid" value="{{ $depo->emailid }}" class="form-control" placeholder="{{ translate('Email') }}">

                            @error('emailid')
                                <span class="text-danger"> {{ $message }}</span>
                            @enderror

                        </div>

                        <div class="form-group">
                            <label>{{ translate('Longitude') }}</label>
                            <input type="text" name="longitude" value="{{ $depo->longitude }}" class="form-control" placeholder="{{ translate('Longitude') }}">

                            @error('longitude')
                                <span class="text-danger"> {{ $message }}</span>
                            @enderror

                        </div>
                        <div class="form-group">
                            <label>{{ translate('Latitude') }}</label>
                            <input type="text" name="latitude" value="{{ $depo->latitude }}" class="form-control" placeholder="{{ translate('Latitude') }}">

                            @error('latitude')
                                <span class="text-danger"> {{ $message }}</span>
                            @enderror

                        </div>
                        <div class="form-group">
                            <label>{{ translate('Seller') }}</label>
                            <input type="text" name="seller" value="{{ $depo->seller }}" class="form-control" placeholder="{{ translate('Seller') }}">

                            @error('seller')
                                <span class="text-danger"> {{ $message }}</span>
                            @enderror

                        </div>
                        <div class="form-group">
                            <label>{{ translate('DSL') }}</label>
                            <input type="text" name="dsl" value="{{ $depo->dsl }}" class="form-control" placeholder="{{ translate('DSL') }}">

                            @error('dsl')
                                <span class="text-danger"> {{ $message }}</span>
                            @enderror

                        </div>
                        <div class="form-group">
                            <label>{{ translate('Courior Map Id') }}</label>
                            <input type="text" name="courier_map_id" value="{{ $depo->courier_map_id }}" class="form-control" placeholder="{{ translate('Courior Map Id') }}">

                            @error('courier_map_id')
                                <span class="text-danger"> {{ $message }}</span>
                            @enderror

                        </div>
                        <div class="form-group">
                            <label>{{ translate('Zone') }}</label>
                            <input type="text" name="zone" value="{{ $depo->zone }}" class="form-control" placeholder="{{ translate('Zone') }}">

                            @error('zone')
                                <span class="text-danger"> {{ $message }}</span>
                            @enderror

                        </div>
                        <div class="form-group">
                            <label>{{ translate('Select Area') }}</label>

                            <select name="area" class="aiz-selectpicker form-control" data-live-search="true">
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}" @if(isset($depo->area) && $country->id == $depo->area) selected @endif>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('area_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>{{ translate('Select City') }}</label>

                            <select name="city_id" class="aiz-selectpicker form-control" data-live-search="true">
                                @foreach ($cities as $country)
                                    <option value="{{ $country->id }}" @if(isset($depo->city_id) && $country->id == $depo->city_id) selected @endif>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('city_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3 text-right">
                            <button type="submit" class="btn btn-primary">{{ translate('Submit') }}</button>
                        </div>
                    </div>


                </form>
            </div>

        </div>

    </div>
@endsection
