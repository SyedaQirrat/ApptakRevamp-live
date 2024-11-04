@extends('seller.layouts.app')
@section('panel_content')
    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">{{translate('All Sellers')}}</h1>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header row gutters-5">
            <a class="btn btn-soft-success btn-sm d-flex align-items-center"
               href="{{ route('seller.sellers.create') }}">
                <i class="las la-hdd fs-20"></i>
                <span class="fw-500 ml-1 mr-0 d-none d-md-block">Add new seller</span>
            </a>
        </div>
        <div class="card-body">
            <table class="table aiz-table mb-0">
                <thead>
                <tr>
                    <th>{{translate('Name')}}</th>
                    <th data-breakpoints="lg">{{translate('Phone')}}</th>
                    <th data-breakpoints="lg">{{translate('Email Address')}}</th>
                    <th data-breakpoints="lg">{{ translate('Num. of Products') }}</th>
                    <th data-breakpoints="lg">{{ translate('Due to seller') }}</th>
                    <th width="10%">{{translate('Options')}}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($sellers as $key => $seller)
                    @if($seller->user != null)
                        <tr>
                            <td>
                                @if($seller->user->banned == 1)
                                    <i class="fa fa-ban text-danger" aria-hidden="true"></i>
                                @endif
                                {{$seller->user->name}}
                            </td>
                            <td>{{$seller->user->phone ?? 'N/A'}}</td>
                            <td>{{$seller->user->email}}</td>
                            <td>{{ \App\Models\Product::where('user_id', $seller->user->id)->count() }}</td>
                            <td>
                                @if ($seller->admin_to_pay >= 0)
                                    {{ single_price($seller->admin_to_pay) }}
                                @else
                                    {{ single_price(abs($seller->admin_to_pay)) }} (Due to Admin)
                                @endif
                            </td>
                            <td>
                                <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{ route('seller.sellers.edit', ['id' => $seller->user->id]) }}" title="Edit">
                                    <i class="las la-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
            <div class="aiz-pagination">
                {{ $sellers->appends(request()->input())->links() }}
            </div>
        </div>
    </div>
@endsection
