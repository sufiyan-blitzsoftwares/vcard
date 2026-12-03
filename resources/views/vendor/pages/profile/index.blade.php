@extends('vendor.layouts.index', ['header' => true, 'nav' => true, 'demo' => false, 'settings' => $settings])

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="page-pretitle">{{ __('Vendor Details') }}</div>
                        <h2 class="page-title">{{ __('Vendor Profile') }}</h2>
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
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('vendor.profile.update') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Vendor User ID') }}</label>
                                        <input type="text" class="form-control" value="{{ $vendor->vendor_user_id }}" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Vendor Code') }}</label>
                                        <input type="text" class="form-control" value="{{ $vendor->vendor_code }}" disabled>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Public Template Store URL') }}</label>
                                        <input type="text" class="form-control" value="{{ route('vendor.public.templates', $vendor->vendor_code) }}" readonly>
                                        <small class="text-secondary">{{ __('Share this URL with users so they can view this vendor template store.') }}</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Company Name') }}</label>
                                        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $vendor->company_name) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Contact Email') }}</label>
                                        <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $vendor->contact_email) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Contact Phone') }}</label>
                                        <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $vendor->contact_phone) }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Business Address') }}</label>
                                        <textarea name="business_address" class="form-control" rows="3">{{ old('business_address', $vendor->business_address) }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('About Vendor') }}</label>
                                        <textarea name="about" class="form-control" rows="5">{{ old('about', $vendor->about) }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">{{ __('Update Vendor Profile') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @include('vendor.includes.footer')
    </div>
@endsection
