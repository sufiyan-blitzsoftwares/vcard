<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $vendor->company_name ?: optional($vendor->user)->name }} - {{ __('Vendor Templates') }}</title>
    <link href="{{ asset('css/tabler.min.css') }}" rel="stylesheet" />
</head>
<body>
    <div class="page">
        <div class="page-wrapper">
            <div class="page-header d-print-none">
                <div class="container-xl">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="page-pretitle">{{ __('Vendor Template Store') }}</div>
                            <h2 class="page-title">{{ $vendor->company_name ?: optional($vendor->user)->name }}</h2>
                            <div class="text-secondary">{{ __('Choose a template from this vendor and continue through this vendor store.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="page-body">
                <div class="container-xl">
                    <div class="row row-cards">
                        @forelse ($templates as $selection)
                            <div class="col-md-6 col-xl-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <img src="{{ asset('img/vCards/' . $selection->theme->theme_thumbnail) }}"
                                            alt="{{ $selection->theme->theme_name }}"
                                            class="img-fluid rounded mb-3">
                                        <div class="fw-bold">{{ $selection->theme->theme_name }}</div>
                                        <a href="{{ route('vendor.public.buy', $selection->selection_id) }}" class="btn btn-primary w-100">
                                            {{ __('Buy Through This Vendor') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-warning">{{ __('This vendor has not selected any templates yet.') }}</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
