@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <h5 class="mb-0 h6">{{ translate('Today\'s Deal Information') }}</h5>
</div>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card">
            <div class="card-body p-0">
              <ul class="nav nav-tabs nav-fill border-light">
                @foreach (\App\Models\Language::all() as $key => $language)
                  <li class="nav-item">
                    <a class="nav-link text-reset @if ($language->code == $lang) active @else bg-soft-dark border-light border-left-0 @endif py-3" href="{{ route('today_deals.edit', ['id' => $today_deals->id, 'lang' => $language->code]) }}">
                      <img src="{{ static_asset('assets/img/flags/' . $language->code . '.png') }}" height="11" class="mr-1">
                      <span>{{ $language->name }}</span>
                    </a>
                  </li>
                @endforeach
              </ul>
              <form class="p-4" action="{{ route('today_deals.update', $today_deals->id) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="form-group row">
                    <label class="col-sm-3 col-from-label" for="name">{{ translate('Title') }}</label>
                    <div class="col-sm-9">
                        <input type="text" placeholder="{{ translate('Title') }}" id="name" name="title" 
                               value="{{ $today_deals->title }}" class="form-control" required>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-from-label" for="background_color">{{ translate('Background Color') }}</label>
                    <div class="col-sm-9">
                        <input type="text" placeholder="{{ translate('#0000ff') }}" id="background_color" name="background_color" 
                               value="{{ $today_deals->background_color }}" class="form-control" required>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-lg-3 col-from-label" for="text_color">{{ translate('Text Color') }}</label>
                    <div class="col-lg-9">
                        <select name="text_color" id="text_color" class="form-control demo-select2" required>
                            <option value="">{{ translate('Select One') }}</option>
                            <option value="white" @if ($today_deals->text_color == 'white') selected @endif>{{ translate('White') }}</option>
                            <option value="dark" @if ($today_deals->text_color == 'dark') selected @endif>{{ translate('Dark') }}</option>
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-3 col-form-label" for="banner">{{ translate('Banner') }}</label>
                    <div class="col-md-9">
                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse') }}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="banner" value="{{ $today_deals->banner }}" class="selected-files">
                        </div>
                        <div class="file-preview box sm"></div>
                    </div>
                </div>

                @php
                  $start_date = date('d-m-Y H:i:s', strtotime($today_deals->start_date));
                  $end_date = date('d-m-Y H:i:s', strtotime($today_deals->end_date));
                @endphp

                <div class="form-group row">
                    <label class="col-sm-3 col-from-label" for="start_date">{{ translate('Date') }}</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control aiz-date-range" 
                               value="{{ $start_date . ' to ' . $end_date }}" name="date_range" 
                               placeholder="{{ translate('Select Date') }}" data-time-picker="true" 
                               data-format="DD-MM-Y HH:mm:ss" data-separator=" to " autocomplete="off" required>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-from-label" for="products">{{ translate('Products') }}</label>
                    <div class="col-sm-9">
                        <select name="products[]" id="products" class="form-control aiz-selectpicker" 
                                multiple required data-placeholder="{{ translate('Choose Products') }}" 
                                data-live-search="true" data-selected-text-format="count">
                            @foreach (\App\Models\Product::where('published', 1)->where('approved', 1)->get() as $product)
                                @php
                                    $today_deal_product = \App\Models\TodayDealProduct::where('today_deals_id', $today_deals->id)
                                                          ->where('product_id', $product->id)->first();
                                @endphp
                                <option value="{{ $product->id }}" @if ($today_deal_product) selected @endif>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="alert alert-danger">
                    {{ translate('If any product has a discount or exists in another deal, it will be replaced.') }}
                </div>

                <div class="form-group mb-0 text-right">
                    <button type="submit" class="btn btn-primary">{{ translate('Save') }}</button>
                </div>
              </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function() {
            function get_discount_table() {
                var product_ids = $('#products').val();
                if (product_ids.length > 0) {
                    $.post('{{ route('today_deals.product_discount_edit') }}', {
                        _token: '{{ csrf_token() }}',
                        product_ids: product_ids,
                        today_deal_id: {{ $today_deals->id }}
                    }, function(data) {
                        $('#discount_table').html(data);
                        AIZ.plugins.fooTable();
                    });
                } else {
                    $('#discount_table').html(null);
                }
            }

            get_discount_table();

            $('#products').on('change', function() {
                get_discount_table();
            });
        });
    </script>
@endsection
