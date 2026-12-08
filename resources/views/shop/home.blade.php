@extends('layouts.app')
@section('title', 'Home')

@section('content')
@php
    $wa = 'https://wa.me/'.setting('whatsapp', '6281234567890').'?text='.urlencode('Halo, saya ingin konsultasi dengan Sound Director '.setting('site_name', 'CJ Entertainment').'.');
    $services = $categories->pluck('name')->push('Paket Event')->all();
    // Kategori paket diambil dari paket yang tampil di beranda.
    $packageCategories = $packages->pluck('category')->filter()->unique('id')->values();
    $eventTypes = $packageCategories->pluck('name')->all();
    $holdHours = (int) setting('hold_hours', 48);
    $dpPercent = (int) setting('dp_percent', 30);
@endphp

{{-- ===== HERO (dikelola dari Admin → Banner Beranda) ===== --}}
<section class="relative bg-ink text-white overflow-hidden" x-data="{ i: 0, n: {{ max($slides->count(), 1) }} }" x-init="n > 1 && setInterval(() => i = (i + 1) % n, 7000)">
    @forelse ($slides as $k => $s)
        <div x-show="i === {{ $k }}" x-transition.opacity.duration.700ms class="absolute inset-0" @if($k) x-cloak @endif>
            <img src="{{ $s->image_url }}" alt="" class="absolute inset-0 w-full h-full object-cover saturate-[1.15]">
        </div>
    @empty
        <div class="absolute inset-0 bg-[radial-gradient(60%_80%_at_70%_30%,rgba(124,92,255,.45),transparent_70%)]"></div>
    @endforelse
    <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(8,10,9,.92)_0%,rgba(8,10,9,.7)_40%,rgba(8,10,9,.15)_75%),linear-gradient(0deg,rgba(8,10,9,.95)_0%,rgba(8,10,9,0)_45%)]"></div>
    <div class="pointer-events-none absolute inset-0 stage-glow"></div>
    <div class="pointer-events-none absolute inset-0 stage-beams"></div>

    <div class="relative max-w-[1240px] mx-auto px-4 sm:px-6 pt-32 sm:pt-40 pb-12">
        @forelse ($slides as $k => $s)
            <div x-show="i === {{ $k }}" @if($k) x-cloak @endif class="max-w-3xl">
                <span class="inline-flex items-center gap-2.5 text-[12.5px] font-semibold px-3.5 py-2 rounded-full bg-white/10 border border-white/20">
                    <span class="w-2 h-2 rounded-full bg-[#ff4d4d] shadow-[0_0_0_4px_rgba(255,77,77,.25)]"></span>{{ $s->eyebrow ?: setting('support_region', 'Bandung, Jawa Barat') }}
                </span>
                <h1 class="text-[44px] sm:text-[64px] lg:text-[88px] font-extrabold tracking-[-.045em] leading-[1] mt-6">
                    {{ $s->title_bold }} @if ($s->title_light)<span class="hl text-grad">{{ $s->title_light }}</span>@endif
                </h1>
                @if ($s->subtitle)<p class="text-[16px] sm:text-[18px] leading-relaxed text-white/75 max-w-xl mt-6">{{ $s->subtitle }}</p>@endif
                <div class="flex flex-wrap items-center gap-3 mt-8">
                    <a href="{{ $s->button_url ?: route('packages') }}" class="h-[52px] px-6 rounded-full grad grad-hover text-white text-[14.5px] font-bold flex items-center gap-2">{{ $s->button_text ?: 'Lihat paket event' }} <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
                    @if ($s->secondary_text)
                        <a href="{{ $s->secondary_url ?: '#' }}" target="_blank" class="h-[52px] pl-2 pr-6 rounded-full bg-white/10 border border-white/25 hover:bg-white/15 text-[14.5px] font-bold flex items-center gap-3"><span class="grid place-items-center w-9 h-9 rounded-full bg-white text-ink"><i data-lucide="play" class="w-4 h-4 fill-current"></i></span>{{ $s->secondary_text }}</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="max-w-3xl">
                <h1 class="text-[44px] sm:text-[64px] lg:text-[88px] font-extrabold tracking-[-.045em] leading-[1]">Bikin setiap acara jadi <span class="hl text-grad">berkesan.</span></h1>
                <a href="{{ route('packages') }}" class="mt-8 h-[52px] px-6 rounded-full grad grad-hover text-white text-[14.5px] font-bold inline-flex items-center gap-2">Lihat paket event <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
            </div>
        @endforelse

        @if ($slides->count() > 1)
            <div class="flex gap-2 mt-10">
                @foreach ($slides as $k => $s)
                    <button @click="i = {{ $k }}" :class="i === {{ $k }} ? 'w-8 grad' : 'w-2.5 bg-white/40'" class="h-2.5 rounded-full transition-all" aria-label="Slide {{ $k + 1 }}"></button>
                @endforeach
            </div>
        @endif

        {{-- Pencarian cepat paket berdasarkan jenis acara --}}
        <form action="{{ route('packages') }}" method="GET" class="mt-12 bg-white text-ink rounded-3xl p-3 sm:p-3.5 shadow-[0_30px_60px_-20px_rgba(0,0,0,.6)] flex flex-col md:flex-row md:items-center gap-2 md:gap-0">
            <label class="flex-1 px-4 py-2 md:border-r border-line">
                <span class="flex items-center gap-1.5 text-[12px] text-muted"><i data-lucide="party-popper" class="w-3.5 h-3.5"></i> Jenis acara</span>
                <select name="type" class="w-full bg-transparent text-[15px] font-bold outline-none mt-0.5 -ml-0.5">
                    <option value="">Semua jenis acara</option>
                    @foreach ($packageCategories as $pc)
                        <option value="{{ $pc->slug }}">{{ $pc->name }}</option>
                    @endforeach
                </select>
            </label>
            <div class="flex-1 px-4 py-2 md:border-r border-line">
                <span class="flex items-center gap-1.5 text-[12px] text-muted"><i data-lucide="calendar-clock" class="w-3.5 h-3.5"></i> Ketersediaan</span>
                <span class="block text-[15px] font-bold mt-0.5">Dicek otomatis per tanggal</span>
            </div>
            <div class="flex-1 px-4 py-2">
                <span class="flex items-center gap-1.5 text-[12px] text-muted"><i data-lucide="map-pin" class="w-3.5 h-3.5"></i> Area layanan</span>
                <span class="block text-[15px] font-bold mt-0.5 truncate">{{ setting('support_region', 'Bandung, Jawa Barat') }}</span>
            </div>
            <button class="h-[58px] px-7 rounded-2xl grad grad-hover text-white text-[14.5px] font-bold flex items-center justify-center gap-2 shrink-0">Cari paket <i data-lucide="arrow-right" class="w-4 h-4"></i></button>
        </form>
    </div>
</section>

{{-- ===== STRIP TEKS BERJALAN ===== --}}
<div class="relative z-10 h-[130px] -mt-8 overflow-hidden bg-[linear-gradient(#0c0f0e_50%,#f3f4ef_50%)]" aria-hidden="true">
    <div class="absolute -left-16 -right-16 top-10 h-14 bg-[#1b2120] rotate-2 flex items-center overflow-hidden">
        <div class="marquee-rev flex shrink-0 whitespace-nowrap text-[22px] font-extrabold tracking-tight text-white/50">
            @for ($r = 0; $r < 2; $r++)@foreach (array_merge($eventTypes ?: ['Wedding', 'Corporate', 'Concert'], $eventTypes ?: ['Gathering', 'Festival']) as $t)<span class="px-7">{{ strtoupper($t) }}</span><span class="text-brand-light">✦</span>@endforeach @endfor
        </div>
    </div>
    <div class="absolute -left-16 -right-16 top-9 h-16 grad -rotate-2 flex items-center overflow-hidden shadow-[0_20px_50px_-15px_rgba(177,75,255,.7)]">
        <div class="marquee flex shrink-0 whitespace-nowrap text-[28px] sm:text-[32px] font-extrabold tracking-tight text-white">
            @for ($r = 0; $r < 2; $r++)@foreach (array_merge($services, $services) as $t)<span class="px-8">{{ strtoupper($t) }}</span><span>✦</span>@endforeach @endfor
        </div>
    </div>
</div>

{{-- ===== PAKET EVENT ===== --}}
@if ($packages->isNotEmpty())
<section class="bg-[#f3f4ef] rounded-t-[40px] -mt-16 pt-36 pb-24" x-data="{ tab: 'all' }">
    <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
            <div>
                <span class="inline-flex items-center gap-2 text-[13px] font-semibold"><span class="w-2 h-2 rounded-full bg-brand shadow-[0_0_0_4px_rgba(124,92,255,.25)]"></span> Paket event</span>
                <h2 class="text-[36px] sm:text-[52px] font-extrabold tracking-[-.045em] leading-[1] mt-4">Satu booking,<br>produksi lengkap.</h2>
            </div>
            <p class="max-w-sm text-muted leading-relaxed">Sound, lighting, talent, transport, dan engineer on-site dalam satu harga. Tinggal pilih skala acaramu.</p>
        </div>

        <div class="flex gap-2 overflow-x-auto scrollbar-none mt-8 pb-1">
            <button @click="tab = 'all'" :class="tab === 'all' ? 'bg-ink text-white border-ink' : 'bg-white hover:bg-soft'" class="shrink-0 h-11 px-5 rounded-full border border-line text-[13.5px] font-semibold">Semua</button>
            @foreach ($packageCategories as $pc)
                <button @click="tab = '{{ $pc->slug }}'" :class="tab === '{{ $pc->slug }}' ? 'bg-ink text-white border-ink' : 'bg-white hover:bg-soft'" class="shrink-0 h-11 px-5 rounded-full border border-line text-[13.5px] font-semibold">{{ $pc->name }}</button>
            @endforeach
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-7">
            @foreach ($packages as $package)
                @php($saved = in_array('package-'.$package->id, $wishKeys ?? []))
                <div x-show="tab === 'all' || tab === '{{ $package->category?->slug }}'" class="group relative h-[440px] rounded-[26px] overflow-hidden bg-ink text-white">
                    <a href="{{ route('packages.show', $package->slug) }}" class="absolute inset-0">
                        <img src="{{ $package->image_url }}" alt="{{ $package->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-[1.04] transition duration-700">
                        <span class="absolute inset-0 bg-[linear-gradient(0deg,rgba(8,10,9,.94)_0%,rgba(8,10,9,.25)_55%,rgba(8,10,9,.1))]"></span>
                    </a>
                    <div class="absolute top-4 inset-x-4 flex items-start justify-between gap-2 pointer-events-none">
                        <span class="h-8 px-3.5 rounded-full bg-white/15 border border-white/25 backdrop-blur text-[12.5px] font-semibold flex items-center">{{ $package->category?->name ?? $package->badge }}</span>
                        <button type="button" onclick="toggleWish(this, '{{ route('wishlist.toggle', ['package', $package->id]) }}')" class="heart {{ $saved ? 'is-saved' : '' }} pointer-events-auto grid place-items-center w-9 h-9 rounded-full bg-white/90 text-ink" aria-label="Simpan ke wishlist"><i data-lucide="heart" class="w-4 h-4"></i></button>
                    </div>
                    <div class="absolute inset-x-5 bottom-5">
                        @if ($package->tier)<span class="inline-block text-[11px] font-bold tracking-[.12em] uppercase text-grad">{{ $package->tier }}</span>@endif
                        <a href="{{ route('packages.show', $package->slug) }}" class="block text-[22px] font-extrabold tracking-[-.03em] leading-tight mt-1">{{ $package->name }}</a>
                        <p class="text-[13.5px] text-white/75 leading-relaxed mt-2 line-clamp-2">{{ $package->summary }}</p>
                        <div class="flex items-center gap-4 text-[12.5px] text-white/70 mt-3">
                            @if ($package->capacity_max)<span class="flex items-center gap-1.5"><i data-lucide="users" class="w-3.5 h-3.5"></i>{{ number_format($package->capacity_min, 0, ',', '.') }}–{{ number_format($package->capacity_max, 0, ',', '.') }} tamu</span>@endif
                            @if ($package->power_watts)<span class="flex items-center gap-1.5"><i data-lucide="zap" class="w-3.5 h-3.5"></i>{{ number_format($package->power_watts, 0, ',', '.') }} W</span>@endif
                        </div>
                        <div class="flex items-end justify-between mt-4 pt-4 border-t border-white/20">
                            <div>
                                <div class="text-[12px] text-white/60">Mulai dari · /{{ $package->unit }}</div>
                                <div class="text-[22px] font-extrabold tracking-tight">{{ rupiah($package->price) }}</div>
                            </div>
                            <form action="{{ route('cart.package', $package) }}" method="POST">@csrf
                                <button class="grid place-items-center w-12 h-12 rounded-full grad grad-hover" title="Tambah ke keranjang"><i data-lucide="plus" class="w-5 h-5"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8 text-center">
            <a href="{{ route('packages') }}" class="h-12 px-6 rounded-full bg-ink text-white text-[14px] font-bold inline-flex items-center gap-2">Lihat semua paket <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
    </div>
</section>
@endif

{{-- ===== PRODUK & TALENT PER KATEGORI (gelap) ===== --}}
@if ($categories->isNotEmpty())
<section class="relative overflow-hidden bg-ink text-white py-24" x-data="{ tab: 'all' }">
    <div class="pointer-events-none absolute inset-0 grid-fade"></div>
    <div class="pointer-events-none absolute inset-0 stage-glow"></div>
    <div class="relative max-w-[1240px] mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
            <div>
                <span class="inline-flex items-center gap-2 text-[13px] font-semibold"><span class="w-2 h-2 rounded-full bg-brand shadow-[0_0_0_4px_rgba(124,92,255,.3)]"></span> Sewa satuan</span>
                <h2 class="text-[36px] sm:text-[52px] font-extrabold tracking-[-.045em] leading-[1] mt-4">Racik sendiri<br>per kategori.</h2>
            </div>
            <a href="{{ route('products') }}" class="h-12 px-6 rounded-full bg-white/10 border border-white/20 hover:bg-white/15 text-[14px] font-bold inline-flex items-center gap-2 self-start md:self-auto">Semua produk <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>

        <div class="flex gap-2 overflow-x-auto scrollbar-none mt-8 pb-1">
            <button @click="tab = 'all'" :class="tab === 'all' ? 'grad border-transparent' : 'bg-white/5 hover:bg-white/10'" class="shrink-0 h-11 px-5 rounded-full border border-white/15 text-[13.5px] font-semibold flex items-center gap-2"><i data-lucide="layout-grid" class="w-4 h-4"></i> Semua</button>
            @foreach ($categories as $c)
                <button @click="tab = '{{ $c->slug }}'" :class="tab === '{{ $c->slug }}' ? 'grad border-transparent' : 'bg-white/5 hover:bg-white/10'" class="shrink-0 h-11 px-5 rounded-full border border-white/15 text-[13.5px] font-semibold flex items-center gap-2"><i data-lucide="{{ $c->icon ?: 'box' }}" class="w-4 h-4"></i> {{ $c->name }}</button>
            @endforeach
        </div>

        @foreach ($categories as $c)
            <div class="mt-12" x-show="tab === 'all' || tab === '{{ $c->slug }}'">
                <div class="flex items-end justify-between gap-4 mb-5">
                    <div>
                        <h3 class="text-[24px] font-extrabold tracking-tight">{{ $c->name }}</h3>
                        @if ($c->description)<p class="text-[13px] text-white/55 mt-1">{{ $c->description }}</p>@endif
                    </div>
                    <a href="{{ route('products', ['category' => $c->slug]) }}" class="text-[13px] font-semibold text-brand-light flex items-center gap-1 shrink-0 hover:underline">Lihat semua <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-ink">
                    @foreach ($c->products->take(4) as $product)
                        @include('partials.ui', ['ui' => 'product'])
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- ===== CARA PESAN ===== --}}
<section class="bg-[#f3f4ef] py-24">
    <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
        <span class="inline-flex items-center gap-2 text-[13px] font-semibold"><span class="w-2 h-2 rounded-full bg-brand shadow-[0_0_0_4px_rgba(124,92,255,.25)]"></span> Cara pesan</span>
        <h2 class="text-[36px] sm:text-[52px] font-extrabold tracking-[-.045em] leading-[1] mt-4">Empat langkah, tanpa ribet.</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-10">
            @foreach ([
                ['calendar-check', 'Pilih tanggal & paket', 'Stok equipment dan talent dihitung otomatis sesuai tanggal acaramu.'],
                ['sliders-horizontal', 'Sesuaikan kebutuhan', 'Tambah add-on atau gabungkan dengan produk sewa satuan.'],
                ['clipboard-check', 'Checkout tanpa login', "Isi data acara dan venue — jadwal ditahan {$holdHours} jam untukmu."],
                ['message-circle', 'Deal via WhatsApp', "Finalisasi harga, bayar DP {$dpPercent}%, lalu pantau progres di My Bookings."],
            ] as $n => [$icon, $title, $text])
                <div class="bg-white rounded-[24px] p-6 border border-line">
                    <div class="flex items-center justify-between">
                        <span class="grid place-items-center w-12 h-12 rounded-2xl grad text-white shadow-[0_10px_24px_-12px_rgba(177,75,255,.9)]"><i data-lucide="{{ $icon }}" class="w-5 h-5"></i></span>
                        <span class="text-[40px] font-extrabold tracking-tight text-transparent [-webkit-text-stroke:1.5px_#d9d3ff]">0{{ $n + 1 }}</span>
                    </div>
                    <h3 class="text-[17px] font-bold mt-6">{{ $title }}</h3>
                    <p class="text-[13.5px] text-muted leading-relaxed mt-2">{{ $text }}</p>
                </div>
            @endforeach
        </div>
        <div class="mt-6 bg-white border border-line rounded-[24px] px-6 py-5 flex flex-col md:flex-row md:items-center gap-4">
            <span class="grid place-items-center w-12 h-12 rounded-2xl bg-ink text-white shrink-0"><i data-lucide="badge-check" class="w-5 h-5"></i></span>
            <div>
                <div class="text-[15px] font-bold">{{ setting('certified_title', 'Certified Sound & Lighting Technicians Included') }}</div>
                <div class="text-[13px] text-muted mt-0.5">{{ setting('certified_text', 'Every rental tier includes full transport logistics, rig check, and live audio engineer standby.') }}</div>
            </div>
        </div>
    </div>
</section>

{{-- ===== CTA KONSULTASI ===== --}}
<section class="relative bg-ink text-white overflow-hidden">
    @if ($cta = $slides->get(1) ?? $slides->first())
        <img src="{{ $cta->image_url }}" alt="" class="absolute inset-0 w-full h-full object-cover saturate-[1.2]">
    @endif
    <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(8,10,9,.95)_0%,rgba(8,10,9,.78)_45%,rgba(8,10,9,.3)_100%)]"></div>
    <div class="pointer-events-none absolute inset-0 stage-glow"></div>
    <div class="pointer-events-none absolute inset-0 stage-beams opacity-70"></div>
    <div class="relative max-w-[1240px] mx-auto px-4 sm:px-6 py-24 sm:py-28">
        <span class="inline-flex items-center gap-2 text-[13px] font-semibold"><span class="w-2 h-2 rounded-full bg-brand shadow-[0_0_0_4px_rgba(124,92,255,.3)]"></span> Konsultasi gratis</span>
        <h2 class="text-[44px] sm:text-[72px] lg:text-[88px] font-extrabold tracking-[-.045em] leading-[1] mt-5 max-w-4xl">Siap bikin acaramu <span class="hl text-grad">pecah?</span></h2>
        <p class="text-[16px] sm:text-[18px] text-white/75 leading-relaxed max-w-xl mt-6">Ceritain venue, jumlah tamu, dan budget-mu. Tim kami bantu racik rig sound, lighting, dan talent yang pas.</p>
        <div class="flex flex-wrap gap-3 mt-8">
            <a href="{{ $wa }}" target="_blank" class="h-[52px] px-6 rounded-full grad grad-hover text-[14.5px] font-bold flex items-center gap-2"><i data-lucide="message-circle" class="w-4 h-4"></i> Speak with Sound Director</a>
            @include('partials.ui', ['ui' => 'tech-specs', 'class' => 'h-[52px] px-6 rounded-full bg-white/10 border border-white/25 hover:bg-white/15 text-[14.5px] font-bold flex items-center gap-2'])
        </div>
        <div class="flex flex-wrap gap-y-6 mt-14">
            @foreach ([[$categories->sum(fn ($c) => $c->products->count()), 'produk & talent'], [$categories->count(), 'kategori layanan'], [$holdHours.' jam', 'jadwal ditahan setelah checkout']] as $k => [$num, $label])
                <div class="{{ $k ? 'pl-8 sm:pl-10 border-l border-white/20' : '' }} pr-8 sm:pr-10">
                    <div class="text-[40px] font-extrabold tracking-tight text-grad leading-none">{{ $num }}</div>
                    <div class="text-[13px] text-white/65 mt-2">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
