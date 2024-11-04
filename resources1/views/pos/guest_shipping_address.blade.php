<div class="form-group">
    <div class="row align-items-center">
        <label class="col-sm-2 control-label" for="name">{{translate('Name')}}</label>
        <div class="col-sm-10">
            <input type="text" placeholder="{{translate('Name')}}" id="name" name="name" class="form-control" value="{{$order_shipping_address->name ?? ''}}" required>
        </div>
    </div>
</div>
<div class="form-group">
    <div class="row align-items-center">
        <label class="col-sm-2 control-label" for="email">{{translate('Email')}}</label>
        <div class="col-sm-10">
            <input type="email" placeholder="{{translate('Email')}}" id="email" name="email" class="form-control" value="{{$order_shipping_address->email ?? ''}}" required>
        </div>
    </div>
</div>
<div class="form-group">
    <div class="row align-items-center">
        <div class="col-md-2">
            <label>{{ translate('Address')}}</label>
        </div>
        <div class="col-md-10">
            <textarea class="form-control mb-3" placeholder="{{ translate('Your Address')}}" rows="2" name="address" value="{{$order_shipping_address->address ?? ''}}" required>{{$order_shipping_address->address ?? ''}}</textarea>
        </div>
    </div>
</div>
<div class="form-group">
    <div class="row align-items-center">
        <div class="col-md-2">
            <label>{{ translate('Country')}}</label>
        </div>
        <div class="col-md-10">
            <div class="mb-3">
                <select class="form-control aiz-selectpicker" data-live-search="true" data-placeholder="{{ translate('Select your country') }}" name="country_id" required>
                    <option value="">{{ translate('Select your country') }}</option>
                    @foreach (\App\Models\Country::where('code' , 'PK')->get() as $key => $country)
                        <option value="{{ $country->id }}" {{(isset($order_shipping_address->country) && ($order_shipping_address->country == $country->id)) ? 'selected' : ''}}>{{ $country->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>
<div class="form-group">
    <div class="row align-items-center">
        <div class="col-md-2">
            <label>{{ translate('Province')}}</label>
        </div>
        <div class="col-md-10">
            <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="state_id" required>

            </select>
        </div>
    </div>
</div>
<div class="form-group">
    <div class="row align-items-center">
        <div class="col-md-2">
            <label>{{ translate('City')}}</label>
        </div>
        <div class="col-md-10">
            <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="city_id" required>

            </select>
        </div>
    </div>
</div>
<div class="form-group">
    <div class="row align-items-center">
        <div class="col-md-2">
            <label>{{ translate('Area')}}</label>
        </div>
        <div class="col-md-10">
            <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="area_id" required>

            </select>
        </div>
    </div>
</div>

@if (get_setting('google_map') == 1)
    <div class="row">
        <input id="searchInput" class="controls" type="text" placeholder="{{translate('Enter a location')}}">
        <div id="map"></div>
        <ul id="geoData">
            <li style="display: none;">Full Address: <span id="location"></span></li>
            <li style="display: none;">Postal Code: <span id="postal_code"></span></li>
            <li style="display: none;">Country: <span id="country"></span></li>
            <li style="display: none;">Latitude: <span id="lat"></span></li>
            <li style="display: none;">Longitude: <span id="lon"></span></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-2" id="">
            <label for="exampleInputuname">Longitude</label>
        </div>
        <div class="col-md-10" id="">
            <input type="text" class="form-control mb-3" id="longitude" name="longitude" readonly="">
        </div>
    </div>
    <div class="row">
        <div class="col-md-2" id="">
            <label for="exampleInputuname">Latitude</label>
        </div>
        <div class="col-md-10" id="">
            <input type="text" class="form-control mb-3" id="latitude" name="latitude" readonly="">
        </div>
    </div>
@endif
<div class="form-group">
    <div class="row align-items-center">
        <div class="col-md-2">
            <label>{{ translate('Postal code')}}</label>
        </div>
        <div class="col-md-10">
            <input type="text" class="form-control mb-3" placeholder="{{ translate('Your Postal Code')}}" name="postal_code" value="{{$order_shipping_address->postal_code ?? ''}}" maxlength="5" required>
        </div>
    </div>
</div>
<div class="form-group">
    <div class="row align-items-center">
        <div class="col-md-2">
            <label>{{ translate('Phone')}}</label>
        </div>
        <div class="col-md-10">
            <input type="text" id="phnumss" class="form-control mb-1 phnumss" placeholder="{{ translate('3xxxxxxxxx')}}" name="phone" value="{{$order_shipping_address->phone ?? ''}}" pattern="^\+923[0-9]{9}$" maxlength="15" required>
            <p style="font-size:12px"><small>Follow Pattern: +923211234567</small>
        </div>
    </div>
</div>
