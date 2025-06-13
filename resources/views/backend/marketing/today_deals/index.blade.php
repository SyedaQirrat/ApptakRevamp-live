
@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ translate('All Today Deals') }}</h1>
        </div>
        @can('add_flash_deal')
            <div class="col-md-6 text-md-right">
                <a href="{{ route('today_deals.create') }}" class="btn btn-circle btn-info">
                    <span>Create New Today's Deal</span>
                </a>
            </div>
        @endcan
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0 h6">Today's Deals</h5>
        <div class="pull-right clearfix">
            <form id="sort_today_deals" action="" method="GET">
                <div class="box-inline pad-rgt pull-left">
                    <div style="min-width: 200px;">
                        <input type="text" class="form-control" id="search" name="search" 
                               @isset($sort_search) value="{{ $sort_search }}" @endisset 
                               placeholder="{{ translate('Type name & Enter') }}">
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ translate('Title') }}</th>
                    <th>{{ translate('Banner') }}</th>
                    <th>{{ translate('Start Date') }}</th>
                    <th>{{ translate('End Date') }}</th>
                    <th>{{ translate('Status') }}</th>
                    <th>{{ translate('Featured') }}</th>
                    <th>{{ translate('Page Link') }}</th>
                    <th class="text-right">{{ translate('Options') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($today_deals as $key => $today_deal)
                    <tr>
                        <td>{{ ($key + 1) + ($today_deals->currentPage() - 1) * $today_deals->perPage() }}</td>
                        <td>{{ $today_deal->title }}</td>
                        <td>
                            <img src="{{ uploaded_asset($today_deal->banner) }}" alt="banner" class="h-50px">
                        </td>
                        <td>{{ date('d-m-Y H:i:s', strtotime($today_deal->start_date)) }}</td>
                        <td>{{ date('d-m-Y H:i:s', strtotime($today_deal->end_date)) }}</td>
                        <td>
                            <label class="aiz-switch aiz-switch-success mb-0">
                                <input onchange="update_flash_deal_status(this)" value="{{ $today_deal->id }}" type="checkbox" 
                                       {{ $today_deal->status == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                        </td>
                        <td>
                            <label class="aiz-switch aiz-switch-success mb-0">
                                <input onchange="update_flash_deal_feature(this)" value="{{ $today_deal->id }}" type="checkbox" 
                                       {{ $today_deal->featured == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                        </td>
                        <td>{{ url('today_deals/' . $today_deal->slug) }}</td>
                        <td class="text-right">
                            @can('edit_flash_deal')
                                <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" 
                                   href="{{ route('today_deals.edit', ['id' => $today_deal->id]) }}" 
                                   title="{{ translate('Edit') }}">
                                    <i class="las la-edit"></i>
                                </a>
                            @endcan
                            @can('delete_flash_deal')
                                <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" 
                                   data-href="{{ route('today_deals.destroy', $today_deal->id) }}" 
                                   title="{{ translate('Delete') }}">
                                    <i class="las la-trash"></i>
                                </a>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="clearfix">
            <div class="pull-right">
                {{ $today_deals->appends(request()->input())->links() }}
            </div>
        </div>
    </div>
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection

@section('script')
    <script type="text/javascript">
        function update_flash_deal_status(el) {
            var status = el.checked ? 1 : 0;
            $.post('{{ route('today_deals.update_status') }}', {
                _token: '{{ csrf_token() }}', 
                id: el.value, 
                status: status
            }, function(data) {
                if (data == 1) {
                    location.reload();
                } else {
                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
                }
            });
        }

        function update_flash_deal_feature(el) {
            var featured = el.checked ? 1 : 0;
            $.post('{{ route('today_deals.update_featured') }}', {
                _token: '{{ csrf_token() }}', 
                id: el.value, 
                featured: featured
            }, function(data) {
                if (data == 1) {
                    location.reload();
                } else {
                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
                }
            });
        }
    </script>
@endsection
