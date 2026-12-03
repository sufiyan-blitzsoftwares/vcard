@extends('vendor.layouts.index', ['header' => true, 'nav' => true, 'demo' => false, 'settings' => $settings])

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="page-pretitle">{{ __('Vendor Cards') }}</div>
                        <h2 class="page-title">{{ __('Create Vendor Card') }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-body">
            <div class="container-fluid">
                @if (session('failed'))
                    <div class="alert alert-danger">{{ session('failed') }}</div>
                @endif
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('vendor.cards.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="business">
                            <input type="hidden" name="card_lang" value="en">
                            <input type="hidden" name="cover_type" value="photo">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Template') }}</label>
                                        <select name="theme_id" class="form-select" required>
                                            @foreach ($themes as $theme)
                                                <option value="{{ $theme->theme_id }}">
                                                    {{ $theme->theme_name }} ({{ number_format((float) $theme->theme_price, 2) }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Personalized Link') }}</label>
                                        <input type="text" name="link" class="form-control" value="{{ old('link') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Card Title') }}</label>
                                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Subtitle') }}</label>
                                        <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Description') }}</label>
                                        <textarea name="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Logo Path') }}</label>
                                        <input type="text" name="logo" class="form-control" value="{{ old('logo', 'images/default-profile.png') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Cover Path') }}</label>
                                        <input type="text" name="cover" class="form-control" value="{{ old('cover') }}">
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">{{ __('Create Vendor Card') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @include('vendor.includes.footer')
    </div>
@endsection
