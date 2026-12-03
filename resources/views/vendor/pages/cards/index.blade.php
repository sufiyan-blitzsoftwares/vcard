@extends('vendor.layouts.index', ['header' => true, 'nav' => true, 'demo' => false, 'settings' => $settings])

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="page-pretitle">{{ __('Vendor Cards') }}</div>
                        <h2 class="page-title">{{ __('Manage Vendor Cards') }}</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <a href="{{ route('vendor.cards.create') }}" class="btn btn-primary">{{ __('Create Vendor Card') }}</a>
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
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>{{ __('Title') }}</th>
                                    <th>{{ __('Template') }}</th>
                                    <th>{{ __('Link') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Created') }}</th>
                                    <th class="text-end">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($cards as $card)
                                    <tr>
                                        <td>{{ $card->title }}</td>
                                        <td>{{ optional($card->theme)->theme_name ?? $card->theme_id }}</td>
                                        <td>/{{ $card->card_url }}</td>
                                        <td>
                                            <span class="badge {{ $card->card_status === 'activated' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ ucfirst($card->card_status) }}
                                            </span>
                                        </td>
                                        <td>{{ formatDateForUser($card->created_at) }}</td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-2">
                                                <form action="{{ route('vendor.cards.toggle', $card->card_id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                                        {{ $card->card_status === 'activated' ? __('Disable') : __('Enable') }}
                                                    </button>
                                                </form>
                                                <form action="{{ route('vendor.cards.delete', $card->card_id) }}" method="POST" onsubmit="return confirm('{{ __('Delete this vendor card?') }}')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('Delete') }}</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-secondary">{{ __('No vendor cards created yet.') }}</td>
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
