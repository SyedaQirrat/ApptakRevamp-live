@extends('frontend.layouts.app')
<style>


.aiz-main-wrapper {
    background-color: #fff !important;
}

.prescription-card {
    border: 1px solid #e0e0e0;
    border-radius: 5px;
    padding: 15px;
    margin-bottom: 10px;
    transition: box-shadow 0.3s ease;
}
.prescription-card:hover {
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}
.imgzonetd{
  overflow: hidden; /* This will ensure that the zoomed image doesn't spill out */
  position: relative; /* Relative positioning so we can position the image absolutely */
}
.imgzonetd{
    width: 40%;
    transition: transform 0.5s; /* Transition for smooth zoom effect */
    transform-origin: center center; /* This ensures the zoom is centered */
}

.btn-sm.btn-icon {
    width: calc(1.5rem + 2px) !important;
    height: calc(1.5rem + 2px) !important;
}
.table td, .table th,.table thead th{
    vertical-align:baseline !important;
}
.table tr{
    border-top: 1px solid #000;
}
.table td{
    border-top: none !important;
}
.table thead th {
    border-bottom: 2px solid #000 !important;
}
.table th {
    border-top: 2px solid #000000 !important;
}
 
    /*remove table td     -------------------------------------border-top: 1px solid #dee2e6;---------------------*/
    /* .table td{
        display: flex;
        justify-content:center;
        align-items:center;
    } */
.modal-blur{
    display: none; /* Hide the modal by default */
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5); /* Semi-transparent background to create a modal effect */
    backdrop-filter: blur(5px); /* Add a blur effect to the background (may not work in all browsers) */
    z-index: 1000; /* Ensure it's above other content */
}
.password-container{
  position: relative;
}
.password-container input[type="password"],
.password-container input[type="text"]{
  width: 100%;
  padding: 12px 36px 12px 12px;
  box-sizing: border-box;
}
.fa-eye{
  position: absolute;
  top: 21%;
  right: 4%;
  font-size:28px;
  cursor: pointer;
  color: lightgray;
}
    

</style>
@section('content')


    <section class="pt-5 mb-4">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 mx-auto">
                    <div class="row aiz-steps arrow-divider">
                        <!-- ... No changes here, so this section remains the same ... -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <form method="post" action="{{ route('checkout.verify') }}" enctype="multipart/form-data">
        @csrf
        <section class="mb-4 pb-5" id="cart-summary">
            <div class="container">

                @if ($carts && count($carts) > 0)
                    @php
                        $hasPrescribedItem = false;
                        foreach ($carts as $key => $cartItem){
                            $product = \App\Models\Product::find($cartItem['product_id']);
                            if($product->prescription_needed){
                                $hasPrescribedItem = true;
                                break;
                            }
                        }
                    @endphp
                    @if($hasPrescribedItem)
                        <div class="row">
                            <div class="col-xxl-8 col-xl-10 mx-auto pb-2">
                                <button type="button" class="btn btn-primary" onclick="uploadPerscription(this)">Upload Perscription</button>
                            </div>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-xxl-8 col-xl-10 mx-auto">
                            <div class="shadow-sm bg-white p-3 p-lg-4 rounded ">
                                <div class="mb-4">
                                    <table class="table table-responsive-md text-center" >
                                        <thead>
                                        <tr>
                                            <th class="fw-600"><input type="checkbox" id="select-all-checkbox"></th>
                                            <th class="fw-600 " >{{ translate('Product') }}</th>
                                            @if($hasPrescribedItem)
                                                <th class="fw-600">{{ translate('Prescription') }}</th>
                                            @endif
                                            <th class="fw-600">{{ translate('Price') }}</th>
                                            <th class="fw-600 " >{{ translate('Tax') }}</th>
                                            <th class="fw-600 " >{{ translate('Quantity') }}</th>
                                            <th class="fw-600 ">{{ translate('Total') }}</th>
                                            <th class="fw-600 ">{{ translate('Remove') }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <!-- Loop to generate rows for each cart item -->
                                        @php
                                            $total = 0;
                                        @endphp
                                        @foreach ($carts as $key => $cartItem)
                                            @php
                                                $product        = \App\Models\Product::find($cartItem['product_id']);
                                                $product_stock  = $product->stocks->where('variant', $cartItem['variation'])->first();
                                                $total          = $total + cart_product_price($cartItem, $product, false) * $cartItem['quantity'];
                                                $product_name_with_choice = $product->getTranslation('name');
                                                if ($cartItem['variation'] != null) {
                                                    $product_name_with_choice = $product->getTranslation('name') . ' - ' . $cartItem['variation'];
                                                }
                                            @endphp
                                            <tr>
                                                <td>
                                                    @if($product->prescription_needed)
                                                    <input type="checkbox" @if($cartItem->file_id) checked disabled class="individual-checkbox" @else  class="individual-checkbox" @endif  name="selected_products[]" value="{{ $cartItem['id'] }}">
                                                    @endif
                                                </td>
                                                <td class="d-flex">
                                                    <span class="mr-2">
                                                        <img src="{{ uploaded_asset($product->thumbnail_img) }}" class="img-fit size-60px rounded" alt="{{ $product->getTranslation('name') }}">
                                                    </span>
                                                    {{--                                                    <span class="fs-14 opacity-60">{{ $product_name_with_choice }}</span>--}}
                                                    {{--                                                    @if($product->prescription_needed)--}}
                                                    {{--                                                        <input type="file" name="aiz_files[{{ $cartItem->product_id }}]" accept="image/png, image/gif, image/jpeg" required />--}}
                                                    {{--                                                    @endif--}}
                                                </td>
                                                @if($hasPrescribedItem)
                                                    <td class="imgzonetd"  >
                                                        @if($product->prescription_needed)
                                                        <span class="mr-2" onclick="prescriptionmodal(this)">
                                                            <img  src="{{ uploaded_asset($cartItem->file_id) }}" class="img-fit size-60px rounded imgzone" alt="{{ $product->getTranslation('name') }}">
                                                        </span>
                                                        <span onclick="removeImage(this)" class="close-icon">&times;</span>
                                                        @endif
                                                    </td>
                                                @endif
                                                <td>{{ cart_product_price($cartItem, $product, true, false) }}</td>
                                                <td>{{ cart_product_tax($cartItem, $product) }}</td>
                                                <td>
                                                    @if ($cartItem['digital'] != 1 && $product->auction_product == 0)
                                                        <div class="aiz-plus-minus d-flex justify-content-center align-items-center">
                                                            <button class="btn btn-icon btn-circle btn-sm btn-soft-primary" type="button" data-type="minus" data-field="quantity[{{ $cartItem['id'] }}]"><i class="las la-minus"></i></button>
                                                            <input type="number" name="quantity[{{ $cartItem['id'] }}]" class="input-number text-center" placeholder="1" value="{{ $cartItem['quantity'] }}" min="{{ $product->min_qty }}" max="{{ $product_stock->qty + get_vendor_quantity($product) }}" onchange="updateQuantity({{ $cartItem['id'] }}, this)" style="border:none">
                                                            <button class="btn btn-icon btn-circle btn-sm btn-soft-primary" type="button" data-type="plus" data-field="quantity[{{ $cartItem['id'] }}]"><i class="las la-plus"></i></button>
                                                        </div>
                                                    @elseif($product->auction_product == 1)
                                                        <span>1</span>
                                                    @endif
                                                </td>
                                                <td>{{ single_price(cart_product_price($cartItem, $product, false) * $cartItem['quantity']) }}</td>
                                                <td class="d-flex justify-content-center" style="border:0">
                                                    <a href="javascript:void(0)" onclick="removeFromCartView(event, {{ $cartItem['id'] }})" class="btn btn-icon btn-sm btn-soft-primary btn-circle d-flex align-items-center justify-content-center"><i class="las la-trash"></i></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="px-3 py-2 mb-4 border-top d-flex justify-content-end" style="gap: 5vw; border-color: #000 !important;">
                                    <span class="fw-600 fs-17">{{ translate('Subtotal') }}</span>
                                    <span class="fw-600 fs-17">{{ single_price($total) }}</span>
                                </div>
                                <div class="row align-items-center">
                                    <div class="col-md-6 text-center text-md-left order-1 order-md-0">
                                        <a href="{{ route('home') }}" class="btn btn-link">
                                            <i class="las la-arrow-left"></i>
                                            {{ translate('Return to shop') }}
                                        </a>
                                    </div>
                                    <div class="col-md-6 text-center text-md-right">
                                    @if (Auth::check())
                                        <button type="submit" class="btn btn-primary fw-600">
                                            {{ translate('Continue to Shipping') }}
                                        </button>
                                    @elseif (get_setting('guest_checkout_activation') == 1)
                                        <button type="submit" class="btn btn-primary fw-600">
                                            {{ translate('Continue to Shipping') }}
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-primary fw-600" onclick="showCheckoutModal()">
                                            {{ translate('Continue to Shipping') }}
                                        </button>
                                    @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="row">
                        <div class="col-xl-8 mx-auto">
                            <div class="shadow-sm bg-white p-4 rounded">
                                <div class="text-center p-3">
                                    <i class="las la-frown la-3x opacity-60 mb-3"></i>
                                    <h3 class="h4 fw-700">{{ translate('Your Cart is empty') }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </form>

@endsection
@section('modal')
    <div class="modal fade" id="login-modal">
        <div class="modal-dialog modal-dialog-zoom">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-600">{{ translate('Login') }}</h6>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true"></span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="p-3">
                        <form class="form-default" role="form" action="{{ route('cart.login.submit') }}" method="POST">
                            @csrf
                            @if (addon_is_activated('otp_system') && env('DEMO_MODE') != 'On')
                                <div class="form-group phone-form-group mb-1">
                                    <input type="tel" id="phone-code"
                                           class="form-control{{ $errors->has('phone') ? ' is-invalid' : '' }}"
                                           value="{{ old('phone') }}" placeholder="" name="phone" autocomplete="off">
                                </div>

                                <input type="hidden" name="country_code" value="">

                                <div class="form-group email-form-group mb-1 d-none">
                                    <input type="email"
                                           class="form-control {{ $errors->has('email') ? ' is-invalid' : '' }}"
                                           value="{{ old('email') }}" placeholder="{{ translate('Email') }}" name="email"
                                           id="email" autocomplete="off">
                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <div class="form-group text-right">
                                    <button class="btn btn-link p-0 opacity-50 text-reset" type="button"
                                            onclick="toggleEmailPhone(this)">{{ translate('Use Email Instead') }}</button>
                                </div>
                            @else
                                <div class="form-group">
                                    <input type="email"
                                           class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                           value="{{ old('email') }}" placeholder="{{ translate('Email') }}" name="email"
                                           id="email" autocomplete="off">
                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            @endif

                            <div class="form-group password-container">
                                <input type="password"
                                       class="form-control {{ $errors->has('password') ? ' is-invalid' : '' }}"
                                       placeholder="{{ translate('Password') }}" name="password" id="password">
                                   <span toggle="#password" class="eye-icon" id="togglePassword">
                                        <i class="las la-eye fa-eye" id="passwordchange" aria-hidden="true"></i>
                                    </span>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6">
                                    <label class="aiz-checkbox">
                                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <span class=opacity-60>{{ translate('Remember Me') }}</span>
                                        <span class="aiz-square-check"></span>
                                    </label>
                                </div>
                                <div class="col-6 text-right">
                                    <a href="{{ route('password.request') }}"
                                       class="text-reset opacity-60 fs-14">{{ translate('Forgot password?') }}</a>
                                </div>
                            </div>

                            <div class="mb-5">
                                <button type="submit"
                                        class="btn btn-primary btn-block fw-600">{{ translate('Login') }}</button>
                            </div>
                        </form>

                    </div>
                    <div class="text-center mb-3">
                        <p class="text-muted mb-0">{{ translate('Dont have an account?') }}</p>
                        <a href="{{ route('user.registration') }}">{{ translate('Register Now') }}</a>
                    </div>
                    @if (get_setting('google_login') == 1 || get_setting('facebook_login') == 1 || get_setting('twitter_login') == 1 || get_setting('apple_login') == 1)
                        <div class="separator mb-3">
                            <span class="bg-white px-3 opacity-60">{{ translate('Or Login With') }}</span>
                        </div>
                        <ul class="list-inline social colored text-center mb-3">
                            @if (get_setting('facebook_login') == 1)
                                <li class="list-inline-item">
                                    <a href="{{ route('social.login', ['provider' => 'facebook']) }}"
                                       class="facebook">
                                        <i class="lab la-facebook-f"></i>
                                    </a>
                                </li>
                            @endif
                            @if (get_setting('google_login') == 1)
                                <li class="list-inline-item">
                                    <a href="{{ route('social.login', ['provider' => 'google']) }}"
                                       class="google">
                                        <i class="lab la-google"></i>
                                    </a>
                                </li>
                            @endif
                            @if (get_setting('twitter_login') == 1)
                                <li class="list-inline-item">
                                    <a href="{{ route('social.login', ['provider' => 'twitter']) }}"
                                       class="twitter">
                                        <i class="lab la-twitter"></i>
                                    </a>
                                </li>
                            @endif
                            @if (get_setting('apple_login') == 1)
                                <li class="list-inline-item">
                                    <a href="{{ route('social.login', ['provider' => 'apple']) }}"
                                       class="apple">
                                        <i class="lab la-apple"></i>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="uplaod-perscription">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{route('store.prescription')}}" enctype="multipart/form-data">
                    @csrf
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Add Perscription For Products</h4>
                    <span id="products-name"></span>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">

                    <div class="custom-file mt-3">
                        <input name="prescription_image" type="file" class="custom-file-input" id="customFile" accept="image/*">
                        <label class="custom-file-label" for="customFile">Choose prescription</label>
                    </div>

                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Submit</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade modal-blur" id="prescription-modal">
        <div class="modal-dialog modal-dialog-centered modal-dialog-prescription">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Prescription Image</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <img id="prescriptionImage" class="img-fluid" src="" alt="Prescription" style="width:1000px;">

                </div>
            </div>
        </div>
    </div>


@endsection
@section('script')


    <!-- ... existing scripts ... -->
    <script type="text/javascript">
        // ... existing JavaScript code ...

        // Functionality for select all checkbox
        document.getElementById('select-all-checkbox').addEventListener('change', function(e) {
            let checkboxes = document.querySelectorAll('.individual-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = e.target.checked;
            });
        });

        function removeFromCartView(e, key) {
            e.preventDefault();
            removeFromCart(key);
        }

        function updateQuantity(key, element) {
            $.post('{{ route('cart.updateQuantity') }}', {
                _token: AIZ.data.csrf,
                id: key,
                quantity: element.value
            }, function(data) {
                updateNavCart(data.nav_cart_view, data.cart_count);
                $('#cart-summary').html(data.cart_view);
            });
        }

        function showCheckoutModal() {
            $('#login-modal').modal();
        }

        // Country Code
        var isPhoneShown = true,
            countryData = window.intlTelInputGlobals.getCountryData(),
            input = document.querySelector("#phone-code");

        for (var i = 0; i < countryData.length; i++) {
            var country = countryData[i];
            if (country.iso2 == 'bd') {
                country.dialCode = '88';
            }
        }

        var iti = intlTelInput(input, {
            separateDialCode: true,
            utilsScript: "{{ static_asset('assets/js/intlTelutils.js') }}?1590403638580",
            onlyCountries: @php echo json_encode(\App\Models\Country::where('status', 1)->pluck('code')->toArray()) @endphp,
            customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
                if (selectedCountryData.iso2 == 'bd') {
                    return "01xxxxxxxxx";
                }
                return selectedCountryPlaceholder;
            }
        });

        var country = iti.getSelectedCountryData();
        $('input[name=country_code]').val(country.dialCode);

        input.addEventListener("countrychange", function(e) {
            var country = iti.getSelectedCountryData();
            $('input[name=country_code]').val(country.dialCode);
        });

        function toggleEmailPhone(el) {
            if (isPhoneShown) {
                $('.phone-form-group').addClass('d-none');
                $('.email-form-group').removeClass('d-none');
                $('input[name=phone]').val(null);
                isPhoneShown = false;
                $(el).html('{{ translate('Use Phone Instead') }}');
            } else {
                $('.phone-form-group').removeClass('d-none');
                $('.email-form-group').addClass('d-none');
                $('input[name=email]').val(null);
                isPhoneShown = true;
                $(el).html('{{ translate('Use Email Instead') }}');
            }
        }
        function uploadPerscription(){
            $('.modal-body .prescription-card').remove();
            let dataAdded = false;
            $('.individual-checkbox:checked').each(function() {
                const cartId = $(this).val();
                const currentRow = $(this).closest('tr');
                console.log(currentRow.html());
                const productDiv = $(`
            <div class="prescription-card">
<input type="hidden" name="pr_id[]" value="${currentRow.find('.individual-checkbox').val()}">
<input type="hidden" name="cart_id[]" value="${cartId}">
                <img  src="${currentRow.find('img').attr('src')}" alt="${currentRow.find('img').attr('alt')}" width="50" height="50">
                <span>${currentRow.find('img').attr('alt')}</span>
            </div>
        `);
                $('.modal-body').prepend(productDiv);
                dataAdded = true;
                // Do something with the currentRow
            });
if(dataAdded) {
    $('#uplaod-perscription').modal('show')
}else{
    AIZ.plugins.notify('warning', "Please Select Item");
}
        }
        function prescriptionmodal(imageElement) {
        const prescriptionUrl = $(imageElement).find('img').attr('src');
        $('#prescriptionImage').attr('src', prescriptionUrl);
        $('#prescription-modal').modal('show');
    }
        function removeImage(elem){
            var checkbox = $(elem).closest('tr').find('input[type="checkbox"]');
            if (checkbox) {
                checkbox.removeAttr('disabled');
            }
        }
    </script>
<script>
      $(document).ready(function() {
        // Function to toggle password visibility
        $('#togglePassword').on('click', function() {
            var passwordField = $('#password');
            var passwordFieldType = passwordField.attr('type');

            // Toggle between password and text
            if (passwordFieldType === 'password') {
                passwordField.attr('type', 'text');
               $("#passwordchange").removeClass('la-eye');
               $("#passwordchange").addClass('la-eye-slash');
            } else {
                passwordField.attr('type', 'password'); 
                $("#passwordchange").removeClass('la-eye-slash');
                $("#passwordchange").addClass('la-eye');
            }
        });
    });
</script>
@endsection
