{{-- Komponen kecil yang dipakai ulang. Pakai: @include('partials.ui', ['ui' => 'logo|tech-specs|badges|page-hero|product|package', ...]) --}}
@switch($ui)
@case('logo')
    <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
        @if (demo_vendor())
            <span class="grid place-items-center w-9 h-9 rounded-xl grad text-white font-extrabold text-[13px]">{{ collect(explode(' ', demo_vendor()))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('') }}</span>
        @elseif (setting('logo'))
            <img src="{{ media_url(setting('logo')) }}" alt="{{ setting('site_name', 'CJ Entertainment') }}" class="h-7 w-auto">
        @else
            <span class="grid place-items-center w-9 h-9 rounded-xl grad text-white"><i data-lucide="audio-lines" class="w-4 h-4"></i></span>
        @endif
        <span class="font-extrabold tracking-tight text-[18px]">{{ setting('site_name', 'CJ Entertainment') }}</span>
    </a>
    @break

@case('tech-specs'){{-- Variabel: $class --}}
    @if (setting('tech_specs_file'))
        <a href="{{ media_url(setting('tech_specs_file')) }}" target="_blank" download class="{{ $class }}"><i data-lucide="download" class="w-4 h-4"></i> Download Tech Specs</a>
    @else
        <a href="mailto:{{ setting('support_email', 'ops@google.com') }}?subject={{ urlencode('Request Tech Specs') }}" class="{{ $class }}"><i data-lucide="download" class="w-4 h-4"></i> Download Tech Specs</a>
    @endif
    @break

@case('badges'){{-- Badge status booking. Variabel: $booking --}}
    <span class="text-[10px] font-bold tracking-[.1em] text-muted">#{{ $booking->code }}</span>
    @php($statusCls = ['confirmed' => 'bg-ink text-white', 'pending' => 'bg-soft text-ink', 'completed' => 'bg-emerald-600 text-white', 'cancelled' => 'bg-red-100 text-red-700'][$booking->status])
    <span class="inline-flex items-center gap-1 text-[9.5px] font-bold tracking-[.08em] uppercase px-2 py-0.5 rounded {{ $statusCls }}">
        <span class="w-1.5 h-1.5 rounded-full {{ $booking->status === 'confirmed' ? 'bg-emerald-400' : 'bg-current' }}"></span>{{ \App\Models\Booking::STATUSES[$booking->status] }}
    </span>
    @if ($booking->status !== 'cancelled')
        <span class="text-[9.5px] font-bold tracking-[.08em] uppercase px-2 py-0.5 rounded {{ $booking->payment_status === 'dp_paid' ? 'bg-blue-50 text-blue-700' : 'bg-soft' }}">{{ $booking->payment_label }}</span>
    @endif
    @break

@case('page-hero'){{-- Banner halaman (foto konser dari Banner Beranda). Variabel: $eyebrow, $title, $grad (opsional), $subtitle, $slide (urutan banner), $chip (opsional) --}}
    @php($heroSlides = \App\Models\HeroSlide::where('is_active', true)->orderBy('sort_order')->get())
    @php($heroImg = ($heroSlides->get($slide ?? 0) ?? $heroSlides->first())?->image_url)
    <section class="relative mt-5 rounded-[28px] overflow-hidden bg-ink text-white isolate">
        @if ($heroImg)<img src="{{ $heroImg }}" alt="" class="absolute inset-0 -z-10 w-full h-full object-cover">@else<div class="absolute inset-0 -z-10 stage-glow"></div>@endif
        <div class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(8,10,9,.92)_0%,rgba(8,10,9,.62)_50%,rgba(8,10,9,.12)_100%)]"></div>
        <div class="pointer-events-none absolute inset-0 -z-10 stage-beams opacity-50"></div>
        <div class="px-7 sm:px-12 py-10 sm:py-14 max-w-2xl">
            @if (! empty($eyebrow))<div class="text-[12px] font-bold tracking-[.16em] uppercase text-brand-light">{{ $eyebrow }}</div>@endif
            <h1 class="text-[32px] sm:text-[46px] font-extrabold tracking-[-.04em] leading-[1.05] mt-3">{{ $title }} @if (! empty($grad))<span class="text-grad">{{ $grad }}</span>@endif</h1>
            @if (! empty($subtitle))<p class="text-[14px] sm:text-[15.5px] text-white/75 leading-relaxed mt-4 max-w-lg">{{ $subtitle }}</p>@endif
            @if (! empty($chip))<div class="inline-flex items-center gap-2 mt-6 rounded-full bg-white/10 border border-white/20 backdrop-blur px-4 h-9 text-[12px] font-semibold"><i data-lucide="shield-check" class="w-4 h-4 text-brand-light"></i> {{ $chip }}</div>@endif
        </div>
    </section>
    @break

@case('product'){{-- Kartu produk / talent (sama dengan kartu di beranda). Variabel: $product --}}
    @php($isPhoto = $product->category?->card_style === 'photo')
    <div class="lift group bg-white border border-line rounded-2xl p-2.5 flex flex-col">
        <div class="relative aspect-[4/3] rounded-xl overflow-hidden {{ $isPhoto ? 'bg-ink' : 'bg-soft' }}">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"
                 class="w-full h-full {{ $isPhoto ? 'object-cover' : 'object-contain p-4 mix-blend-multiply' }} group-hover:scale-[1.05] transition duration-700">
            @if (feature('wishlist'))
            <button type="button" onclick="toggleWish(this, '{{ route('wishlist.toggle', ['product', $product->id]) }}')"
                    class="heart {{ in_array('product-'.$product->id, $wishKeys ?? []) ? 'is-saved' : '' }} absolute top-2.5 right-2.5 grid place-items-center w-9 h-9 rounded-full bg-white shadow-sm" aria-label="Simpan ke wishlist">
                <i data-lucide="heart" class="w-4 h-4"></i>
            </button>
            @endif
        </div>
        <div class="px-1.5 pt-3.5 pb-1 flex-1 flex flex-col">
            <h3 class="text-[15px] font-bold leading-snug">{{ $product->name }}</h3>
            <p class="text-[12px] text-muted mt-0.5 line-clamp-1">{{ $product->subtitle }}</p>
            @if (feature('booking'))
                <a href="{{ route('products.availability', $product) }}" class="inline-flex items-center gap-1 mt-2 text-[12px] font-semibold text-brand hover:underline"><i data-lucide="calendar-days" class="w-3.5 h-3.5"></i> Cek jadwal</a>
            @endif
            <div class="flex items-end justify-between mt-auto pt-4">
                <div>
                    <div class="text-[14px] sm:text-[16px] font-extrabold whitespace-nowrap">{{ rupiah($product->price) }}</div>
                    <div class="text-[11px] text-muted">/{{ $product->unit }}</div>
                </div>
                @if (feature('booking'))
                    <form action="{{ route('cart.product', $product) }}" method="POST">@csrf
                        <button class="grid place-items-center w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-ink hover:bg-brand text-white transition shrink-0" title="Tambah ke keranjang"><i data-lucide="plus" class="w-4 h-4"></i></button>
                    </form>
                @else
                    <a href="{{ wa_link('Halo, saya mau tanya sewa '.$product->name.' ('.rupiah($product->price).'/'.$product->unit.'). Apakah tersedia?') }}" target="_blank" rel="noopener" class="grid place-items-center w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white transition shrink-0" title="Tanya via WhatsApp"><i data-lucide="message-circle" class="w-4 h-4"></i></a>
                @endif
            </div>
        </div>
    </div>
    @break

@case('package'){{-- Kartu paket (sama dengan kartu di beranda). Variabel: $package, $variant ('compact' / 'full') --}}
    @php($variant = $variant ?? 'full')
    @php($saved = in_array('package-'.$package->id, $wishKeys ?? []))
    @php($soldOut = feature('booking') && $variant === 'full' && ($package->available ?? 1) < 1)
    <div class="lift group bg-white border border-line rounded-2xl p-2.5 flex flex-col">
        <a href="{{ route('packages.show', $package->slug) }}" class="relative block aspect-[4/3] rounded-xl overflow-hidden bg-ink">
            <img src="{{ $package->image_url }}" alt="{{ $package->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-[1.05] transition duration-700">
            @if ($package->tier)<span class="absolute left-2.5 bottom-2.5 text-[10.5px] font-bold uppercase tracking-wider px-2 py-1 rounded-md bg-white/95 text-ink">{{ $package->tier }}</span>@endif
            @if (feature('wishlist'))
            <button type="button" onclick="event.preventDefault(); toggleWish(this, '{{ route('wishlist.toggle', ['package', $package->id]) }}')"
                    class="heart {{ $saved ? 'is-saved' : '' }} absolute top-2.5 right-2.5 grid place-items-center w-9 h-9 rounded-full bg-white shadow-sm" aria-label="Simpan ke wishlist">
                <i data-lucide="heart" class="w-4 h-4"></i>
            </button>
            @endif
        </a>
        <div class="px-1.5 pt-3.5 pb-1 flex-1 flex flex-col">
            <a href="{{ route('packages.show', $package->slug) }}" class="text-[15px] font-bold leading-snug hover:text-brand">{{ $package->name }}</a>
            <div class="text-[12px] text-muted mt-0.5">{{ $package->category?->name ?? $package->badge }}</div>
            @if ($variant === 'full')
                <p class="text-[12px] text-muted mt-2 line-clamp-2">{{ $package->summary }}</p>
            @endif
            <div class="flex flex-wrap gap-x-3 gap-y-1 text-[12px] text-muted mt-2.5">
                @if ($package->capacity_max)<span class="flex items-center gap-1"><i data-lucide="users" class="w-3.5 h-3.5"></i>{{ number_format($package->capacity_min, 0, ',', '.') }}–{{ number_format($package->capacity_max, 0, ',', '.') }}</span>@endif
                @if ($package->power_watts)<span class="flex items-center gap-1"><i data-lucide="zap" class="w-3.5 h-3.5"></i>{{ number_format($package->power_watts, 0, ',', '.') }} W</span>@endif
            </div>
            @if ($variant === 'full' && feature('booking'))
                <div class="flex items-center gap-1.5 text-[11.5px] font-semibold mt-3">
                    <span class="w-1.5 h-1.5 rounded-full {{ $soldOut ? 'bg-red-500' : 'bg-emerald-500' }}"></span>
                    {{ $soldOut ? 'Stok habis' : 'Tersedia · jadwal dicek saat checkout' }}
                </div>
            @endif
            <div class="flex items-end justify-between mt-auto pt-4">
                <div>
                    <div class="text-[14px] sm:text-[16px] font-extrabold whitespace-nowrap">{{ rupiah($package->price) }}</div>
                    <div class="text-[11px] text-muted">/{{ $package->unit }}</div>
                </div>
                <div class="flex items-center gap-2">
                    @if ($variant === 'full')<a href="{{ route('packages.show', $package->slug) }}" class="hidden sm:block text-[12px] font-semibold hover:text-brand">Detail</a>@endif
                    @if (feature('booking'))
                        <form action="{{ route('cart.package', $package) }}" method="POST">@csrf
                            <button class="grid place-items-center w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-ink hover:bg-brand text-white transition shrink-0 disabled:opacity-40" title="Tambah ke keranjang" @disabled($soldOut)><i data-lucide="plus" class="w-4 h-4"></i></button>
                        </form>
                    @else
                        <a href="{{ wa_link('Halo, saya tertarik dengan '.$package->name.' ('.rupiah($package->price).'/'.$package->unit.'). Bisa minta info jadwal dan detailnya?') }}" target="_blank" rel="noopener" class="grid place-items-center w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white transition shrink-0" title="Tanya via WhatsApp"><i data-lucide="message-circle" class="w-4 h-4"></i></a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @break
@endswitch
