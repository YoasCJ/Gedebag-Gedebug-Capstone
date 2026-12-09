@extends('layouts.app')
@section('title', 'Feedback Customer')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap justify-between items-center gap-3">
        <p class="text-[13.5px] text-muted">Rating dan komentar customer setelah acara selesai.</p>
        <form method="GET" class="flex gap-2">
            <input type="month" name="month" aria-label="Bulan feedback" value="{{ $month }}" required class="rounded-xl border border-line bg-white px-3 h-11 text-sm outline-none focus:border-brand">
            <button class="h-11 px-5 rounded-xl grad grad-hover text-white text-[13px] font-bold inline-flex items-center gap-2"><i data-lucide="filter" class="w-4 h-4"></i> Tampilkan</button>
        </form>
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div class="relative overflow-hidden rounded-[20px] bg-ink text-white p-5">
            <div class="pointer-events-none absolute -right-16 -top-20 w-64 h-64 rounded-full bg-[radial-gradient(circle,rgba(124,92,255,.6),transparent_65%)]"></div>
            <div class="pointer-events-none absolute -left-10 -bottom-24 w-56 h-56 rounded-full bg-[radial-gradient(circle,rgba(255,61,139,.35),transparent_65%)]"></div>
            <div class="relative flex items-center justify-between text-[13px] text-white/60 font-medium">Rata-rata rating
                <span class="grid place-items-center w-9 h-9 rounded-xl bg-white/10"><i data-lucide="star" class="w-4 h-4"></i></span></div>
            <div class="relative flex items-end gap-3 mt-6">
                <div class="text-[30px] font-extrabold tracking-[-.03em]">{{ $averageRating !== null ? number_format($averageRating, 1, ',', '.') : '–' }}<span class="text-[16px] text-white/50"> / 5</span></div>
                @if ($averageRating !== null)
                    <div class="flex gap-0.5 mb-2">@for ($i = 1; $i <= 5; $i++)<i data-lucide="star" class="w-4 h-4 {{ $i <= round($averageRating) ? 'text-amber-400 fill-amber-400' : 'text-white/25' }}"></i>@endfor</div>
                @endif
            </div>
        </div>
        <div class="rounded-[20px] bg-white border border-line p-5">
            <div class="flex items-center justify-between text-[13px] text-muted font-medium">Feedback masuk bulan ini
                <span class="grid place-items-center w-9 h-9 rounded-xl bg-brand-soft text-brand"><i data-lucide="message-square" class="w-4 h-4"></i></span></div>
            <div class="text-[30px] font-extrabold tracking-[-.03em] mt-6">{{ $entries->total() }}</div>
        </div>
    </div>
    <div class="bg-white rounded-[20px] border border-line overflow-x-auto">
        <table class="w-full text-[13px] text-left">
            <thead class="bg-soft/60 text-left text-[11px] uppercase tracking-wider text-muted"><tr><th class="px-4 py-3 font-semibold">Tanggal kirim</th><th class="px-4 py-3 font-semibold">Booking</th><th class="px-4 py-3 font-semibold">Customer</th><th class="px-4 py-3 font-semibold">Rating</th><th class="px-4 py-3 font-semibold">Komentar</th></tr></thead>
            <tbody class="divide-y divide-line">
                @forelse ($entries as $feedback)
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $feedback->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3"><a class="font-semibold text-brand hover:underline" href="{{ route('admin.bookings.show', $feedback->booking) }}">{{ $feedback->booking->code }}</a></td>
                        <td class="px-4 py-3">{{ $feedback->booking->customer_name }}</td>
                        <td class="px-4 py-3 whitespace-nowrap"><span class="inline-flex items-center gap-1 font-semibold"><i data-lucide="star" class="w-3.5 h-3.5 text-amber-400 fill-amber-400"></i>{{ $feedback->rating }} / 5</span></td>
                        <td class="px-4 py-3 whitespace-pre-wrap break-words">{{ $feedback->comment ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-5 text-center text-muted">Belum ada feedback untuk bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $entries->links() }}
</div>
@endsection
