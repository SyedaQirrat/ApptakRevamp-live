<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    h6 span {
        font-size: 30px;
    }

    h6 i {
        font-size: 36px;
    }

    @media (max-width: 992px) {
        h6 span {
            font-size: 26px;
        }

        h6 i {
            font-size: 34px;
        }
    }

    @media (max-width: 768px) {
        h6 span {
            font-size: 20px;
        }

        h6 a {
            font-size: 20px;
        }

        h6 i {
            font-size: 26px;
        }
    }

    @media (max-width: 576px) {
        h6 span {
            font-size: 17px;
        }

        h6 a {
            font-size: 17px;
        }

        h6 i {
            font-size: 20x;
        }
    }
</style>
<div class="px-3 pt-3 pb-2 row">

    <div class="col-md-2 mt-md-2"></div>

    <div class="col-md-10">

    <h6 class="p-2 d-flex align-items-center"
                style="background-color: #f26522; border-radius: 8px; padding: 10px;">
                <span class="mr-2">
                    <i class="fas fa-user-circle" aria-hidden="true" style="color: white;"></i>
                </span>
                <span class="login text-white">
                    {{ translate('Already registered?') }} |
                    <a href="javascript:void(0);" data-toggle="modal" data-target="#login_modal"
                        class="fw-700 animate-underline-primary text-white">
                        {{ translate('Login') }}
                    </a>
                    {{ translate('Here') }}
                </span>
            </h6>

        @if ($errors->any())

            <div class="alert alert-danger p-2 my-2">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

    </div>

</div>

<div class="p-3">

    <!-- Name -->

    <div class="row">

        <div class="col-md-2 mt-md-2">

            <label>{{ translate('Name')}} <span class="text-danger">*</span></label>

        </div>

        <div class="col-md-10">

            <input class="form-control mb-3 rounded-0" placeholder="{{ translate('Your Name')}}" rows="2" name="name" required value="{{old('name')}}"></input>

        </div>

    </div>



    <!-- Email -->

    <div class="row">

        <div class="col-md-2 mt-md-2">

            <label>{{ translate('Email')}} <span class="text-danger">*</span></label>

        </div>

        <div class="col-md-10">

            <input type="email" class="form-control mb-3 rounded-0" placeholder="{{ translate('Your Email')}}" name="email"  value="{{old('email')}}" required>

        </div>

    </div>



    <!-- Address -->

    <div class="row">

        <div class="col-md-2 mt-md-2">

            <label>{{ translate('Address')}} <span class="text-danger">*</span></label>

        </div>

        <div class="col-md-10">

            <textarea class="form-control mb-3 rounded-0" placeholder="{{ translate('Your Address')}}" rows="2" name="address" required>{{old('address')}}</textarea>

        </div>

    </div>



    <!-- Country -->

    <div class="row">

        <div class="col-md-2 mt-md-2">

            <label>{{ translate('Country')}} <span class="text-danger">*</span></label>

        </div>

        <div class="col-md-10">

            <div class="mb-3">

                <select class="form-control aiz-selectpicker" data-live-search="true" data-placeholder="{{ translate('Select your country') }}" name="country_id"  value="{{old('country_id')}}" required>

                    <option value="">{{ translate('Select your country') }}</option>

                    @foreach (\App\Models\Country::where('code' , 'PK')->get() as $key => $country)

                        <option value="{{ $country->id }}">{{ $country->name }}</option>

                    @endforeach

                </select>

            </div>

        </div>

    </div>



    <!-- State -->

    <div class="row">

        <div class="col-md-2 mt-md-2">

            <label>{{ translate('State')}} <span class="text-danger">*</span></label>

        </div>

        <div class="col-md-10">

            <select class="form-control mb-3 aiz-selectpicker rounded-0" data-live-search="true" name="state_id"  value="{{old('state_id')}}" required>



            </select>

        </div>

    </div>



    <!-- City -->

    <div class="row">

        <div class="col-md-2 mt-md-2">

            <label>{{ translate('City')}} <span class="text-danger">*</span></label>

        </div>

        <div class="col-md-10">

            <select class="form-control mb-3 aiz-selectpicker rounded-0" data-live-search="true" name="city_id"  value="{{old('city_id')}}" required>



            </select>

        </div>

    </div>



    <div class="row">

        <div class="col-md-2 mt-md-2">

            <label>{{ translate('Area')}} <span class="text-danger">*</span></label>

        </div>

        <div class="col-md-10">

            <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="area_id"  value="{{old('area_id')}}" required>



            </select>

        </div>

    </div>



    @if (get_setting('google_map') == 1)

        <!-- Google Map -->

        <div class="row mt-3 mb-3">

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

        <!-- Longitude -->

        <div class="row">

            <div class="col-md-2" id="">

                <label for="exampleInputuname">{{ translate('Longitude')}}</label>

            </div>

            <div class="col-md-10" id="">

                <input type="text" class="form-control mb-3 rounded-0" id="longitude" name="longitude" readonly="">

            </div>

        </div>

        <!-- Latitude -->

        <div class="row">

            <div class="col-md-2" id="">

                <label for="exampleInputuname">{{ translate('Latitude')}}</label>

            </div>

            <div class="col-md-10" id="">

                <input type="text" class="form-control mb-3 rounded-0" id="latitude" name="latitude" readonly="">

            </div>

        </div>

    @endif



    <!-- Postal code -->

    <div class="row">

        <div class="col-md-2 mt-md-2">

            <label>{{ translate('Postal code')}} <span class="text-danger">*</span></label>

        </div>

        <div class="col-md-10">

            <input type="text" class="form-control mb-3 rounded-0" placeholder="{{ translate('Your Postal Code')}}" name="postal_code"  value="{{old('postal_code')}}" required>

        </div>

    </div>



    <!-- Phone -->

    <div class="row">

        <div class="col-md-2 mt-md-2">

            <label>{{ translate('Phone')}} <span class="text-danger">*</span></label>

        </div>

        <div class="col-md-10">

            <input type="tel" id="phone-code" class="form-control rounded-0" placeholder="" name="phone" autocomplete="off"  value="{{old('phone')}}" required>

            <input type="hidden" name="country_code"  value="{{old('country_code')}}">

        </div>

    </div>

</div>



