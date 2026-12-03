@extends('layouts.index', ['nav' => true, 'banner' => false, 'footer' => true, 'cookie' => true, 'setting' => true,
'config' => $config])

@section('custom-script')
<style>
    .demo-shell { min-height: 680px; background: linear-gradient(135deg, #eef4ff 0%, #fff 48%, #f8fafc 100%); }
    .demo-card { box-shadow: 0 24px 60px rgba(15, 23, 42, .16); }
    .demo-live-field:focus { border-color: {{ $demo['color'] ?? '#2563eb' }}; box-shadow: 0 0 0 3px rgba(37,99,235,.10); }
</style>
@endsection

@section('content')
@php
    $preview = $demo ?? [
        'name' => 'Jordan Lee',
        'job_title' => 'Full-stack Developer',
        'company' => 'Open Source Labs',
        'phone' => '+1 555 123 4567',
        'email' => 'alex@example.com',
        'website' => '',
        'bio' => 'I build thoughtful digital experiences with clean, reliable code.',
        'color' => '#f97316',
        'theme' => $demoTheme ? [
            'theme_name' => $demoTheme->theme_name,
            'theme_thumbnail' => $demoTheme->theme_thumbnail,
        ] : null,
    ];
@endphp

<main class="demo-shell py-12 md:py-16">
    <div class="container mx-auto px-4">
        <div class="mb-8 text-center">
            <span class="inline-flex rounded-full bg-blue-100 px-4 py-2 text-xs font-bold uppercase tracking-wider text-blue-700">Demo mode</span>
            <h1 class="mt-4 text-3xl md:text-5xl font-bold text-gray-900">Create a preview vCard</h1>
            <p class="mt-3 text-gray-600">Use our demo template to try the vCard experience. This demo is session-only and cannot be downloaded.</p>
        </div>

        <div class="mx-auto grid max-w-6xl gap-8 lg:grid-cols-2">
            <section class="rounded-3xl bg-white p-6 md:p-8 shadow-sm">
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('demo.vcard.store') }}" class="space-y-5">
                    @csrf
                    <div id="selected-template-label" class="rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                        <strong>Demo template:</strong>
                        <span>Developer</span>
                    </div>
                    <div class="grid gap-5 md:grid-cols-2">
                        <label class="block text-sm font-semibold text-gray-700">Full name *
                            <input name="name" required maxlength="80" value="{{ old('name', $preview['name']) }}" class="demo-live-field mt-2 w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 outline-none" data-preview="name">
                        </label>
                        <label class="block text-sm font-semibold text-gray-700">Job title
                            <input name="job_title" maxlength="100" value="{{ old('job_title', $preview['job_title']) }}" class="demo-live-field mt-2 w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 outline-none" data-preview="job_title">
                        </label>
                    </div>
                    <div class="grid gap-5 md:grid-cols-2">
                        <label class="block text-sm font-semibold text-gray-700">Company
                            <input name="company" maxlength="100" value="{{ old('company', $preview['company']) }}" class="demo-live-field mt-2 w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 outline-none" data-preview="company">
                        </label>
                        <label class="block text-sm font-semibold text-gray-700">Phone
                            <input name="phone" maxlength="30" value="{{ old('phone', $preview['phone']) }}" class="demo-live-field mt-2 w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 outline-none" data-preview="phone">
                        </label>
                    </div>
                    <div class="grid gap-5 md:grid-cols-2">
                        <label class="block text-sm font-semibold text-gray-700">Email
                            <input name="email" type="email" maxlength="120" value="{{ old('email', $preview['email']) }}" class="demo-live-field mt-2 w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 outline-none" data-preview="email">
                        </label>
                        <label class="block text-sm font-semibold text-gray-700">Website
                            <input name="website" type="url" maxlength="200" value="{{ old('website', $preview['website']) }}" placeholder="https://example.com" class="demo-live-field mt-2 w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 outline-none" data-preview="website">
                        </label>
                    </div>
                    <label class="block text-sm font-semibold text-gray-700">About
                        <textarea name="bio" maxlength="300" rows="4" class="demo-live-field mt-2 w-full rounded-xl border border-gray-200 px-4 py-3 text-gray-900 outline-none" data-preview="bio">{{ old('bio', $preview['bio']) }}</textarea>
                    </label>
                    <button type="submit" class="w-full rounded-xl px-6 py-4 text-sm font-bold uppercase text-white" style="background: {{ $preview['color'] }};">
                        <i class="ti ti-eye mr-2"></i>Create Demo Preview
                    </button>
                </form>
            </section>

            <section class="flex items-center justify-center rounded-3xl bg-slate-900 p-5 md:p-10">
                <article class="demo-card w-full max-w-sm overflow-hidden rounded-3xl bg-orange-50">
                    <div class="p-3 pb-0">
                        <img src="{{ asset('img/templates/developer/banner.png') }}" alt="Developers working together" class="h-44 w-full rounded-2xl object-cover">
                    </div>
                    <div class="relative mx-3 mt-4 overflow-hidden rounded-2xl bg-white px-6 pb-7 pt-1">
                        <img src="{{ asset('img/templates/developer/img.png') }}" alt="" class="pointer-events-none absolute inset-x-0 top-0 h-36 w-full object-cover object-center opacity-25">
                        <div class="relative flex flex-col items-center text-center">
                            <img src="{{ asset('img/templates/developer/person2.png') }}" alt="Demo developer profile" class="z-10 my-6 h-28 w-28 rounded-full border-4 border-white object-cover shadow-md">
                            <h2 class="text-3xl font-medium text-gray-900" data-output="name">{{ $preview['name'] }}</h2>
                            <p class="mt-2 font-bold text-orange-400" data-output="job_title">{{ $preview['job_title'] ?: 'Full-stack Developer' }}</p>
                            <p class="mt-1 text-sm text-gray-500" data-output="company">{{ $preview['company'] ?: 'Company' }}</p>
                            <p class="mt-3 text-sm leading-relaxed text-gray-600" data-output="bio">{{ $preview['bio'] ?: 'I build thoughtful digital experiences with clean, reliable code.' }}</p>
                        </div>
                        <div class="mt-6 flex justify-center gap-4">
                            <a class="flex h-12 w-12 items-center justify-center rounded-full border border-orange-200 bg-orange-50 text-orange-400" href="tel:{{ $preview['phone'] }}" data-output-link="phone" aria-label="Call"><i class="ti ti-phone text-xl"></i></a>
                            <a class="flex h-12 w-12 items-center justify-center rounded-full border border-orange-200 bg-orange-50 text-orange-400" href="mailto:{{ $preview['email'] }}" data-output-link="email" aria-label="Email"><i class="ti ti-mail text-xl"></i></a>
                            @if ($preview['website'])
                                <a class="flex h-12 w-12 items-center justify-center rounded-full border border-orange-200 bg-orange-50 text-orange-400" href="{{ $preview['website'] }}" target="_blank" rel="noopener" data-output-link="website" aria-label="Website"><i class="ti ti-world text-xl"></i></a>
                            @else
                                <span class="flex h-12 w-12 items-center justify-center rounded-full border border-orange-200 bg-orange-50 text-orange-300" data-output-link="website" aria-label="Website"><i class="ti ti-world text-xl"></i></span>
                            @endif
                        </div>
                        <div class="mt-6 space-y-2 border-t border-orange-100 pt-4 text-center text-sm text-gray-700">
                            <p data-output="phone">{{ $preview['phone'] ?: 'Phone number' }}</p>
                            <p data-output="email">{{ $preview['email'] ?: 'Email address' }}</p>
                            <p class="truncate" data-output="website">{{ $preview['website'] ?: 'Website' }}</p>
                        </div>
                    </div>
                    <div class="mx-3 mb-3 mt-3 flex justify-around rounded-b-2xl border-t border-orange-200 bg-orange-100 px-3 py-3 text-orange-400">
                        <i class="ti ti-user-circle text-xl" aria-hidden="true"></i>
                        <i class="ti ti-send text-xl" aria-hidden="true"></i>
                        <span class="text-[10px] font-bold uppercase tracking-wide text-orange-500">Demo only</span>
                        <i class="ti ti-scan text-xl" aria-hidden="true"></i>
                        <i class="ti ti-share text-xl" aria-hidden="true"></i>
                    </div>
                </article>
            </section>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fields = document.querySelectorAll('[data-preview]');

    fields.forEach(function (field) {
        field.addEventListener('input', function () {
            const key = field.dataset.preview;
            document.querySelectorAll('[data-output="' + key + '"]').forEach(function (el) {
                el.textContent = field.value || (key === 'job_title' ? 'Job title' : key === 'company' ? 'Company' : key === 'phone' ? 'Phone number' : key === 'email' ? 'Email address' : key === 'website' ? 'Website' : '');
            });
            if (['phone', 'email', 'website'].includes(key)) {
                const link = document.querySelector('[data-output-link="' + key + '"]');
                if (link && key === 'phone') link.href = 'tel:' + field.value;
                if (link && key === 'email') link.href = 'mailto:' + field.value;
                if (link && key === 'website') link.href = field.value;
            }
        });
    });

});
</script>
@endsection
