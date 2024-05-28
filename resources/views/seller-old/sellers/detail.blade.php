@extends('seller.layouts.app')
@section('panel_content')
    <div class="row">
        <div class="col-lg-12 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{translate('Seller Information')}}</h5>
            </div>
            <div class="card-body">
                <form action="{{route('seller.sellers.store', ['id' => ($row->id) ? $row->id : '-1'])}}" method="POST">
                    @csrf
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label" for="name">{{translate('Name')}}</label>
                        <div class="col-sm-9">
                            <input type="text" value="{{old('name',$row->name)}}" placeholder="{{translate('Name')}}" id="name" name="name" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label" for="email">{{translate('Email Address')}}</label>
                        <div class="col-sm-9">
                            <input type="text" value="{{old('email',$row->email)}}" placeholder="{{translate('Email Address')}}" id="email" name="email" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label" for="password">{{translate('Password')}}</label>
                        <div class="col-sm-9">
                            <input type="password" placeholder="{{translate('Password')}}" id="password" name="password" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label" for="email">{{translate('Shop Name')}}</label>
                        <div class="col-sm-9">
                            <input type="text" value="{{old('shop_name',$row->shop->name ?? '')}}" placeholder="{{translate('Shop Name')}}" id="shop_name" name="shop_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label" for="password">{{translate('Seller Type')}}</label>
                        <div class="col-sm-9">
                            <select required class="form-control aiz-selectpicker" name="type">
                                <option disabled>-- Select Type --</option>
                                <option value="FMCG" @if(old('type',$row->seller->type ?? '') =='FMCG') selected @endif>FMCG</option>
                                <option value="BRAND" @if(old('type',$row->seller->type ?? '') =='BRAND') selected @endif>BRAND</option>
                                <option value="BOTH" @if(old('type',$row->seller->type ?? '') =='BOTH') selected @endif>BOTH</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-0 text-right">
                        <button type="submit" class="btn btn-primary">{{translate('Save')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
@endsection
