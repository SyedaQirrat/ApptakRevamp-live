<div id="list-fulfillment-modal-{{ $orderDetail->id }}" class="modal fade">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title h6">{{translate('Fulfilled Stock')}}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <table class="table mb-0 text-center">
                    <thead>
                        <tr>
                            <th data-breakpoints="md">{{ translate('Vendor Name') }}</th>
                            <th data-breakpoints="md">{{ translate('Quantity') }}</th>
                            <th data-breakpoints="md">{{ translate('At Price') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stock_adjustments as $stock_adjustment)
                            <tr>
                                <td>
                                    @if ($stock_adjustment->vendor_id)
                                        {{ $stock_adjustment->vendor->name }}
                                    @else
                                        {{ $stock_adjustment->seller->name }} (You)
                                    @endif
                                </td>
                                <td>
                                    {{ $stock_adjustment->stock_out }}
                                </td>
                                <td>
                                    {{ format_price($orderDetail->price/$orderDetail->quantity) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light" data-dismiss="modal">{{translate('Close')}}</button>
            </div>
        </div>
    </div>
</div><!-- /.modal -->