@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <h5 class="mb-0 h6">{{translate('Brand Information')}}</h5>
</div>

<form action="{{ route('brands.store') }}" method="POST" enctype="multipart/form-data" id="brand-form">
    @csrf
    <input type="hidden" name="added_by" value="admin">
    <div class="row gutters-5">        
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">            
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label" for="name">{{translate('Name')}} <i class="las la-language text-danger" title="{{translate('Translatable')}}"></i></label>
                        <div class="col-sm-9">
                            <input type="text" placeholder="{{translate('Name')}}" id="name" name="name" class="form-control" required>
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
                                <input type="hidden" name="logo" value="" class="selected-files">
                            </div>
                            <div class="file-preview box sm">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label">{{translate('Meta Title')}}</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="meta_title" value="" placeholder="{{translate('Meta Title')}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label">{{translate('Meta Description')}}</label>
                        <div class="col-sm-9">
                            <textarea name="meta_description" rows="8" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label" for="name">{{translate('Slug')}}</label>
                        <div class="col-sm-9">
                            <input type="text" placeholder="{{translate('Slug')}}" id="slug" name="slug" value="" class="form-control">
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
                                <input type="checkbox" name="enable_capping" value="0">
                                <span></span>
                            </label>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="name">{{translate('Start Date')}}</label>
                            <input type="date"  placeholder="{{ translate('Start Date') }}" name="capping_start_date" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="name">{{translate('End Date')}}</label>
                            <input type="date"  placeholder="{{ translate('End Date') }}" name="capping_end_date" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="name">{{translate('Quantity')}}</label>
                        <input type="number" name="capping_quantity" value="0" min="0" step="1" class="form-control">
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
