<a href="{{ route('wishlists.index') }}" class="d-flex flex-column align-items-center text-reset">
    <div class="position-relative">
        <i class="la la-heart la-2x opacity-80"></i>
        @if(Auth::check())
            <span class="position-absolute top-0 left-100 translate-middle badge badge-primary badge-inline badge-pill">{{ count(Auth::user()->wishlists)}}</span>
        @else
            <span class="position-absolute top-0 left-100 translate-middle badge badge-primary badge-inline badge-pill">0</span>
        @endif
    </div>
    <span class="nav-box-text d-none d-xl-block opacity-70 mt-1">{{translate('Wishlist')}}</span>
</a>
