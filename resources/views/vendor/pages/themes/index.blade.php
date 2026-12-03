@extends('vendor.layouts.index', ['header' => true, 'nav' => true, 'demo' => false, 'settings' => $settings])

@section('css')
    <style>
        .vendor-template-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: end;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .vendor-template-toolbar__filters {
            display: flex;
            flex: 1 1 640px;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .vendor-template-toolbar__actions {
            flex: 0 0 auto;
        }

        .vendor-template-card {
            cursor: pointer;
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .vendor-template-card.is-selected {
            border-color: #206bc4;
            box-shadow: 0 0 0 2px rgba(32, 107, 196, .15);
            transform: translateY(-2px);
        }

        .vendor-template-card.is-disabled {
            opacity: .55;
        }

        [data-template-item].is-hidden {
            display: none;
        }

        @media (max-width: 767.98px) {
            .vendor-template-toolbar__filters > div,
            .vendor-template-toolbar__actions {
                width: 100%;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $selectionLimit = $maxSelectable ?? 5;
        $themeCategories = $themes
            ->map(function ($theme) {
                $parts = preg_split('/\s+/', trim($theme->theme_name));

                return $parts[0] ?? __('Other');
            })
            ->filter()
            ->unique()
            ->sort()
            ->values();
    @endphp

    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="page-pretitle">{{ __('Vendor Templates') }}</div>
                        <h2 class="page-title">{{ __('Choose up to :count vCard Templates', ['count' => $selectionLimit]) }}</h2>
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

                <form action="{{ route('vendor.themes.update') }}" method="POST" id="vendor-theme-form">
                    @csrf
                    <div class="vendor-template-toolbar">
                        <div class="vendor-template-toolbar__filters">
                            <div>
                                <label class="form-label" for="template-search">{{ __('Search templates') }}</label>
                                <input
                                    type="text"
                                    id="template-search"
                                    class="form-control"
                                    placeholder="{{ __('Search by template name') }}"
                                >
                            </div>
                            <div>
                                <label class="form-label" for="template-category-filter">{{ __('Category') }}</label>
                                <select id="template-category-filter" class="form-select">
                                    <option value="all">{{ __('All Categories') }}</option>
                                    @foreach ($themeCategories as $category)
                                        <option value="{{ strtolower($category) }}">{{ $category }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="vendor-template-toolbar__actions">
                            <button type="submit" class="btn btn-primary w-100">{{ __('Save Selected Templates') }}</button>
                        </div>
                    </div>

                    <div class="alert alert-info" id="selected-template-counter" data-max="{{ $selectionLimit }}">
                        {{ __('Selected templates') }}: <span id="selected-template-count">{{ count($selectedThemeIds) }}</span>/{{ $selectionLimit }}
                    </div>
                    <p class="text-secondary">{{ __('Choose up to :count templates, then click save. Only saved templates can be used in your vendor flow.', ['count' => $selectionLimit]) }}</p>
                    <div class="row row-cards">
                        @foreach ($themes as $theme)
                            @php
                                $themeParts = preg_split('/\s+/', trim($theme->theme_name));
                                $themeCategory = strtolower($themeParts[0] ?? 'other');
                            @endphp

                            <div
                                class="col-md-6 col-xl-3"
                                data-template-item
                                data-template-name="{{ strtolower($theme->theme_name) }}"
                                data-template-category="{{ $themeCategory }}"
                            >
                                <label class="card h-100 vendor-template-card {{ in_array($theme->theme_id, $selectedThemeIds) ? 'is-selected' : '' }}"
                                    data-template-card>
                                    <div class="card-body">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input vendor-template-checkbox" type="checkbox" name="theme_ids[]"
                                                value="{{ $theme->theme_id }}"
                                                {{ in_array($theme->theme_id, $selectedThemeIds) ? 'checked' : '' }}>
                                        </div>
                                        <img src="{{ asset('img/vCards/' . $theme->theme_thumbnail) }}" alt="{{ $theme->theme_name }}"
                                            class="img-fluid rounded mb-3">
                                        <div class="fw-bold">{{ $theme->theme_name }}</div>
                                        <div class="text-secondary mb-2">{{ __('Default Theme Price') }}: {{ number_format((float) $theme->theme_price, 2) }}</div>
                                        <div>
                                            <label class="form-label">{{ __('Your Selling Price') }}</label>
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                class="form-control vendor-template-price"
                                                name="template_prices[{{ $theme->theme_id }}]"
                                                value="{{ old('template_prices.' . $theme->theme_id, optional($selectedSelections->get($theme->theme_id))->template_price ?? $theme->theme_price) }}"
                                                data-price-input>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <div class="alert alert-warning mt-4 d-none" id="no-template-results">
                        {{ __('No templates match your search or selected category.') }}
                    </div>
                </form>
            </div>
        </div>
        @include('vendor.includes.footer')
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const maxSelected = Number(document.getElementById('selected-template-counter')?.dataset.max || 0);
            const checkboxes = Array.from(document.querySelectorAll('.vendor-template-checkbox'));
            const countNode = document.getElementById('selected-template-count');
            const searchInput = document.getElementById('template-search');
            const categoryFilter = document.getElementById('template-category-filter');
            const templateItems = Array.from(document.querySelectorAll('[data-template-item]'));
            const noResultsNode = document.getElementById('no-template-results');

            function syncTemplateState() {
                const checked = checkboxes.filter(checkbox => checkbox.checked);
                countNode.textContent = checked.length;

                checkboxes.forEach((checkbox) => {
                    const card = checkbox.closest('[data-template-card]');
                    const priceInput = card ? card.querySelector('[data-price-input]') : null;
                    if (card) {
                        card.classList.toggle('is-selected', checkbox.checked);
                    }

                    const shouldDisable = !checkbox.checked && checked.length >= maxSelected;
                    checkbox.disabled = shouldDisable;
                    if (priceInput) {
                        priceInput.disabled = !checkbox.checked;
                    }

                    if (card) {
                        card.classList.toggle('is-disabled', shouldDisable);
                    }
                });
            }

            function filterTemplates() {
                const searchValue = (searchInput.value || '').trim().toLowerCase();
                const categoryValue = categoryFilter.value;
                let visibleCount = 0;

                templateItems.forEach((item) => {
                    const name = item.dataset.templateName || '';
                    const category = item.dataset.templateCategory || '';
                    const matchesSearch = !searchValue || name.includes(searchValue);
                    const matchesCategory = categoryValue === 'all' || category === categoryValue;
                    const isVisible = matchesSearch && matchesCategory;

                    item.classList.toggle('is-hidden', !isVisible);

                    if (isVisible) {
                        visibleCount += 1;
                    }
                });

                noResultsNode.classList.toggle('d-none', visibleCount !== 0);
            }

            checkboxes.forEach((checkbox) => {
                checkbox.addEventListener('change', function () {
                    const checked = checkboxes.filter(item => item.checked);

                    if (checked.length > maxSelected) {
                        this.checked = false;
                        alert(`You can select only ${maxSelected} templates.`);
                    }

                    syncTemplateState();
                });
            });

            searchInput.addEventListener('input', filterTemplates);
            categoryFilter.addEventListener('change', filterTemplates);

            syncTemplateState();
            filterTemplates();
        });
    </script>
@endsection
