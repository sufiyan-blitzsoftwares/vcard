@extends('vendor.layouts.index', ['header' => true, 'nav' => true, 'demo' => false, 'settings' => $settings])

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="page-pretitle">{{ __('Vendor Sales') }}</div>
                        <h2 class="page-title">{{ __('Template Sales') }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-body">
            <div class="container-fluid">
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>{{ __('Sale ID') }}</th>
                                    <th>{{ __('Template') }}</th>
                                    <th>{{ __('Buyer Source') }}</th>
                                    <th>{{ __('Gross') }}</th>
                                    <th>{{ __('Vendor Share') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Sold At') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($sales as $sale)
                                    <tr>
                                        <td>{{ $sale->vendor_sale_id }}</td>
                                        <td>{{ optional($sale->theme)->theme_name ?? $sale->theme_id }}</td>
                                        <td>{{ $sale->sale_source }}</td>
                                        <td>{{ number_format((float) $sale->gross_amount, 2) }}</td>
                                        <td>{{ number_format((float) $sale->vendor_amount, 2) }}</td>
                                        <td><span class="badge bg-success">{{ ucfirst($sale->sale_status) }}</span></td>
                                        <td>{{ formatDateForUser($sale->sold_at) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-secondary">{{ __('No vendor sales recorded yet.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @include('vendor.includes.footer')
    </div>
@endsection
