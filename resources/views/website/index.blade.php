@extends('layouts.index', ['nav' => true, 'banner' => true, 'footer' => true, 'cookie' => true, 'setting' => true,
'config' => $config])

{{-- Custom CSS --}}
@section('custom-script')
<link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

<script src="{{ asset('js/swiper-bundle.min.js') }}"></script>
<style>
.backdrop-blur-2xl {
    backdrop-filter: blur(48px);
}

.rounded-2xl {
    border-radius: 1rem;
}

.vendor-plan-shell {
    position: relative;
    overflow: hidden;
    background:
        radial-gradient(circle at top left, rgba(59, 130, 246, 0.15), transparent 28%),
        radial-gradient(circle at bottom right, rgba(245, 158, 11, 0.14), transparent 24%),
        linear-gradient(135deg, #f8fbff 0%, #ffffff 48%, #fffaf1 100%);
}

.vendor-plan-shell::before,
.vendor-plan-shell::after {
    content: "";
    position: absolute;
    border-radius: 9999px;
    pointer-events: none;
}

.vendor-plan-shell::before {
    width: 16rem;
    height: 16rem;
    top: -6rem;
    right: -5rem;
    background: rgba(255, 255, 255, 0.75);
    filter: blur(28px);
}

.vendor-plan-shell::after {
    width: 10rem;
    height: 10rem;
    left: -2rem;
    bottom: -2rem;
    background: rgba(255, 255, 255, 0.55);
    filter: blur(18px);
}

.vendor-plan-badge {
    letter-spacing: 0.14em;
}

.vendor-plan-strip {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1.5rem;
}

.vendor-plan-card {
    position: relative;
    min-height: 100%;
    overflow: hidden;
    border-radius: 1.75rem;
    transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
}

.vendor-plan-card:hover {
    transform: translateY(-8px);
}

.vendor-plan-card::before {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: inherit;
    pointer-events: none;
}

.vendor-plan-card-basic {
    background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    border: 1px solid rgba(203, 213, 225, 0.85);
    box-shadow: 0 24px 50px rgba(148, 163, 184, 0.18);
}

.vendor-plan-card-basic::before {
    background: radial-gradient(circle at top right, rgba(59, 130, 246, 0.10), transparent 30%);
}

.vendor-plan-card-growth {
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    border: 1px solid rgba(203, 213, 225, 0.85);
    box-shadow: 0 24px 50px rgba(148, 163, 184, 0.18);
}

.vendor-plan-card-growth::before {
    background: radial-gradient(circle at top right, rgba(96, 165, 250, 0.10), transparent 28%);
}

.vendor-plan-card-premium {
    background: linear-gradient(180deg, #eff6ff 0%, #dbeafe 100%);
    border: 1px solid rgba(191, 219, 254, 0.85);
    box-shadow: 0 24px 56px rgba(191, 219, 254, 0.22);
}

.vendor-plan-card-premium::before {
    background:
        radial-gradient(circle at top right, rgba(59, 130, 246, 0.12), transparent 28%),
        radial-gradient(circle at bottom left, rgba(191, 219, 254, 0.20), transparent 32%);
}

.vendor-plan-card-inner {
    position: relative;
    z-index: 1;
}

.vendor-plan-price-note {
    font-size: 0.72rem;
    letter-spacing: 0.16em;
}

.vendor-plan-feature li + li {
    margin-top: 0.95rem;
}

.vendor-plan-chip {
    backdrop-filter: blur(10px);
}

.vendor-plan-mobile-note {
    display: none;
}

@media (max-width: 1023px) {
    .vendor-plan-strip {
        display: flex;
        overflow-x: auto;
        gap: 1rem;
        padding-bottom: 0.75rem;
        scroll-snap-type: x mandatory;
    }

    .vendor-plan-strip::-webkit-scrollbar {
        height: 6px;
    }

    .vendor-plan-strip::-webkit-scrollbar-thumb {
        background: rgba(148, 163, 184, 0.5);
        border-radius: 9999px;
    }

    .vendor-plan-strip > * {
        min-width: 85%;
        scroll-snap-align: start;
    }

    .vendor-plan-mobile-note {
        display: block;
    }
}

@media (max-width: 640px) {
    .vendor-plan-strip > * {
        min-width: 92%;
    }
}
</style>
@endsection

@section('content')
{{-- Theme slider enabled --}}
@if ($config[87]->config_value == '1')
{{-- Available vcard themes --}}
@include('website.includes.available-vcard-themes')
@endif

{{-- How to works --}}
<section class="pt-32 pb-12 overflow-hidden" id="how-it-works">
    <div class="container mx-auto px-4">
        <p class="mb-5 font-heading font-semibold text-xs text-gray-400 text-center uppercase tracking-px">
            {{ __($homePage[6]->section_content) }}</p>
        <h2 class="mb-7 font-heading font-semibold text-6xl sm:text-7xl text-gray-900 text-center">
            {{ __($homePage[7]->section_content) }}</h2>
        <p class="mb-20 font-heading font-semibold text-xs text-gray-400 text-center uppercase tracking-px">
            {{ __($homePage[8]->section_content) }}</p>
        <div class="flex flex-wrap -m-4">
            <div class="w-full md:w-1/3 p-4 mb-3">
                <div class="md:max-w-xs mx-auto text-center">
                    <i
                        class="ti ti-album p-3 rounded-lg bg-{{ $config[11]->config_value }}-100 text-{{ $config[11]->config_value }}-600"></i>
                    <h2 class="font-heading font-medium text-xl text-gray-900 mt-8 mb-2">
                        {{ __($homePage[12]->section_content) }}</h2>
                    <p class="text-gray-500 leading-loose">{{ __($homePage[13]->section_content) }}</p>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-4 mb-3">
                <div class="md:max-w-xs mx-auto text-center">
                    <i
                        class="ti ti-shopping-cart p-3 rounded-lg bg-{{ $config[11]->config_value }}-100 text-{{ $config[11]->config_value }}-600"></i>
                    <h2 class="font-heading font-medium text-xl text-gray-900 mt-8 mb-2">
                        {{ __($homePage[14]->section_content) }}</h2>
                    <p class="text-gray-500 leading-loose">{{ __($homePage[15]->section_content) }}</p>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-4 mb-3">
                <div class="md:max-w-xs mx-auto text-center">
                    <i
                        class="ti ti-id p-3 rounded-lg bg-{{ $config[11]->config_value }}-100 text-{{ $config[11]->config_value }}-600"></i>
                    <h2 class="font-heading font-medium text-xl text-gray-900 mt-8 mb-2">
                        {{ __($homePage[16]->section_content) }}</h2>
                    <p class="text-gray-500 leading-loose">{{ __($homePage[17]->section_content) }}</p>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-4">
                <div class="md:max-w-xs mx-auto text-center">
                    <i
                        class="ti ti-users-group p-3 rounded-lg bg-{{ $config[11]->config_value }}-100 text-{{ $config[11]->config_value }}-600"></i>
                    <h2 class="font-heading font-medium text-xl text-gray-900 mt-8 mb-2">
                        {{ __('Contact Information') }}
                    </h2>
                    <p class="text-gray-500 leading-loose">{{ __($homePage[9]->section_content) }}</p>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-4">
                <div class="md:max-w-xs mx-auto text-center">
                    <i
                        class="ti ti-social p-3 rounded-lg bg-{{ $config[11]->config_value }}-100 text-{{ $config[11]->config_value }}-600"></i>
                    <h2 class="font-heading font-medium text-xl text-gray-900 mt-8 mb-2">
                        {{ __($homePage[10]->section_content) }}</h2>
                    <p class="text-gray-500 leading-loose">{{ __($homePage[11]->section_content) }}</p>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-4">
                <div class="md:max-w-xs mx-auto text-center">
                    <i
                        class="ti ti-briefcase p-3 rounded-lg bg-{{ $config[11]->config_value }}-100 text-{{ $config[11]->config_value }}-600"></i>
                    <h2 class="font-heading font-medium text-xl text-gray-900 mt-8 mb-2">
                        {{ __($homePage[18]->section_content) }}</h2>
                    <p class="text-gray-500 leading-loose">{{ __($homePage[19]->section_content) }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Features --}}
<section class="relative pt-24 pb-12 lg:px-24 overflow-hidden" id="features">
    <div class="container mx-auto px-4 mb-12">
        <p class="mb-5 font-heading text-xs text-gray-600 font-semibold text-center uppercase tracking-px">
            {{ __($homePage[20]->section_content) }}</p>
        <h2 class="mb-20 max-w-2xl mx-auto font-heading font-bold text-center text-6xl sm:text-7xl text-gray-900">
            {{ __($homePage[21]->section_content) }}</h2>
        <div class="flex flex-wrap -m-7">
            <div class="w-full md:w-1/4 p-7">
                <div
                    class="h-full p-0.5 bg-gradient-to-r from-{{ $config[11]->config_value }}-400 to-{{ $config[11]->config_value }}-500 rounded-xl transform hover:-translate-y-3 transition ease-out duration-1000">
                    <div class="h-full p-8 bg-white rounded-lg">
                        <div
                            class="w-16 h-16 flex items-center justify-center rounded-full bg-green-100 shadow-md mb-6">
                            <i class="ti ti-brand-whatsapp text-3xl text-green-600"></i>
                        </div>

                        <h3 class="mt-16 mb-5 font-heading font-bold text-gray-900 text-xl">
                            {{ __($homePage[22]->section_content) }}</h3>
                        <p class="text-gray-600">{{ __($homePage[23]->section_content) }}</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/4 p-7">
                <div
                    class="h-full p-0.5 bg-gradient-to-r from-{{ $config[11]->config_value }}-400 to-{{ $config[11]->config_value }}-500 rounded-xl transform hover:-translate-y-3 transition ease-out duration-1000">
                    <div class="h-full p-8 bg-white rounded-lg">
                        <div
                            class="w-16 h-16 flex items-center justify-center rounded-full bg-purple-100 shadow-md mb-6">
                            <i class="ti ti-photo-scan text-3xl text-purple-600"></i>
                        </div>


                        <h3 class="mt-16 mb-5 font-heading font-bold text-gray-900 text-xl">
                            {{ __($homePage[24]->section_content) }}</h3>
                        <p class="text-gray-600">{{ __($homePage[25]->section_content) }}</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/4 p-7">
                <div
                    class="h-full p-0.5 bg-gradient-to-r from-{{ $config[11]->config_value }}-400 to-{{ $config[11]->config_value }}-500 rounded-xl transform hover:-translate-y-3 transition ease-out duration-1000">
                    <div class="h-full p-8 bg-white rounded-lg">
                        <div class="w-16 h-16 flex items-center justify-center rounded-full bg-blue-100 shadow-md mb-6">
                            <i class="ti ti-tools text-3xl text-blue-600"></i>
                        </div>

                        <h3 class="mt-16 mb-5 font-heading font-bold text-gray-900 text-xl">
                            {{ __($homePage[26]->section_content) }}</h3>
                        <p class="text-gray-600">{{ __($homePage[27]->section_content) }}</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/4 p-7">
                <div
                    class="h-full p-0.5 bg-gradient-to-r from-{{ $config[11]->config_value }}-400 to-{{ $config[11]->config_value }}-500 rounded-xl transform hover:-translate-y-3 transition ease-out duration-1000">
                    <div class="h-full p-8 bg-white rounded-lg">
                        <div
                            class="w-16 h-16 flex items-center justify-center rounded-full bg-indigo-100 shadow-md mb-6">
                            <i class="ti ti-credit-card text-3xl text-indigo-600"></i>
                        </div>

                        <h3 class="mt-16 mb-5 font-heading font-bold text-gray-900 text-xl">
                            {{ __($homePage[28]->section_content) }}</h3>
                        <p class="text-gray-600">{{ __($homePage[29]->section_content) }}</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/4 p-7">
                <div
                    class="h-full p-0.5 bg-gradient-to-r from-{{ $config[11]->config_value }}-400 to-{{ $config[11]->config_value }}-500 rounded-xl transform hover:-translate-y-3 transition ease-out duration-1000">
                    <div class="h-full p-8 bg-white rounded-lg">
                        <div
                            class="w-16 h-16 flex items-center justify-center rounded-full bg-orange-100 shadow-md mb-6">
                            <i class="ti ti-clock-hour-3 text-3xl text-orange-600"></i>
                        </div>

                        <h3 class="mt-16 mb-5 font-heading font-bold text-gray-900 text-xl">
                            {{ __($homePage[30]->section_content) }}</h3>
                        <p class="text-gray-600">{{ __($homePage[31]->section_content) }}</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/4 p-7">
                <div
                    class="h-full p-0.5 bg-gradient-to-r from-{{ $config[11]->config_value }}-400 to-{{ $config[11]->config_value }}-500 rounded-xl transform hover:-translate-y-3 transition ease-out duration-1000">
                    <div class="h-full p-8 bg-white rounded-lg">
                        <div class="w-16 h-16 flex items-center justify-center rounded-full bg-red-100 shadow-md mb-6">
                            <i class="ti ti-brand-youtube text-3xl text-red-600"></i>
                        </div>

                        <h3 class="mt-16 mb-5 font-heading font-bold text-gray-900 text-xl">
                            {{ __($homePage[32]->section_content) }}</h3>
                        <p class="text-gray-600">{{ __($homePage[33]->section_content) }}</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/4 p-7">
                <div
                    class="h-full p-0.5 bg-gradient-to-r from-{{ $config[11]->config_value }}-400 to-{{ $config[11]->config_value }}-500 rounded-xl transform hover:-translate-y-3 transition ease-out duration-1000">
                    <div class="h-full p-8 bg-white rounded-lg">
                        <div
                            class="w-16 h-16 flex items-center justify-center rounded-full bg-emerald-100 shadow-md mb-6">
                            <i class="ti ti-map-pin-filled text-3xl text-emerald-700"></i>
                        </div>

                        <h3 class="mt-16 mb-5 font-heading font-bold text-gray-900 text-xl">
                            {{ __($homePage[34]->section_content) }}</h3>
                        <p class="text-gray-600">{{ __($homePage[35]->section_content) }}</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/4 p-7">
                <div
                    class="h-full p-0.5 bg-gradient-to-r from-{{ $config[11]->config_value }}-400 to-{{ $config[11]->config_value }}-500 rounded-xl transform hover:-translate-y-3 transition ease-out duration-1000">
                    <div class="h-full p-8 bg-white rounded-lg">
                        <div class="w-16 h-16 flex items-center justify-center rounded-full bg-cyan-100 shadow-md mb-6">
                            <i class="ti ti-network text-3xl text-cyan-600"></i>
                        </div>

                        <h3 class="mt-16 mb-5 font-heading font-bold text-gray-900 text-xl">
                            {{ __($homePage[36]->section_content) }}</h3>
                        <p class="text-gray-600">{{ __($homePage[37]->section_content) }}</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/4 p-7">
                <div
                    class="h-full p-0.5 bg-gradient-to-r from-{{ $config[11]->config_value }}-400 to-{{ $config[11]->config_value }}-500 rounded-xl transform hover:-translate-y-3 transition ease-out duration-1000">
                    <div class="h-full p-8 bg-white rounded-lg">
                        <div
                            class="w-16 h-16 flex items-center justify-center rounded-full bg-violet-100 shadow-md mb-6">
                            <i class="ti ti-layout-dashboard text-3xl text-violet-600"></i>
                        </div>

                        <h3 class="mt-16 mb-5 font-heading font-bold text-gray-900 text-xl">
                            {{ __($homePage[38]->section_content) }}</h3>
                        <p class="text-gray-600">{{ __($homePage[39]->section_content) }}</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/4 p-7">
                <div
                    class="h-full p-0.5 bg-gradient-to-r from-{{ $config[11]->config_value }}-400 to-{{ $config[11]->config_value }}-500 rounded-xl transform hover:-translate-y-3 transition ease-out duration-1000">
                    <div class="h-full p-8 bg-white rounded-lg">
                        <div class="w-16 h-16 flex items-center justify-center rounded-full bg-pink-100 shadow-md mb-6">
                            <i class="ti ti-palette text-3xl text-pink-600"></i>
                        </div>


                        <h3 class="mt-16 mb-5 font-heading font-bold text-gray-900 text-xl">
                            {{ __($homePage[40]->section_content) }}</h3>
                        <p class="text-gray-600">{{ __($homePage[41]->section_content) }}</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/4 p-7">
                <div
                    class="h-full p-0.5 bg-gradient-to-r from-{{ $config[11]->config_value }}-400 to-{{ $config[11]->config_value }}-500 rounded-xl transform hover:-translate-y-3 transition ease-out duration-1000">
                    <div class="h-full p-8 bg-white rounded-lg">
                        <div
                            class="w-16 h-16 flex items-center justify-center rounded-full bg-yellow-100 shadow-md mb-6">
                            <i class="ti ti-bolt text-3xl text-yellow-600"></i>
                        </div>

                        <h3 class="mt-16 mb-5 font-heading font-bold text-gray-900 text-xl">
                            {{ __($homePage[42]->section_content) }}</h3>
                        <p class="text-gray-600">{{ __($homePage[43]->section_content) }}</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/4 p-7">
                <div
                    class="h-full p-0.5 bg-gradient-to-r from-{{ $config[11]->config_value }}-400 to-{{ $config[11]->config_value }}-500 rounded-xl transform hover:-translate-y-3 transition ease-out duration-1000">
                    <div class="h-full p-8 bg-white rounded-lg">
                        <div class="w-16 h-16 flex items-center justify-center rounded-full bg-sky-100 shadow-md mb-6">
                            <i class="ti ti-link text-3xl text-sky-600"></i>
                        </div>

                        <h3 class="mt-16 mb-5 font-heading font-bold text-gray-900 text-xl">
                            {{ __($homePage[44]->section_content) }}</h3>
                        <p class="text-gray-600">{{ __($homePage[45]->section_content) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Vendor / Franchise Plans --}}
<section class="py-12 pb-32 lg:px-24 overflow-hidden" id="vendor-franchise-plans">
    <div class="container mx-auto px-4">
        <div class="max-w-xl mx-auto text-center">
            <p class="text-{{ $config[11]->config_value }}-600 font-bold">
                {{ __('Vendor / Franchise Annual Plans') }}
            </p>
            <h2 class="mb-5 font-heading font-bold text-6xl sm:text-7xl text-gray-900">
                {{ __('Launch a modern vendor network') }}
            </h2>
            <p class="mb-20 font-heading text-xs text-gray-600 font-semibold uppercase tracking-px">
                {{ __('Each annual plan is designed for a different stage of growth') }}
            </p>
        </div>

        <div class="vendor-plan-shell">
            <div class="vendor-plan-strip">
                {{-- Basic Plan --}}
                <div class="vendor-plan-card vendor-plan-card-basic">
                    <div class="vendor-plan-card-inner flex flex-col h-full p-10">
                        <span class="vendor-plan-badge bg-{{ $config[11]->config_value }}-600 text-white mb-4 inline-block rounded-full py-2 px-3 text-sm font-semibold">
                            {{ __('Basic') }}
                        </span>
                        <h3 class="mb-2 font-heading font-semibold text-2xl text-black">{{ __('Start Smart') }}</h3>
                        <p class="text-gray-500 leading-relaxed text-sm mb-8">{{ __('For new vendors entering the market') }}</p>
                        <div class="mb-6 flex items-end gap-2">
                            <span class="font-heading font-bold text-5xl text-black">Rs 5,000</span>
                            <span class="text-sm text-black self-end mb-1">/{{ __('per year') }}</span>
                        </div>
                        <p class="pb-6 text-gray-600 leading-relaxed border-b border-gray-200 h-24 mb-8">
                            {{ __('A low-risk annual plan to start earning from customer subscriptions and selected vCard template sales.') }}
                        </p>
                        <ul class="my-6 space-y-3 flex-1">
                            <li class="flex items-start gap-3">
                                <i class="ti ti-check mt-1 text-green-500" style="font-size: 20px;"></i>
                                <p class="text-black">{{ __('Essential template access for vendor selling.') }}</p>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="ti ti-check mt-1 text-green-500" style="font-size: 20px;"></i>
                                <p class="text-black">{{ __('Annual subscription income opportunity.') }}</p>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="ti ti-check mt-1 text-green-500" style="font-size: 20px;"></i>
                                <p class="text-black">{{ __('Good for solo vendors and small local franchises.') }}</p>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="ti ti-check mt-1 text-green-500" style="font-size: 20px;"></i>
                                <p class="text-black">{{ __('Core tools to launch quickly.') }}</p>
                            </li>
                        </ul>
                        <div class="mt-auto">
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-block w-full text-center">
                                    <div class="px-9 py-4 rounded-md bg-black text-white font-heading font-bold hover:bg-gray-900 transition">
                                        {{ __('Become a Vendor') }}
                                    </div>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-block w-full text-center">
                                    <div class="px-9 py-4 rounded-md bg-black text-white font-heading font-bold hover:bg-gray-900 transition">
                                        {{ __('Become a Vendor') }}
                                    </div>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Growth Plus Plan --}}
                <div class="vendor-plan-card vendor-plan-card-growth">
                    <div class="vendor-plan-card-inner flex flex-col h-full p-10">
                        <span class="vendor-plan-badge bg-{{ $config[11]->config_value }}-600 text-white mb-4 inline-block rounded-full py-2 px-3 text-sm font-semibold">
                            {{ __('Growth Plus') }}
                        </span>
                        <h3 class="mb-2 font-heading font-semibold text-2xl text-slate-900">{{ __('Growth Plus') }}</h3>
                        <p class="text-slate-600 leading-relaxed text-sm mb-8">{{ __('For active vendors ready to scale faster') }}</p>
                        <div class="mb-6 flex items-end gap-2">
                            <span class="font-heading font-bold text-5xl text-slate-900">Rs 10,000</span>
                            <span class="text-sm text-slate-700 self-end mb-1">/{{ __('per year') }}</span>
                        </div>
                        <p class="pb-6 text-slate-600 leading-relaxed border-b border-slate-300 h-24 mb-8">
                            {{ __('A more powerful annual package with stronger template variety, more selling confidence, and better long-term revenue potential.') }}
                        </p>
                        <ul class="my-6 space-y-3 flex-1">
                            <li class="flex items-start gap-3">
                                <i class="ti ti-check mt-1 text-green-500" style="font-size: 20px;"></i>
                                <p class="text-slate-900">{{ __('Broader template collection to attract more customers.') }}</p>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="ti ti-check mt-1 text-green-500" style="font-size: 20px;"></i>
                                <p class="text-slate-900">{{ __('Better annual earnings from subscriptions and template sales.') }}</p>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="ti ti-check mt-1 text-green-500" style="font-size: 20px;"></i>
                                <p class="text-slate-900">{{ __('Smart option for growing franchises and serious vendors.') }}</p>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="ti ti-check mt-1 text-green-500" style="font-size: 20px;"></i>
                                <p class="text-slate-900">{{ __('Enhanced features that improve conversion and retention.') }}</p>
                            </li>
                        </ul>
                        <div class="mt-auto">
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-block w-full text-center">
                                    <div class="px-9 py-4 rounded-md bg-black text-white font-heading font-bold hover:bg-gray-900 transition">
                                        {{ __('Become a Vendor') }}
                                    </div>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-block w-full text-center">
                                    <div class="px-9 py-4 rounded-md bg-black text-white font-heading font-bold hover:bg-gray-900 transition">
                                        {{ __('Become a Vendor') }}
                                    </div>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Premium Plan --}}
                <div class="vendor-plan-card vendor-plan-card-premium">
                    <div class="vendor-plan-card-inner flex flex-col h-full p-10">
                        <span class="vendor-plan-badge bg-white text-slate-900 mb-4 inline-block rounded-full py-2 px-3 text-sm font-semibold">
                            {{ __('Most Popular') }}
                        </span>
                        <h3 class="mb-2 font-heading font-semibold text-2xl text-black">{{ __('Elite Franchise') }}</h3>
                        <p class="text-gray-500 leading-relaxed text-sm mb-8">{{ __('For maximum selection and advanced tools') }}</p>
                        <div class="mb-6 flex items-end gap-2">
                            <span class="font-heading font-bold text-5xl text-black">Rs 15,000</span>
                            <span class="text-sm text-black self-end mb-1">/{{ __('per year') }}</span>
                        </div>
                        <p class="pb-6 text-gray-600 leading-relaxed border-b border-gray-200 h-24 mb-8">
                            {{ __('The premium annual option with the highest template reach, advanced feature access, and the best positioning for serious vendor growth.') }}
                        </p>
                        <ul class="my-6 space-y-3 flex-1">
                            <li class="flex items-start gap-3">
                                <i class="ti ti-check mt-1 text-green-500" style="font-size: 20px;"></i>
                                <p class="text-black">{{ __('Maximum template selection for broader sales opportunities.') }}</p>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="ti ti-check mt-1 text-green-500" style="font-size: 20px;"></i>
                                <p class="text-black">{{ __('Advanced features built for high-growth franchise models.') }}</p>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="ti ti-check mt-1 text-green-500" style="font-size: 20px;"></i>
                                <p class="text-black">{{ __('Highest annual earning potential across all three plans.') }}</p>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="ti ti-check mt-1 text-green-500" style="font-size: 20px;"></i>
                                <p class="text-black">{{ __('Best for vendors who want scale, authority, and premium positioning.') }}</p>
                            </li>
                        </ul>
                        <div class="mt-auto">
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-block w-full text-center">
                                    <div class="px-9 py-4 rounded-md bg-{{ $config[11]->config_value }}-600 text-white font-heading font-bold hover:bg-{{ $config[11]->config_value }}-700 transition">
                                        {{ __('Become a Vendor') }}
                                    </div>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-block w-full text-center">
                                    <div class="px-9 py-4 rounded-md bg-{{ $config[11]->config_value }}-600 text-white font-heading font-bold hover:bg-{{ $config[11]->config_value }}-700 transition">
                                        {{ __('Become a Vendor') }}
                                    </div>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <p class="vendor-plan-mobile-note text-center text-xs text-gray-500 mt-6">
                {{ __('Drag to view all plans on smaller screens') }}
            </p>
        </div>
    </div>
</section>

{{-- Pricing --}}
<section class="pt-12 pb-32 lg:px-24 overflow-hidden" id="pricing">
    <div class="container mx-auto px-4">
        <div class="max-w-xl mx-auto">
            <p class="text-{{ $config[11]->config_value }}-600 font-bold text-center">
                {{ __($homePage[46]->section_content) }}</p>
            <h2 class="mb-5 font-heading font-bold text-center text-6xl sm:text-7xl text-gray-900">
                {{ __($homePage[47]->section_content) }}</h2>
            <p class="mb-20 font-heading text-xs text-gray-600 font-semibold text-center uppercase tracking-px">
                {{ __($homePage[48]->section_content) }}</p>
        </div>
        <div class="flex flex-wrap -m-3">
            {{-- Plans --}}
            @if (count($plans) > 0)
            @foreach ($plans as $plan)
            <div class="w-full md:w-1/2 xl:w-1/3 p-3">
                <div
                    class="p-10 bg-{{ $plan->recommended == 1 ? $config[11]->config_value . '-600' : 'white' }} border border-gray-200 rounded-xl">
                    <span
                        class="{{ $plan->recommended == 1 ? 'bg-gray-50 text-dark' : 'bg-' . $config[11]->config_value . '-600 text-white' }} mb-2 inline-block rounded py-1 px-2 text-sm font-semibold">{{ __($plan->plan_type == 'BOTH' ? 'VCARD & STORE' : $plan->plan_type) }}</span>
                    <h3
                        class="mb-5 font-heading font-medium text-base text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                        {{ __($plan->plan_name) }}</h3>
                    <div class="pb-6 flex">
                        <span
                            class="font-heading font-bold text-6xl sm:text-7xl text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                            {{ (int) $plan->plan_price == 0 ? __('Free') : $currency->symbol . formatCurrency((int) $plan->plan_price) }}
                        </span>

                        @if ((int) $plan->plan_price == 0 || $plan->validity == 9999)
                        <span class="text-sm text-{{ $plan->recommended == 1 ? 'white' : 'black' }} self-end">
                            {{ (int) $plan->plan_price != 0 || $plan->validity != 9999 ? '/' . __('Forever') : '' }}
                        </span>
                        @elseif ((int) $plan->plan_price != 0 && $plan->validity >= 29 && $plan->validity <= 31) <span
                            class="text-sm text-{{ $plan->recommended == 1 ? 'white' : 'black' }} self-end">
                            {{ (int) $plan->plan_price != 0 || $plan->validity != 9999 ? '/' . __('Per Month') : '' }}
                            </span>
                            @elseif ((int) $plan->plan_price != 0 && $plan->validity >= 365 && $plan->validity <= 366)
                                <span class="text-sm text-{{ $plan->recommended == 1 ? 'white' : 'black' }} self-end">
                                {{ (int) $plan->plan_price != 0 || $plan->validity != 9999 ? '/' . __('Per Year') : '' }}
                                </span>
                                @elseif ((int) $plan->plan_price != 0 && $plan->validity > 1)
                                <span class="text-sm text-{{ $plan->recommended == 1 ? 'white' : 'black' }} self-end">
                                    {{ (int) $plan->plan_price != 0 || $plan->validity != 9999 ? '/' . __('Per ') . $plan->validity . __(' Days') : '' }}
                                </span>
                                @endif
                    </div>
                    {{-- Description --}}
                    <p
                        class="pb-6 text-{{ $plan->recommended == 1 ? 'white' : 'black' }} leading-loose border-b border-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                        {{ __($plan->plan_description) }}</p>

                    <ul class="my-6">
                        {{-- Check Card type is "Both" or "VCARD" --}}
                        @if ($plan->plan_type == 'BOTH' || $plan->plan_type == 'VCARD')
                        <h3
                            class="mb-5 font-heading font-large text-base text-{{ $plan->recommended == 1 ? 'white' : $config[11]->config_value . '-600' }}">
                            {{ __('vCard Features') }}</h3>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->no_of_vcards > 0 ? 'check' : 'x') }} mr-2.5 text-{{ $plan->recommended == 1 ? 'green-500' : 'green-500' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __($plan->no_of_vcards == '999' ? 'Unlimited' : ($plan->no_of_vcards != 0 ? $plan->no_of_vcards : '')) }}
                                {{ __('vCards') }}</p>
                        </li>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->no_of_services > 0 ? 'check' : 'x') }} mr-2.5 text-{{ $plan->recommended == 1 ? 'green-500' : 'green-500' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __($plan->no_of_services == '999' ? 'Unlimited' : ($plan->no_of_services != 0 ? $plan->no_of_services : '')) }}
                                {{ __('Services') }}</p>
                        </li>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->no_of_vcard_products > 0 ? 'check' : 'x') }} mr-2.5 text-{{ $plan->recommended == 1 ? 'green-500' : 'green-500' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __($plan->no_of_vcard_products == '999' ? 'Unlimited' : ($plan->no_of_vcard_products != 0 ? $plan->no_of_vcard_products : '')) }}
                                {{ __('Products') }}</p>
                        </li>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->no_of_links > 0 ? 'check' : 'x') }} mr-2.5 text-{{ $plan->recommended == 1 ? 'green-500' : 'green-500' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __($plan->no_of_links == '999' ? 'Unlimited' : ($plan->no_of_links != 0 ? $plan->no_of_links : '')) }}
                                {{ __('Links') }}</p>
                        </li>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->no_of_payments > 0 ? 'check' : 'x') }} mr-2.5 text-{{ $plan->recommended == 1 ? 'green-500' : 'green-500' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __($plan->no_of_payments == '999' ? 'Unlimited' : ($plan->no_of_payments != 0 ? $plan->no_of_payments : '')) }}
                                {{ __('Payment Listed') }}</p>
                        </li>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->no_of_galleries > 0 ? 'check' : 'x') }} mr-2.5 text-{{ $plan->recommended == 1 ? 'green-500' : 'green-500' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __($plan->no_of_galleries == '999' ? 'Unlimited' : ($plan->no_of_galleries != 0 ? $plan->no_of_galleries : '')) }}
                                {{ __('Galleries') }}</p>
                        </li>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->no_testimonials > 0 ? 'check' : 'x') }} mr-2.5 text-{{ $plan->recommended == 1 ? 'green-500' : 'green-500' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __($plan->no_testimonials == '999' ? 'Unlimited' : ($plan->no_testimonials != 0 ? $plan->no_testimonials : '')) }}
                                {{ __('Testimonials') }}</p>
                        </li>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->business_hours == '1' ? 'check' : 'x') }} mr-2.5 text-{{ $plan->business_hours == '1' || $plan->recommended == 1 ? 'green-500' : 'gray-400' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __('Business Hours') }}</p>
                        </li>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->appointment == '1' ? 'check' : 'x') }} mr-2.5 text-{{ $plan->appointment == '1' || $plan->recommended == 1 ? 'green-500' : 'gray-400' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __('Appointments') }}</p>
                            <span
                                class="bg-green-100 text-green-800 text-xs font-medium mx-1 me-2 px-2 py-0.5 rounded dark:bg-green-900 dark:text-green-300">{{ __('New') }}</span>
                        </li>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->contact_form == '1' ? 'check' : 'x') }} mr-2.5 text-{{ $plan->contact_form == '1' || $plan->recommended == 1 ? 'green-500' : 'gray-400' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __('Contact Form') }}</p>
                        </li>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->no_of_enquires > 0 ? 'check' : 'x') }} mr-2.5 text-{{ $plan->recommended == 1 ? 'green-500' : 'green-500' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __($plan->no_of_enquires == '999' ? 'Unlimited' : ($plan->no_of_enquires != 0 ? $plan->no_of_enquires : '')) }}
                                {{ __('Enquiries') }}</p>
                        </li>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->password_protected == '1' ? 'check' : 'x') }} mr-2.5 text-{{ $plan->password_protected == '1' || $plan->recommended == 1 ? 'green-500' : 'gray-400' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __('Password Protected') }}</p>
                        </li>
                        @endif

                        {{-- Check Card type is "Both" or "STORE" --}}
                        @if ($plan->plan_type == 'BOTH' || $plan->plan_type == 'STORE')
                        <h3
                            class="mt-5 mb-5 font-heading font-large text-base text-{{ $plan->recommended == 1 ? 'white' : $config[11]->config_value . '-600' }}">
                            {{ __('Store Features') }}</h3>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->no_of_stores > 0 ? 'check' : 'x') }} mr-2.5 text-{{ $plan->recommended == 1 ? 'green-500' : 'green-500' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __($plan->no_of_stores == '999' ? 'Unlimited' : ($plan->no_of_stores != 0 ? $plan->no_of_stores : '')) }}
                                {{ __('Stores') }}</p>
                        </li>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->no_of_categories > 0 ? 'check' : 'x') }} mr-2.5 text-{{ $plan->recommended == 1 ? 'green-500' : 'green-500' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __($plan->no_of_categories == '999' ? 'Unlimited' : ($plan->no_of_categories != 0 ? $plan->no_of_categories : '')) }}
                                {{ __('Categories') }}</p>
                        </li>

                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->no_of_store_products > 0 ? 'check' : 'x') }} mr-2.5 text-{{ $plan->recommended == 1 ? 'green-500' : 'green-500' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __($plan->no_of_store_products == '999' ? 'Unlimited' : ($plan->no_of_store_products != 0 ? $plan->no_of_store_products : '')) }}
                                {{ __('Products') }}</p>
                        </li>
                        @endif

                        {{-- Additional Features --}}
                        <h3
                            class="mt-5 mb-5 font-heading font-large text-base text-{{ $plan->recommended == 1 ? 'white' : $config[11]->config_value . '-600' }}">
                            {{ __('Additional features') }}</h3>
                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->custom_domain == '1' ? 'check' : 'x') }} mr-2.5 text-{{ $plan->custom_domain == '1' || $plan->recommended == 1 ? 'green-500' : 'gray-400' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __('Custom Domain') }}</p>
                            <span
                                class="bg-green-100 text-green-800 text-xs font-medium mx-1 me-2 px-2 py-0.5 rounded dark:bg-green-900 dark:text-green-300">{{ __('New') }}</span>
                        </li>
                        {{-- NFC Card --}}
                        @if ($config[76]->config_value == '1')
                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->nfc_card == '1' ? 'check' : 'x') }} mr-2.5 text-{{ $plan->nfc_card == '1' || $plan->recommended == 1 ? 'green-500' : 'gray-400' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __('Order NFC Card') }}</p>
                            <span
                                class="bg-green-100 text-green-800 text-xs font-medium mx-1 me-2 px-2 py-0.5 rounded dark:bg-green-900 dark:text-green-300">{{ __('New') }}</span>
                        </li>
                        @endif
                        {{-- Advanced Settings --}}
                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->advanced_settings == '1' ? 'check' : 'x') }} mr-2.5 text-{{ $plan->advanced_settings == '1' || $plan->recommended == 1 ? 'green-500' : 'gray-400' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __('Advanced Settings') }}</p>
                        </li>
                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->pwa == '1' ? 'check' : 'x') }} mr-2.5 text-{{ $plan->pwa == '1' || $plan->recommended == 1 ? 'green-500' : 'gray-400' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __('Progressive Web App (PWA)') }}</p>
                        </li>
                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->personalized_link == '1' ? 'check' : 'x') }} mr-2.5 text-{{ $plan->personalized_link == '1' || $plan->recommended == 1 ? 'green-500' : 'gray-400' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __('Personalized Link') }}</p>
                        </li>
                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->hide_branding == '1' ? 'check' : 'x') }} mr-2.5 text-{{ $plan->hide_branding == '1' || $plan->recommended == 1 ? 'green-500' : 'gray-400' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __('Hide Branding') }}</p>
                        </li>
                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->free_setup == '1' ? 'check' : 'x') }} mr-2.5 text-{{ $plan->free_setup == '1' || $plan->recommended == 1 ? 'green-500' : 'gray-400' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __('Free Setup') }}</p>
                        </li>
                        <li class="flex items-center font-heading font-medium text-base text-gray-400">
                            <i class="ti ti-{{ __($plan->free_support == '1' ? 'check' : 'x') }} mr-2.5 text-{{ $plan->free_support == '1' || $plan->recommended == 1 ? 'green-500' : 'gray-400' }}"
                                style="font-size: 20px;"></i>
                            <p class="text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                                {{ __('Free Support') }}</p>
                        </li>
                    </ul>

                    {{-- Disable register --}}
                    @if (Route::has('register'))
                    <button class="mb-3 w-full font-heading font-bold text-base overflow-hidden rounded-md">
                        <a href="{{ route('register') }}"
                            class="text-{{ $plan->recommended == 1 ? 'black' : 'white' }} hover:text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                            <div
                                class="px-9 py-4 border bg-{{ $plan->recommended == 1 ? 'white' : 'black' }} hover:bg-{{ $plan->recommended == 1 ? 'black' : 'white' }} overflow-hidden rounded-md">
                                {{ __('Sign up. It’s Free') }}
                            </div>
                        </a>
                    </button>
                    @else
                    <button class="mb-3 w-full font-heading font-bold text-base overflow-hidden rounded-md">
                        <a href="{{ route('login') }}"
                            class="text-{{ $plan->recommended == 1 ? 'black' : 'white' }} hover:text-{{ $plan->recommended == 1 ? 'white' : 'black' }}">
                            <div
                                class="px-9 py-4 border bg-{{ $plan->recommended == 1 ? 'white' : 'black' }} hover:bg-{{ $plan->recommended == 1 ? 'black' : 'white' }} overflow-hidden rounded-md">
                                {{ __('Sign up. It’s Free') }}
                            </div>
                        </a>
                    </button>
                    @endif
                </div>
            </div>
            @endforeach
            @else
            <div class="w-full p-3">
                <div class="py-5 px-3 rounded-xl text-center">
                    <h3 class="mb-5 font-heading font-medium text-4xl text-black">
                        {{ __('No plans are currently active') }}</h3>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- Custom JS --}}
@section('custom-js')
@endsection
@endsection
