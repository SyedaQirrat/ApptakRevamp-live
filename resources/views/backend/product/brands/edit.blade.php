@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <h5 class="mb-0 h6">{{translate('Brand Information')}}</h5>
</div>
<form action="{{ route('brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data" id="brand-form">
    <div class="row">
        <div class="col-lg-7 mx-auto">
            <div class="card">
                <div class="card-body p-0">
                    <ul class="nav nav-tabs nav-fill border-light">
                        @foreach (\App\Models\Language::all() as $key => $language)
                            <li class="nav-item">
                                <a class="nav-link text-reset @if ($language->code == $lang) active @else bg-soft-dark border-light border-left-0 @endif py-3" href="{{ route('brands.edit', ['id'=>$brand->id, 'lang'=> $language->code] ) }}">
                                    <img src="{{ static_asset('assets/img/flags/'.$language->code.'.png') }}" height="11" class="mr-1">
                                    <span>{{ $language->name }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <input name="_method" type="hidden" value="PATCH">
                    <input type="hidden" name="lang" value="{{ $lang }}">
                    @csrf
                    <div class="form-group row mt-4">
                        <label class="col-sm-3 col-from-label" for="name">{{translate('Name')}} <i class="las la-language text-danger" title="{{translate('Translatable')}}"></i></label>
                        <div class="col-sm-9">
                            <input type="text" placeholder="{{translate('Name')}}" id="name" name="name" value="{{ $brand->getTranslation('name', $lang) }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label" for="signinSrEmail">{{translate('Logo')}} <small>({{ translate('120x80') }})</small></label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                                </div>
                                <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                <input type="hidden" name="logo" value="{{$brand->logo}}" class="selected-files">
                            </div>
                            <div class="file-preview box sm">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label">{{translate('Meta Title')}}</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="meta_title" value="{{ $brand->meta_title }}" placeholder="{{translate('Meta Title')}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label">{{translate('Meta Description')}}</label>
                        <div class="col-sm-9">
                            <textarea name="meta_description" rows="8" class="form-control">{{ $brand->meta_description }}</textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label" for="name">{{translate('Slug')}}</label>
                        <div class="col-sm-9">
                            <input type="text" placeholder="{{translate('Slug')}}" id="slug" name="slug" value="{{ $brand->slug }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{translate('Capping')}}</h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex mb-3">
                        <label >{{translate('Enable Capping')}}</label>
                        <div class="ml-4">
                            <label class="aiz-switch aiz-switch-success mb-0">
                                <input type="checkbox" name="enable_capping" value="{{$brand->enable_capping ?? '0'}}" @if($brand->enable_capping == "1") checked @endif>
                                <span></span>
                            </label>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="name">{{translate('Start Date')}}</label>
                            <input type="date"  placeholder="{{ translate('Start Date') }}" name="capping_start_date" class="form-control" value="{{$brand->capping_start_date}}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="name">{{translate('End Date')}}</label>
                            <input type="date"  placeholder="{{ translate('End Date') }}" name="capping_end_date" class="form-control" value="{{$brand->capping_end_date}}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="name">{{translate('Quantity')}}</label>
                        <input type="number" name="capping_quantity" min="0" step="1" class="form-control" value="{{$brand->capping_quantity}}">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="btn-toolbar float-right mb-3" role="toolbar" aria-label="Toolbar with button groups">
                <div class="btn-group" role="group" aria-label="Second group">
                    <button type="submit" name="button" value="publish" form="brand-form" class="btn btn-success action-btn">{{ translate('Save') }}</button>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection
@section("script")
<script type="text/javascript">
    $('input[name="enable_capping"]').on('change', function() {
        if(!$('input[name="enable_capping"]').is(':checked')) {
            $('input[name="enable_capping"]').attr("value","0");
        }
        else {
            $('input[name="enable_capping"]').attr("value","1");
        }
    });
</script>
@endsection