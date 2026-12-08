@extends('layouts.app')
@section('title', 'Home')

@section('content')
@php
    $wa = 'https://wa.me/'.setting('whatsapp', '6281234567890').'?text='.urlencode('Halo, saya ingin konsultasi dengan Sound Director '.setting('site_name', 'CJ Entertainment').'.');
    $services = $categories->pluck('name')->push('Paket Event')->all();
    // Kategori paket diambil dari paket yang tampil di beranda.
    $packageCategories = $packages->pluck('category')->filter()->unique('id')->values();
    $eventTypes = $packageCategories->pluck('name')->all() ?: ['Wedding', 'Corporate', 'Concert', 'Gathering'];
    $holdHours = (int) setting('hold_hours', 48);
    $dpPercent = (int) setting('dp_percent', 30);
    // Hero memutar video bila "Link tombol kedua" pada banner berisi file video langsung (.mp4/.webm).
    $videoOf = fn ($s) => $s->secondary_url && preg_match('/\.(mp4|webm)(\?.*)?$/i', $s->secondary_url) ? $s->secondary_url : null;
    $minPrice = $packages->min('price');
@endphp

<style>
    .glass { background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.14); backdrop-filter: blur(18px) saturate(1.4); -webkit-backdrop-filter: blur(18px) saturate(1.4); }
    .glass-strong { background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.22); backdrop-filter: blur(24px) saturate(1.5); -webkit-backdrop-filter: blur(24px) saturate(1.5); }
    .ring-grad { position: relative; }
    .ring-grad::before { content: ""; position: absolute; inset: -1px; border-radius: inherit; padding: 1px; background: linear-gradient(140deg, rgba(166,143,255,.9), rgba(255,95,162,.6) 40%, rgba(255,255,255,.08) 70%); -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0); -webkit-mask-composite: xor; mask-composite: exclude; pointer-events: none; opacity: 0; transition: opacity .35s; }
    .ring-grad:hover::before { opacity: 1; }
    .spin-border { position: relative; isolation: isolate; overflow: hidden; }
    .spin-border::before { content: ""; position: absolute; inset: -150%; z-index: -2; background: conic-gradient(from 0deg, #7C5CFF, #FF3D8B, #38BDF8, #7C5CFF); animation: spin 4s linear infinite; }
    .spin-border::after { content: ""; position: absolute; inset: 2px; z-index: -1; border-radius: inherit; background: #0c0f0e; }
    @keyframes spin { to { transform: rotate(1turn) } }
    .tilt { transform-style: preserve-3d; transition: transform .25s ease-out, box-shadow .25s; will-change: transform; }
    .tilt:hover { box-shadow: 0 40px 80px -30px rgba(177,75,255,.55); }
    .spot { background: radial-gradient(600px circle at var(--mx, 50%) var(--my, 30%), rgba(166,143,255,.18), transparent 45%); }
    html.js .reveal { opacity: 0; transform: translateY(28px); transition: opacity .8s cubic-bezier(.2,.7,.2,1), transform .8s cubic-bezier(.2,.7,.2,1); transition-delay: var(--d, 0ms); }
    html.js .reveal.in { opacity: 1; transform: none; }
    .kenburns { animation: kenburns 18s ease-in-out infinite alternate; }
    @keyframes kenburns { from { transform: scale(1.02) } to { transform: scale(1.12) translate(-1.5%, -1%) } }
    .scroll-dot { animation: scrolldot 1.8s ease-in-out infinite; }
    @keyframes scrolldot { 0% { transform: translateY(0); opacity: 1 } 70% { transform: translateY(12px); opacity: 0 } 100% { opacity: 0 } }
    @media (prefers-reduced-motion: reduce) { .spin-border::before, .kenburns, .scroll-dot { animation: none; } html.js .reveal { opacity: 1; transform: none; transition: none; } }
</style>

{{-- ===== HERO FULL LAYAR (dikelola dari Admin → Banner Beranda) ===== --}}
<section class="relative min-h-[100svh] bg-ink text-white overflow-hidden flex flex-col" data-spot
         x-data="{ i: 0, n: {{ max($slides->count(), 1) }} }" x-init="n > 1 && setInterval(() => i = (i + 1) % n, 8000)">
    @forelse ($slides as $k => $s)
        <div x-show="i === {{ $k }}" x-transition.opacity.duration.900ms class="absolute inset-0" @if($k) x-cloak @endif>
            @if ($video = $videoOf($s))
                <video class="absolute inset-0 w-full h-full object-cover" src="{{ $video }}" poster="{{ $s->image_url }}" autoplay muted loop playsinline></video>
            @else
                <img src="{{ $s->image_url }}" alt="" class="kenburns absolute inset-0 w-full h-full object-cover saturate-[1.15]">
            @endif
        </div>
    @empty
        <div class="absolute inset-0 bg-[radial-gradient(60%_80%_at_70%_30%,rgba(124,92,255,.45),transparent_70%)]"></div>
    @endforelse
    <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(8,10,9,.94)_0%,rgba(8,10,9,.72)_42%,rgba(8,10,9,.2)_78%),linear-gradient(0deg,rgba(8,10,9,1)_0%,rgba(8,10,9,0)_45%)]"></div>
    <div class="pointer-events-none absolute inset-0 stage-glow"></div>
    <div class="pointer-events-none absolute inset-0 stage-beams"></div>
    <div class="pointer-events-none absolute inset-0 spot"></div>

    <div class="relative flex-1 max-w-[1240px] w-full mx-auto px-4 sm:px-6 pt-32 sm:pt-40 pb-10 grid lg:grid-cols-[1fr_360px] gap-10 items-end">
        <div>
            @forelse ($slides as $k => $s)
                <div x-show="i === {{ $k }}" @if($k) x-cloak @endif>
                    <span class="reveal glass inline-flex items-center gap-2.5 text-[12.5px] font-semibold px-3.5 py-2 rounded-full">
                        <span class="relative flex w-2 h-2"><span class="absolute inline-flex w-full h-full rounded-full bg-[#ff4d4d] opacity-75 animate-ping"></span><span class="relative w-2 h-2 rounded-full bg-[#ff4d4d]"></span></span>{{ $s->eyebrow ?: setting('support_region', 'Bandung, Jawa Barat') }}
                    </span>
                    <h1 class="reveal text-[52px] sm:text-[80px] lg:text-[112px] font-extrabold tracking-[-.05em] leading-[.95] mt-7" style="--d:120ms">
                        {{ $s->title_bold }} @if ($s->title_light)<span class="hl text-grad">{{ $s->title_light }}</span>@endif
                    </h1>
                    @if ($s->subtitle)<p class="reveal text-[16px] sm:text-[19px] leading-relaxed text-white/75 max-w-xl mt-7" style="--d:240ms">{{ $s->subtitle }}</p>@endif
                    <div class="reveal flex flex-wrap items-center gap-3 mt-9" style="--d:360ms">
                        <a href="{{ $s->button_url ?: route('packages') }}" class="h-14 px-7 rounded-full grad grad-hover text-white text-[15px] font-bold flex items-center gap-2">{{ $s->button_text ?: 'Lihat paket event' }} <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
                        @if ($s->secondary_text)
                            <a href="{{ $s->secondary_url ?: '#' }}" target="_blank" class="glass h-14 pl-2 pr-6 rounded-full hover:bg-white/15 text-[15px] font-bold flex items-center gap-3"><span class="grid place-items-center w-10 h-10 rounded-full bg-white text-ink"><i data-lucide="play" class="w-4 h-4 fill-current"></i></span>{{ $s->secondary_text }}</a>
                        @endif
                    </div>
                </div>
            @empty
                <h1 class="text-[52px] sm:text-[80px] lg:text-[112px] font-extrabold tracking-[-.05em] leading-[.95]">Bikin setiap acara jadi <span class="hl text-grad">berkesan.</span></h1>
                <a href="{{ route('packages') }}" class="mt-9 h-14 px-7 rounded-full grad grad-hover text-white text-[15px] font-bold inline-flex items-center gap-2">Lihat paket event <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
            @endforelse

            @if ($slides->count() > 1)
                <div class="flex items-center gap-2 mt-12">
                    @foreach ($slides as $k => $s)
                        <button @click="i = {{ $k }}" :class="i === {{ $k }} ? 'w-10 grad' : 'w-2.5 bg-white/40 hover:bg-white/70'" class="h-2.5 rounded-full transition-all duration-500" aria-label="Slide {{ $k + 1 }}"></button>
                    @endforeach
                    <span class="ml-3 text-[12px] text-white/50 tabular-nums" x-text="String(i + 1).padStart(2, '0') + ' / ' + String(n).padStart(2, '0')"></span>
                </div>
            @endif
        </div>

        {{-- Panel kaca ringkasan --}}
        <div class="reveal hidden lg:block glass-strong rounded-[28px] p-5" style="--d:480ms">
            <div class="text-[12px] text-white/60">Paket event mulai dari</div>
            <div class="text-[34px] font-extrabold tracking-tight text-grad leading-tight">{{ $minPrice ? rupiah($minPrice) : '—' }}</div>
            <div class="mt-4 space-y-2.5">
                @foreach ($packages->take(3) as $p)
                    <a href="{{ route('packages.show', $p->slug) }}" class="flex items-center gap-3 p-2 rounded-2xl hover:bg-white/10 transition">
                        <img src="{{ $p->image_url }}" alt="" class="w-12 h-12 rounded-xl object-cover bg-white/10">
                        <div class="min-w-0"><div class="text-[13.5px] font-bold truncate">{{ $p->name }}</div><div class="text-[12px] text-white/55">{{ rupiah($p->price) }} / {{ $p->unit }}</div></div>
                        <i data-lucide="arrow-up-right" class="w-4 h-4 ml-auto text-white/60 shrink-0"></i>
                    </a>
                @endforeach
            </div>
            <div class="mt-4 pt-4 border-t border-white/15 flex items-center gap-3">
                <span class="grid place-items-center w-9 h-9 rounded-xl grad shrink-0"><i data-lucide="badge-check" class="w-4 h-4"></i></span>
                <div class="text-[12px] text-white/70 leading-snug">{{ setting('certified_title', 'Certified Sound & Lighting Technicians Included') }}</div>
            </div>
        </div>
    </div>

    {{-- Pencarian cepat paket (kaca) --}}
    <div class="relative max-w-[1240px] w-full mx-auto px-4 sm:px-6 pb-20">
        <form action="{{ route('packages') }}" method="GET" class="reveal glass-strong rounded-[28px] p-3 flex flex-col md:flex-row md:items-center gap-2 md:gap-0" style="--d:600ms">
            <label class="flex-1 px-5 py-2 md:border-r border-white/15">
                <span class="flex items-center gap-1.5 text-[12px] text-white/60"><i data-lucide="party-popper" class="w-3.5 h-3.5"></i> Jenis acara</span>
                <select name="type" class="w-full bg-transparent text-[15.5px] font-bold outline-none mt-0.5 -ml-0.5 [&>option]:text-ink">
                    <option value="">Semua jenis acara</option>
                    @foreach ($packageCategories as $pc)
                        <option value="{{ $pc->slug }}">{{ $pc->name }}</option>
                    @endforeach
                </select>
            </label>
            <div class="flex-1 px-5 py-2 md:border-r border-white/15">
                <span class="flex items-center gap-1.5 text-[12px] text-white/60"><i data-lucide="calendar-clock" class="w-3.5 h-3.5"></i> Ketersediaan</span>
                <span class="block text-[15.5px] font-bold mt-0.5">Dicek otomatis per tanggal</span>
            </div>
            <div class="flex-1 px-5 py-2">
                <span class="flex items-center gap-1.5 text-[12px] text-white/60"><i data-lucide="map-pin" class="w-3.5 h-3.5"></i> Area layanan</span>
                <span class="block text-[15.5px] font-bold mt-0.5 truncate">{{ setting('support_region', 'Bandung, Jawa Barat') }}</span>
            </div>
            <button class="h-[60px] px-8 rounded-[20px] grad grad-hover text-white text-[15px] font-bold flex items-center justify-center gap-2 shrink-0">Cari paket <i data-lucide="search" class="w-4 h-4"></i></button>
        </form>
        <div class="hidden md:flex justify-center mt-10">
            <span class="w-6 h-10 rounded-full border-2 border-white/30 flex justify-center pt-2"><span class="scroll-dot w-1 h-2 rounded-full bg-white"></span></span>
        </div>
    </div>
</section>

{{-- ===== STRIP TEKS BERJALAN ===== --}}
<div class="relative z-10 h-[130px] -mt-10 overflow-hidden bg-[linear-gradient(#0c0f0e_50%,#f3f4ef_50%)]" aria-hidden="true">
    <div class="absolute -left-16 -right-16 top-10 h-14 bg-[#1b2120] rotate-2 flex items-center overflow-hidden">
        <div class="marquee-rev flex shrink-0 whitespace-nowrap text-[22px] font-extrabold tracking-tight text-white/50">
            @for ($r = 0; $r < 2; $r++)@foreach (array_merge($eventTypes, $eventTypes) as $t)<span class="px-7">{{ strtoupper($t) }}</span><span class="text-brand-light">✦</span>@endforeach @endfor
        </div>
    </div>
    <div class="absolute -left-16 -right-16 top-9 h-16 grad -rotate-2 flex items-center overflow-hidden shadow-[0_20px_50px_-15px_rgba(177,75,255,.7)]">
        <div class="marquee flex shrink-0 whitespace-nowrap text-[28px] sm:text-[32px] font-extrabold tracking-tight text-white">
            @for ($r = 0; $r < 2; $r++)@foreach (array_merge($services, $services) as $t)<span class="px-8">{{ strtoupper($t) }}</span><span>✦</span>@endforeach @endfor
        </div>
    </div>
</div>

{{-- ===== PAKET EVENT (bento) ===== --}}
@if ($packages->isNotEmpty())
<section class="bg-[#f3f4ef] -mt-16 pt-36 pb-28" x-data="{ tab: 'all' }">
    <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 text-[13px] font-semibold"><span class="w-2 h-2 rounded-full grad shadow-[0_0_0_4px_rgba(124,92,255,.25)]"></span> Paket event</span>
                <h2 class="text-[40px] sm:text-[64px] font-extrabold tracking-[-.05em] leading-[.95] mt-4">Satu booking,<br><span class="text-grad">produksi lengkap.</span></h2>
            </div>
            <p class="reveal max-w-sm text-muted leading-relaxed text-[15px]" style="--d:120ms">Sound, lighting, talent, transport, dan engineer on-site dalam satu harga. Tinggal pilih skala acaramu.</p>
        </div>

        <div class="reveal flex gap-2 overflow-x-auto scrollbar-none mt-9 pb-1" style="--d:200ms">
            <button @click="tab = 'all'" :class="tab === 'all' ? 'bg-ink text-white border-ink' : 'bg-white hover:bg-soft'" class="shrink-0 h-11 px-5 rounded-full border border-line text-[13.5px] font-semibold transition">Semua</button>
            @foreach ($packageCategories as $pc)
                <button @click="tab = '{{ $pc->slug }}'" :class="tab === '{{ $pc->slug }}' ? 'bg-ink text-white border-ink' : 'bg-white hover:bg-soft'" class="shrink-0 h-11 px-5 rounded-full border border-line text-[13.5px] font-semibold transition">{{ $pc->name }}</button>
            @endforeach
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-8" :class="tab === 'all' && 'lg:grid-rows-[300px_300px]'">
            @foreach ($packages as $k => $package)
                @php
                    $saved = in_array('package-'.$package->id, $wishKeys ?? []);
                    $big = $k === 0;
                    $span = $big ? 'lg:col-span-2 lg:row-span-2' : ($k === 3 && $packages->count() === 4 ? 'lg:col-span-2' : '');
                @endphp
                <div x-show="tab === 'all' || tab === '{{ $package->category?->slug }}'" :class="tab === 'all' && '{{ $span }}'"
                     class="reveal tilt group relative min-h-[380px] lg:min-h-0 rounded-[28px] overflow-hidden bg-ink text-white" style="--d:{{ $k * 90 }}ms" data-tilt>
                    <a href="{{ route('packages.show', $package->slug) }}" class="absolute inset-0">
                        <img src="{{ $package->image_url }}" alt="{{ $package->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-[1.06] transition duration-[1.2s]">
                        <span class="absolute inset-0 bg-[linear-gradient(0deg,rgba(8,10,9,.95)_0%,rgba(8,10,9,.3)_55%,rgba(8,10,9,.05))]"></span>
                        <span class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500 bg-[radial-gradient(70%_60%_at_50%_110%,rgba(177,75,255,.45),transparent_70%)]"></span>
                    </a>
                    <div class="absolute top-4 inset-x-4 flex items-start justify-between gap-2 pointer-events-none">
                        <span class="glass h-8 px-3.5 rounded-full text-[12.5px] font-semibold flex items-center">{{ $package->category?->name ?? $package->badge }}</span>
                        <button type="button" onclick="toggleWish(this, '{{ route('wishlist.toggle', ['package', $package->id]) }}')" class="heart {{ $saved ? 'is-saved' : '' }} pointer-events-auto grid place-items-center w-10 h-10 rounded-full glass-strong text-white hover:bg-white hover:text-ink transition" aria-label="Simpan ke wishlist"><i data-lucide="heart" class="w-4 h-4"></i></button>
                    </div>
                    <div class="absolute inset-x-5 bottom-5 {{ $big ? 'lg:inset-x-8 lg:bottom-8' : '' }}">
                        @if ($package->tier)<span class="inline-block text-[11px] font-bold tracking-[.14em] uppercase text-grad">{{ $package->tier }}</span>@endif
                        <a href="{{ route('packages.show', $package->slug) }}" class="block font-extrabold tracking-[-.03em] leading-tight mt-1 {{ $big ? 'text-[24px] lg:text-[40px]' : 'text-[22px]' }}">{{ $package->name }}</a>
                        <p class="text-[13.5px] text-white/75 leading-relaxed mt-2 {{ $big ? 'line-clamp-2 lg:max-w-md' : 'line-clamp-1' }}">{{ $package->summary }}</p>
                        <div class="flex items-center gap-4 text-[12.5px] text-white/70 mt-3">
                            @if ($package->capacity_max)<span class="flex items-center gap-1.5"><i data-lucide="users" class="w-3.5 h-3.5"></i>{{ number_format($package->capacity_min, 0, ',', '.') }}–{{ number_format($package->capacity_max, 0, ',', '.') }} tamu</span>@endif
                            @if ($package->power_watts)<span class="flex items-center gap-1.5"><i data-lucide="zap" class="w-3.5 h-3.5"></i>{{ number_format($package->power_watts, 0, ',', '.') }} W</span>@endif
                        </div>
                        <div class="glass flex items-center justify-between mt-4 p-2 pl-4 rounded-[20px]">
                            <div>
                                <div class="text-[11.5px] text-white/60">Mulai dari · /{{ $package->unit }}</div>
                                <div class="font-extrabold tracking-tight {{ $big ? 'text-[24px]' : 'text-[19px]' }}">{{ rupiah($package->price) }}</div>
                            </div>
                            <form action="{{ route('cart.package', $package) }}" method="POST">@csrf
                                <button class="grid place-items-center w-12 h-12 rounded-2xl grad grad-hover" title="Tambah ke keranjang"><i data-lucide="plus" class="w-5 h-5"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="reveal mt-10 text-center">
            <a href="{{ route('packages') }}" class="spin-border h-14 px-7 rounded-full text-white text-[14.5px] font-bold inline-flex items-center gap-2">Lihat semua paket <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
    </div>
</section>
@endif

{{-- ===== PRODUK & TALENT PER KATEGORI (gelap + kaca) ===== --}}
@if ($categories->isNotEmpty())
<section class="relative overflow-hidden bg-ink text-white pt-28 pb-16" x-data="{ tab: '{{ $categories->first()->slug }}' }" data-spot>
    <div class="pointer-events-none absolute inset-0 grid-fade"></div>
    <div class="pointer-events-none absolute inset-0 stage-glow"></div>
    <div class="pointer-events-none absolute inset-0 spot"></div>
    <div class="relative max-w-[1240px] mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 text-[13px] font-semibold"><span class="w-2 h-2 rounded-full grad shadow-[0_0_0_4px_rgba(124,92,255,.3)]"></span> Sewa satuan</span>
                <h2 class="text-[40px] sm:text-[64px] font-extrabold tracking-[-.05em] leading-[.95] mt-4">Racik sendiri<br><span class="text-grad">per kategori.</span></h2>
            </div>
            <a href="{{ route('products') }}" class="reveal glass h-12 px-6 rounded-full hover:bg-white/15 text-[14px] font-bold inline-flex items-center gap-2 self-start md:self-auto" style="--d:120ms">Semua produk <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>

        <div class="reveal glass inline-flex max-w-full gap-1 overflow-x-auto scrollbar-none mt-9 p-1.5 rounded-full" style="--d:200ms">
            @foreach ($categories as $c)
                <button @click="tab = '{{ $c->slug }}'" :class="tab === '{{ $c->slug }}' ? 'grad text-white shadow-[0_8px_20px_-8px_rgba(177,75,255,.9)]' : 'text-white/70 hover:text-white'" class="shrink-0 h-10 px-5 rounded-full text-[13.5px] font-semibold flex items-center gap-2 transition"><i data-lucide="{{ $c->icon ?: 'box' }}" class="w-4 h-4"></i> {{ $c->name }}</button>
            @endforeach
        </div>

        @foreach ($categories as $c)
            <div class="mt-10" x-show="tab === '{{ $c->slug }}'" x-transition.opacity.duration.400ms @if(! $loop->first) x-cloak @endif>
                <div class="flex items-end justify-between gap-4 mb-5">
                    <p class="text-[14px] text-white/60 max-w-xl">{{ $c->description }}</p>
                    <a href="{{ route('products', ['category' => $c->slug]) }}" class="text-[13px] font-semibold text-brand-light flex items-center gap-1 shrink-0 hover:underline">Lihat semua {{ $c->name }} <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($c->products->take(4) as $n => $product)
                        @php $isPhoto = $product->category?->card_style === 'photo'; @endphp
                        <div class="reveal ring-grad glass group rounded-[24px] p-2.5 flex flex-col hover:bg-white/10 transition" style="--d:{{ $n * 80 }}ms">
                            <div class="relative aspect-[4/3] rounded-[18px] overflow-hidden {{ $isPhoto ? 'bg-black/40' : 'bg-white' }}">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full {{ $isPhoto ? 'object-cover' : 'object-contain p-4 mix-blend-multiply' }} group-hover:scale-[1.06] transition duration-700">
                                <button type="button" onclick="toggleWish(this, '{{ route('wishlist.toggle', ['product', $product->id]) }}')" class="heart {{ in_array('product-'.$product->id, $wishKeys ?? []) ? 'is-saved' : '' }} absolute top-2.5 right-2.5 grid place-items-center w-9 h-9 rounded-full bg-white/90 text-ink shadow-sm" aria-label="Simpan ke wishlist"><i data-lucide="heart" class="w-4 h-4"></i></button>
                            </div>
                            <div class="px-2 pt-3.5 pb-1 flex-1 flex flex-col">
                                <h3 class="text-[15px] font-bold leading-tight">{{ $product->name }}</h3>
                                <p class="text-[12.5px] text-white/55 mt-1 line-clamp-1">{{ $product->subtitle }}</p>
                                <a href="{{ route('products.availability', $product) }}" class="inline-flex items-center gap-1 mt-2 text-[12px] font-semibold text-brand-light hover:underline"><i data-lucide="calendar-days" class="w-3.5 h-3.5"></i> Cek jadwal</a>
                                <div class="flex items-end justify-between mt-auto pt-4">
                                    <div>
                                        <div class="text-[14px] sm:text-[16px] font-extrabold whitespace-nowrap">{{ rupiah($product->price) }}</div>
                                        <div class="text-[11px] text-white/50">/{{ $product->unit }}</div>
                                    </div>
                                    <form action="{{ route('cart.product', $product) }}" method="POST">@csrf
                                        <button class="grid place-items-center w-10 h-10 rounded-xl grad grad-hover" title="Tambah ke keranjang"><i data-lucide="plus" class="w-4 h-4"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        {{-- ===== CARA PESAN (kaca) ===== --}}
        <div class="mt-28">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 text-[13px] font-semibold"><span class="w-2 h-2 rounded-full grad shadow-[0_0_0_4px_rgba(124,92,255,.3)]"></span> Cara pesan</span>
                <h2 class="text-[40px] sm:text-[64px] font-extrabold tracking-[-.05em] leading-[.95] mt-4">Empat langkah, <span class="text-grad">tanpa ribet.</span></h2>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-10">
                @foreach ([
                    ['calendar-check', 'Pilih tanggal & paket', 'Stok equipment dan talent dihitung otomatis sesuai tanggal acaramu.'],
                    ['sliders-horizontal', 'Sesuaikan kebutuhan', 'Tambah add-on atau gabungkan dengan produk sewa satuan.'],
                    ['clipboard-check', 'Checkout tanpa login', "Isi data acara dan venue — jadwal ditahan {$holdHours} jam untukmu."],
                    ['message-circle', 'Deal via WhatsApp', "Finalisasi harga, bayar DP {$dpPercent}%, lalu pantau progres di My Bookings."],
                ] as $n => [$icon, $title, $text])
                    <div class="reveal ring-grad glass rounded-[24px] p-6 hover:bg-white/10 transition" style="--d:{{ $n * 100 }}ms">
                        <div class="flex items-center justify-between">
                            <span class="grid place-items-center w-12 h-12 rounded-2xl grad shadow-[0_10px_24px_-12px_rgba(177,75,255,.9)]"><i data-lucide="{{ $icon }}" class="w-5 h-5"></i></span>
                            <span class="text-[44px] font-extrabold tracking-tight text-transparent [-webkit-text-stroke:1.5px_rgba(166,143,255,.45)]">0{{ $n + 1 }}</span>
                        </div>
                        <h3 class="text-[17px] font-bold mt-6">{{ $title }}</h3>
                        <p class="text-[13.5px] text-white/60 leading-relaxed mt-2">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
            <div class="reveal glass rounded-[24px] px-6 py-5 mt-4 flex flex-col md:flex-row md:items-center gap-4">
                <span class="grid place-items-center w-12 h-12 rounded-2xl bg-white text-ink shrink-0"><i data-lucide="badge-check" class="w-5 h-5"></i></span>
                <div>
                    <div class="text-[15px] font-bold">{{ setting('certified_title', 'Certified Sound & Lighting Technicians Included') }}</div>
                    <div class="text-[13px] text-white/60 mt-0.5">{{ setting('certified_text', 'Every rental tier includes full transport logistics, rig check, and live audio engineer standby.') }}</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ===== CTA KONSULTASI ===== --}}
<section class="relative bg-ink text-white overflow-hidden" data-spot>
    @if ($cta = $slides->get(1) ?? $slides->first())
        <img src="{{ $cta->image_url }}" alt="" class="kenburns absolute inset-0 w-full h-full object-cover saturate-[1.2]">
    @endif
    <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(8,10,9,.95)_0%,rgba(8,10,9,.78)_45%,rgba(8,10,9,.3)_100%),linear-gradient(180deg,#0c0f0e_0%,rgba(12,15,14,0)_25%)]"></div>
    <div class="pointer-events-none absolute inset-0 stage-glow"></div>
    <div class="pointer-events-none absolute inset-0 stage-beams opacity-70"></div>
    <div class="pointer-events-none absolute inset-0 spot"></div>
    <div class="relative max-w-[1240px] mx-auto px-4 sm:px-6 py-28 sm:py-36">
        <span class="reveal inline-flex items-center gap-2 text-[13px] font-semibold"><span class="w-2 h-2 rounded-full grad shadow-[0_0_0_4px_rgba(124,92,255,.3)]"></span> Konsultasi gratis</span>
        <h2 class="reveal text-[52px] sm:text-[88px] lg:text-[112px] font-extrabold tracking-[-.05em] leading-[.95] mt-5 max-w-5xl" style="--d:120ms">Siap bikin acaramu <span class="hl text-grad">pecah?</span></h2>
        <p class="reveal text-[16px] sm:text-[19px] text-white/75 leading-relaxed max-w-xl mt-7" style="--d:240ms">Ceritain venue, jumlah tamu, dan budget-mu. Tim kami bantu racik rig sound, lighting, dan talent yang pas.</p>
        <div class="reveal flex flex-wrap gap-3 mt-9" style="--d:360ms">
            <a href="{{ $wa }}" target="_blank" class="h-14 px-7 rounded-full grad grad-hover text-[15px] font-bold flex items-center gap-2"><i data-lucide="message-circle" class="w-4 h-4"></i> Speak with Sound Director</a>
            @include('partials.ui', ['ui' => 'tech-specs', 'class' => 'glass h-14 px-7 rounded-full hover:bg-white/15 text-[15px] font-bold flex items-center gap-2'])
        </div>
        <div class="reveal glass inline-flex flex-wrap gap-y-6 mt-16 rounded-[28px] px-8 py-6" style="--d:480ms">
            @foreach ([[$categories->sum(fn ($c) => $c->products->count()), '', 'produk & talent'], [$categories->count(), '', 'kategori layanan'], [$holdHours, ' jam', 'jadwal ditahan setelah checkout']] as $k => [$num, $suffix, $label])
                <div class="{{ $k ? 'pl-8 sm:pl-10 border-l border-white/15' : '' }} pr-8 sm:pr-10">
                    <div class="text-[44px] font-extrabold tracking-tight text-grad leading-none tabular-nums"><span data-count="{{ $num }}">{{ $num }}</span>{{ $suffix }}</div>
                    <div class="text-[13px] text-white/65 mt-2">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
(() => {
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.documentElement.classList.add('js');

    // Muncul halus saat di-scroll
    const io = new IntersectionObserver((entries) => entries.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
    }), { threshold: .12, rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('.reveal').forEach((el) => io.observe(el));

    // Angka naik saat terlihat
    const counter = new IntersectionObserver((entries) => entries.forEach((e) => {
        if (!e.isIntersecting) return;
        const el = e.target, end = +el.dataset.count, t0 = performance.now();
        counter.unobserve(el);
        if (reduce || !end) return;
        const step = (t) => { const p = Math.min((t - t0) / 1400, 1); el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); };
        requestAnimationFrame(step);
    }), { threshold: .6 });
    document.querySelectorAll('[data-count]').forEach((el) => counter.observe(el));

    if (reduce) return;
    // Sorot lampu mengikuti kursor
    document.querySelectorAll('[data-spot]').forEach((sec) => sec.addEventListener('pointermove', (ev) => {
        const r = sec.getBoundingClientRect();
        sec.style.setProperty('--mx', (ev.clientX - r.left) + 'px');
        sec.style.setProperty('--my', (ev.clientY - r.top) + 'px');
    }));
    // Kartu paket miring mengikuti kursor
    document.querySelectorAll('[data-tilt]').forEach((card) => {
        card.addEventListener('pointermove', (ev) => {
            const r = card.getBoundingClientRect(), x = (ev.clientX - r.left) / r.width - .5, y = (ev.clientY - r.top) / r.height - .5;
            card.style.transform = `perspective(900px) rotateY(${x * 6}deg) rotateX(${-y * 6}deg) translateY(-4px)`;
        });
        card.addEventListener('pointerleave', () => { card.style.transform = ''; });
    });
})();
</script>
@endpush
