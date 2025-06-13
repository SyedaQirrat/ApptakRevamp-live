@extends('frontend.layouts.app')

@section('content')
<style>
    .btn-primary{
        max-width: 50%;
    }
</style>

    <div class="py-6">
        <div class="container">
            <div class="row">
                <div class="col-xxl-5 col-xl-6 col-md-8 mx-auto">
                    <div class="bg-white rounded shadow-sm p-4 text-left">
                        <h1 class="h3 fw-600">{{ translate('Forgot Password?') }}</h1>
                        <p class="mb-4 opacity-60">{{ translate('Enter your email address / phone to recover your password.') }}
                        </p>
                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <div class="form-group">

                                @if (addon_is_activated('otp_system'))
                                    <div class="form-group phone-form-group mb-1 {{request()->query('email') != null ? 'd-none' : ''}}">
                                        <label><b>Phone:</b></label>
                                        <input type="tel" id="phone-code" class="form-control{{ $errors->has('phone') ? ' is-invalid' : '' }}" value="{{ request()->query('phone') }}" placeholder="" name="phone" autocomplete="off">
                                    </div>
                                    <input type="hidden" name="country_code" value="{{request()->query('country_code')}}">

                                    <div class="form-group email-form-group mb-1 {{request()->query('email') == null ? 'd-none' : ''}}">
                                        <label><b>Email:</b></label>
                                        <input type="email"
                                            class="form-control {{ $errors->has('email') ? ' is-invalid' : '' }}"
                                            value="{{ request()->query('email') }}" placeholder="{{ translate('Email') }}"
                                            name="email" id="email" autocomplete="off">
                                        @if ($errors->has('email'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('email') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="form-group text-right">
                                        <button class="btn btn-link p-0 opacity-50 text-reset" type="button" onclick="toggleEmailPhone(this)">{{ request()->query('email') != null ? translate('Use Phone Instead') : translate('Use Email Instead')}}</button>
                                    </div>
                                @else
                                    <div class="form-group">
                                        <label><b>Email:</b></label>
                                        <input type="email"
                                            class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                            value="{{ request()->query('email') }}"   placeholder="{{ translate('Email') }}"
                                            name="email" id="email" autocomplete="off">
                                        @if ($errors->has('email'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('email') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                @if ($errors->has('email'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="form-group d-flex justify-content-between">
                                <a href="{{ route('user.login') }}" class="btn btn-primary flex-grow-1 mr-2 text-center">
                                    {{ translate('Back to Login') }}
                                </a>
                                <button class="btn btn-primary flex-grow-1 text-center" type="submit">
                                    {{ translate('Continue') }}
                                </button>
                            </div>

                        </form>
                
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection


@section('script')
    <script type="text/javascript">
        @if(request()->query('email') == null)
            var isPhoneShown = true;
        @else
            var isPhoneShown = false;
        @endif
            var countryData = window.intlTelInputGlobals.getCountryData(),
            input = document.querySelector("#phone-code");

        for (var i = 0; i < countryData.length; i++) {
            var country = countryData[i];
            if (country.iso2 == 'bd') {
                country.dialCode = '88';
            }
        }

        var iti = intlTelInput(input, {
            separateDialCode: true,
            initialCountry: "pk",
            utilsScript: "{{ static_asset('assets/js/intlTelutils.js') }}?1590403638580",
            onlyCountries: ['pk'],
            customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
                if (selectedCountryData.iso2 == 'bd') {
                    return "01xxxxxxxxx";
                }
                return selectedCountryPlaceholder;
            }
        });

        $('input[name=country_code]').val("{{request()->query('country_code')}}");

        input.addEventListener("countrychange", function(e) {
            // var currentMask = e.currentTarget.placeholder;

            var country = iti.getSelectedCountryData();
            $('input[name=country_code]').val(country.dialCode);

        });

        function toggleEmailPhone(el) {
            if (isPhoneShown) {
                $('.phone-form-group').addClass('d-none');
                $('.email-form-group').removeClass('d-none');
                $('input[name=phone]').val(null);
                $('input[name=phone]').prop('required', false);
                $('input[name=email]').prop('required', true);
                isPhoneShown = false;
                $(el).html('{{ translate('Use Phone Instead') }}');
            } else {
                $('.phone-form-group').removeClass('d-none');
                $('.email-form-group').addClass('d-none');
                $('input[name=email]').val(null);
                $('input[name=phone]').prop('required', true);
                $('input[name=email]').prop('required', false);
                isPhoneShown = true;
                $(el).html('{{ translate('Use Email Instead') }}');
            }
        }
    </script>
@endsection
