@extends('layouts.app')
@section('title', 'Packages')

@section('content')
<div class="max-w-[1240px] mx-auto px-4 sm:px-6">
    @include('partials.ui', ['ui' => 'page-hero', 'slide' => 2, 'eyebrow' => 'Full Turnkey Production',
        'title' => setting('packages_title', 'Event Packages'),
        'subtitle' => setting('packages_subtitle', 'Complete solutions for your event with sound, lighting, engineers, and talent bundled.'),
        'chip' => 'Includes Crew, Setup & On-Site Sound Engineer'])

    <div class="flex gap-2 overflow-x-auto scrollbar-none mt-6 pb-1">
        <a href="{{ route('packages') }}" class="shrink-0 h-9 px-4 rounded-xl border text-[12px] font-semibold flex items-center gap-2 {{ ! $active ? 'grad text-white border-transparent' : 'border-line bg-white hover:bg-brand-soft hover:text-brand' }}">
            <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i> All Packages ({{ $total }})
        </a>
        @foreach ($packageCategories as $c)
            <a href="{{ route('packages', ['type' => $c->slug]) }}" class="shrink-0 h-9 px-4 rounded-xl border text-[12px] font-semibold flex items-center gap-2 {{ $active === $c->slug ? 'grad text-white border-transparent' : 'border-line bg-white hover:bg-brand-soft hover:text-brand' }}">
                <i data-lucide="{{ $c->icon ?: 'tag' }}" class="w-3.5 h-3.5"></i> {{ $c->name }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
        @forelse ($packages as $package)
            @include('partials.ui', ['ui' => 'package', 'variant' => 'full'])
        @empty
            <div class="col-span-full text-center text-muted py-16">Belum ada paket di kategori ini.</div>
        @endforelse
    </div>

    {{-- Highlight --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 bg-white border border-line rounded-2xl px-6 py-5 mt-12 shadow-card">
        @foreach ([
            ['users-round', '2 Certified', 'Crew members included'],
            ['truck', 'Zero Hassle', 'Logistics & Rigging'],
            ['shield-half', 'Hardware Insured', 'Rp 1B production liability'],
            ['clock-3', 'On-time Guarantee', 'Ready 2 hrs before doors'],
        ] as [$icon, $t, $s])
            <div class="flex items-center gap-3">
                <span class="grid place-items-center w-11 h-11 rounded-xl bg-brand-soft text-brand"><i data-lucide="{{ $icon }}" class="w-5 h-5"></i></span>
                <div><div class="text-[14px] font-semibold">{{ $t }}</div><div class="text-[11px] text-muted">{{ $s }}</div></div>
            </div>
        @endforeach
    </div>

    {{-- CTA --}}
    <div class="mt-10 rounded-[28px] bg-ink text-white px-6 sm:px-9 py-9 flex flex-col lg:flex-row lg:items-center gap-6 relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 stage-glow opacity-80"></div><div class="pointer-events-none absolute inset-0 stage-beams opacity-40"></div>
        <div class="relative">
            <span class="inline-flex items-center gap-1.5 bg-white/10 rounded-full px-3 py-1 eyebrow"><i data-lucide="circle-plus" class="w-3 h-3"></i> Enterprise &amp; Custom Arenas</span>
            <h2 class="text-2xl sm:text-[34px] font-extrabold tracking-[-.03em] mt-3">{{ setting('cta_title', 'Need a Custom Turnkey Setup?') }}</h2>
            <p class="text-white/70 text-[13px] mt-2 max-w-xl">{{ setting('cta_text', 'Admin-curated packages with certified technical crew, sound engineers, acoustic modeling, and logistics transport included for stadium or multi-day conventions.') }}</p>
        </div>
        <div class="relative lg:ml-auto flex flex-wrap gap-3">
            @include('partials.ui', ['ui' => 'tech-specs', 'class' => 'h-12 px-6 rounded-xl bg-white text-ink text-[12px] font-bold flex items-center gap-2'])
            <a href="https://wa.me/{{ setting('whatsapp', '6281234567890') }}?text={{ urlencode('Halo CJ Entertainment, saya butuh custom turnkey setup.') }}" target="_blank" class="h-12 px-6 rounded-xl bg-white/15 hover:bg-white/25 text-[12px] font-bold flex items-center gap-2"><i data-lucide="message-square" class="w-4 h-4"></i> Contact Ops</a>
        </div>
    </div>
</div>
@endsection
