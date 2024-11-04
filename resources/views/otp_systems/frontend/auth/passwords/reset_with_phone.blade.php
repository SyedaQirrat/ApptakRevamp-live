@extends('frontend.layouts.app')

@section('content')
<style>
    .password-container1 {
        position: relative;
    }

    .password-container1 input[type="password"],
    .password-container1 input[type="text"] {
        width: 100%;
        padding: 12px 36px 12px 12px;
        box-sizing: border-box;
    }

    .fa-eye {
        position: absolute;
        top: 20%;
        right: 4%;
        font-size: 28px;
        cursor: pointer;
        color: lightgray;
    }

    .text-black {
        color: #000;
    }

    .form-control {
        color: #000;
    }

    .form-control:hover {
        color: #000;
    }
</style>
    <section class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-xl-5 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <h1 class="h3 fw-600">{{ translate('Reset Password') }}</h1>
                            <p class="mb-4">{{translate('Enter your '.$type.', code and new password and confirm password.')}} </p>
                            <form method="POST" action="{{ route('password.update.forgot') }}">
                                @csrf
                                <input type="hidden" name="type" value="{{$type}}">
                                @if($type == 'phone')
                                    <div class="form-group">
                                        <input id="phone-code" type="text" class="form-control" name="phone"
                                            placeholder="{{ translate('Phone Number') }}" value="{{$phone ?? old('phone')}}" required>
                                        <span class="invalid-phone-feedback text-danger" role="alert">
        
                                        </span>
                                    </div>
                                    <input type="hidden" id="country_code" name="country_code" value="{{$country_code ?? old('country_code')}}">
                                @else
                                    <div class="form-group">
                                        <input id="email" type="text" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ $email ?? old('email') }}" placeholder="Email" required autofocus>

                                        @if ($errors->has('email'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('email') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                @endif
                                
                                <div class="form-group">
                                    <input id="code" type="text" class="form-control{{ $errors->has('code') ? ' is-invalid' : '' }}" name="code" value="" placeholder="Code" required autofocus>

                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group password-container1">
                                <input id="password" type="password"
                                    class="form-control {{ $errors->has('password') ? ' is-invalid' : '' }} password-input"
                                    name="password" placeholder="New Password" required>
                                <i class="las fa-eye la-eye togglePassword1" aria-hidden="true"></i>
                                @if ($errors->has('password'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="form-group password-container1">
                                <input id="password-confirm" type="password" class="form-control password-input"
                                    name="password_confirmation" placeholder="Confirm Password" required>
                                <i class="las fa-eye la-eye togglePassword1" aria-hidden="true"></i>
                            </div>



                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        {{ translate('Reset Password') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('script')
<script type="text/javascript">
    // Toggle password visibility logic
    $('.togglePassword1').on('click', function () {
        let passwordField = $(this).siblings('.password-input');
        let passwordFieldType = passwordField.attr('type');

        if (passwordFieldType === 'password') {
            passwordField.attr('type', 'text');
            $(this).removeClass('la-eye').addClass('la-eye-slash');
        } else {
            passwordField.attr('type', 'password');
            $(this).removeClass('la-eye-slash').addClass('la-eye');
        }
    });

    // Phone input initialization and country data logic
    var isPhoneShown = true,
        countryData = window.intlTelInputGlobals.getCountryData(),
        input = document.querySelector("#phone-code");

    // Set dial code for Bangladesh
    for (var i = 0; i < countryData.length; i++) {
        var country = countryData[i];
        if (country.iso2 === 'bd') {
            country.dialCode = '88';
        }
    }

    // Initialize intl-tel-input plugin
    var iti = intlTelInput(input, {
        separateDialCode: true,
        utilsScript: "{{ static_asset('assets/js/intlTelutils.js') }}?1590403638580",
        onlyCountries: @php echo json_encode(\App\Models\Country::where('status', 1)->pluck('code')->toArray()) @endphp,
        customPlaceholder: function (selectedCountryPlaceholder, selectedCountryData) {
            return selectedCountryData.iso2 === 'bd' ? "01xxxxxxxxx" : selectedCountryPlaceholder;
        }
    });

    // Set the initial country code value
    var country = iti.getSelectedCountryData();
    $('input[name=country_code]').val(country.dialCode);

    // Update the country code on country change
    input.addEventListener("countrychange", function (e) {
        var country = iti.getSelectedCountryData();
        $('input[name=country_code]').val(country.dialCode);
    });
</script>

@endsection
