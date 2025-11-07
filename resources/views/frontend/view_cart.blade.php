@extends('frontend.layouts.app')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">   

<style>
    .aiz-plus-minus {
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        visibility: visible !important; /* Ensure visibility after DOM updates */
    }
    .aiz-plus-minus button {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        visibility: visible !important; /* Ensure visibility */
        opacity: 1 !important; /* Prevent fading out */
    }
    .input-number {
        width: 60px !important;
        text-align: center !important;
        border: 1px solid #ddd !important;
        border-radius: 4px !important;
        margin: 0 5px !important;
    }
    /* Add to your existing CSS */
    .image-preview-container {
        margin-top: 20px;
        padding: 15px;
        border: 1px dashed #ddd;
        border-radius: 5px;
        background-color: #f9f9f9;
    }
    .image-preview-container h6 {
        margin-bottom: 15px;
        color: #555;
    }
    .img-fluid {
        max-width: 100%;
        height: auto;
    }
    .file-upload-wrapper {
        position: relative;
        margin-bottom: 1rem;
    }
    .file-upload-input {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 10;
    }
    .file-upload-label {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .file-upload-button {
        padding: 8px 16px;
        border-radius: 4px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
    }
    .file-upload-name {
        color: #6c757d;
        font-size: 0.9rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 200px;
    }
    .btn-primary {
        background-color: #3490dc;
        border-color: #3490dc;
        color: white;
    }
    .btn-success {
        background-color: #38c172;
        border-color: #38c172;
        color: white;
    }
    input[type="file"]::-webkit-file-upload-button {
        display: none;
    }
    input[type="file"]::file-selector-button {
        display: none;
    }
    .custom-file-label {
        cursor: pointer;
        padding: 0.375rem 0.75rem;
        border-radius: 0.25rem;
        display: inline-block;
        text-align: center;
        white-space: nowrap;
        vertical-align: middle;
        transition: all 0.15s ease-in-out;
    }
    .custom-file-input:focus ~ .custom-file-label {
        box-shadow: none;
        border-color: transparent;
    }
    .custom-file {
        position: relative;
        display: inline-block;
        width: 100%;
        height: calc(2.25rem + 2px);
        margin-bottom: 0;
    }
    .custom-file-input {
        position: relative;
        z-index: 2;
        width: 100%;
        height: calc(2.25rem + 2px);
        margin: 0;
        opacity: 0;
    }
    .custom-file-label::after {
        display: none;
    }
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
    .table-responsive 
    {
        overflow-x: auto;
    }
    .prescription-card:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .imgzonetd {
        position: relative;
        padding-right: 150px; /* Make space for the close icon */
    }
    .btn-sm.btn-icon {
        width: calc(1.5rem + 2px) !important;
        height: calc(1.5rem + 2px) !important;
    }
    .table td, .table th, .table thead th {
        vertical-align: baseline !important;
    }
    .table tr {
        border-top: 1px solid #000;
    }
    .table td {
        border-top: none !important;
    }
    .table thead th {
        border-bottom: 2px solid #000 !important;
    }
    .table th {
        border-top: 2px solid #000000 !important;
    }
    /* .table th, .table td 
    {
        min-width: 120px;
    white-space: nowrap;
    } */
    .modal-blur {
        display: none; /* Hide the modal by default */
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
        backdrop-filter: blur(5px); /* Add blur effect */
        z-index: 1000; /* Ensure it's above other content */
    }
    .password-container {
        position: relative;
    }
    .password-container input[type="password"],
    .password-container input[type="text"] {
        width: 100%;
        padding: 12px 36px 12px 12px;
        box-sizing: border-box;
    }
    .fa-eye {
        position: absolute;
        top: 21%;
        right: 4%;
        font-size: 28px;
        cursor: pointer;
        color: lightgray;
    }
    .close-icon {
        position: absolute;
        top: 5px;
        right: 5px;
        cursor: pointer;
        font-size: 20px;
        color: red;
        background: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1;
    }
</style>

@section('content')
    <section class="pt-5 mb-4">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 mx-auto">
                    <div class="row aiz-steps arrow-divider">
                        <!-- No changes here -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <form method="post" action="{{ route('checkout.verify') }}" enctype="multipart/form-data">
        @csrf
                        <div class="row">
                            <div class="col-xxl-8 col-xl-10 mx-auto pb-2">
                                <button type="button" class="btn btn-primary" onclick="uploadPerscription(this)">Upload Prescription</button>
                            </div>
                        </div>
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
                    <div class="row">
                        <div class="col-xxl-8 col-xl-10 mx-auto">
                            <div class="shadow-sm bg-white p-3 p-lg-4 rounded">
                                <div class="mb-4">
                                    <table class="table table-responsive-md text-center">
                                        <thead>
                                            <tr>
                                                <th class="fw-600"><input type="checkbox" id="select-all-checkbox"></th>
                                                <th class="fw-600">{{ translate('Product') }}</th>
                                                @if($hasPrescribedItem)
                                                    <th class="fw-600">{{ translate('Prescription') }}</th>
                                                @endif
                                                <th class="fw-600">{{ translate('Price') }}</th>
                                                <th class="fw-600">{{ translate('Tax') }}</th>
                                                <th class="fw-600">{{ translate('Quantity') }}</th>
                                                <th class="fw-600">{{ translate('Total') }}</th>
                                                <th class="fw-600">{{ translate('Remove') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $total = 0;
                                            @endphp
                                            @foreach ($carts as $key => $cartItem)
                                                @php
                                                    $product = \App\Models\Product::find($cartItem['product_id']);
                                                    $product_stock = $product->stocks->where('variant', $cartItem['variation'])->first();
                                                    $total = $total + cart_product_price($cartItem, $product, false) * $cartItem['quantity'];
                                                    $product_name_with_choice = $product->getTranslation('name');
                                                    if ($cartItem['variation'] != null) {
                                                        $product_name_with_choice = $product->getTranslation('name') . ' - ' . $cartItem['variation'];
                                                    }
                                                @endphp
                                                <tr>
                                                    <td>
                                                        @if($product->prescription_needed)
                                                            <input type="checkbox" @if($cartItem->file_id) checked disabled class="individual-checkbox" @else class="individual-checkbox" @endif name="selected_products[]" value="{{ $cartItem['id'] }}">
                                                        @endif
                                                    </td>
                                                    <td class="d-flex">
                                                        <span class="mr-2">
                                                            <img src="{{ uploaded_asset($product->thumbnail_img) }}" class="img-fit size-60px rounded" alt="{{ $product->getTranslation('name') }}">
                                                        </span>
                                                    </td>
                                                    
                                            @if($hasPrescribedItem)
                                            <!--Prescription image loading-->
    <td class="imgzonetd">
        @if($product->prescription_needed && $cartItem->file_id)
            <span class="mr-2 imgzone" onclick="prescriptionmodal(this)">
                <img src="{{ uploaded_asset($cartItem->file_id) }}" 
                     class="img-fit size-60px rounded" 
                     alt="Prescription"
                     style="max-width: 100px; max-height: 100px; object-fit: contain;"
                     onerror="this.onerror=null; this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
            </span>
            <span onclick="removeImage(this, {{ $cartItem->id }})" class="close-icon">×</span>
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
                                    <input type="tel" id="phone-code" class="form-control{{ $errors->has('phone') ? ' is-invalid' : '' }}" value="{{ old('phone') }}" placeholder="" name="phone" autocomplete="off">
                                </div>
                                <input type="hidden" name="country_code" value="">
                                <div class="form-group email-form-group mb-1 d-none">
                                    <input type="email" class="form-control {{ $errors->has('email') ? ' is-invalid' : '' }}" value="{{ old('email') }}" placeholder="{{ translate('Email') }}" name="email" id="email" autocomplete="off">
                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group text-right">
                                    <button class="btn btn-link p-0 opacity-50 text-reset" type="button" onclick="toggleEmailPhone(this)">{{ translate('Use Email Instead') }}</button>
                                </div>
                            @else
                                <div class="form-group">
                                    <input type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" value="{{ old('email') }}" placeholder="{{ translate('Email') }}" name="email" id="email" autocomplete="off">
                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            @endif
                            <div class="form-group password-container">
                                <input type="password" class="form-control {{ $errors->has('password') ? ' is-invalid' : '' }}" placeholder="{{ translate('Password') }}" name="password" id="password">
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
                                    <a href="{{ route('password.request') }}" class="text-reset opacity-60 fs-14">{{ translate('Forgot password?') }}</a>
                                </div>
                            </div>
                            <div class="mb-5">
                                <button type="submit" class="btn btn-primary btn-block fw-600">{{ translate('Login') }}</button>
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
                                    <a href="{{ route('social.login', ['provider' => 'facebook']) }}" class="facebook">
                                        <i class="lab la-facebook-f"></i>
                                    </a>
                                </li>
                            @endif
                            @if (get_setting('google_login') == 1)
                                <li class="list-inline-item">
                                    <a href="{{ route('social.login', ['provider' => 'google']) }}" class="google">
                                        <i class="lab la-google"></i>
                                    </a>
                                </li>
                            @endif
                            @if (get_setting('twitter_login') == 1)
                                <li class="list-inline-item">
                                    <a href="{{ route('social.login', ['provider' => 'twitter']) }}" class="twitter">
                                        <i class="lab la-twitter"></i>
                                    </a>
                                </li>
                            @endif
                            @if (get_setting('apple_login') == 1)
                                <li class="list-inline-item">
                                    <a href="{{ route('social.login', ['provider' => 'apple']) }}" class="apple">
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
                    <div class="modal-header">
                        <h4 class="modal-title">Add Prescription For Products</h4>
                        <button type="button" class="close" data-dismiss="modal">×</button>
                    </div>
                    <div class="modal-body">
                        <div class="file-upload-wrapper mb-3">
                            <input type="file" name="prescription_image" id="customFile" class="file-upload-input" accept="image/*" required>
                            <label for="customFile" class="file-upload-label">
                                <span class="file-upload-button btn-primary">
                                    <i class="las la-file-upload mr-2"></i>Choose prescription
                                </span>
                                <span class="file-upload-name" id="file-upload-name">No file chosen</span>
                            </label>
                        </div>
                        <div class="image-preview-container text-center" id="imagePreviewContainer" style="display:none;">
                            <h6>Image Preview</h6>
                            <img id="imagePreview" src="#" alt="Preview" class="img-fluid rounded border" style="max-height: 300px;">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Submit</button>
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
                        <span aria-hidden="true">×</span>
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
    <script type="text/javascript">
         $(document).on('change', '.file-upload-input', function(){
        const file            = this.files[0];
        const fileUploadName  = $('#file-upload-name');
        const fileUploadBtn   = $(this)
                                 .siblings('.file-upload-label')
                                 .find('.file-upload-button');
        const previewContainer= $('#imagePreviewContainer');
        const previewImage    = $('#imagePreview');

        if (file) {
            fileUploadName.text(file.name);
            fileUploadBtn.removeClass('btn-primary').addClass('btn-success');
            if (file.type.match('image.*')) {
                const reader = new FileReader();
                reader.onload = e => {
                    previewImage.attr('src', e.target.result);
                    previewContainer.show();
                };
                reader.readAsDataURL(file);
            } else {
                previewContainer.hide();
                AIZ.plugins.notify('warning','Please select an image file');
            }
        } else {
            fileUploadName.text('No file chosen');
            fileUploadBtn.removeClass('btn-success').addClass('btn-primary');
            previewContainer.hide();
        }
    });



        function updateQuantity(key, element) {
    $.post('{{ route('cart.updateQuantity') }}', {
        _token: AIZ.data.csrf,
        id: key,
        quantity: element.value
    }, function(data) {
        updateNavCart(data.nav_cart_view, data.cart_count);
        $('#cart-summary').html(data.cart_view);
        // Re-attach event listeners for prescription images and close icons
        $('.imgzone').on('click', function() {
            prescriptionmodal(this);
        });
        $('.close-icon').on('click', function() {
            removeImage(this, $(this).closest('tr').find('.individual-checkbox').val());
        });
    });
}

        document.getElementById('select-all-checkbox').addEventListener('change', function(e) {
            let checkboxes = document.querySelectorAll('.individual-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = e.target.checked;
            });
        });

        function showCheckoutModal() {
            $('#login-modal').modal();
        }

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

        function removeFromCartView(event, cartId) {
    event.preventDefault();
    $.post('{{ route('cart.removeFromCart') }}', {
        _token: AIZ.data.csrf,
        id: cartId
    }, function(data) {
        updateNavCart(data.nav_cart_view, data.cart_count);
        $('#cart-summary').html(data.cart_view);
        AIZ.plugins.notify('success', 'Item removed from cart');
        // Re-attach event listeners after removal
        $('.imgzone').on('click', function() {
            prescriptionmodal(this);
        });
        $('.close-icon').on('click', function() {
            removeImage(this, $(this).closest('tr').find('.individual-checkbox').val());
        });
    });
}


    function uploadPerscription() 
    {
        $('.modal-body .prescription-card').remove();
        let dataAdded = false;
        $('.individual-checkbox:checked').each(function() {
        const cartId = $(this).val();
        const currentRow = $(this).closest('tr');
        const productDiv = $(`
            <div class="prescription-card">
                <input type="hidden" name="pr_id[]" value="${currentRow.find('.individual-checkbox').val()}">
                <input type="hidden" name="cart_id[]" value="${cartId}">
                <img src="${currentRow.find('img').attr('src')}" alt="${currentRow.find('img').attr('alt')}" width="50" height="50">
                <span>${currentRow.find('img').attr('alt')}</span>
            </div>
        `);
        $('.modal-body').prepend(productDiv);
        dataAdded = true;
    });
    if (dataAdded) {
        $('#uplaod-perscription').modal('show');
        // Refresh the cart view after upload
        $.post('{{ route('cart.updateQuantity') }}', {
            _token: AIZ.data.csrf,
            id: $('.individual-checkbox:checked').first().val(), // Use the first checked item
            quantity: $('.individual-checkbox:checked').closest('tr').find('input[name^="quantity"]').val()
        }, function(data) {
            updateNavCart(data.nav_cart_view, data.cart_count);
            $('#cart-summary').html(data.cart_view);
        });
    } else {
        AIZ.plugins.notify('warning', "Please Select Item");
    }
}

        function prescriptionmodal(imageElement) {
            const prescriptionUrl = $(imageElement).find('img').attr('src');
            $('#prescriptionImage').attr('src', prescriptionUrl);
            $('#prescription-modal').modal('show');
        }

        function removeImage(elem, cartId) {
            var checkbox = $(elem).closest('tr').find('input[type="checkbox"]');
            if (checkbox) {
                checkbox.prop('checked', false);
                checkbox.prop('disabled', false);
            }
            $(elem).prev('span').remove();
            $(elem).remove();
            $.post('{{ route("cart.removePrescription") }}', {
                _token: AIZ.data.csrf,
                cart_id: cartId
            }, function(data) {
                if (data.success) {
                    AIZ.plugins.notify('success', data.message);
                } else {
                    AIZ.plugins.notify('danger', data.message);
                }
            });
        }

        $(document).ready(function() {
            $('#togglePassword').on('click', function() {
                var passwordField = $('#password');
                var passwordFieldType = passwordField.attr('type');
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
