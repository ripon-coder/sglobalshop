<a href="{{ route('wishlists.index') }}" class="d-flex align-items-center text-reset link-light" data-toggle="tooltip" data-title="Wishlist" data-placement="bottom">
    <span class="fw-icon-wrap"><i class="fas fa-heart fa-la-2x"></i></span>
    <span class="flex-grow-1 ml-1">
        @if(Auth::check())
            <span class="badge badge-primary badge-inline badge-pill">{{ count(Auth::user()->wishlists)}}</span>
        @else
            <span class="badge badge-primary badge-inline badge-pill">0</span>
        @endif
        {{-- <span class="nav-box-text d-none d-xl-block opacity-70">{{translate('Wishlist')}}</span> --}}
    </span>
</a>
