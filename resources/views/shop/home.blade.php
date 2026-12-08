@extends('layouts.app')
@section('title', 'Home')

@section('content')
@php
    $wa = 'https://wa.me/'.setting('whatsapp', '6281234567890').'?text='.urlencode('Halo, saya ingin konsultasi dengan Sound Director '.setting('site_name', 'CJ Entertainment').'.');
    // Kategori paket diambil dari paket yang tampil di beranda.
    $packageCategories = $packages->pluck('category')->filter()->unique('id')->values();
    $holdHours = (int) setting('hold_hours', 48);
    $dpPercent = (int) setting('dp_percent', 30);
    // Hero memutar video bila "Link tombol kedua" pada banner berisi file video langsung (.mp4/.webm).
    $videoOf = fn ($s) => $s->secondary_url && preg_match('/\.(mp4|webm)(\?.*)?$/i', $s->secondary_url) ? $s->secondary_url : null;
    $featured = $packages->first();
    $stage = $slides->get(1) ?? $slides->first();
@endphp

<style>
    html.js .reveal { opacity: 0; transform: translateY(18px); transition: opacity .7s cubic-bezier(.2,.7,.2,1), transform .7s cubic-bezier(.2,.7,.2,1); transition-delay: var(--d, 0ms); }
    html.js .reveal.in { opacity: 1; transform: none; }
    .kenburns { animation: kenburns 20s ease-in-out infinite alternate; }
    @keyframes kenburns { from { transform: scale(1.02) } to { transform: scale(1.1) translate(-1%, -1%) } }
    .glass-dark { background: rgba(12,15,14,.45); border: 1px solid rgba(255,255,255,.18); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); }
    .lift { transition: transform .3s, box-shadow .3s; }
    .lift:hover { transform: translateY(-4px); box-shadow: 0 24px 40px -24px rgba(16,24,40,.28); }
    @media (prefers-reduced-motion: reduce) { .kenburns { animation: none; } html.js .reveal { opacity: 1; transform: none; transition: none; } .lift:hover { transform: none; } }
</style>

<div class="max-w-[1240px] mx-auto px-4 sm:px-6">

    {{-- ===== HERO (Banner Beranda: foto/video panggung) ===== --}}
    <section class="mt-5" x-data="{ i: 0, n: {{ max($slides->count(), 1) }} }" x-init="n > 1 && setInterval(() => i = (i + 1) % n, 7000)">
        <div class="relative rounded-[28px] overflow-hidden bg-ink text-white min-h-[440px] md:min-h-[520px]">
            @forelse ($slides as $k => $s)
                <div x-show="i === {{ $k }}" x-transition.opacity.duration.800ms class="absolute inset-0" @if($k) x-cloak @endif>
                    @if ($video = $videoOf($s))
                        <video class="absolute inset-0 w-full h-full object-cover" src="{{ $video }}" poster="{{ $s->image_url }}" autoplay muted loop playsinline></video>
                    @else
                        <img src="{{ $s->image_url }}" alt="" class="kenburns absolute inset-0 w-full h-full object-cover">
                    @endif
                </div>
            @empty
                <div class="absolute inset-0 stage-glow"></div>
            @endforelse
            <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(8,10,9,.88)_0%,rgba(8,10,9,.55)_45%,rgba(8,10,9,0)_80%)]"></div>
            <div class="pointer-events-none absolute inset-0 stage-beams opacity-60"></div>

            <div class="relative h-full min-h-[440px] md:min-h-[520px] flex flex-col justify-center px-7 sm:px-14 py-14 max-w-2xl">
                @forelse ($slides as $k => $s)
                    <div x-show="i === {{ $k }}" @if($k) x-cloak @endif>
                        @if ($s->eyebrow)<div class="text-[12px] font-bold tracking-[.16em] uppercase text-brand-light">{{ $s->eyebrow }}</div>@endif
                        <h1 class="text-[42px] sm:text-[60px] font-extrabold tracking-[-.04em] leading-[1.02] mt-4">{{ $s->title_bold }} @if ($s->title_light)<span class="text-grad">{{ $s->title_light }}</span>@endif</h1>
                        @if ($s->subtitle)<p class="text-[15px] sm:text-[17px] text-white/75 leading-relaxed mt-5 max-w-md">{{ $s->subtitle }}</p>@endif
                        <div class="flex flex-wrap gap-3 mt-8">
                            <a href="{{ $s->button_url ?: route('packages') }}" class="h-12 px-6 rounded-xl bg-white text-ink text-[14px] font-bold flex items-center gap-2 hover:bg-white/90 transition">{{ $s->button_text ?: 'Lihat paket' }} <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
                            @if ($s->secondary_text)
                                <a href="{{ $s->secondary_url ?: '#' }}" target="_blank" class="h-12 px-6 rounded-xl border border-white/40 text-[14px] font-bold flex items-center gap-2 hover:bg-white/10 transition"><i data-lucide="circle-play" class="w-4 h-4"></i> {{ $s->secondary_text }}</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <h1 class="text-[42px] sm:text-[60px] font-extrabold tracking-[-.04em] leading-[1.02]">Sewa sound, lighting & talent untuk acaramu</h1>
                    <a href="{{ route('packages') }}" class="mt-8 h-12 px-6 rounded-xl bg-white text-ink text-[14px] font-bold inline-flex items-center gap-2 self-start">Lihat paket <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
                @endforelse
            </div>

            @if ($featured)
                <a href="{{ route('packages.show', $featured->slug) }}" class="glass-dark absolute right-5 bottom-14 sm:right-8 sm:bottom-16 rounded-2xl px-4 py-3 hidden sm:block hover:bg-black/60 transition">
                    <div class="text-[11.5px] text-white/65">Paket unggulan</div>
                    <div class="text-[15px] font-bold mt-0.5">{{ $featured->name }}</div>
                    <div class="text-[12px] text-brand-light font-semibold mt-0.5">Mulai {{ rupiah($featured->price) }}</div>
                </a>
            @endif
            @if ($slides->count() > 1)
                <div class="absolute right-5 bottom-5 sm:right-8 sm:bottom-6 flex gap-1.5">
                    @foreach ($slides as $k => $s)
                        <button @click="i = {{ $k }}" :class="i === {{ $k }} ? 'w-6 bg-white' : 'w-2 bg-white/50'" class="h-2 rounded-full transition-all" aria-label="Slide {{ $k + 1 }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ===== JENIS ACARA ===== --}}
    @if ($packageCategories->isNotEmpty())
    <section class="reveal mt-6 bg-white border border-line rounded-2xl px-5 sm:px-7 py-4 flex items-center gap-6 shadow-card">
        <span class="text-[12px] font-extrabold tracking-[.14em] uppercase shrink-0">Jenis acara</span>
        <div class="flex-1 flex items-center gap-2 sm:gap-3 overflow-x-auto scrollbar-none">
            @foreach ($packageCategories as $pc)
                <a href="{{ route('packages', ['type' => $pc->slug]) }}" class="shrink-0 h-10 px-4 rounded-full bg-soft hover:bg-brand-soft hover:text-brand text-[13.5px] font-semibold flex items-center gap-2 transition">
                    @if ($pc->icon)<i data-lucide="{{ $pc->icon }}" class="w-4 h-4"></i>@endif{{ $pc->name }}
                </a>
            @endforeach
        </div>
        <a href="{{ route('packages') }}" class="hidden md:flex text-[13px] font-semibold items-center gap-1 shrink-0 hover:text-brand">Lihat semua <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
    </section>
    @endif

    {{-- ===== KATEGORI PRODUK ===== --}}
    @if ($categories->isNotEmpty())
    <section class="mt-14">
        <div class="flex items-end justify-between mb-5">
            <h2 class="text-[15px] font-extrabold tracking-[.1em] uppercase">Sewa per kategori</h2>
            <a href="{{ route('products') }}" class="text-[13px] font-semibold flex items-center gap-1 hover:text-brand">Semua produk <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
        </div>
        <div class="grid grid-cols-3 lg:grid-cols-{{ min($categories->count(), 6) }} gap-3 sm:gap-4">
            @foreach ($categories as $n => $c)
                @php $cover = $c->products->first(); $isPhoto = $c->card_style === 'photo'; @endphp
                <a href="{{ route('products', ['category' => $c->slug]) }}" class="reveal group text-center" style="--d:{{ $n * 60 }}ms">
                    <div class="aspect-square rounded-2xl overflow-hidden {{ $isPhoto ? 'bg-ink' : 'bg-soft' }} group-hover:ring-2 group-hover:ring-brand transition">
                        @if ($cover)<img src="{{ $cover->image_url }}" alt="{{ $c->name }}" loading="lazy" class="w-full h-full {{ $isPhoto ? 'object-cover' : 'object-contain p-5 mix-blend-multiply' }} group-hover:scale-[1.06] transition duration-500">@endif
                    </div>
                    <div class="text-[14px] font-bold mt-3 group-hover:text-brand">{{ $c->name }}</div>
                    <div class="text-[12px] text-muted">{{ $c->products->count() }} pilihan</div>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===== PAKET UNGGULAN ===== --}}
    @if ($packages->isNotEmpty())
    <section class="mt-16">
        <div class="flex items-end justify-between mb-5">
            <div>
                <h2 class="text-[15px] font-extrabold tracking-[.1em] uppercase">Paket event unggulan</h2>
                <p class="text-[13px] text-muted mt-1">Sound, lighting, talent, transport & engineer dalam satu harga.</p>
            </div>
            <a href="{{ route('packages') }}" class="text-[13px] font-semibold flex items-center gap-1 shrink-0 hover:text-brand">Semua paket <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($packages as $n => $package)
                @php $saved = in_array('package-'.$package->id, $wishKeys ?? []); @endphp
                <div class="reveal lift group bg-white border border-line rounded-2xl p-2.5 flex flex-col" style="--d:{{ $n * 70 }}ms">
                    <a href="{{ route('packages.show', $package->slug) }}" class="relative block aspect-[4/3] rounded-xl overflow-hidden bg-ink">
                        <img src="{{ $package->image_url }}" alt="{{ $package->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-[1.05] transition duration-700">
                        @if ($package->tier)<span class="absolute left-2.5 bottom-2.5 text-[10.5px] font-bold uppercase tracking-wider px-2 py-1 rounded-md bg-white/95 text-ink">{{ $package->tier }}</span>@endif
                        <button type="button" onclick="event.preventDefault(); toggleWish(this, '{{ route('wishlist.toggle', ['package', $package->id]) }}')" class="heart {{ $saved ? 'is-saved' : '' }} absolute top-2.5 right-2.5 grid place-items-center w-9 h-9 rounded-full bg-white shadow-sm" aria-label="Simpan ke wishlist"><i data-lucide="heart" class="w-4 h-4"></i></button>
                    </a>
                    <div class="px-1.5 pt-3.5 pb-1 flex-1 flex flex-col">
                        <a href="{{ route('packages.show', $package->slug) }}" class="text-[15px] font-bold leading-snug hover:text-brand">{{ $package->name }}</a>
                        <div class="text-[12px] text-muted mt-0.5">{{ $package->category?->name ?? $package->badge }}</div>
                        <div class="flex flex-wrap gap-x-3 gap-y-1 text-[12px] text-muted mt-2.5">
                            @if ($package->capacity_max)<span class="flex items-center gap-1"><i data-lucide="users" class="w-3.5 h-3.5"></i>{{ number_format($package->capacity_min, 0, ',', '.') }}–{{ number_format($package->capacity_max, 0, ',', '.') }}</span>@endif
                            @if ($package->power_watts)<span class="flex items-center gap-1"><i data-lucide="zap" class="w-3.5 h-3.5"></i>{{ number_format($package->power_watts, 0, ',', '.') }} W</span>@endif
                        </div>
                        <div class="flex items-end justify-between mt-auto pt-4">
                            <div>
                                <div class="text-[14px] sm:text-[16px] font-extrabold whitespace-nowrap">{{ rupiah($package->price) }}</div>
                                <div class="text-[11px] text-muted">/{{ $package->unit }}</div>
                            </div>
                            <form action="{{ route('cart.package', $package) }}" method="POST">@csrf
                                <button class="grid place-items-center w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-ink hover:bg-brand text-white transition shrink-0" title="Tambah ke keranjang"><i data-lucide="plus" class="w-4 h-4"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===== SEWA SATUAN (tab per kategori) ===== --}}
    @if ($categories->isNotEmpty())
    <section class="mt-16" x-data="{ tab: '{{ $categories->first()->slug }}' }">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-5">
            <h2 class="text-[15px] font-extrabold tracking-[.1em] uppercase">Sewa satuan</h2>
            <div class="flex gap-1 overflow-x-auto scrollbar-none bg-soft p-1 rounded-xl">
                @foreach ($categories as $c)
                    <button @click="tab = '{{ $c->slug }}'" :class="tab === '{{ $c->slug }}' ? 'bg-white text-ink shadow-sm' : 'text-muted hover:text-ink'" class="shrink-0 h-9 px-4 rounded-lg text-[13px] font-semibold transition">{{ $c->name }}</button>
                @endforeach
            </div>
        </div>
        @foreach ($categories as $c)
            <div x-show="tab === '{{ $c->slug }}'" x-transition.opacity.duration.300ms @if(! $loop->first) x-cloak @endif>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($c->products->take(4) as $product)
                        @php $isPhoto = $c->card_style === 'photo'; @endphp
                        <div class="lift group bg-white border border-line rounded-2xl p-2.5 flex flex-col">
                            <div class="relative aspect-[4/3] rounded-xl overflow-hidden {{ $isPhoto ? 'bg-ink' : 'bg-soft' }}">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full {{ $isPhoto ? 'object-cover' : 'object-contain p-4 mix-blend-multiply' }} group-hover:scale-[1.05] transition duration-700">
                                <button type="button" onclick="toggleWish(this, '{{ route('wishlist.toggle', ['product', $product->id]) }}')" class="heart {{ in_array('product-'.$product->id, $wishKeys ?? []) ? 'is-saved' : '' }} absolute top-2.5 right-2.5 grid place-items-center w-9 h-9 rounded-full bg-white shadow-sm" aria-label="Simpan ke wishlist"><i data-lucide="heart" class="w-4 h-4"></i></button>
                            </div>
                            <div class="px-1.5 pt-3.5 pb-1 flex-1 flex flex-col">
                                <h3 class="text-[15px] font-bold leading-snug">{{ $product->name }}</h3>
                                <p class="text-[12px] text-muted mt-0.5 line-clamp-1">{{ $product->subtitle }}</p>
                                <a href="{{ route('products.availability', $product) }}" class="inline-flex items-center gap-1 mt-2 text-[12px] font-semibold text-brand hover:underline"><i data-lucide="calendar-days" class="w-3.5 h-3.5"></i> Cek jadwal</a>
                                <div class="flex items-end justify-between mt-auto pt-4">
                                    <div>
                                        <div class="text-[14px] sm:text-[16px] font-extrabold whitespace-nowrap">{{ rupiah($product->price) }}</div>
                                        <div class="text-[11px] text-muted">/{{ $product->unit }}</div>
                                    </div>
                                    <form action="{{ route('cart.product', $product) }}" method="POST">@csrf
                                        <button class="grid place-items-center w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-ink hover:bg-brand text-white transition shrink-0" title="Tambah ke keranjang"><i data-lucide="plus" class="w-4 h-4"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 text-right">
                    <a href="{{ route('products', ['category' => $c->slug]) }}" class="text-[13px] font-semibold inline-flex items-center gap-1 hover:text-brand">Lihat semua {{ $c->name }} <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>
                </div>
            </div>
        @endforeach
    </section>
    @endif

    {{-- ===== BANNER PANGGUNG (konsultasi) ===== --}}
    <section class="reveal mt-14 relative rounded-[28px] overflow-hidden bg-ink text-white">
        @if ($stage)<img src="{{ $stage->image_url }}" alt="" class="kenburns absolute inset-0 w-full h-full object-cover">@endif
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(8,10,9,.92)_0%,rgba(8,10,9,.6)_50%,rgba(8,10,9,.35)_100%)]"></div>
        <div class="pointer-events-none absolute inset-0 stage-glow"></div>
        <div class="pointer-events-none absolute inset-0 stage-beams opacity-70"></div>
        <div class="relative grid md:grid-cols-[1fr_auto] items-center gap-8 px-7 sm:px-12 py-12 sm:py-14">
            <div>
                <div class="text-[12px] font-bold tracking-[.16em] uppercase text-brand-light">Konsultasi gratis</div>
                <h2 class="text-[34px] sm:text-[44px] font-extrabold tracking-[-.03em] leading-[1.05] mt-3">Siap bikin acaramu pecah?</h2>
                <p class="text-[15px] text-white/75 mt-3 max-w-md">Ceritain venue, jumlah tamu, dan budget-mu. Tim kami racik rig sound, lighting, dan talent yang pas.</p>
                <div class="flex flex-wrap gap-3 mt-7">
                    <a href="{{ $wa }}" target="_blank" class="h-12 px-6 rounded-xl bg-white text-ink text-[14px] font-bold flex items-center gap-2 hover:bg-white/90 transition"><i data-lucide="message-circle" class="w-4 h-4"></i> Speak with Sound Director</a>
                    @include('partials.ui', ['ui' => 'tech-specs', 'class' => 'h-12 px-6 rounded-xl border border-white/40 hover:bg-white/10 text-[14px] font-bold flex items-center gap-2'])
                </div>
            </div>
            <div class="text-center md:text-right">
                <div class="text-[72px] sm:text-[104px] font-extrabold tracking-[-.05em] leading-none text-grad">DP {{ $dpPercent }}%</div>
                <div class="text-[14px] font-semibold text-white/80 mt-1">untuk kunci jadwal — sisanya lunas sebelum acara</div>
            </div>
        </div>
    </section>

    {{-- ===== KEUNGGULAN ===== --}}
    <section class="mt-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ([
            ['badge-check', setting('certified_title', 'Certified Sound & Lighting Technicians Included'), setting('certified_text', 'Every rental tier includes full transport logistics, rig check, and live audio engineer standby.')],
            ['calendar-check', 'Stok per tanggal', 'Equipment & talent dicek otomatis sesuai tanggal acara.'],
            ['clock', "Hold jadwal {$holdHours} jam", 'Jadwal ditahan setelah checkout sambil diskusi harga.'],
            ['file-text', 'Invoice & pembayaran tercatat', 'DP, pelunasan, dan progres acara bisa dipantau di My Bookings.'],
        ] as $n => [$icon, $title, $text])
            <div class="reveal bg-white border border-line rounded-2xl p-5 flex gap-3.5" style="--d:{{ $n * 70 }}ms">
                <span class="grid place-items-center w-11 h-11 rounded-xl bg-brand-soft text-brand shrink-0"><i data-lucide="{{ $icon }}" class="w-5 h-5"></i></span>
                <div class="min-w-0">
                    <div class="text-[14px] font-bold leading-snug">{{ $title }}</div>
                    <div class="text-[12.5px] text-muted mt-1 leading-relaxed line-clamp-2">{{ $text }}</div>
                </div>
            </div>
        @endforeach
    </section>
</div>
@endsection

@push('scripts')
<script>
(() => {
    document.documentElement.classList.add('js');
    const io = new IntersectionObserver((entries) => entries.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
    }), { threshold: .12, rootMargin: '0px 0px -30px 0px' });
    document.querySelectorAll('.reveal').forEach((el) => io.observe(el));
})();
</script>
@endpush
