@extends('layouts.app')
@section('title', 'Rekap Uang Masuk')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap justify-between items-center gap-3">
        <p class="text-[13.5px] text-muted">Pembayaran yang sudah diverifikasi, per bulan.</p>
        <form method="GET" class="flex gap-2">
            <input type="month" name="month" aria-label="Bulan laporan" value="{{ $month }}" required class="rounded-xl border border-line bg-white px-3 h-11 text-sm outline-none focus:border-brand">
            <button class="h-11 px-5 rounded-xl grad grad-hover text-white text-[13px] font-bold inline-flex items-center gap-2"><i data-lucide="filter" class="w-4 h-4"></i> Tampilkan</button>
        </form>
    </div>
    <div class="grid sm:grid-cols-[1.3fr_1fr] gap-4">
        <div class="relative overflow-hidden rounded-[20px] bg-ink text-white p-5">
            <div class="pointer-events-none absolute -right-16 -top-20 w-64 h-64 rounded-full bg-[radial-gradient(circle,rgba(124,92,255,.6),transparent_65%)]"></div>
            <div class="pointer-events-none absolute -left-10 -bottom-24 w-56 h-56 rounded-full bg-[radial-gradient(circle,rgba(255,61,139,.35),transparent_65%)]"></div>
            <div class="relative flex items-center justify-between text-[13px] text-white/60 font-medium">Total uang masuk bulan ini
                <span class="grid place-items-center w-9 h-9 rounded-xl bg-white/10"><i data-lucide="wallet" class="w-4 h-4"></i></span></div>
            <div class="relative text-[30px] font-extrabold tracking-[-.03em] mt-6">{{ rupiah($received) }}</div>
        </div>
        <div class="rounded-[20px] bg-white border border-line p-5">
            <div class="flex items-center justify-between text-[13px] text-muted font-medium">Peminjam unik (berdasarkan bulan mulai sewa)
                <span class="grid place-items-center w-9 h-9 rounded-xl bg-brand-soft text-brand"><i data-lucide="users" class="w-4 h-4"></i></span></div>
            <div class="text-[30px] font-extrabold tracking-[-.03em] mt-6">{{ $renters }}</div>
        </div>
    </div>
    <div class="bg-white rounded-[20px] border border-line overflow-x-auto">
        <table class="w-full text-[13px] text-left">
            <thead class="bg-soft/60 text-left text-[11px] uppercase tracking-wider text-muted"><tr><th class="px-4 py-3 font-semibold">Tanggal bayar</th><th class="px-4 py-3 font-semibold">Booking</th><th class="px-4 py-3 font-semibold">Customer</th><th class="px-4 py-3 font-semibold">Metode</th><th class="px-4 py-3 font-semibold">Referensi</th><th class="px-4 py-3 font-semibold text-right">Nominal</th></tr></thead>
            <tbody class="divide-y divide-line">
                @forelse ($payments as $payment)
                    <tr>
                        <td class="px-4 py-3">{{ $payment->paid_at?->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3"><a class="font-semibold text-brand hover:underline" href="{{ route('admin.bookings.show', $payment->booking) }}">{{ $payment->booking->code }}</a></td>
                        <td class="px-4 py-3">{{ $payment->booking->customer_name }}</td>
                        <td class="px-4 py-3">{{ $payment->method }}</td>
                        <td class="px-4 py-3">{{ $payment->reference ?: '—' }}</td>
                        <td class="px-4 py-3 text-right">{{ rupiah($payment->amount) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-5 text-center text-muted">Belum ada pembayaran terverifikasi untuk bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $payments->links() }}
</div>
@endsection
