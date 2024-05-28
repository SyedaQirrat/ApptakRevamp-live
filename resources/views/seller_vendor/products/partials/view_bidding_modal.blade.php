<!-- bidding Modal -->
<div id="view-bidding-modal-{{ $product->id }}" class="modal fade">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title h6">{{translate('Your Bidding')}}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <table class="table mb-0 text-center">
                    <thead>
                        <tr>
                            <th>{{ translate('Name') }}</th>
                            <th>{{ translate('Amount') }}</th>
                            <th data-breakpoints="md">{{ translate('Quantity') }}</th>
                            <th data-breakpoints="md">{{ translate('Sold') }}</th>
                            <th data-breakpoints="md">{{ translate('Remaining') }}</th>
                            <th data-breakpoints="md">{{ translate('Accepted') }}</th>
                            <th data-breakpoints="md">{{ translate('Notes') }}</th>
                            <th data-breakpoints="md" class="text-right">{{ translate('Options') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($biddings as $bidding)
                            <tr>
                                <td>{{ $bidding->product->name }} @if($bidding->variation) <small class="p-1 rounded bg-soft-info">{{ $bidding->variation }}</small> @endif </td>
                                <td>{{ format_price($bidding->amount) }}</td>
                                <td>{{ $bidding->quantity }}</td>
                                <td>{{ $bidding->sold_quantity }}</td>
                                <td>{{ (int)$bidding->quantity - (int)$bidding->sold_quantity }}</td>
                                <td class="">
                                    @if($bidding->accepted)
                                        <i class="las la-check-circle la-2x text-success"></i>
                                    @else
                                        <i class="las la-times-circle la-2x text-danger"></i>
                                    @endif
                                </td>
                                <td><small>{{ $bidding->notes }}</small></td>
                                <td class="text-right">
                                    @if(!$bidding->accepted)
                                        <a class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-alert"
                                           href="#"
                                           onclick="deleteBid({{ $bidding->id }})"
                                           data-target="#delete-modal"
                                           title="{{ translate('Delete Bidding') }}">
                                            <i class="las la-trash-alt"></i>
                                        </a>
                                    @else
                                        <small>Accepted bids can not be deleted!</small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr class="text-center">
                                <td colspan="7">
                                    No bidding found!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div><!-- /.modal -->
