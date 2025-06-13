@extends('backend.layouts.app')
@section('content')
    <div class="card">
        <div class="card-header">
            <h1 class="h2 fs-16 mb-0">{{ translate('Order Details') }}</h1>
        </div>
        <div class="card-body">
            <div class="row gutters-5">
                <div class="col text-md-left text-center"></div>
                @php
                    $delivery_status = $order->delivery_status;
                    $payment_status  = $order->payment_status;
                    $admin_user_id   = App\Models\User::where('user_type', 'admin')->first()->id;
                @endphp

                <!--Assign Delivery Boy-->
                @if ($order->seller_id == $admin_user_id || get_setting('product_manage_by_admin') == 1)
                    @if($order->orderDetails->where('file_id', '!=', null)->where('status', 'pending')->count() < 1)
                        @if (addon_is_activated('delivery_boy'))
                            <div class="col-md-3 ml-auto">
                                <label for="assign_deliver_boy">{{ translate('Assign Deliver Boy') }}</label>
                                @if (($delivery_status == 'pending' || $delivery_status == 'confirmed' || $delivery_status == 'picked_up') && auth()->user()->can('assign_delivery_boy_for_orders'))
                                    <select class="form-control aiz-selectpicker" data-live-search="true"
                                        data-minimum-results-for-search="Infinity" id="assign_deliver_boy">
                                        <option value="">{{ translate('Select Delivery Boy') }}</option>
                                        @foreach ($delivery_boys as $delivery_boy)
                                            <option value="{{ $delivery_boy->id }}"
                                                @if ($order->assign_delivery_boy == $delivery_boy->id) selected @endif>
                                                {{ $delivery_boy->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" class="form-control" value="{{ optional($order->delivery_boy)->name }}"
                                        disabled>
                                @endif
                            </div>
                        @endif
                        <div class="col-md-3 ml-auto">
                            <label for="update_payment_status">{{ translate('Payment Status') }}</label>
                            @if (auth()->user()->can('update_order_payment_status'))
                                <select class="form-control aiz-selectpicker" data-minimum-results-for-search="Infinity"
                                    id="update_payment_status">
                                    <option value="unpaid" @if ($payment_status == 'unpaid') selected @endif>
                                        {{ translate('Unpaid') }}
                                    </option>
                                    <option value="paid" @if ($payment_status == 'paid') selected @endif>
                                        {{ translate('Paid') }}
                                    </option>
                                </select>
                            @else
                                <input type="text" class="form-control" value="{{ $payment_status }}" disabled>
                            @endif
                        </div>
                        <div class="col-md-3 ml-auto">
                            <label for="update_delivery_status">{{ translate('Delivery Status') }}</label>
                            @if (auth()->user()->can('update_order_delivery_status') && $delivery_status != 'delivered' && $delivery_status != 'cancelled')
                                <select class="form-control aiz-selectpicker" data-minimum-results-for-search="Infinity"
                                    id="update_delivery_status">
                                    <option value="pending" @if ($delivery_status == 'pending') selected @endif>
                                        {{ translate('Pending') }}
                                    </option>
                                    <option value="confirmed" @if ($delivery_status == 'confirmed') selected @endif>
                                        {{ translate('Confirmed') }}
                                    </option>
                                    <option value="picked_up" @if ($delivery_status == 'picked_up') selected @endif>
                                        {{ translate('Picked Up') }}
                                    </option>
                                    <option value="on_the_way" @if ($delivery_status == 'on_the_way') selected @endif>
                                        {{ translate('On The Way') }}
                                    </option>
                                    <option value="delivered" @if ($delivery_status == 'delivered') selected @endif>
                                        {{ translate('Delivered') }}
                                    </option>
                                    <option value="cancelled" @if ($delivery_status == 'cancelled') selected @endif>
                                        {{ translate('Cancel') }}
                                    </option>
                                </select>
                            @else
                                <input type="text" class="form-control" value="{{ $delivery_status }}" disabled>
                            @endif
                        </div>
                    @endif
                    <div class="col-md-3 ml-auto">
                        <label for="update_tracking_code">
                            {{ translate('Tracking Code (optional)') }}
                        </label>
                        <input type="text" class="form-control" id="update_tracking_code" value="{{ $order->tracking_code }}">
                    </div>
                @endif
            </div>
            <div class="mb-3">
                @php
                    $removedXML = '<?xml version="1.0" encoding="UTF-8"?>';
                @endphp
                {!! str_replace($removedXML, '', QrCode::size(100)->generate($order->code)) !!}
            </div>
            <div class="row gutters-5">
                <div class="col text-md-left text-center">
                    @if(json_decode($order->shipping_address))
                        <div class="row">
                            <div class="col-auto">
                                <address>
                                    <strong class="text-main">{{ json_decode($order->shipping_address)->name }}</strong><br>
                                    {{ json_decode($order->shipping_address)->email }}<br>
                                    {{ json_decode($order->shipping_address)->phone }}<br>
                                    {{ json_decode($order->shipping_address)->address }}, {{ json_decode($order->shipping_address)->city }}, @if(isset(json_decode($order->shipping_address)->state)) {{ json_decode($order->shipping_address)->state }} - @endif {{ json_decode($order->shipping_address)->postal_code }}<br>
                                    {{ json_decode($order->shipping_address)->country }}
                                    @if(isset(json_decode($order->shipping_address)->delivery_center))
                                    <br>Delivery Center: {{ json_decode($order->shipping_address)->delivery_center }}
                                    @endif
                                    @if(isset(json_decode($order->shipping_address)->depo))
                                    <br>Depo: {{ json_decode($order->shipping_address)->depo }}
                                    @endif
                                </address>
                            </div>
                            @if($delivery_status == 'pending')
                                <div class="col-auto">
                                    <a class="btn btn-sm btn-outline-primary fs-9 btn-update-address" href="#" data-toggle="modal" data-target="#edit-address-modal">Edit Address</a>
                                </div>
                            @endif
                        </div>
                    @else
                        <address>
                            <strong class="text-main">{{ $order->user->name }}</strong><br>
                            {{ $order->user->email }}<br>
                            {{ $order->user->phone }}<br>
                        </address>
                    @endif
                    @if ($order->manual_payment && is_array(json_decode($order->manual_payment_data, true)))
                        <br>
                        <strong class="text-main">{{ translate('Payment Information') }}</strong><br>
                        {{ translate('Name') }}: {{ json_decode($order->manual_payment_data)->name }},
                        {{ translate('Amount') }}:
                        {{ single_price(json_decode($order->manual_payment_data)->amount) }},
                        {{ translate('TRX ID') }}: {{ json_decode($order->manual_payment_data)->trx_id }}
                        <br>
                        <a href="{{ uploaded_asset(json_decode($order->manual_payment_data)->photo) }}" target="_blank">
                            <img src="{{ uploaded_asset(json_decode($order->manual_payment_data)->photo) }}" alt="" height="100">
                        </a>
                    @endif
                </div>
                <div class="col-md-4 ml-auto">
                    <table>
                        <tbody>
                            <tr>
                                <td class="text-main text-bold">{{ translate('Order #') }}</td>
                                <td class="text-info text-bold text-right"> {{ $order->code }}</td>
                            </tr>
                            <tr>
                                <td class="text-main text-bold">{{ translate('Order Status') }}</td>
                                <td class="text-right">
                                    @if ($delivery_status == 'delivered')
                                        <span class="badge badge-inline badge-success">
                                            {{ translate(ucfirst(str_replace('_', ' ', $delivery_status))) }}
                                        </span>
                                    @else
                                        <span class="badge badge-inline badge-info">
                                            {{ translate(ucfirst(str_replace('_', ' ', $delivery_status))) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-main text-bold">{{ translate('Order Date') }} </td>
                                <td class="text-right">{{ date('d-m-Y h:i A', $order->date) }}</td>
                            </tr>
                            <tr>
                                <td class="text-main text-bold">
                                    {{ translate('Total amount') }}
                                </td>
                                <td class="text-right">
                                    {{ single_price($order->grand_total) }}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-main text-bold">{{ translate('Payment method') }}</td>
                                <td class="text-right">{{ translate(ucfirst(str_replace('_', ' ', $order->payment_type))) }}</td>
                            </tr>
                            <tr>
                                <td class="text-main text-bold">{{ translate('Additional Info') }}</td>
                                <td class="text-right">{{ $order->additional_info }}</td>
                                @if($delivery_status == 'pending')
                                    <td class="text-right pl-2"><a class="btn-link" href="#" data-toggle="modal" data-target="#edit-add-info-modal">Edit</a></td>
                                @endif
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <hr class="new-section-sm bord-no">
            <div class="row">
                @if($delivery_status == 'pending')
                    @php
                        $need_prescription = 0;
                        foreach ($order->orderDetails as $orderDetail){
                            if(is_null($orderDetail->file_id) && $orderDetail->product->prescription_needed == 1){
                                $need_prescription = 1;
                                break;
                            }
                            else if(!is_null($orderDetail->file_id) && $orderDetail->product->prescription_needed == 1){
                                $need_prescription = 2;
                            }
                        }
                    @endphp
                    @if($need_prescription == 1)
                        <div class="col-auto mb-2">
                            <a class="btn btn-sm btn-primary fs-8" href="#" onclick="uploadPrecription(this)">Add Prescription</a>
                        </div>
                    @elseif($need_prescription == 2)
                        <div class="col-auto mb-2">
                            <a class="btn btn-sm btn-primary fs-8" href="#" onclick="uploadPrecription(this)">Change Prescription</a>
                        </div>
                    @endif
                    <div class="col-auto ml-auto mb-2">
                        <button class="btn btn-add-item btn-outline-success btn-sm fs-8">Add Item</button>
                    </div>
                @endif
                <div class="col-lg-12 table-responsive">
                    <table class="table-bordered aiz-table invoice-summary table">
                        <thead>
                            <tr class="bg-trans-dark">
                                <th data-breakpoints="lg" class="min-col">#</th>
                                <th width="10%">{{ translate('Photo') }}</th>
                                <th class="text-uppercase">{{ translate('Description') }}</th>
                                <th class="text-uppercase">{{ translate('Prescription') }}</th>
                                {{--
                                    <th class="text-uppercase">{{ translate('Status') }}</th>
                                    <th data-breakpoints="lg" class="text-uppercase">{{ translate('Delivery Type') }}</th>
                                --}}
                                <th data-breakpoints="lg" class="min-col text-uppercase text-center">{{ translate('Qty') }}</th>
                                <th data-breakpoints="lg" class="min-col text-uppercase text-center">{{ translate('Price') }}</th>
                                <th data-breakpoints="lg" class="min-col text-uppercase text-right">{{ translate('Total') }}</th>
                                @if($delivery_status == 'pending')
                                    <th data-breakpoints="lg" class="min-col text-uppercase text-right">{{ translate('Action') }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->orderDetails as $key => $orderDetail)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        @if ($orderDetail->product != null && $orderDetail->product->auction_product == 0)
                                            <a href="{{ route('product', $orderDetail->product->slug) }}" target="_blank">
                                                <img height="50" src="{{ uploaded_asset($orderDetail->product->thumbnail_img) }}">
                                            </a>
                                        @elseif ($orderDetail->product != null && $orderDetail->product->auction_product == 1)
                                            <a href="{{ route('auction-product', $orderDetail->product->slug) }}" target="_blank">
                                                <img height="50" src="{{ uploaded_asset($orderDetail->product->thumbnail_img) }}">
                                            </a>
                                        @else
                                            <strong>{{ translate('N/A') }}</strong>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($orderDetail->product != null && $orderDetail->product->auction_product == 0)
                                            <strong>
                                                <a href="{{ route('product', $orderDetail->product->slug) }}" target="_blank"
                                                    class="text-muted">
                                                    {{ $orderDetail->product->getTranslation('name') }}
                                                </a>
                                            </strong>
                                            <small>
                                                {{ $orderDetail->variation }}
                                            </small>
                                            <br>
                                            <small>
                                                @php
                                                    $product_stock = json_decode($orderDetail->product->stocks->first(), true);
                                                @endphp
                                               
                                            </small>
                                        @elseif ($orderDetail->product != null && $orderDetail->product->auction_product == 1)
                                            <strong>
                                                <a href="{{ route('auction-product', $orderDetail->product->slug) }}" target="_blank"
                                                    class="text-muted">
                                                    {{ $orderDetail->product->getTranslation('name') }}
                                                </a>
                                            </strong>
                                        @else
                                            <strong>{{ translate('Product Unavailable') }}</strong>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if(is_null($orderDetail->file_id))
                                            @if($orderDetail->product->prescription_needed != 1)
                                                N/A
                                            @else
                                                <span class="text-danger fs-8">Prescription Needed</span>
                                            @endif
                                            @else
                                            @if($orderDetail->product->prescription_needed != 1)
                                                ---
                                            @else
                                                <a href="{{ uploaded_asset($orderDetail->file_id) }}" target="_blank"><img src="{{ uploaded_asset($orderDetail->file_id) }}" class="img-fit size-60px rounded"></a>
                                            @endif
                                        @endif
                                    </td>
                                    {{--
                                        <td>
                                            @if(is_null($orderDetail->file_id))
                                                N/A
                                            @else
                                                @if($orderDetail->status == 'pending')
                                                    <select class="form-control" name="status" id="order_status" onchange="updateOrderStatus(this)">
                                                        <option value="pending" selected>
                                                            {{ translate('Pending') }}
                                                        </option>
                                                    <option value="approved" data-order="{{ $orderDetail->id }}">
                                                        {{ translate('Approved') }}
                                                    </option>
                                                        <option value="rejected" data-order="{{ $orderDetail->id }}">
                                                            {{ translate('Rejected') }}
                                                        </option>
                                                </select>
                                                @else
                                                    <span class="badge badge-inline badge-info">{{ $orderDetail->status }}</span>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            @if ($order->shipping_type != null && $order->shipping_type == 'home_delivery')
                                                {{ translate('Home Delivery') }}
                                            @elseif ($order->shipping_type == 'pickup_point')
                                                @if ($order->pickup_point != null)
                                                    {{ $order->pickup_point->getTranslation('name') }}
                                                    ({{ translate('Pickup Point') }})
                                                @else
                                                    {{ translate('Pickup Point') }}
                                                @endif
                                            @elseif($order->shipping_type == 'carrier')
                                                @if ($order->carrier != null)
                                                    {{ $order->carrier->name }} ({{ translate('Carrier') }})
                                                    <br>
                                                    {{ translate('Transit Time').' - '.$order->carrier->transit_time }}
                                                @else
                                                    {{ translate('Carrier') }}
                                                @endif
                                            @endif
                                        </td>
                                    --}}
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center align-items-center">
                                            @if($delivery_status == 'pending')
                                                <button class="btn btn-outline-info btn-sm p-1 px-2 d-inline-block btn-qty-minus" data-product_id="{{ $orderDetail->product_id }}" data-variant="{{ $orderDetail->variation }}">-</button>
                                            @endif
                                            <span class="px-3 py-2 product-qty">{{ $orderDetail->quantity }}</span>
                                            @if($delivery_status == 'pending')
                                                <button class="btn btn-outline-info btn-sm p-1 px-2 d-inline-block btn-qty-add" data-product_id="{{ $orderDetail->product_id }}" data-variant="{{ $orderDetail->variation }}">+</button>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        {{ single_price($orderDetail->price / $orderDetail->quantity) }}
                                    </td>
                                    <td class="text-center">
                                        {{ single_price($orderDetail->price) }}
                                    </td>
                                    @if($delivery_status == 'pending')
                                        <td class="text-center">
                                            <button class="btn-remove-item btn btn-sm btn-outline-danger fs-8" data-product_id="{{ $orderDetail->product->id }}" data-variant="{{ $orderDetail->variation }}">Delete</button>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="clearfix float-right">
                <table class="table">
                    <tbody>
                        <tr>
                            <td>
                                <strong class="text-muted">{{ translate('Sub Total') }} :</strong>
                            </td>
                            <td>
                                {{ single_price($order->orderDetails->sum('price')) }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong class="text-muted">{{ translate('Tax') }} :</strong>
                            </td>
                            <td>
                                {{ single_price($order->orderDetails->sum('tax')) }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong class="text-muted">{{ translate('Shipping') }} :</strong>
                            </td>
                            <td>
                                {{ single_price($order->orderDetails->sum('shipping_cost')) }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong class="text-muted">{{ translate('Bank Charges') }} :</strong>
                            </td>
                            <td>
                                {{ single_price($order->bank_charges) }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong class="text-muted">{{ translate('Coupon') }} :</strong>
                            </td>
                            <td>
                                {{ single_price($order->coupon_discount) }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong class="text-muted">{{ translate('TOTAL') }} :</strong>
                            </td>
                            <td class="text-muted h5">
                                {{ single_price($order->grand_total) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="no-print text-right">
                    <a href="{{ route('invoice.download', $order->id) }}" type="button" class="btn btn-icon btn-light"><i
                            class="las la-print"></i></a>
                </div>
            </div>

        </div>
    </div>

    <!-- Edit Address Modal -->
    <div class="modal fade" id="edit-address-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">{{ translate('Edit Address') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body" id="edit_modal_body">
                    <form class="form-default" id="form-edit-address" role="form" action="{{ route('orders.update', $order->id) }}" method="PUT">
                        @csrf
                        <input type="hidden" name="update_type" value="edit-address">
                        @php
                            $order_prev_address =  json_decode($order->shipping_address);           
                        @endphp
                        <div class="p-3">
                            <div class="row">
                                <div class="col-md-2">
                                    <label>{{ translate('Name')}}</label>
                                </div>
                                <div class="col-md-10">
                                    <textarea class="form-control mb-3" placeholder="{{ translate('Customer Name')}}" rows="2" name="name" required>{{ $order_prev_address->name ?? '' }}</textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <label>{{ translate('Email')}}</label>
                                </div>
                                <div class="col-md-10">
                                    <textarea class="form-control mb-3" placeholder="{{ translate('Customer Email')}}" rows="2" name="email" required>{{ $order_prev_address->email ?? '' }}</textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <label>{{ translate('Address')}}</label>
                                </div>
                                <div class="col-md-10">
                                    <textarea class="form-control mb-3" placeholder="{{ translate('Customer Address')}}" rows="2" name="address" required>{{ $order_prev_address->address ?? '' }}</textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <label>{{ translate('Country')}}</label>
                                </div>
                                <div class="col-md-10">
                                    <div class="mb-3">
                                        <select class="form-control aiz-selectpicker" data-live-search="true" data-placeholder="{{ translate('Select Customer country')}}" name="country_id" id="edit_country" required>
                                            <option value="">{{ translate('Select Customer country') }}</option>
                                            @foreach (\App\Models\Country::where('code' , 'PK')->get() as $key => $country)
                                            <option value="{{ $country->id }}" @if (isset($order_prev_address->country) && $order_prev_address->country == $country->name) selected @endif>
                                                {{ $country->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-2">
                                    <label>{{ translate('State')}}</label>
                                </div>
                                <div class="col-md-10">
                                    <select class="form-control mb-3 aiz-selectpicker" name="state_id" id="edit_state"  data-live-search="true" required>
                                        <option value="">{{ translate('Select Customer state') }}</option>
                                        @foreach (\App\Models\State::where('status', 1)->get() as $key => $state)
                                            <option value="{{ $state->id }}" @if (isset($order_prev_address->state) && $order_prev_address->state == $state->name) selected @endif>
                                                {{ $state->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-2">
                                    <label>{{ translate('City')}}</label>
                                </div>
                                <div class="col-md-10">
                                    <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="city_id" required>
                                        <option value="">{{ translate('Select Customer city') }}</option>
                                        @foreach (\App\Models\City::where('status', 1)->get() as $key => $city)
                                            <option value="{{ $city->id }}" @if (isset($order_prev_address->city) && $order_prev_address->city == $city->name) selected @endif>
                                                {{ $city->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            
                            <div class="row">
                                <div class="col-md-2">
                                    <label>{{ translate('Area')}}</label>
                                </div>
                                <div class="col-md-10">
                                    <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="depo_id" required>
                                        <option value="">{{ translate('Select Delivery depo') }}</option>
                                        @foreach (\App\Models\Area::where('status', 1)->get() as $key => $depo)
                                            <option value="{{ $depo->id }}"@if (isset($order_prev_address->depo) && $order_prev_address->depo == $depo->name) selected @endif>
                                                {{ $depo->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            @if (get_setting('google_map') == 1)
                                <div class="row">
                                    <input id="edit_searchInput" class="controls" type="text" placeholder="Enter a location">
                                    <div id="edit_map"></div>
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
                                        <input type="text" class="form-control mb-3" id="edit_longitude" name="longitude" value="" readonly="">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2" id="">
                                        <label for="exampleInputuname">Latitude</label>
                                    </div>
                                    <div class="col-md-10" id="">
                                        <input type="text" class="form-control mb-3" id="edit_latitude" name="latitude" value="" readonly="">
                                    </div>
                                </div>
                            @endif
                            
                            <div class="row">
                                <div class="col-md-2">
                                    <label>{{ translate('Postal code')}}</label>
                                </div>
                                <div class="col-md-10">
                                    <input type="text" class="form-control mb-3" placeholder="{{ translate('Customer Postal Code')}}" maxlength="5" name="postal_code" value="{{$order_prev_address->postal_code ?? ''}}" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <label>{{ translate('Phone')}}</label>
                                </div>
                                <div class="col-md-10">                                
                                    <input type="number" id="phnumss" class="form-control mb-3 phnumss" placeholder="{{ translate('3---------')}}" name="phone" value="+{{$order_prev_address->phone}}" maxlength="15" pattern="^\+923[0-9]{9}$" required>
                                    <input type="hidden" name="country_code">
                                    <p style="font-size:12px"><small>Follow Pattern: +923211234567</small>
                                </div>
                            </div>
                            <div class="form-group text-right">
                                <button type="submit" class="btn btn-sm btn-primary">{{translate('Save')}}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Additional Info -->
    <div class="modal fade" id="edit-add-info-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">{{ translate('Update Additional Information') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body" id="edit_modal_body">
                    <form class="form-default" id="form-edit-add-info" role="form" action="{{ route('orders.update', $order->id) }}" method="PUT">
                        @csrf
                        <input type="hidden" name="update_type" value="edit-add-info">
                        <div class="p-2">
                            <textarea class="form-control mb-4" placeholder="{{ translate('Add Additional Information')}}" rows="2" name="additional_info">{{ $order->additional_info }}</textarea>                            
                            <div class="form-group text-right">
                                <button type="submit" class="btn btn-sm btn-primary">{{translate('Save')}}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Item Sheet -->
    <div id="add-item-sheet">
        <div class="downupPopup-content px-2 py-1">
            <div class="card mb-2">
                <div class="card-header d-block">
                    <div class="form-group">
                        <input class="form-control form-control-sm" type="text" name="keyword" placeholder="Search by Product Name/Barcode" onkeyup="filterProducts()">
                    </div>
                    <div class="row gutters-5">
                        <div class="col-md-6">
                            <select name="poscategory" class="form-control form-control-sm aiz-selectpicker" data-live-search="true" onchange="filterProducts()">
                                <option value="">All Categories</option>
                                @foreach (\App\Models\Category::all() as $key => $category)
                                    <option value="category-{{ $category->id }}">{{ $category->getTranslation('name') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <select name="brand"  class="form-control form-control-sm aiz-selectpicker" data-live-search="true" onchange="filterProducts()">
                                <option value="">All Brands</option>
                                @foreach (\App\Models\Brand::all() as $key => $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->getTranslation('name') }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="aiz-pos-product-list c-scrollbar-light">
                        <div class="row gutters-5" id="product-list">

                        </div>
                        <div id="load-more">
                            <p class="text-center fs-14 fw-600 p-2 bg-soft-primary c-pointer" onclick="loadMoreProduct()">Load More</p>
                        </div>
                    </div>
                </div>
            </div>            
        </div>
    </div>
                            
    <!-- Item Variation Modal -->
    <div id="product-variation" class="modal fade">
        <div class="modal-dialog modal-dialog-centered modal-dialog-zoom modal-lg">
            <div class="modal-content" id="variants">

            </div>
        </div>
    </div>

    <!-- Item Prescription Upload Modal -->
    <div id="upload-prescription" class="modal fade">
        <div class="modal-dialog modal-dialog-centered modal-dialog-zoom">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">{{ translate('Add Prescription') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <form class="form-default" id="form-upload-prescription" role="form" action="{{ route('orders.update', $order->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" value="PUT">
                        <input type="hidden" name="update_type" value="add-prescription">
                        <input type="hidden" name="product_id" id="presp-product_id">
                        <input type="hidden" name="variant" id="presp-variant">
                        <div class="p-1">
                            <div class="row">
                                <div class="col-12">
                                    <input type="file" class="form-control mb-3" name="doc"/>
                                </div>
                            </div>
                            <div class="form-group text-right">
                                <button type="submit" class="btn btn-sm btn-primary">{{translate('Upload')}}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript">

        $('#add-item-sheet').downupPopup({
            width: '90%',
            distance: 10,
            contentScroll: true,
        });

        $(document).ready(function() {
            $("#phnumss").keypress(function() {
                if ($(this).val().length == $(this).attr("maxlength")) {
                    return false;
                }
            });

            $(document).on('click','.btn-add-item',function(e){
                var products = null;
                $('#container').removeClass('mainnav-lg').addClass('mainnav-sm');
                $('#add-item-sheet').downupPopup('open');
                filterProducts();

                $('#product-list').on('click','.product-card',function(){
                    var id = $(this).data('id');
                    $.get('{{ route('variants') }}', {id:id,from:'order-edit'}, function(data){
                        if (data == 0) {
                            addToCart(id, null, 1);
                        }
                        else {
                            $('#variants').html(data);
                            $('#product-variation').modal('show');
                        }
                    });
                });
            });
        });
        
        function filterProducts(){
            var keyword = $('input[name=keyword]').val();
            var category = $('select[name=poscategory]').val();
            var brand = $('select[name=brand]').val();
            $.get('{{ route('pos.search_product') }}',{keyword:keyword, category:category, brand:brand}, function(data){
                products = data;
                $('#product-list').html(null);
                setProductList(data);
            });
        }

        function loadMoreProduct(){
            if(products != null && products.links.next != null){
                $.get(products.links.next,{}, function(data){
                    products = data;
                    setProductList(data);
                });
            }
        }

        function setProductList(data){
            for (var i = 0; i < data.data.length; i++) {
                $('#product-list').append('<div class="col-2">' +
                    '<div class="card bg-light c-pointer mb-2 product-card" data-id="'+data.data[i].id+'" >'+
                        '<span class="absolute-top-left bg-dark text-white px-1">'+data.data[i].unit_price +'</span>'+
                        '<img src="'+ data.data[i].thumbnail_image +'" class="card-img-top img-fit h-100px mw-100 mx-auto" >'+
                        '<div class="card-body p-2">'+
                            '<div class="text-truncate-2 small">'+ data.data[i].name +'</div>'+
                        '</div>'+
                    '</div>'+
                '</div>');
            }
            if (data.links.next != null) {
                $('#load-more').find('.text-center').html('Load More');
            }
            else {
                $('#load-more').find('.text-center').html('Nothing more found');
            }
            $('[data-toggle="tooltip"]').tooltip();
        }

        function addToCart(product_id, variant, quantity){
            $('#product-variation').modal('hide');
            $.ajax({
                url: '{{ route('orders.update', $order->id) }}',
                type: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}',
                    update_type: 'add-item',
                    product_id: product_id,
                    variant: variant,
                    quantity: quantity
                },
                success: function(data) {
                    AIZ.plugins.notify('success', 'Item Added Successfully');
                    $('#product-variation').modal('hide');
                    location.reload();
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert('Error updating order.');
                }
            });

        }

        function addVariantProductToCart(id){
            var variant = $('input[name=variant]:checked').val();
            addToCart(id, variant, 1);
        }

        $(document).on('change', '[name=country_id]', function() {
            var country_id = $(this).val();
            get_states(country_id);
        });

        $(document).on('change', '[name=state_id]', function() {
            var state_id = $(this).val();
            get_city(state_id);
        });

        $(document).on('change', '[name=city_id]', function() {
            var city_id = $(this).val();
            get_areas(city_id);
        });

        function get_states(country_id) {
            $('[name="state"]').html("");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('get-state')}}",
                type: 'POST',
                data: {
                    country_id  : country_id
                },
                success: function (response) {
                    var obj = JSON.parse(response);
                    if(obj != '') {
                        $('[name="state_id"]').html(obj);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                }
            });
        }

        function get_city(state_id) {
            $('[name="city"]').html("");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('get-city')}}",
                type: 'POST',
                data: {
                    state_id: state_id
                },
                success: function (response) {
                    var obj = JSON.parse(response);
                    if(obj != '') {
                        $('[name="city_id"]').html(obj);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                }
            });
        }

        function get_areas(city_id) {
            $('[name="city"]').html("");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('get-area')}}",
                type: 'POST',
                data: {
                    city_id: city_id
                },
                success: function (response) {
                    var obj = JSON.parse(response);
                    if(obj != '') {
                        $('[name="area_id"]').html(obj);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                }
            });
        }

        $(document).on('show.bs.modal','.modal',function(e){
            var input = document.querySelector("#phnumss");
            if(input != null){
                var iti = intlTelInput(input, {
                    separateDialCode: true,
                    initialCountry: "PK",
                    utilsScript: "{{ static_asset('assets/js/intlTelutils.js') }}?1590403638580",
                    onlyCountries: ['PK'],
                });
                
                var country = iti.getSelectedCountryData();
                $('input[name=country_code]').val(country.dialCode);

                input.addEventListener("countrychange", function(e) {
                    // var currentMask = e.currentTarget.placeholder;

                    var country = iti.getSelectedCountryData();
                    $('input[name=country_code]').val(country.dialCode);

                });
            }
        });

        $("#form-edit-address").submit(function(e) {
            e.preventDefault();
            var form = $(this);
            var actionUrl = form.attr('action');

            $.ajax({
                url: actionUrl,
                type: "PUT",
                data: form.serialize(),
                success: function(data){
                    if(data.status){
                        $('#edit-address-modal').modal('hide');
                        AIZ.plugins.notify('success', 'Address Updated Successfully');
                        location.reload();
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert('Error updating order.');
                }
            });
        });
        
        $("#form-edit-add-info").submit(function(e) {
            e.preventDefault();
            var form = $(this);
            var actionUrl = form.attr('action');

            $.ajax({
                url: actionUrl,
                type: "PUT",
                data: form.serialize(),
                success: function(data){
                    if(data.status){
                        $('#edit-add-info-modal').modal('hide');
                        AIZ.plugins.notify('success', 'Info Updated Successfully');
                        location.reload();
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert('Error updating order.');
                }
            });
        });

        $(document).on('click','.btn-qty-add',function(e){
            let product_id  = $(this).attr('data-product_id');
            let variant  = $(this).attr('data-variant');
            let qtyElem  = $(this).siblings('.product-qty');
            $.ajax({
                url: '{{ route('orders.update', $order->id) }}',
                type: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}',
                    update_type: 'update-qty',
                    product_id: product_id,
                    variant: variant,
                    quantity_type: 'plus',
                    quantity: 1,
                },
                success: function(data) {
                    if(data.status){
                        AIZ.plugins.notify('success', 'Quantity Updated Successfully');                    
                        location.reload();
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert('Error updating order.');
                }
            });
        });
        
        $(document).on('click','.btn-qty-minus',function(e){
            let product_id  = $(this).attr('data-product_id');
            let variant  = $(this).attr('data-variant');
            let qtyElem  = $(this).siblings('.product-qty');
            let currQty = qtyElem.text();
            if(parseInt(currQty) > 1){
                $.ajax({
                    url: '{{ route('orders.update', $order->id) }}',
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        update_type: 'update-qty',
                        product_id: product_id,
                        variant: variant,
                        quantity_type: 'minus',
                        quantity: 1,
                    },
                    success: function(data) {
                        if(data.status){
                            AIZ.plugins.notify('success', 'Quantity Updated Successfully');                    
                            location.reload();
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        alert('Error updating order.');
                    }
                });
            }
            else{
                alert('Cannot Decrease Quantity');
            }
        });
        
        $(document).on('click','.btn-remove-item',function(e){
            let product_id  = $(this).attr('data-product_id');
            let variant  = $(this).attr('data-variant');
            $.ajax({
                url: '{{ route('orders.update', $order->id) }}',
                type: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}',
                    update_type: 'del-item',
                    product_id: product_id,
                    variant: variant,                    
                },
                success: function(data) {
                    if(data.status){
                        AIZ.plugins.notify('success', 'Item Deleted Successfully');                    
                        location.reload();
                    }
                    else{
                        AIZ.plugins.notify('warning', data.msg);                    
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert('Error updating order.');
                }
            });
        });

        function uploadPrecription(e){
            // let product_id = $(e).attr('data-product_id');
            // let variant = $(e).attr('data-variant');
            // $("#presp-product_id").val(product_id);
            // $("#presp-variant").val(variant);
            $('#upload-prescription').modal('show');
        }

        function updateOrderStatus(e){
            const opt = e.options[e.selectedIndex];
            $.post('{{ route('orders.update-order-status') }}', {
                _token     : '{{ @csrf_token() }}',
                status     : e.value,
                order_id   : opt.dataset.order
            }, function(data) {
                if(data.status === 1){
                    AIZ.plugins.notify('success', data.message);
                    if ( data.count < 1 ){
                        window.location.replace(data.url);
                        return;
                    }
                }else{
                    AIZ.plugins.notify('danger', data.message);
                }
                location.reload();
            });
        }
        $('#assign_deliver_boy').on('change', function() {
            var order_id = {{ $order->id }};
            var delivery_boy = $('#assign_deliver_boy').val();
            $.post('{{ route('orders.delivery-boy-assign') }}', {
                _token: '{{ @csrf_token() }}',
                order_id: order_id,
                delivery_boy: delivery_boy
            }, function(data) {
                AIZ.plugins.notify('success', '{{ translate('Delivery boy has been assigned') }}');
                location.reload();
            });
        });
        $('#update_delivery_status').on('change', function() {
            var order_id = {{ $order->id }};
            var status = $('#update_delivery_status').val();
            $.post('{{ route('orders.update_delivery_status') }}', {
                _token: '{{ @csrf_token() }}',
                order_id: order_id,
                status: status
            }, function(data) {
                AIZ.plugins.notify('success', '{{ translate('Delivery status has been updated') }}');
                location.reload();
            });
        });
        $('#update_payment_status').on('change', function() {
            var order_id = {{ $order->id }};
            var status = $('#update_payment_status').val();
            $.post('{{ route('orders.update_payment_status') }}', {
                _token: '{{ @csrf_token() }}',
                order_id: order_id,
                status: status
            }, function(data) {
                AIZ.plugins.notify('success', '{{ translate('Payment status has been updated') }}');
                location.reload();
            });
        });
        $('#update_tracking_code').on('change', function() {
            var order_id = {{ $order->id }};
            var tracking_code = $('#update_tracking_code').val();
            $.post('{{ route('orders.update_tracking_code') }}', {
                _token: '{{ @csrf_token() }}',
                order_id: order_id,
                tracking_code: tracking_code
            }, function(data) {
                AIZ.plugins.notify('success', '{{ translate('Order tracking code has been updated') }}');
                location.reload();
            });
        });
    </script>
@endsection
