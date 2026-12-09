{{-- Satu layout untuk website publik & panel admin (/admin/*). --}}
@php $isAdmin = request()->routeIs('admin.*'); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#7C5CFF">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if ($isAdmin)
        <title>@yield('title', 'Dashboard') · Admin {{ setting('site_name', 'CJ Entertainment') }}</title>
    @else
        <title>@yield('title', 'Home') · {{ setting('site_name', 'CJ Entertainment') }}</title>
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        ink: '#0c0f0e',
                        brand: { DEFAULT: '#7C5CFF', light: '#A68FFF', soft: '#EFEBFF', dark: '#5B3FE0' },
                        muted: '#6b6f76',
                        line: '#e8e9ec',
                        soft: '#f4f5f7',
                    },
                    boxShadow: { card: '0 1px 2px rgba(16,24,40,.04), 0 1px 3px rgba(16,24,40,.06)' },
                },
            },
        };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@0.454.0/dist/umd/lucide.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .heart.is-saved svg { fill: #ef4444; stroke: #ef4444; }
        .eyebrow { font-size: 10px; letter-spacing: .14em; font-weight: 700; text-transform: uppercase; }
        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { scrollbar-width: none; }
        .hl { position: relative; white-space: nowrap; color: #A68FFF; }
        .hl::after { content: ""; position: absolute; left: -1%; right: -3%; bottom: -.02em; height: .2em; background: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 20' preserveAspectRatio='none'><path d='M2 14 C 50 4, 120 4, 198 9' stroke='%237C5CFF' stroke-width='5' fill='none' stroke-linecap='round'/></svg>") center/100% 100% no-repeat; }
        @keyframes marquee { from { transform: translateX(0) } to { transform: translateX(-50%) } }
        .marquee { animation: marquee 40s linear infinite; }
        .marquee-rev { animation: marquee 50s linear infinite reverse; }
        /* ===== Efek cahaya panggung ===== */
        .grad { background-image: linear-gradient(120deg, #7C5CFF 0%, #B14BFF 50%, #FF3D8B 100%); }
        .grad-hover { transition: filter .2s, box-shadow .2s; box-shadow: 0 12px 30px -12px rgba(177,75,255,.8); }
        .grad-hover:hover { filter: brightness(1.08) saturate(1.1); box-shadow: 0 16px 40px -12px rgba(255,61,139,.7); }
        .text-grad { background: linear-gradient(100deg, #A68FFF 0%, #D07BFF 45%, #FF5FA2 100%); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .hl.text-grad::after { background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 20' preserveAspectRatio='none'><defs><linearGradient id='g'><stop offset='0' stop-color='%237C5CFF'/><stop offset='1' stop-color='%23FF3D8B'/></linearGradient></defs><path d='M2 14 C 50 4, 120 4, 198 9' stroke='url(%23g)' stroke-width='5' fill='none' stroke-linecap='round'/></svg>"); }
        .lift { transition: transform .3s, box-shadow .3s; }
        .lift:hover { transform: translateY(-4px); box-shadow: 0 24px 40px -24px rgba(16,24,40,.28); }
        @media (prefers-reduced-motion: reduce) { .lift:hover { transform: none; } }
        .stage-glow { background:
            radial-gradient(45% 55% at 12% 0%, rgba(124,92,255,.45), transparent 70%),
            radial-gradient(35% 45% at 88% 8%, rgba(255,61,139,.32), transparent 70%),
            radial-gradient(50% 40% at 55% 105%, rgba(56,189,248,.16), transparent 70%); }
        .stage-beams { background:
            conic-gradient(from 160deg at 18% -12%, transparent 0deg, rgba(166,143,255,.30) 8deg, transparent 18deg),
            conic-gradient(from 178deg at 52% -15%, transparent 0deg, rgba(255,95,162,.22) 7deg, transparent 15deg),
            conic-gradient(from 196deg at 84% -12%, transparent 0deg, rgba(56,189,248,.20) 8deg, transparent 18deg);
            mix-blend-mode: screen; transform-origin: 50% 0; animation: sway 9s ease-in-out infinite alternate; }
        @keyframes sway { from { transform: skewX(-4deg); opacity: .8 } to { transform: skewX(4deg); opacity: 1 } }
        .grid-fade { background-image: linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px); background-size: 56px 56px; -webkit-mask-image: radial-gradient(70% 60% at 50% 40%, #000, transparent); mask-image: radial-gradient(70% 60% at 50% 40%, #000, transparent); }
        @media (prefers-reduced-motion: reduce) { .marquee, .marquee-rev, .stage-beams { animation: none; } }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
@if ($isAdmin)
<body class="bg-[#f3f3f7] text-ink font-sans antialiased" x-data="{ side: false }">
@php
    $menu = [
        // [grup, label, route, ikon, pola aktif, izin yang dibutuhkan, fitur paket (null = selalu ada)]
        ['Operasional', 'Dashboard', 'admin.dashboard', 'layout-dashboard', 'admin.dashboard', 'admin.access', null],
        ['Operasional', 'Booking', 'admin.bookings.index', 'calendar-check', 'admin.bookings.*', 'bookings.view', 'booking'],
        ['Operasional', 'Rekap Uang Masuk', 'admin.cash-receipts.index', 'wallet', 'admin.cash-receipts.*', 'finance.manage', 'cash_receipts'],
        ['Operasional', 'Feedback', 'admin.feedback.index', 'message-square', 'admin.feedback.*', 'bookings.view', 'feedback'],
        ['Katalog', 'Produk & Talent', 'admin.products.index', 'speaker', 'admin.products.*', 'catalog.manage', null],
        ['Katalog', 'Kategori Produk', 'admin.categories.index', 'folder', 'admin.categories.*', 'catalog.manage', null],
        ['Katalog', 'Paket Event', 'admin.packages.index', 'package', 'admin.packages.*', 'catalog.manage', null],
        ['Katalog', 'Kategori Paket', 'admin.package-categories.index', 'tags', 'admin.package-categories.*', 'catalog.manage', null],
        ['Katalog', 'Banner Beranda', 'admin.hero-slides.index', 'image', 'admin.hero-slides.*', 'catalog.manage', null],
        ['Sistem', 'Pengguna', 'admin.users.index', 'users', 'admin.users.*', 'users.manage', 'staff'],
        ['Sistem', 'Audit Log', 'admin.activity-logs.index', 'history', 'admin.activity-logs.*', 'audit.view', 'audit_log'],
        ['Sistem', 'Backup & Restore', 'admin.backups.index', 'database-backup', 'admin.backups.*', 'backup.manage', 'backup'],
        ['Sistem', 'Pengaturan', 'admin.settings', 'settings', 'admin.settings', 'settings.manage', null],
    ];
    // Badge jumlah booking yang masih menunggu konfirmasi.
    $pendingBookings = feature('booking') && auth()->user()->can('bookings.view') ? \App\Models\Booking::where('status', 'pending')->count() : 0;
@endphp
<div class="flex min-h-screen">
    <aside :class="side ? 'translate-x-0' : '-translate-x-full'" class="fixed lg:sticky top-0 z-40 h-screen w-64 bg-ink text-white px-4 py-5 flex flex-col transition lg:translate-x-0 overflow-hidden">
        <div class="pointer-events-none absolute -left-32 -bottom-40 w-96 h-96 rounded-full bg-[radial-gradient(circle,rgba(124,92,255,.4),transparent_65%)]"></div>
        <div class="pointer-events-none absolute -right-40 -top-32 w-80 h-80 rounded-full bg-[radial-gradient(circle,rgba(255,61,139,.22),transparent_65%)]"></div>
        <a href="{{ route('admin.dashboard') }}" class="relative flex items-center gap-3 px-2">
            <span class="grid place-items-center w-9 h-9 rounded-xl grad"><i data-lucide="audio-lines" class="w-4 h-4"></i></span>
            <span class="leading-tight"><span class="block font-extrabold">{{ setting('site_name', 'CJ Entertainment') }}</span><span class="block text-[11px] text-white/50">Admin panel</span></span>
        </a>
        <nav class="relative mt-2 flex-1 overflow-y-auto scrollbar-none">
            @php $group = null; @endphp
            @foreach ($menu as [$grp, $label, $route, $icon, $pattern, $permission, $feature])
                @continue(! auth()->user()->can($permission) || ($feature && ! feature($feature)))
                @if ($grp !== $group)
                    @php $group = $grp; @endphp
                    <div class="text-[10.5px] tracking-[.12em] uppercase font-bold text-white/35 mt-5 mb-1.5 px-3">{{ $grp }}</div>
                @endif
                @php $on = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] mb-0.5 transition {{ $on ? 'grad text-white font-semibold shadow-[0_10px_24px_-10px_rgba(177,75,255,.9)]' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="{{ $icon }}" class="w-4 h-4"></i> {{ $label }}
                    @if ($route === 'admin.bookings.index' && $pendingBookings)
                        <span class="ml-auto text-[10.5px] font-bold px-2 py-0.5 rounded-full {{ $on ? 'bg-white/25' : 'bg-[#ff4d6d]' }}">{{ $pendingBookings }} baru</span>
                    @endif
                </a>
            @endforeach
        </nav>
        <div class="relative mt-4 flex items-center gap-3 p-3 rounded-2xl bg-white/5 border border-white/10">
            <span class="grid place-items-center w-9 h-9 rounded-full grad text-[12px] font-bold shrink-0">{{ strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</span>
            <div class="min-w-0 leading-tight">
                <div class="text-[13px] font-semibold truncate">{{ auth()->user()->name }}</div>
                <div class="text-[11px] text-white/50">{{ auth()->user()->roleLabel() }}</div>
            </div>
            <a href="{{ route('admin.password.edit') }}" class="ml-auto text-white/60 hover:text-white" title="Ganti password"><i data-lucide="key-round" class="w-4 h-4"></i></a>
            <form action="{{ route('logout') }}" method="POST">@csrf
                <button class="text-white/60 hover:text-white" title="Logout"><i data-lucide="log-out" class="w-4 h-4"></i></button>
            </form>
        </div>
    </aside>
    <div x-show="side" @click="side = false" class="fixed inset-0 bg-black/40 z-30 lg:hidden" x-cloak></div>

    <div class="flex-1 min-w-0">
        <header class="bg-soft/80 backdrop-blur h-16 px-4 sm:px-8 flex items-center gap-3 sticky top-0 z-20">
            <button class="lg:hidden grid place-items-center w-10 h-10 rounded-xl bg-white border border-line" @click="side = true"><i data-lucide="menu" class="w-5 h-5"></i></button>
            @unless (request()->routeIs('admin.dashboard'))<h1 class="text-[20px] sm:text-[22px] font-extrabold tracking-[-.03em]">@yield('title', 'Dashboard')</h1>@endunless
            <div class="ml-auto flex items-center gap-2">
                <a href="{{ route('home') }}" target="_blank" class="h-10 px-4 rounded-xl bg-white border border-line text-[13px] font-semibold flex items-center gap-2"><i data-lucide="external-link" class="w-4 h-4"></i><span class="hidden sm:inline">Lihat website</span></a>
            </div>
        </header>
        <main class="px-4 sm:px-8 pb-8 pt-2">
            @if (session('success'))
                <div class="bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-xl px-4 py-3 text-sm mb-4">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="bg-red-50 text-red-700 border border-red-200 rounded-xl px-4 py-3 text-sm mb-4">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@includeWhen(config('plans.demo'), 'partials.demo-panel')
<script>document.addEventListener('DOMContentLoaded', () => lucide.createIcons());</script>
</body>
@else
<body class="bg-white text-ink font-sans antialiased">
    @if (demo_vendor())
        <div class="grad text-white text-center text-[12.5px] font-semibold py-1.5 px-4 no-print">✨ Contoh website untuk {{ demo_vendor() }}</div>
    @endif
    {{-- ===== HEADER ===== --}}
    @php
        $nav = [
            ['Home', route('home'), request()->routeIs('home')],
            ['Products', route('products'), request()->routeIs('products')],
            ['Packages', route('packages'), request()->routeIs('packages*')],
        ];
        if (feature('booking')) {
            $nav[] = ['My Bookings', route('bookings.index'), request()->routeIs('bookings.*')];
        }
        // Header transparan di atas hero gelap (saat ini tidak dipakai: beranda memakai header putih).
        $heroNav = false;
    @endphp
    <div class="bg-ink text-white text-[12px] no-print">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 h-9 flex items-center justify-center gap-3 sm:gap-5 overflow-x-auto scrollbar-none whitespace-nowrap">
            @if (feature('booking'))
                <span class="flex items-center gap-1.5"><i data-lucide="calendar-clock" class="w-3.5 h-3.5 text-brand-light"></i> Jadwal ditahan {{ (int) setting('hold_hours', 48) }} jam setelah checkout</span>
            @else
                <span class="flex items-center gap-1.5"><i data-lucide="message-circle" class="w-3.5 h-3.5 text-brand-light"></i> Cek jadwal & harga langsung via WhatsApp</span>
            @endif
            <span class="text-white/30">|</span>
            <span class="flex items-center gap-1.5"><i data-lucide="wallet" class="w-3.5 h-3.5 text-brand-light"></i> DP {{ (int) setting('dp_percent', 30) }}% untuk konfirmasi</span>
            <span class="hidden sm:inline text-white/30">|</span>
            <span class="hidden sm:flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-brand-light"></i> {{ setting('support_region', 'Bandung, Jawa Barat') }}</span>
        </div>
    </div>
    <header class="{{ $heroNav ? 'absolute inset-x-0 top-0 text-white' : 'sticky top-0 bg-white/95 backdrop-blur border-b border-line' }} z-40 no-print" x-data="{ open: false, menu: false }">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 {{ $heroNav ? 'h-20' : 'h-16' }} flex items-center gap-6">
            @include('partials.ui', ['ui' => 'logo'])

            <nav class="hidden md:flex items-center gap-1 mx-auto">
                @foreach ($nav as [$label, $url, $active])
                    <a href="{{ $url }}" class="relative px-4 py-2 text-[13.5px] transition {{ $active ? 'text-ink font-bold' : 'text-ink/65 font-medium hover:text-ink' }}">{{ $label }}@if ($active)<span class="absolute left-4 right-4 -bottom-[14px] h-[2px] rounded-full grad"></span>@endif</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-3 ml-auto md:ml-0">
                <form action="{{ route('products') }}" method="GET" class="hidden lg:flex items-center gap-2 {{ $heroNav ? 'bg-white/10 border border-white/20' : 'bg-soft' }} rounded-full px-3.5 h-10 w-56">
                    <i data-lucide="search" class="w-4 h-4 {{ $heroNav ? 'text-white/70' : 'text-muted' }}"></i>
                    <input name="q" value="{{ request('q') }}" placeholder="Cari sound, lighting, talent…" class="bg-transparent text-[12px] outline-none w-full {{ $heroNav ? 'placeholder:text-white/60' : 'placeholder:text-muted' }}">
                </form>

                @if (feature('booking'))
                <a href="{{ route('cart.index') }}" class="relative grid place-items-center w-10 h-10 rounded-full {{ $heroNav ? 'bg-white/10 border border-white/20 hover:bg-white/20' : 'hover:bg-soft' }}" title="Keranjang">
                    <i data-lucide="shopping-bag" class="w-[18px] h-[18px]"></i>
                    @if ($cartCount ?? 0)
                        <span class="absolute -top-0.5 -right-0.5 min-w-[17px] h-[17px] px-1 rounded-full bg-brand text-white text-[10px] font-bold grid place-items-center">{{ $cartCount }}</span>
                    @endif
                </a>
                @endif

                <div class="relative" @click.outside="menu = false">
                    <button @click="menu = !menu" class="grid place-items-center w-10 h-10 rounded-full grad text-white" title="Akun">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </button>
                    <div x-cloak x-show="menu" x-transition class="absolute right-0 mt-2 w-56 bg-white text-ink border border-line rounded-xl shadow-lg p-2 text-sm">
                        @auth
                            <div class="px-3 py-2 border-b border-line mb-1">
                                <div class="font-bold">{{ auth()->user()->name }}</div>
                                <div class="text-xs text-muted truncate">{{ auth()->user()->email }}</div>
                            </div>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-soft"><i data-lucide="layout-dashboard" class="w-4 h-4"></i> Admin Panel</a>
                            @endif
                            @if (feature('booking'))<a href="{{ route('bookings.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-soft"><i data-lucide="calendar-check" class="w-4 h-4"></i> My Bookings</a>@endif
                            @if (feature('wishlist'))<a href="{{ route('wishlist') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-soft"><i data-lucide="heart" class="w-4 h-4"></i> Wishlist</a>@endif
                            <form action="{{ route('logout') }}" method="POST">@csrf
                                <button class="w-full flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-soft text-red-600"><i data-lucide="log-out" class="w-4 h-4"></i> Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-soft"><i data-lucide="log-in" class="w-4 h-4"></i> Login</a>
                            <a href="{{ route('register') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-soft"><i data-lucide="user-plus" class="w-4 h-4"></i> Daftar akun</a>
                        @endauth
                    </div>
                </div>

                <button class="md:hidden grid place-items-center w-10 h-10 rounded-full {{ $heroNav ? 'bg-white/10' : 'hover:bg-soft' }}" @click="open = !open"><i data-lucide="menu" class="w-5 h-5"></i></button>
            </div>
        </div>
        <nav x-cloak x-show="open" class="md:hidden border-t border-line bg-white text-ink px-4 py-3 space-y-1">
            <form action="{{ route('products') }}" method="GET" class="flex items-center gap-2 bg-soft rounded-full px-3.5 h-10 mb-2">
                <i data-lucide="search" class="w-4 h-4 text-muted"></i>
                <input name="q" placeholder="Search gear, audio, stages..." class="bg-transparent text-sm outline-none w-full">
            </form>
            @foreach ($nav as [$label, $url, $active])
                <a href="{{ $url }}" class="block px-4 py-2 rounded-lg text-sm font-semibold {{ $active ? 'bg-brand text-white' : 'hover:bg-soft' }}">{{ $label }}</a>
            @endforeach
        </nav>
    </header>

    {{-- ===== SUB BAR: bisa diganti lewat @section('subbar'), atau $bar = 'dispatch' untuk halaman booking ===== --}}
    @if ($__env->hasSection('subbar'))
        @yield('subbar')
    @elseif (($bar ?? null) === 'dispatch')
        <div class="bg-soft/70 border-b border-line no-print">
            <div class="max-w-[1180px] mx-auto px-4 sm:px-6 py-2.5 flex flex-wrap items-center gap-3 text-[10.5px]">
                <span class="flex items-center gap-2 font-bold tracking-[.08em] uppercase"><span class="w-1.5 h-1.5 rounded-full bg-ink"></span> {{ setting('dispatch_hub', 'Fleet Dispatch: Regional Hub Bandung (West Java) Online') }}</span>
                <div class="ml-auto flex items-center gap-4 text-muted">
                    <span class="flex items-center gap-1.5"><i data-lucide="circle-check" class="w-3.5 h-3.5"></i> Insurance Coverage Active</span>
                    <span class="flex items-center gap-1.5"><i data-lucide="clock" class="w-3.5 h-3.5"></i> Rider Changes Cutoff: 48h prior</span>
                </div>
            </div>
        </div>
    @endif

    {{-- ===== FLASH MESSAGE ===== --}}
    @foreach (['success' => 'bg-ink text-white', 'error' => 'bg-red-600 text-white'] as $key => $cls)
        @if (session($key))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition
                 class="fixed bottom-5 right-5 z-50 max-w-sm {{ $cls }} rounded-xl shadow-xl px-4 py-3 text-sm flex items-start gap-3 no-print">
                <i data-lucide="{{ $key === 'success' ? 'circle-check' : 'circle-alert' }}" class="w-5 h-5 shrink-0"></i>
                <span>{{ session($key) }}</span>
                <button @click="show = false" class="ml-2 opacity-70 hover:opacity-100"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
        @endif
    @endforeach
    @if ($errors->any() && ! request()->routeIs('login', 'register', 'checkout'))
        <div class="max-w-[1180px] mx-auto px-4 sm:px-6 mt-4">
            <div class="bg-red-50 text-red-700 border border-red-200 rounded-xl px-4 py-3 text-sm">{{ $errors->first() }}</div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="relative overflow-hidden bg-ink text-white {{ $heroNav ? '' : 'mt-20' }} no-print">
        <div class="pointer-events-none absolute inset-0 stage-glow opacity-60"></div>
        <div class="relative max-w-[1240px] mx-auto px-4 sm:px-6 pt-14 pb-8">
            <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    @include('partials.ui', ['ui' => 'logo'])
                    <p class="text-[12px] text-white/55 leading-relaxed mt-3 max-w-[240px]">{{ setting('tagline', 'Industrial-grade event hardware, live stage production, and premier entertainment bookings on single frictionless rails.') }}</p>
                </div>
                <div>
                    <div class="eyebrow text-white/40 mb-3">Catalog</div>
                    <ul class="space-y-1.5 text-[12px] text-white/55">
                        @foreach ($footerCategories as $c)
                            <li><a href="{{ route('products', ['category' => $c->slug]) }}" class="hover:text-white">{{ $c->name }}</a></li>
                        @endforeach
                        <li><a href="{{ route('packages') }}" class="hover:text-white">Event Packages</a></li>
                    </ul>
                </div>
                <div>
                    <div class="eyebrow text-white/40 mb-3">Operations</div>
                    <ul class="space-y-1.5 text-[12px] text-white/55">
                        <li>Rental Policy &amp; Logistics</li>
                        <li>On-site Engineers</li>
                        <li>Equipment Insurance</li>
                        <li>Enterprise SLA</li>
                    </ul>
                </div>
                <div>
                    <div class="eyebrow text-white/40 mb-3">Direct Support</div>
                    <ul class="space-y-1.5 text-[12px]">
                        <li class="text-white/55">{{ setting('support_region', 'Bandung, Jawa Barat') }}</li>
                        <li><a href="mailto:{{ setting('support_email', 'ops@google.com') }}" class="font-semibold">{{ setting('support_email', 'ops@google.com') }}</a></li>
                        <li class="font-semibold">{{ setting('support_phone', '+62 (21) 5092-8812') }}</li>
                    </ul>
                </div>
            </div>
            <div class="flex flex-wrap justify-between gap-4 text-[11px] text-white/55 mt-14">
                <span>© {{ date('Y') }} {{ setting('company_name', 'PT CJ Entertainment') }} All rights reserved.</span>
                <div class="flex gap-5"><span>Terms of Rental</span><span>Privacy Statement</span><span>Safety Certifications</span></div>
            </div>
        </div>
    </footer>

    @includeWhen(config('plans.demo'), 'partials.demo-panel')
    <script>
        document.addEventListener('DOMContentLoaded', () => window.lucide && lucide.createIcons());
        // Toggle wishlist tanpa reload halaman
        async function toggleWish(btn, url) {
            const res = await fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' } });
            if (res.status === 401) { window.location = '{{ route('login') }}'; return; }
            const data = await res.json();
            btn.classList.toggle('is-saved', data.saved);
        }
    </script>
    @stack('scripts')
</body>
@endif
</html>
