<a href="{{ route('compare') }}" class="d-flex flex-column align-items-center text-reset">
    <div class="position-relative">
        <i class="las la-exchange-alt la-2x opacity-80"></i>
        @if(Session::has('compare'))
            <span class="position-absolute top-0 left-100 translate-middle badge badge-primary badge-inline badge-pill">{{ count(Session::get('compare'))}}</span>
        @else
            <span class="position-absolute top-0 left-100 translate-middle badge badge-primary badge-inline badge-pill">0</span>
        @endif
    </div>
    <span class="nav-box-text d-none d-xl-block opacity-70 mt-1">{{translate('Compare')}}</span>
</a>