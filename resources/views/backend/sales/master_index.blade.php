@extends('backend.layouts.app')

@section('content')

<div class="card">
    <form class="" action="" id="sort_orders" method="GET">
        <div class="card-header row gutters-5">
            <div class="col">
                <h5 class="mb-md-0 h6">{{ translate('Master Orders') }}</h5>
            </div>


            <div class="col-lg-2">
                <div class="form-group mb-0">
                    <input type="text" class="form-control" id="search" name="search"@isset($sort_search) value="{{ $sort_search }}" @endisset placeholder="{{ translate('Type Order code & hit Enter') }}">
                </div>
            </div>
            <div class="col-auto">
                <div class="form-group mb-0">
                    <button type="submit" class="btn btn-primary">{{ translate('Filter') }}</button>
                </div>
            </div>
        </div>

        <div class="card-body" style=" overflow-x: auto;">
            <table class="table aiz-table mb-0">
                <thead>
                    <tr>
                        <!--<th>#</th>-->
                        <th>{{ translate('Master Code') }}</th>
                        <th data-breakpoints="md">{{ translate('City') }}</th>
                        <th data-breakpoints="md">{{ translate('Address') }}</th>
                        <th data-breakpoints="md">{{ translate('Delivery Center') }}</th>
                        <th data-breakpoints="md">{{ translate('Depo') }}</th>
                        <th data-breakpoints="md">{{ translate('Time') }}</th>
                        <th data-breakpoints="md">{{ translate('Num. of Orders') }}</th>
                        <th data-breakpoints="md">{{ translate('Customer') }}</th>
                        <th data-breakpoints="md">{{ translate('Seller') }}</th>
                        <th data-breakpoints="md">{{ translate('Amount') }}</th>
                        <th data-breakpoints="md">{{ translate('Order Source') }}</th>
                        <th  data-breakpoints="md">{{translate('Order Codes')}}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $key => $order)
                    <tr>
                        <td>
                           @if($order->viewed == 0) <span class="badge badge-inline badge-info"> 000{{ $order->id }}</span>@endif
                        </td>
                        <td>
                            <?php $order_address = json_decode($order->shipping_address, true); ?>
                            @if(isset($order_address['city']))
                                {{$order_address['city']}}
                            @endif
                        </td>
                        <td>
                            @if(isset($order_address['address']))
                                {{$order_address['address']}}
                            @endif
                        </td>
                        <td>
                            @if(isset($order_address['delivery_center']))
                                {{$order_address['delivery_center']}}
                                @else 
                                N/A
                            @endif
                        </td>
                        <td>
                            @if(isset($order_address['depo']))
                                {{$order_address['depo']}}
                            @else
                            N/A
                            @endif
                        </td>
                        <td>
                           {{$order->created_at}}
                        </td>
                        <td>
                            {{ count($order->orders) }}
                        </td>
                        <td>
                            @if ($order->user != null)
                                {{ $order->user->name }}
                            @else
                                Guest ({{ $order->guest_id }})
                            @endif
                        </td>
                        <td>
                            @if($order->orders)
                            <?php
                            foreach ($order->orders as $relatedOrder) {
                                if ($relatedOrder->shop) {
                                    echo $relatedOrder->shop->name . ',';
                                }
                            }
                            ?>
                            @else
                               N/A
                            @endif
                        </td>
                        <td>
                            {{ single_price($order->orders->sum('grand_total')) }}
                        </td>
                       <td>
                    Web   
                    </td>
                        <td >
                            @php 
                        $codes = $order->orders->pluck('code')->toArray();
                        echo implode(',', $codes); @endphp
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="aiz-pagination">
                {{ $orders->appends(request()->input())->links() }}
            </div>

        </div>
    </form>
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection

@section('script')
    <script type="text/javascript">
        $(document).on("change", ".check-all", function() {
            if(this.checked) {
                // Iterate each checkbox
                $('.check-one:checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.check-one:checkbox').each(function() {
                    this.checked = false;
                });
            }

        });

//        function change_status() {
//            var data = new FormData($('#order_form')[0]);
//            $.ajax({
//                headers: {
//                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//                },
//                url: "{{route('bulk-order-status')}}",
//                type: 'POST',
//                data: data,
//                cache: false,
//                contentType: false,
//                processData: false,
//                success: function (response) {
//                    if(response == 1) {
//                        location.reload();
//                    }
//                }
//            });
//        }

        function bulk_delete() {
            var data = new FormData($('#sort_orders')[0]);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('bulk-order-delete')}}",
                type: 'POST',
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function (response) {
                    if(response == 1) {
                        location.reload();
                    }
                }
            });
        }
    </script>
@endsection
