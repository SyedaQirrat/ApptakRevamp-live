<!-- bidding Modal -->
<div id="view-bidding-modal" class="modal fade">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title h6">{{translate('Vendor Bids')}}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless mb-0 text-center">
                    <thead>
                        <tr class="border-bottom">
                            <th data-breakpoints="md">{{ translate('Product Name') }}</th>
                            <th data-breakpoints="md">{{ translate('Vendor Name') }}</th>
                            <th>{{ translate('Amount') }}</th>
                            <th data-breakpoints="md">{{ translate('Quantity') }}</th>
                            <th data-breakpoints="md">{{ translate('Notes') }}</th>
                            <th data-breakpoints="md" class="text-right">{{ translate('Accept') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($biddings as $bidding)
                            <tr class="border-bottom">
                                <td>{{ $bidding->product->name }} @if($bidding->variation) <small class="p-1 rounded bg-soft-info">{{ $bidding->variation }}</small> @endif </td>
                                <td>{{ $bidding->vendor->name ?? "N/A" }}</td>
                                <td>{{ format_price($bidding->amount) }}</td>
                                <td>{{ $bidding->quantity }}</td>
                                <td><small>{{ $bidding->notes }}</small></td>
                                <td class="text-right">
                                    <label class="aiz-switch aiz-switch-success mb-0">
                                        <input onchange="updateBidStatus(this)" data-bid_id="{{ $bidding->id }}" value="{{ $bidding->accepted }}" type="checkbox" {{ $bidding->accepted ? 'checked' : '' }}>
                                        <span></span>
                                    </label>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    No bids yet!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div><!-- /.modal -->
