@extends('backend.layouts.app')

@section('content')

@php
    CoreComponentRepository::initializeCache();
@endphp

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{translate('Parent Category Information')}}</h5>
            </div>
            <div class="card-body">
            <form class="p-4" action="{{ route('parent-categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
            <input name="_method" type="hidden" value="PUT">
    	            <input type="hidden" name="lang" value="{{ $lang }}">    	
            @csrf
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{translate('Name')}}</label>
                        <div class="col-md-9">
                            <input type="text" placeholder="{{translate('Name')}}" value="{{$category->category_name}}" id="name" name="name" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{translate('Color Code')}}</label>
                        <div class="col-md-9">
                            <input type="text" placeholder="{{translate('Color Code')}}" id="color_code" value="{{$category->color_code}}" name="color_code" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{translate('Icon')}}</label>
                        <div class="col-md-9">
                            <input type="text" placeholder="{{translate('Icon')}}" id="icon" name="icon" value="{{$category->icon}}" class="form-control" required>
                        </div>
                    </div>
                    <?php $oldcategories = json_decode($category->child_cat_ids); ?>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">{{translate('Parent Category')}}</label>
                        <div class="col-md-9">
                            <select class="select2 form-control aiz-selectpicker" name="parent_id[]" data-toggle="select2" data-placeholder="Choose ..." data-live-search="true" multiple>
                                <option value="0">{{ translate('No Parent') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @if(is_array($oldcategories) && in_array($category->id, $oldcategories)) selected @endif>{{ $category->getTranslation('name') }}</option>
                                @endforeach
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
