{{-- Halaman login & daftar. Variabel: $mode ('login' | 'register') --}}
@extends('layouts.app')
@section('title', $mode === 'login' ? 'Login' : 'Daftar')
@section('subbar')@endsection

@section('content')
@if ($mode === 'login')
<div class="max-w-[1000px] mx-auto px-4 sm:px-6 pt-10">
    <div class="grid md:grid-cols-[1fr_1.05fr] bg-white border border-line rounded-[28px] overflow-hidden shadow-card">
        @php($authSlide = \App\Models\HeroSlide::where('is_active', true)->orderBy('sort_order')->get()->get(0))
        <div class="relative hidden md:flex flex-col justify-end p-9 bg-ink text-white isolate min-h-[520px]">
            @if ($authSlide)<img src="{{ $authSlide->image_url }}" alt="" class="absolute inset-0 -z-10 w-full h-full object-cover">@endif
            <div class="absolute inset-0 -z-10 bg-[linear-gradient(0deg,rgba(8,10,9,.92)_0%,rgba(8,10,9,.35)_60%,rgba(8,10,9,.1)_100%)]"></div>
            <div class="pointer-events-none absolute inset-0 -z-10 stage-beams opacity-50"></div>
            <div class="text-[12px] font-bold tracking-[.16em] uppercase text-brand-light">{{ setting('site_name', 'CJ Entertainment') }}</div>
            <div class="text-[34px] font-extrabold tracking-[-.04em] leading-[1.05] mt-3">Panggungmu, <span class="text-grad">kami yang siapkan.</span></div>
            <p class="text-[14px] text-white/75 mt-3 max-w-xs">Pantau booking, pembayaran DP dan invoice acara dari satu tempat.</p>
        </div>
        <div class="p-8 sm:p-10">
        <h1 class="text-2xl font-extrabold tracking-[-.02em]">Masuk ke akun</h1>
        <p class="text-[13px] text-muted mt-1">Kelola booking, pembayaran & invoice event Anda.</p>
        <form method="POST" action="{{ route('login') }}" class="space-y-4 mt-6">
            @csrf
            @error('email')<div class="bg-red-50 text-red-700 rounded-xl px-4 py-2.5 text-sm">{{ $message }}</div>@enderror
            <div>
                <label class="text-[12px] font-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full h-11 px-4 rounded-xl border border-line mt-1 text-sm outline-none focus:border-brand focus:ring-4 focus:ring-brand/10">
            </div>
            <div>
                <label class="text-[12px] font-semibold">Password</label>
                <input type="password" name="password" required class="w-full h-11 px-4 rounded-xl border border-line mt-1 text-sm outline-none focus:border-brand focus:ring-4 focus:ring-brand/10">
            </div>
            <label class="flex items-center gap-2 text-[12px]"><input type="checkbox" name="remember" class="accent-[#7C5CFF]"> Ingat saya <span class="text-muted">(tidak berlaku untuk akun staf)</span></label>
            <button class="w-full h-12 rounded-xl grad grad-hover text-white text-[13px] font-bold">Login</button>
        </form>
        <p class="text-[12px] text-muted text-center mt-5">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-brand hover:underline">Daftar</a></p>
        </div>
    </div>
</div>
@else
<div class="max-w-[1080px] mx-auto px-4 sm:px-6 pt-10">
    <div class="grid md:grid-cols-[1fr_1.05fr] bg-white border border-line rounded-[28px] overflow-hidden shadow-card">
        @php($authSlide = \App\Models\HeroSlide::where('is_active', true)->orderBy('sort_order')->get()->get(1))
        <div class="relative hidden md:flex flex-col justify-end p-9 bg-ink text-white isolate min-h-[520px]">
            @if ($authSlide)<img src="{{ $authSlide->image_url }}" alt="" class="absolute inset-0 -z-10 w-full h-full object-cover">@endif
            <div class="absolute inset-0 -z-10 bg-[linear-gradient(0deg,rgba(8,10,9,.92)_0%,rgba(8,10,9,.35)_60%,rgba(8,10,9,.1)_100%)]"></div>
            <div class="pointer-events-none absolute inset-0 -z-10 stage-beams opacity-50"></div>
            <div class="text-[12px] font-bold tracking-[.16em] uppercase text-brand-light">{{ setting('site_name', 'CJ Entertainment') }}</div>
            <div class="text-[34px] font-extrabold tracking-[-.04em] leading-[1.05] mt-3">Mulai acara <span class="text-grad">pertamamu.</span></div>
            <p class="text-[14px] text-white/75 mt-3 max-w-xs">Daftar sekali, lalu booking sound, lighting dan talent kapan saja.</p>
        </div>
        <div class="p-8 sm:p-10">
        <h1 class="text-2xl font-extrabold tracking-[-.02em]">Buat akun</h1>
        <p class="text-[13px] text-muted mt-1">Untuk melakukan booking peralatan & talent.</p>
        <form method="POST" action="{{ route('register') }}" class="space-y-4 mt-6">
            @csrf
            @if ($errors->any())
                <div class="bg-red-50 text-red-700 rounded-xl px-4 py-2.5 text-sm">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            @endif
            @php($input = 'w-full h-11 px-4 rounded-xl border border-line mt-1 text-sm outline-none focus:border-brand focus:ring-4 focus:ring-brand/10')
            <div><label class="text-[12px] font-semibold">Nama lengkap *</label><input name="name" value="{{ old('name') }}" required class="{{ $input }}"></div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div><label class="text-[12px] font-semibold">Email *</label><input type="email" name="email" value="{{ old('email') }}" required class="{{ $input }}"></div>
                <div><label class="text-[12px] font-semibold">No. HP *</label><input name="phone" value="{{ old('phone') }}" required class="{{ $input }}"></div>
            </div>
            <div><label class="text-[12px] font-semibold">Perusahaan (opsional)</label><input name="company" value="{{ old('company') }}" class="{{ $input }}"></div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div><label class="text-[12px] font-semibold">Password *</label><input type="password" name="password" required class="{{ $input }}"></div>
                <div><label class="text-[12px] font-semibold">Ulangi password *</label><input type="password" name="password_confirmation" required class="{{ $input }}"></div>
            </div>
            <button class="w-full h-12 rounded-xl grad grad-hover text-white text-[13px] font-bold">Daftar</button>
        </form>
        <p class="text-[12px] text-muted text-center mt-5">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-brand hover:underline">Login</a></p>
        </div>
    </div>
</div>
@endif
@endsection
