@extends('seller.layouts.app')

@section('panel_content')
<?php
                    $payment_status  = 'N/A';
?>
    <div class="card">
        <div class="card-header">
            <h1 class="h2 fs-16 mb-0">{{ translate('Order Details') }}</h1>
        </div>

        <div class="card-body">
            <div class="row gutters-5">
                <div class="col text-md-left text-center">
                </div>
                @php
                    $delivery_status = $order->delivery_status;
                @endphp
                    @if($order->orderDetails && $order->orderDetails->where('seller_id', Auth::user()->id)->first())
                    @php
                    $payment_status = $order->orderDetails->where('seller_id', Auth::user()->id)->first()->payment_status;
                    @endphp
                    @else
                    $payment_status  = 'N/A';
                    @endif
                                   
                @if (get_setting('product_manage_by_admin') == 0)
                    @if ($order->orderDetails && $order->orderDetails->where('file_id', '!=', null)->where('status', 'pending')->count() < 1)
                        <div class="col-md-3 ml-auto">
                            <label for="update_payment_status">{{ translate('Payment Status') }}</label>
                            @if ($order->payment_type == 'cash_on_delivery' && $payment_status == 'unpaid')
                                <select class="form-control aiz-selectpicker" data-minimum-results-for-search="Infinity"
                                    id="update_payment_status">
                                    <option value="unpaid" @if ($payment_status == 'unpaid') selected @endif>
                                        {{ translate('Unpaid') }}</option>
                                    <option value="paid" @if ($payment_status == 'paid') selected @endif>
                                        {{ translate('Paid') }}</option>
                                </select>
                            @else
                                <input type="text" class="form-control" value="{{ translate($payment_status) }}"
                                    disabled>
                            @endif
                        </div>
                        <div class="col-md-3 ml-auto">
                            <label for="update_delivery_status">{{ translate('Delivery Status') }}</label>
                            @if ($delivery_status != 'delivered' && $delivery_status != 'cancelled')
                                <select class="form-control aiz-selectpicker" data-minimum-results-for-search="Infinity"
                                    id="update_delivery_status">
                                    <option value="pending" @if ($delivery_status == 'pending') selected @endif>
                                        {{ translate('Pending') }}</option>
                                    <option value="confirmed" @if ($delivery_status == 'confirmed') selected @endif>
                                        {{ translate('Confirmed') }}</option>
                                    <option value="picked_up" @if ($delivery_status == 'picked_up') selected @endif>
                                        {{ translate('Picked Up') }}</option>
                                    <option value="on_the_way" @if ($delivery_status == 'on_the_way') selected @endif>
                                        {{ translate('On The Way') }}</option>
                                    <option value="delivered" @if ($delivery_status == 'delivered') selected @endif>
                                        {{ translate('Delivered') }}</option>
                                    <option value="cancelled" @if ($delivery_status == 'cancelled') selected @endif>
                                        {{ translate('Cancel') }}</option>
                                </select>
                            @else
                                <input type="text" class="form-control" value="{{ $delivery_status }}" disabled>
                            @endif
                        </div>
                    @endif
                @endif
            </div>
            <div class="row gutters-5 mt-2">
                <div class="col text-md-left text-center">
                    @if (json_decode($order->shipping_address))
                        <address>
                            <strong class="text-main">
                                {{ json_decode($order->shipping_address)->name }}
                            </strong><br>
                            {{ json_decode($order->shipping_address)->email }}<br>
                            {{ json_decode($order->shipping_address)->phone }}<br>
                            {{ json_decode($order->shipping_address)->address }},
                            {{ json_decode($order->shipping_address)->city }}, @if (isset(json_decode($order->shipping_address)->state))
                                {{ json_decode($order->shipping_address)->state }} -
                            @endif {{ json_decode($order->shipping_address)->postal_code }}<br>
                            {{ json_decode($order->shipping_address)->country }}
                        </address>
                    @else
                        <address>
                            <strong class="text-main">
                                {{ $order->user->name }}
                            </strong><br>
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
                        <a href="{{ uploaded_asset(json_decode($order->manual_payment_data)->photo) }}"
                            target="_blank"><img
                                src="{{ uploaded_asset(json_decode($order->manual_payment_data)->photo) }}" alt=""
                                height="100"></a>
                    @endif
                </div>
                <div class="col-md-4 ml-auto">
                    <table>
                        <tbody>
                            <tr>
                                <td class="text-main text-bold">{{ translate('Order #') }}</td>
                                <td class="text-info text-bold text-right">{{ $order->code }}</td>
                            </tr>
                            <tr>
                                <td class="text-main text-bold">{{ translate('Order Status') }}</td>
                                <td class="text-right">
                                    @if ($delivery_status == 'delivered')
                                        <span
                                            class="badge badge-inline badge-success">{{ translate(ucfirst(str_replace('_', ' ', $delivery_status))) }}</span>
                                    @else
                                        <span
                                            class="badge badge-inline badge-info">{{ translate(ucfirst(str_replace('_', ' ', $delivery_status))) }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-main text-bold">{{ translate('Order Date') }}</td>
                                <td class="text-right">{{ date('d-m-Y h:i A', $order->date) }}</td>
                            </tr>
                            <tr>
                                <td class="text-main text-bold">{{ translate('Total amount') }}</td>
                                <td class="text-right">
                                    {{ single_price($order->grand_total) }}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-main text-bold">{{ translate('Payment method') }}</td>
                                <td class="text-right">
                                    {{ translate(ucfirst(str_replace('_', ' ', $order->payment_type))) }}</td>
                            </tr>

                            <tr>
                                <td class="text-main text-bold">{{ translate('Additional Info') }}</td>
                                <td class="text-right">{{ $order->additional_info }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <hr class="new-section-sm bord-no">
            <div class="row">
                <div class="col-lg-12 table-responsive">
                    <table class="table-bordered aiz-table invoice-summary table">
                        <thead>
                            <tr class="bg-trans-dark">
                                <th data-breakpoints="lg" class="min-col">#</th>
                                <th width="10%">{{ translate('Photo') }}</th>
                                <th class="text-uppercase">{{ translate('Description') }}</th>
                                <th class="text-uppercase">{{ translate('Prescription') }}</th>
                                <th class="text-uppercase">{{ translate('Status') }}</th>
                                <th data-breakpoints="" class="text-uppercase">{{ translate('Delivery Type') }}</th>
                                <th data-breakpoints="" class="min-col text-uppercase text-center">
                                    {{ translate('Qty') }}
                                </th>
                                <th data-breakpoints="" class="min-col text-uppercase text-center">
                                    {{ translate('Price') }}</th>
                                <th data-breakpoints="" class="min-col text-uppercase text-center">
                                    {{ translate('Total') }}</th>
                                <th class="text-uppercase text-center">{{ translate('Fulfillment') }}</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->orderDetails as $key => $orderDetail)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        @if ($orderDetail->product != null && $orderDetail->product->auction_product == 0)
                                            <a href="{{ route('product', $orderDetail->product->slug) }}"
                                                target="_blank"><img height="50"
                                                    src="{{ uploaded_asset($orderDetail->product->thumbnail_img) }}"></a>
                                        @elseif ($orderDetail->product != null && $orderDetail->product->auction_product == 1)
                                            <a href="{{ route('auction-product', $orderDetail->product->slug) }}"
                                                target="_blank"><img height="50"
                                                    src="{{ uploaded_asset($orderDetail->product->thumbnail_img) }}"></a>
                                        @else
                                            <strong>{{ translate('N/A') }}</strong>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($orderDetail->product != null && $orderDetail->product->auction_product == 0)
                                            <strong><a href="{{ route('product', $orderDetail->product->slug) }}"
                                                    target="_blank"
                                                    class="text-muted">{{ $orderDetail->product->getTranslation('name') }}</a></strong>
                                            <small>{{ $orderDetail->variation }}</small>
                                        @elseif ($orderDetail->product != null && $orderDetail->product->auction_product == 1)
                                            <strong><a href="{{ route('auction-product', $orderDetail->product->slug) }}"
                                                    target="_blank"
                                                    class="text-muted">{{ $orderDetail->product->getTranslation('name') }}</a></strong>
                                        @else
                                            <strong>{{ translate('Product Unavailable') }}</strong>
                                        @endif
                                    </td>
                                    <td>
                                        @if (is_null($orderDetail->file_id))
                                            N/A
                                        @else
                                            <a href="{{ uploaded_asset($orderDetail->file_id) }}" target="_blank"><img
                                                    src="{{ uploaded_asset($orderDetail->file_id) }}"
                                                    class="img-fit size-60px rounded"></a>
                                        @endif
                                    </td>
                                    <td>
                                        @if (is_null($orderDetail->file_id))
                                            N/A
                                        @else
                                            @if ($orderDetail->status == 'pending')
                                                <select class="form-control" name="status" id="order_status"
                                                    onchange="updateOrderStatus(this)">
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
                                                <span
                                                    class="badge badge-inline badge-info">{{ $orderDetail->status }}</span>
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
                                                {{ translate('Transit Time') . ' - ' . $order->carrier->transit_time }}
                                            @else
                                                {{ translate('Carrier') }}
                                            @endif
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $orderDetail->quantity }}</td>
                                    <td class="text-center">
                                        {{ single_price($orderDetail->price / $orderDetail->quantity) }}</td>
                                    <td class="text-center">{{ single_price($orderDetail->price) }}</td>
                                    <td class="text-center">
                                        @if ($orderDetail->is_fulfilled)
                                            <button type="button" data-toggle="modal"
                                                data-target="#list-fulfillment-modal-{{ $orderDetail->id }}"
                                                data-product_id="{{ $orderDetail->product->id }}"
                                                class="btn btn-xs btn-soft-success"><i class="las la-eye "></i></button>
                                            @include('seller.orders.partials.list_fulfillment_modal', [
                                                'stock_adjustments' => get_stock_adjustments_by_orderdetail($orderDetail, $orderDetail->stock_adjustment_uid),
                                                'orderDetail' => $orderDetail,
                                            ])

                                            <button type="button" onclick="undoFulfillmentForm(this)" data-order_detail="{{ $orderDetail->id }}" data-product_id="{{ $orderDetail->product->id }}"
                                                class="btn btn-xs btn-soft-warning"><i class="las la-undo-alt "></i></button>
                                            @include('seller.orders.partials.undo_fulfillment_modal', [
                                                'orderDetail' => $orderDetail,
                                            ])
                                        @else
                                        <button type="button" data-toggle="modal"
                                            data-target="#view-fulfillment-modal-{{ $orderDetail->id }}"
                                            data-product_id="{{ $orderDetail->product->id }}"
                                            class="btn btn-xs btn-soft-primary">
                                            <i class="las la-box"></i> Fulfill
                                        </button>
                                        @include('seller.orders.partials.fulfillment_modal', [
                                            'product' => $orderDetail->product,
                                            'available_stocks' => get_available_stock_with_vendors_by_product(
                                                $orderDetail->product, $orderDetail->variation),
                                            'product_qty_ordered' => $orderDetail->quantity,
                                        ])
                                        @endif
                                    </td>
                                    <td  style="font-size: 25px; color: red;" class="productremove" data-product_id="{{ $orderDetail->product->id }}"><i class="las la-minus-circle "></i></td>
                                </tr>
                                <input value="{{ $orderDetail->quantity }}" type="hidden"
                                    id="product_qty_ordered_{{ $orderDetail->id }}">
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
                    <a href="{{ route('seller.invoice.download', $order->id) }}" type="button"
                        class="btn btn-icon btn-light"><i class="las la-print"></i></a>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
        function updateStockTotals(orderDetail, el) {
            let product_qty_ordered = parseInt($('#product_qty_ordered_' + orderDetail).val())
            if (isNaN(product_qty_ordered)) {
                product_qty_ordered = 0;
            }

            let total_chosen = 0
            let total_remaining

            let rows = $('.stock_rows' + orderDetail)
            rows.each(function() {
                let row = $(this);
                let qty = parseInt(row.find('#qty').val())
                if (isNaN(qty)) {
                    qty = 0;
                }
                total_chosen = total_chosen + qty;
            });

            total_remaining = product_qty_ordered - total_chosen

            if (total_chosen > product_qty_ordered) {
                total_chosen = total_chosen - el.val()
                total_remaining = product_qty_ordered - total_chosen

                $('#total_qty_selected_' + orderDetail).text(total_chosen + ' Chosen')
                $('#total_qty_remaining_' + orderDetail).text(total_remaining + ' Remaining')

                el.val(0);
                AIZ.plugins.notify('danger', 'Exceeded Ordered Quantity: '+product_qty_ordered);

            } else {
                $('#total_qty_selected_' + orderDetail).text(total_chosen + ' Chosen')
                $('#total_qty_remaining_' + orderDetail).text(total_remaining + ' Remaining')
            }

            if(total_chosen == product_qty_ordered){
                $('#submitBtn_'+orderDetail).prop('disabled', false)
            }else{
                $('#submitBtn_'+orderDetail).prop('disabled', true)
            }
        }

        function vendorStockChanged(element) {
            let el = $(element)
            let product_id = el.data('product_id')
            let order_detail = el.data('order_detail')
            let max = el.data('max');
            if (el.val() > max) {
                el.val(max)
            }
            updateStockTotals(order_detail, el)
        }

        function sellerStockChanged(element) {
            let el = $(element)
            let product_id = el.data('product_id')
            let order_detail = el.data('order_detail')
            let max = el.data('max');
            if (el.val() > max) {
                el.val(max)
            }
            updateStockTotals(order_detail, el)
        }

        function fulfilllProductStock(element) {
            el = $(element)
            el.prop('disabled', true)
            let order_detail = el.data('order_detail')
            let form = $('#fulfillment_form_' + order_detail).serialize()

            $.ajax({
                type: "POST",
                url: '{{ route('seller.orders.fulfill-product') }}',
                data: form,
                success: function(data) {
                    AIZ.plugins.notify('success', "Product is fulfilled successfully");
                    location.reload();
                },
                error: function(res) {
                    AIZ.plugins.notify('danger', "Something went wrong");
                    el.prop('disabled', false)
                }
            });
        }

        function undoFulfillmentForm(element) {
            el = $(element)
            el.prop('disabled', true)
            let order_detail = el.data('order_detail')
            let form = $('#undo_fulfillment_form_' + order_detail).serialize()

            $.ajax({
                type: "POST",
                url: '{{ route('seller.orders.undo-fulfill-product') }}',
                data: form,
                success: function(data) {
                    AIZ.plugins.notify('success', "Fulfillment is updated");
                    location.reload();
                },
                error: function(res) {
                    AIZ.plugins.notify('danger', "Something went wrong");
                    el.prop('disabled', false)
                }
            });
        }

        function updateOrderStatus(e) {
            const opt = e.options[e.selectedIndex];
            $.post('{{ route('seller.orders.update-order-status') }}', {
                _token: '{{ @csrf_token() }}',
                status: e.value,
                order_id: opt.dataset.order
            }, function(data) {
                if (data.status === 1) {
                    AIZ.plugins.notify('success', data.message);
                    if (data.count < 1) {
                        window.location.replace(data.url);
                        return;
                    }
                } else {
                    AIZ.plugins.notify('danger', data.message);
                }
                location.reload();
            });
        }
        $('#update_delivery_status').on('change', function() {
            var order_id = {{ $order->id }};
            var status = $('#update_delivery_status').val();
            $.post('{{ route('seller.orders.update_delivery_status') }}', {
                _token: '{{ @csrf_token() }}',
                order_id: order_id,
                status: status
            }, function(data) {
                $('#order_details').modal('hide');
                AIZ.plugins.notify('success', '{{ translate('Order status has been updated') }}');
                location.reload().setTimeOut(500);
            });
        });

        $('#update_payment_status').on('change', function() {
            var order_id = {{ $order->id }};
            var status = $('#update_payment_status').val();
            $.post('{{ route('seller.orders.update_payment_status') }}', {
                _token: '{{ @csrf_token() }}',
                order_id: order_id,
                status: status
            }, function(data) {
                $('#order_details').modal('hide');
                //console.log(data);
                AIZ.plugins.notify('success', '{{ translate('Payment status has been updated') }}');
                location.reload().setTimeOut(500);
            });
        });
        $('.productremove').on('click', function() {
            Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, remove it!',
                        html:
                                '<select id="swal-input1" class="swal2-input">' +
                                '<option>Order Cancel By Call</option>' +
                                '<option>Order Cancel By Email</option>' +
                                '</select>' +
                                '<input id="swal-input2" class="swal2-input" placeholder="Add Reason!">',
                            focusConfirm: false,
                            preConfirm: () => {
                                return [
                                    document.getElementById('swal-input1').value,
                                    document.getElementById('swal-input2').value
                                ]
                            },
                        }).then((result) => {
                        if (result.isConfirmed) {
                            var selectedValue = result.value[0];
                           var inputValue = result.value[1];
                            var productID = $(this).data("product_id"); 
                            var orderid = {{$order->id}}; 
                            $.ajax({
                            type: "GET",
                            url: '{{ route('seller.removeproduct') }}',
                            data: {
                                productID: productID,
                                orderid, orderid,
                                selectedValue:selectedValue,
                                inputValue, inputValue,
                            },
                            success: function(data) {
                                Swal.fire(
                                        'Deleted!',
                                        'Product has been removed.',
                                        'success'
                                        ).then((result) => {
                                            location.reload();
                                        });
                            },
                            error: function(res) {
                                Swal.fire(
                            'Deleted!',
                            'Something Went Wrong!',
                            'error'
                            )
                            }
                        });
                        }
                        })
        })
    </script>
@endsection
