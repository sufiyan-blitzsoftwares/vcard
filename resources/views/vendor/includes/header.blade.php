<header class="navbar navbar-expand-md d-none d-lg-flex d-print-none">
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between w-100">
            <div>
                <span class="text-secondary">{{ __('Vendor Workspace') }}</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('vendor.profile') }}" class="btn btn-outline-primary btn-sm">{{ __('Profile') }}</a>
                <form id="vendor-logout-form" action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">{{ __('Logout') }}</button>
                </form>
            </div>
        </div>
    </div>
</header>
