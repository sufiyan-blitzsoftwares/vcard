<aside class="navbar navbar-vertical navbar-expand-lg d-print-none" data-bs-theme="dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
            aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="navbar-brand navbar-brand-autodark">
            <a href="{{ route('vendor.dashboard') }}" class="text-white text-decoration-none fw-bold">
                {{ $settings->site_name }}
            </a>
        </div>
        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav bg-dark m-0 p-3 p-lg-0 overflow-y-auto">
                <li class="nav-item {{ request()->routeIs('vendor.dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('vendor.dashboard') }}">
                        <span class="nav-link-title">{{ __('Dashboard') }}</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.themes') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('vendor.themes') }}">
                        <span class="nav-link-title">{{ __('My Templates') }}</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.cards') || request()->routeIs('vendor.cards.create') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('vendor.cards') }}">
                        <span class="nav-link-title">{{ __('Vendor Cards') }}</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.sales') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('vendor.sales') }}">
                        <span class="nav-link-title">{{ __('Sales') }}</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('vendor.profile') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('vendor.profile') }}">
                        <span class="nav-link-title">{{ __('Vendor Profile') }}</span>
                    </a>
                </li>
                  <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                            <span class="nav-link-title">{{ __('Logout') }}</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</aside>
