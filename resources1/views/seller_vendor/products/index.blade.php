@extends('seller_vendor.layouts.app')

@section('panel_content')

    <div class="card">
        <div class="card-header row gutters-5">
            <div class="col">
                <h5 class="mb-md-0 h6">{{ translate('Seller Products') }}</h5>
            </div>
            <div class="col-md-4">
                <form class="" id="sort_brands" action="" method="GET">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" id="search" name="search"
                            @isset($search) value="{{ $search }}" @endisset
                            placeholder="{{ translate('Search product') }}">
                    </div>
                </form>
            </div>
        </div>
        <div class="card-body">
            <table class="table aiz-table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th width="30%">{{ translate('Name') }}</th>
                        <th data-breakpoints="md">{{ translate('Seller Price') }}</th>
                        <th data-breakpoints="md">{{ translate('Category') }}</th>
                        <th data-breakpoints="md" class="text-right">{{ translate('Bidding') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($products as $key => $product)
                        @include('seller_vendor.products.partials.bidding_modal')

                        <tr>
                            <td>{{ $key + 1 + ($products->currentPage() - 1) * $products->perPage() }}</td>
                            <td>
                                <a href="{{ route('product', $product->slug) }}" target="_blank" class="text-reset">
                                    {{ $product->getTranslation('name') }}
                                </a>
                            </td>
                            <td>
                                {{ format_price($product->unit_price) }}
                            </td>
                            <td>
                                @if ($product->category != null)
                                    {{ $product->category->getTranslation('name') }}
                                @endif
                            </td>
                            <td class="text-right">
                                <a class="btn btn-soft-info btn-icon btn-circle btn-sm confirm-alert"
                                    data-target="#bidding-modal-{{ $product->id }}"
                                    onclick="bidModal(this)"
                                    data-product_id="{{ $product->id }}"
                                    data-unit_price="{{ $product->unit_price }}"
                                    href="#"
                                    title="{{ translate('Bid') }}">
                                    <i class="las la-hand-paper"></i>
                                </a>

                                <a class="btn btn-soft-success btn-icon btn-circle btn-sm confirm-alert"
                                    data-target="#view-bidding-modal-{{ $product->id }}"
                                    title="{{ translate('View Your Bidding') }}">
                                    <i class="las la-eye"></i>
                                </a>

                                @include('seller_vendor.products.partials.view_bidding_modal', ['product' => $product, 'biddings' => $product->biddings])

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="aiz-pagination">
                {{ $products->links() }}
            </div>
        </div>
    </div>

    @include('modals.delete_modal')

    <input type="hidden" id="delete_bid_id" >
    <input type="hidden" id="bidding_product_unit_price_original" >

@endsection

@section('script')
<script>

    function bidModal(el){
        let product_id = $(el).data('product_id');
        let unit_price = $(el).data('unit_price');
        $('#bidding_product_id').val(product_id);
        $('#bidding_product_unit_price_original').val(unit_price);
    }

    function validatePrice(el){
        let product_id = $(el).data('product_id')
        let is_variation = parseInt($('#is_variation_'+product_id).val())
        if(is_variation == 1){
            let new_value = $(el).val()
            let variation_price = $('#variation_'+product_id + ' option:selected').data('price')
            if(variation_price == undefined){
                $(el).val(0);
                AIZ.plugins.notify('danger', '{{ translate("Chose Variation") }}');
                return;
            }
            
            if(parseFloat(new_value) > parseFloat(variation_price)){
                $(el).val(parseFloat(variation_price));
                AIZ.plugins.notify('danger', '{{ translate('Vendor price cannot exceed seller price.') }}');
            }
        }
        else{
            let new_value = $(el).val()
            let original_value = $('#bidding_product_unit_price_original').val()
            if(parseFloat(new_value) > parseFloat(original_value)){
                $(el).val(parseFloat(original_value));
                AIZ.plugins.notify('danger', '{{ translate('Vendor price cannot exceed seller price.') }}');
            }
        }
    }

    function checkVariationPrice(el){
        let product_id = $(el).data('product_id')
        let new_value = $('#amount_'+product_id).val()
        let variation_price = $('#variation_'+product_id + ' option:selected').data('price')
        if(parseFloat(new_value) > parseFloat(variation_price)){
            $('#amount_'+product_id).val(parseFloat(variation_price));
            AIZ.plugins.notify('danger', '{{ translate('Vendor price cannot exceed seller price.') }}');
        }
    }

    function sendBid(el){
        let product_id = $(el).data('product_id')
        $(el).attr('disabled', true)
        var data = new FormData($('#bidding-form-'+product_id)[0]);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('vendor.product.bid')}}",
            type: 'POST',
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            success: function (response) {
                if(response.status == 1) {
                    AIZ.plugins.notify('success', '{{ translate('Bid Sent Successfully.') }}');
                    $('#bidding-form-'+product_id)[0].reset();
                    $('#bidding-modal-'+product_id).modal('hide')
                    location.reload()
                }else{
                    AIZ.plugins.notify('danger', '{{ translate('Something Went Wrong.') }}');
                    $(el).attr('disabled', false)
                }
            },
            error: function(err){
                AIZ.plugins.notify('danger', err.responseJSON.message);
                $(el).attr('disabled', false)
            }
        });
    }

    function deleteBid(id){
        $('#delete_bid_id').val(id)
    }

    $('#delete-link').click(function (event){
        $('#delete-link').attr('disabled', true)
        event.preventDefault();
        let bid = $('#delete_bid_id').val();
        const data = new FormData();
        data.append('bidding_id', bid);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('vendor.product.destroy_bid')}}",
            type: 'POST',
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            success: function (response) {
                if(response.status == 1) {
                    AIZ.plugins.notify('success', '{{ translate('Bid Deleted Successfully.') }}');
                    location.reload()
                }else{
                    AIZ.plugins.notify('danger', '{{ translate('Something Went Wrong.') }}');
                }
            },
            error: function(err){
                AIZ.plugins.notify('danger', err.responseJSON.message);
                $('#delete-link').attr('disabled', false)
            }
        });
    })

</script>
@endsection
