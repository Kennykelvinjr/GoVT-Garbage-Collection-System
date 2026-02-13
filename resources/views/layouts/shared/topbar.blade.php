<div
    class="navbar navbar-expand-lg navbar-static border-bottom">
    <div class="container-fluid">
        <div class="d-flex d-lg-none me-2">
            <button type="button" class="navbar-toggler sidebar-mobile-main-toggle rounded-pill">
                <i class="ph-list"></i>
            </button>
        </div>

        <div class="navbar-brand flex-1 flex-lg-0">
            <a href="#" class="d-inline-flex align-items-center">
                <img src="{{ asset('img/erp-01.png') }}" alt="{{ config('app.name') }}">
            </a>
        </div>

        @include('layouts.shared.topbar.hstack')
    </div>
</div>
