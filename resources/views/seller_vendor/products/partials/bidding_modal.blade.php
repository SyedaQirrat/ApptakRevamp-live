<!-- bidding Modal -->
<div id="bidding-modal-{{ $product->id }}" class="modal fade">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title h6">{{translate('Amount & Quantity')}}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body ">

                <form action="{{ route('vendor.product.bid') }}" id="bidding-form-{{ $product->id }}">
                    <input type="hidden" id="bidding_product_id" name="product_id" value="{{ $product->id }}">

                    @php
                        $variations = get_product_variations($product);
                    @endphp

                    @if (count($variations) > 0)
                        <input type="hidden" name="is_variation" id="is_variation_{{ $product->id }}" value="1">
                        <div class="form-group mb-3 row">
                            <div class="col-md-12">
                                <label for="name">
                                    {{translate('Product Variation')}}
                                </label>
                                <select onchange="checkVariationPrice(this)" data-product_id="{{ $product->id }}" id="variation_{{ $product->id }}" name="variation" id="" class="form-control">
                                    <option selected disabled>--Chose--</option>
                                    @foreach ($variations as $variation)
                                        <option data-price="{{ @$variation['price'] }}" value="{{ @$variation['variant'] }}">{{ @$variation['variant'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @else
                        <input type="hidden" name="is_variation" id="is_variation_{{ $product->id }}" value="0">
                    @endif

                    <div class="form-group mb-3 row">
                        <div class="col-md-12">
                            <label for="name">
                                {{translate('Product Price')}}
                            </label>
                            <input type="number" id="amount_{{ $product->id }}" name="amount" data-product_id="{{ $product->id }}" onkeyup="validatePrice(this)" min="0" step="1" class="form-control input-number">
                        </div>
                    </div>

                    <div class="form-group mb-3 row">
                        <div class="col-md-12">
                            <label for="name">
                                {{translate('Product Quantity')}}
                            </label>
                            <input type="number" name="quantity" min="0" step="1" class="form-control">
                        </div>
                    </div>

                    <div class="form-group mb-3 row">
                        <div class="col-md-12">
                            <label for="name">
                                {{translate('Vendor Notes')}}
                            </label>
                            <textarea name="notes" id="" cols="30" rows="4" class="form-control"></textarea>
                        </div>
                    </div>

                    <div class="form-group mb-3 row">
                        <div class="col-md-12">
                            <button type="button" data-product_id="{{ $product->id }}" onclick="sendBid(this)" name="button" value="publish" class="btn btn-primary w-100">{{ translate('Send Bid') }}</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div><!-- /.modal -->
