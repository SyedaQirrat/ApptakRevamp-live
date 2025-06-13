@extends('frontend.layouts.app')

@section('content')
<style>
     .container nav{
        max-width:100%;
        margin:0 auto;
        }
    @media (max-width:400px) {
  
        .pagination .page-link, .page-item.disabled .page-link {
            min-width: 25px;
            min-height: 25px;
            line-height: 25px;
            font-size: 0.8rem;
        }
    }
</style>
    <section class="mb-4 pt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 text-lg-left text-center">
                    <h1 class="fw-600 h4" style="color:var(--primary)">{{ translate('Manufacturer') }}</h1>
                </div>
                <div class="col-lg-6">
                    <ul class="breadcrumb justify-content-center justify-content-lg-end bg-transparent p-0">
                        <li class="breadcrumb-item opacity-50">
                            <a class="text-reset" href="{{ route('home') }}">{{ translate('Home') }}</a>
                        </li>
                        <li class="text-dark fw-600 breadcrumb-item">
                            <a class="text-reset" href="{{ route('principals.all') }}">{{ translate('Manufacturer') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <section class="mb-4">
    <div class="container">
        <div class="rounded bg-white px-3 pt-3 shadow-sm">
            <div class="row row-cols-xxl-6 row-cols-xl-5 row-cols-lg-4 row-cols-md-3 row-cols-2 gutters-10">
            @foreach ($principals = \App\Models\Principal::where('featured','1')->paginate(40) as $principal)
            <div class="col text-center">
                        <a href="{{ route('products.principal', $principal->slug) }}"
                            class="d-block border-light hov-shadow-md mb-3 rounded border p-3">
                            <img src="{{ uploaded_asset($principal->image) }}" class="lazyload h-70px mw-100 mx-auto"
                                alt="{{ $principal->name }}">
                                <div class="mt-2">
                                    {{ $principal->name }}
                                </div>
                        </a>
                    </div>
                @endforeach
                <br><br>
                {{ $principals->onEachSide(0)->links() }}
            </div>
        </div>
    </div>
</section>
@endsection
