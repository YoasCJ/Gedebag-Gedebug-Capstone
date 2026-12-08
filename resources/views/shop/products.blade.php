@extends('layouts.app')
@section('title', 'Products')

@section('content')
<div class="max-w-[1240px] mx-auto px-4 sm:px-6">
    @include('partials.ui', ['ui' => 'page-hero', 'slide' => 0, 'eyebrow' => 'Equipment & Talent Catalog',
        'title' => $search ? 'Hasil pencarian' : 'Sound, lighting & talent', 'grad' => $search ? '"'.$search.'"' : 'siap tampil.',
        'subtitle' => 'Lihat kalender setiap item untuk cek ketersediaan sesuai tanggal acara.'])

    <div class="flex gap-2 overflow-x-auto scrollbar-none mt-6 pb-1 sticky top-16 z-10 bg-white/90 backdrop-blur py-3 -mx-1 px-1">
        <a href="{{ route('products', array_filter(['q' => $search])) }}" class="shrink-0 h-9 px-4 rounded-xl border text-[12px] font-semibold flex items-center gap-2 {{ ! $active ? 'grad text-white border-transparent' : 'border-line bg-white hover:bg-brand-soft hover:text-brand' }}">
            <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i> All
        </a>
        @foreach ($categories as $c)
            <a href="{{ route('products', array_filter(['category' => $c->slug, 'q' => $search])) }}" class="shrink-0 h-9 px-4 rounded-xl border text-[12px] font-semibold flex items-center gap-2 {{ $active === $c->slug ? 'grad text-white border-transparent' : 'border-line bg-white hover:bg-brand-soft hover:text-brand' }}">
                <i data-lucide="{{ $c->icon ?: 'box' }}" class="w-3.5 h-3.5"></i> {{ $c->name }}
            </a>
        @endforeach
        <a href="{{ route('packages') }}" class="shrink-0 h-9 px-4 rounded-xl border border-line text-[12px] font-semibold flex items-center gap-2 hover:bg-soft"><i data-lucide="package" class="w-3.5 h-3.5"></i> Packages</a>
    </div>

    @forelse ($grouped as $g)
        <section class="mt-10">
            <h2 class="text-[15px] font-extrabold tracking-[.1em] uppercase">{{ $g['category']->name }}</h2>
            <p class="text-[13px] text-muted mt-1 mb-5">{{ $g['category']->description }}</p>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ($g['products'] as $product)
                    @include('partials.ui', ['ui' => 'product'])
                @endforeach
            </div>
        </section>
    @empty
        @if ($packages->isEmpty())
            <div class="mt-16 text-center text-muted">
                <i data-lucide="search-x" class="w-10 h-10 mx-auto mb-3"></i>
                Tidak ada produk yang cocok.
            </div>
        @endif
    @endforelse

    @if ($packages->isNotEmpty())
        <section class="mt-10">
            <h2 class="text-[15px] font-extrabold tracking-[.1em] uppercase mb-5">Packages</h2>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ($packages as $package)
                    @include('partials.ui', ['ui' => 'package', 'variant' => 'compact'])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
