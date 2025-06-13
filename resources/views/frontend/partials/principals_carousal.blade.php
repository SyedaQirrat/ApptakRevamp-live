<style>
    .principal-image-container {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 10px;
    }

    .principal-name {
        font-size: 12px;
        color: #f26522;
    }

    .rounded-circle {
        border-radius: 50% !important;
    }

    .img {

        border-style: groove;
        border-color: #fffdfa4f;
    }

    .carousel-box {
        margin-top: 15px;
        margin-bottom: 15px;
    }

    .carouselCon::before,
    
    .carouselCon::after {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        width: 120px;
        pointer-events: none;
        z-index: 1;
    }

    .carouselCon::before {
        left: 0;
        background: linear-gradient(to right, white, transparent);
    }

    .carouselCon::after {
        right: 0;
        background: linear-gradient(to left, white, transparent);
    }
</style>

<div id="section_principals">
    <section class="mb-4">
        <div class="container">
            <div class="px-2 py-4 px-md-4 py-md-3 bg-white shadow-sm rounded">
                <div class="d-flex mb-3 align-items-baseline border-bottom">
                    <h3 class="h5 fw-700 mb-0">
                        <span class="border-bottom border-primary border-width-2 pb-3 d-inline-block">
                            {{ translate('Manufacturer') }}
                        </span>
                    </h3>
                    <a href="{{ route('principals.all') }}"
                        class="ml-auto mr-0 btn btn-primary btn-sm shadow-md">{{ translate('View Manufacturer') }}</a>
                </div>
                <div class="aiz-carousel carouselCon gutters-10 half-outside-arrow" data-items="6" data-xl-items="6"
                    data-lg-items="5" data-md-items="4" data-sm-items="3" data-xs-items="2" data-arrows='true'
                    data-rows="2" data-autoplay="true" data-autoplay-speed="0" data-speed="3000" data-swipe="true"
                    data-css-ease="linear" data-pause-on-hover="true" data-infinite="true">
                    @foreach (\App\Models\Principal::where('image','!=',null)->where('image','!=','')->get() as $principal)
                        <div class="carousel-box text-center">
                            <a href="{{ route('products.principal', $principal->slug) }}">
                                <div class="principal-image-container mt-2 mb-2">
                                    <img src="{{ uploaded_asset($principal->image) }}" alt="{{ $principal->name }}"
                                        class="img-fluid rounded-circle img"
                                        style="width: 130px; height: 130px; object-fit: scale-down;">
                                </div>

                                <div class="principal-name">
                                    <span class="d-block">{{ $principal->name }}</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    AIZ.plugins.slickCarousel();
</script>