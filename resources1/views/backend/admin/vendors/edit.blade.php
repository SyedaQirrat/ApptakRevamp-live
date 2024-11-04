@extends('seller.layouts.app')

@section('panel_content')

<div class="aiz-titlebar mt-2 mb-4">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ translate('Edit Vendor') }}</h1>
        </div>
    </div>
</div>

<!-- Error Meassages -->
@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form class="" action="{{route('seller.vendors.update', ['vendor' => $vendor->id])}}" method="POST" enctype="multipart/form-data" id="choice_form">
    <div class="row gutters-5">
        <div class="col-lg-8">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{translate('Vendor Information')}}</h5>
                </div>
                <div class="card-body">
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{translate('Vendor Name')}}</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="name" value="{{ $vendor->name }}"
                                placeholder="{{ translate('Vendor Name') }}" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{translate('Vendor Email')}}</label>
                        <div class="col-md-8">
                            <input type="email" class="form-control" name="email" value="{{ $vendor->email }}"
                                placeholder="{{ translate('Vendor Email') }}" required>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{translate('Vendor Password')}}</label>
                        <div class="col-md-8">
                            <input type="password" class="form-control" name="password" autocomplete="new-password"
                                placeholder="{{ translate('Vendor Password') }}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{translate('Vendor Password Confirmation')}}</label>
                        <div class="col-md-8">
                            <input type="password" class="form-control" name="password_confirmation" autocomplete="new-password"
                                placeholder="{{ translate('Vendor Password Confirmation') }}">
                        </div>
                    </div>
                    
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{translate('Basic Information')}}</h5>
                </div>
                <div class="card-body">

                    <div class="form-group row">
                        <label class="col-md-3 col-from-label">{{translate('Vendor Address')}}</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="address" value="{{ $vendor->address }}"
                                placeholder="{{ translate('Vendor Address') }}" required>
                        </div>
                    </div>
                    
                </div>
            </div>
            
        </div>

        <div class="col-12">
            <div class="mar-all text-right mb-2">
                <button type="submit" name="button" value="publish"
                    class="btn btn-primary">{{ translate('Upload Vendor') }}</button>
            </div>
        </div>
    </div>

</form>

@endsection

@section('script')
<script type="text/javascript">

</script>
@endsection
