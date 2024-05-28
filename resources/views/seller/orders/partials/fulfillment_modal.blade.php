<form id="fulfillment_form_{{ $orderDetail->id }}">
    <input type="hidden" name="product_id" value="{{ $product->id }}">
    <input type="hidden" name="order_id" value="{{ $order->id }}">
    <input type="hidden" name="variation" value="{{ $orderDetail->variation }}">
    @csrf
    <!-- fulfillment Modal -->
    <div id="view-fulfillment-modal-{{ $orderDetail->id }}" class="modal fade">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title h6">{{translate('Available Stocks')}}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                </div>
                <div class="modal-body">
                    <table class="table mb-0 text-center">
                        <thead>
                            <tr>
                                <th data-breakpoints="md">{{ translate('Product Name') }}</th>
                                <th data-breakpoints="md">{{ translate('Vendor Name') }}</th>
                                <th data-breakpoints="md">{{ translate('Qty Available') }}</th>
                                <th data-breakpoints="md">{{ translate('At Price') }}</th>
                                <th data-breakpoints="md">{{ translate('Qty Sold') }}</th>
                                <th data-breakpoints="md">{{ translate('Chose Qty') }}</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach (@$available_stocks['seller_varations'] as $variation)
                                <tr class="stock_rows{{ $orderDetail->id }}" data-product_id="{{ $product->id }}" data-orderDetail="{{ $orderDetail->id }}">
                                    <td>{{ $product->name }} @if(@$variation['variation']) <small class="p-1 rounded bg-soft-info">{{ @$variation['variation'] }}</small> @endif </td>
                                    <td>{{ @$variation['name'] }} (You)</td>
                                    <td>{{ @$variation['qty_available'] }}</td>
                                    <td>{{ format_price(@$variation['at_price']) }}</td>
                                    <td>--</td>
                                    <td class="text-right">
                                        <input onkeyup="sellerStockChanged(this)" data-order_detail="{{ $orderDetail->id }}" data-product_id="{{ $product->id }}" id="qty" type="number" max="{{ @$available_stocks['seller']['qty_available'] }}" class="form-control" name="qty[seller]" placeholder="Chose Qty">
                                    </td>
                                </tr>
                            @endforeach
                            
                            @foreach($available_stocks['vendors'] as $bid)
                                <tr class="stock_rows{{ $orderDetail->id }}" data-product_id="{{ $product->id }}" data-orderDetail="{{ $orderDetail->id }}">
                                    <td>{{ $product->name }} @if(@$bid['variation']) <small class="p-1 rounded bg-soft-info">{{ @$bid['variation'] }}</small> @endif </td>
                                    <td>{{ @$bid['vendor_name'] }}</td>
                                    <td>
                                        {{ @$bid['qty_available'] }}
                                        <input type="hidden" id="qty_available" value="{{ @$bid['qty_available'] }}" />
                                    </td>
                                    <td>
                                        {{ @$bid['at_price'] }}
                                    </td>
                                    <td>{{ @$bid['qty_sold'] }}</td>
                                    <td class="text-right">
                                        <input id="qty" onkeyup="vendorStockChanged(this)" data-order_detail="{{ $orderDetail->id }}" data-product_id="{{ $product->id }}" data-max="{{ @$bid['qty_available'] }}" class="form-control" name="qty[vendor_bids][{{ @$bid['b_id'] }}]" placeholder="Chose Qty">
                                    </td>
                                </tr>
                            @endforeach
                            
                            <tr class="bg-light p-2 total_stock_row_{{ $orderDetail->id }}" >
                                <td colspan="3"><strong>Total:</strong></td>
                                <td class="text-right" colspan="3">
                                    <strong><span class="m-1 rounded bg-soft-success p-2" id="total_qty_selected_{{ $orderDetail->id }}">0 Chosen</span></strong>
                                    <strong><span class="m-1 rounded bg-soft-danger p-2" id="total_qty_remaining_{{ $orderDetail->id }}">{{ $product_qty_ordered }} Remaining</span></strong>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light" data-dismiss="modal">{{translate('Cancel')}}</button>
                    <button type="button" id="submitBtn_{{ $orderDetail->id }}" disabled onclick="fulfilllProductStock(this)" data-order_detail={{ $orderDetail->id }} data-product_id="{{ $product->id }}" class="btn btn-sm btn-success">{{translate('Fulfill Product')}}</button>
                </div>
            </div>
        </div>
    </div><!-- /.modal -->

</form>
