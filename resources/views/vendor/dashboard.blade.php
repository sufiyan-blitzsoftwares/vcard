


@extends('vendor.layouts.index', ['header' => true, 'nav' => true, 'demo' => false, 'settings' => $settings])

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="page-pretitle">{{ __('Vendor Overview') }}</div>
                        <h2 class="page-title">{{ __('Vendor Dashboard') }}</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        @if ($vendor->status == 1)
                        <a href="{{ route('vendor.cards.create') }}" class="btn btn-primary">{{ __('Create Vendor Card') }}</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-fluid">
                @if (session('failed'))
                    <div class="alert alert-danger">{{ session('failed') }}</div>
                @endif
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($vendor->status == 0)
                    <div class="alert alert-warning">
                        <div class="fw-bold mb-1">{{ __('Your vendor account is waiting for admin approval.') }}</div>
                        <div>{{ __('You can view your vendor details here, but template selection and vendor card features will be available only after the admin approves your account and assigns your plan/template limit.') }}</div>
                    </div>
                @endif

                <div class="row row-cards">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-secondary text-uppercase">{{ __('Selected Templates') }}</div>
                                <div class="display-6 fw-bold">{{ $stats['selected_theme_count'] }}</div>
                                @if ($vendor->status == 1)
                                    <a href="{{ route('vendor.themes') }}">{{ __('Manage templates') }}</a>
                                @else
                                    <span class="text-secondary">{{ __('Available after approval') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-secondary text-uppercase">{{ __('Assigned Plan') }}</div>
                                <div class="display-6 fw-bold">{{ optional($assignedPlan)->plan_name ?? __('No Plan') }}</div>
                                @if ($assignedPlan)
                                    <span class="text-secondary">{{ __('Plan assigned by admin') }}</span>
                                @else
                                    <span class="text-secondary">{{ __('No vendor plan assigned yet') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-secondary text-uppercase">{{ __('Templates Sold') }}</div>
                                <div class="display-6 fw-bold">{{ $stats['sold_template_count'] }}</div>
                                <a href="{{ route('vendor.sales') }}">{{ __('View sales') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-secondary text-uppercase">{{ __('Top Sold Template') }}</div>
                                <div class="fw-bold fs-3">{{ $stats['top_sold_template_name'] }}</div>
                                <span class="text-secondary">{{ __('Sales') }}: {{ $stats['top_sold_template_count'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-secondary text-uppercase">{{ __('Gross Sales') }}</div>
                                <div class="display-6 fw-bold">{{ number_format($stats['gross_sales'], 2) }}</div>
                                <span class="text-secondary">{{ __('Theme sale value') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row row-cards mt-2">
                    <div class="col-lg-7">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('Selected Vendor Templates') }}</h3>
                            </div>
                            <div class="card-body">
                                @if ($selectedThemes->isEmpty())
                                    <div class="alert alert-warning mb-0">
                                        {{ __('No templates selected yet. Choose up to :count templates to start selling.', ['count' => (int) ($vendor->theme_limit ?? 0)]) }}
                                    </div>
                                @else
                                    <div class="row">
                                        @foreach ($selectedThemes as $selection)
                                            <div class="col-md-6 col-xl-4 mb-3">
                                                <div class="card h-100">
                                                    <div class="card-body">
                                                        <img src="{{ asset('img/vCards/' . $selection->theme->theme_thumbnail) }}"
                                                            alt="{{ $selection->theme->theme_name }}"
                                                            class="img-fluid rounded mb-3">
                                                        <div class="fw-bold">{{ $selection->theme->theme_name }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('Top Performing Templates') }}</h3>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Template') }}</th>
                                            <th>{{ __('Sales') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($themePerformance->take(5) as $item)
                                            <tr>
                                                <td>{{ $item['theme_name'] }}</td>
                                                <td>{{ $item['sales_count'] }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-secondary">{{ __('No sales recorded yet.') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row row-cards mt-2">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('Recent Vendor Sales') }}</h3>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Card') }}</th>
                                            <th>{{ __('Template') }}</th>
                                            <th>{{ __('Gross') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($sales->take(8) as $sale)
                                            <tr>
                                                <td>{{ optional($sale->businessCard)->title ?? '-' }}</td>
                                                <td>{{ optional($sale->theme)->theme_name ?? $sale->theme_id }}</td>
                                                <td>{{ number_format((float) $sale->gross_amount, 2) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-secondary">{{ __('No template sales yet.') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('Vendor Details') }}</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-2"><strong>{{ __('Vendor ID') }}:</strong> {{ $vendor->vendor_user_id }}</div>
                                <div class="mb-2"><strong>{{ __('Vendor Code') }}:</strong> {{ $vendor->vendor_code }}</div>
                                <div class="mb-2"><strong>{{ __('Approval Status') }}:</strong> {{ $vendor->status == 1 ? __('Approved') : __('Pending Approval') }}</div>
                                <div class="mb-2"><strong>{{ __('Assigned Plan') }}:</strong> {{ optional($assignedPlan)->plan_name ?? __('No Plan') }}</div>
                                <div class="mb-2"><strong>{{ __('Template Selection Limit') }}:</strong> {{ (int) ($vendor->theme_limit ?? 0) }}</div>
                                <div class="mb-2"><strong>{{ __('Vendor Name') }}:</strong> {{ auth()->user()->name }}</div>
                                <div class="mb-2"><strong>{{ __('Email') }}:</strong> {{ $vendor->contact_email ?: auth()->user()->email }}</div>
                                <div class="mb-2"><strong>{{ __('Phone') }}:</strong> {{ $vendor->contact_phone ?: '-' }}</div>
                                <div class="mb-2"><strong>{{ __('Vendor Cards') }}:</strong> {{ $stats['vendor_card_count'] }}</div>
                                <a href="{{ route('vendor.profile') }}" class="btn btn-outline-primary btn-sm mt-2">{{ __('Edit Vendor Profile') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('vendor.includes.footer')
    </div>
@endsection
