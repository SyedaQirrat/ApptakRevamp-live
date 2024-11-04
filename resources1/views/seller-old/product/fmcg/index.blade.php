@extends('seller.layouts.app')
@section('panel_content')
    <div class="aiz-titlebar mt-2 mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">{{ translate('FMCG Products') }}</h1>
            </div>
        </div>
    </div>
    <div class="row gutters-10 justify-content-center">
        <div class="col-md-4 mx-auto mb-3">
            <a href="{{ route('seller.product.fmcg.create') }}">
                <div class="p-3 rounded mb-3 c-pointer text-center bg-white shadow-sm hov-shadow-lg has-transition">
                  <span class="size-60px rounded-circle mx-auto bg-secondary d-flex align-items-center justify-content-center mb-3">
                      <i class="las la-plus la-3x text-white"></i>
                  </span>
                    <div class="fs-18 text-primary">Add New Product</div>
                </div>
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-header row gutters-5">
            <div class="col">
                <h5 class="mb-md-0 h6">{{ translate('All FMCG Products') }}</h5>
            </div>
        </div>
        <div class="card-body">
            <table class="table aiz-table mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <th width="30%">{{ translate('Name')}}</th>
                    <th data-breakpoints="md">{{ translate('Category')}}</th>
                    <th>{{ translate('Base Price')}}</th>
                    <th>{{ translate('Your Price')}}</th>
                    <th>{{ translate('Status')}}</th>
                    <th>{{ translate('Edit')}}</th>
                </tr>
                </thead>
                <tbody>
                @if(count($rows) > 0)
                    @foreach ($rows as $key => $row)
                    <tr>
                        <td>{{ ($key + 1 ) }}</td>
                        <td>
                            {{ $row->product->getTranslation('name') }}
                        </td>
                        <td>
                            @if ($row->product->category != null)
                                {{ $row->product->category->getTranslation('name') }}
                            @endif
                        </td>
                        <td>{{ $row->product->unit_price }}</td>
                        <td>{{ $row->price }}</td>
                        <td><span class="badge badge-inline badge-info">{{ $row->status ? 'Publish' : 'Draft' }}</span></td>
                        <td>
                            <a href="{{ route('seller.product.fmcg.edit', ['id' => $row->id]) }}" title="Edit">
                                <i class="las la-edit"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection
