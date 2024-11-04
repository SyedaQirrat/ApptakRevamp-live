@extends('backend.layouts.app')


@section('content')
    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">{{ translate('All Depos') }}</h1>
            </div>
            <div class="col-md-6 text-md-right">
                <a href="{{ route('depo.create') }}" class="btn btn-primary">
                    <span>{{ translate('Add New Depo') }}</span>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <form class="w-100 row align-items-center" action="" method="GET">
                        <div class="col text-center text-md-left">
                            <h5 class="mb-md-0 h6">{{ translate('Depo') }}</h5>
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control" id="search_depo" name="search_depo" @isset($search_depo) value="{{ $search_depo }}" @endisset placeholder="{{ translate('Type depo name/code') }}">
                        </div>
                        <div class="col-md-1">
                            <button class="btn btn-primary" type="submit">{{ translate('Filter') }}</button>
                        </div>
                        @if(Request::get('search_depo'))
                            <div class="col-md-1 mx-0 px-0">
                                <a class="btn btn-danger" href="{{route('depo.index')}}">{{ translate('Clear') }}</a>
                            </div>
                        @endif
                    </form>
                </div>
                <div class="card-body">
                    <table class="table aiz-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ translate('Name') }}</th>
                                <th>{{ translate('Code') }}</th>
                                <th>{{ translate('Status') }}</th>
                                <th style="text-align: right;">{{ translate('Options') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($depos as $key => $depo)
                                <tr>
                                    <td>{{ $depos->firstItem() + $key }}</td>
                                    <td>{{ $depo->pickuppoint_name_sdesc }}</td>
                                    <td>{{ $depo->pickuppoint_id ?? '---' }}</td>
                                    <td>
                                        <label class="aiz-switch aiz-switch-success mb-0">
                                            <input onchange="update_status(this)" value="{{ $depo->id }}" type="checkbox" <?php if($depo->status == 1) echo "checked";?> >
                                            <span class="slider round"></span>
                                        </label>
                                    </td>
                                    <td style="text-align: right;">
                                        <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{ route('depo.edit', $depo->id) }}" title="{{ translate('Edit') }}">
                                            <i class="las la-edit"></i>
                                        </a>
                                        <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('depo.destroy', $depo->id)}}" title="{{ translate('Delete') }}">
                                            <i class="las la-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="aiz-pagination">
                        {{ $depos->appends(request()->input())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
