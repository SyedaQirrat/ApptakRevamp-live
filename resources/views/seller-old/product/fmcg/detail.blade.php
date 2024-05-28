@extends('seller.layouts.app')
@section('panel_content')
    <div class="aiz-titlebar mt-2 mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">{{translate($title)}}</h1>
            </div>
        </div>
    </div>
    <form action="{{route('seller.product.fmcg.store', ['id' => ($row->id) ? $row->id : '-1'])}}" method="POST">
        @csrf
        <div class="row gutters-5">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 h6">{{translate('Product Information')}}</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="state_id" class="col-md-2">{{translate('Product')}}</label>
                            <div class="col-md-6">
                                <select class="select2 form-control aiz-selectpicker" name="product_id"
                                        data-selected="{{ $row->product_id }}" data-toggle="select2"
                                        data-placeholder="Choose ..." data-live-search="true" required>
                                    @foreach ($products as $product)
                                        @if(is_null($product->sellerProduct) || $product->id == $row->product_id)
                                            <option value="{{ $product->id }}">
                                                {{ $product->name.' (Price: '.$product->unit_price.')' }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <label for="state_id" class="col-md-2">{{translate('Price')}}</label>
                            <div class="col-md-2">
                                <input class="form-control" type="number" name="price" value="{{ $row->price }}" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 h6">Status</h5>
                        <label class="aiz-switch aiz-switch-success mb-0">
                            <input type="checkbox" name="status" {{ $row->status ? 'checked' : '' }}>
                            <span></span>
                        </label>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-0 text-center">
                            <button type="submit" class="btn btn-primary">{{translate('Save')}}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
