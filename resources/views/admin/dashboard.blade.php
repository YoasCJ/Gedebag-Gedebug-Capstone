@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    // Angka tambahan untuk tampilan dashboard (dihitung di view, controller tidak diubah).
    $open = \App\Models\Booking::whereIn('status', ['pending', 'confirmed'])->get();
    $verified = \App\Models\Payment::where('status', 'verified')->get(['amount', 'paid_at', 'created_at']);
    $paidOn = fn ($p) => $p->paid_at ?? $p->created_at;
    $monthly = array_fill(1, 12, 0);
    foreach ($verified as $p) {
        if ($paidOn($p)->year === now()->year) { $monthly[$paidOn($p)->month] += $p->amount; }
    }
    $lastMonthDate = now()->subMonthNoOverflow();
    $lastMonth = $verified->filter(fn ($p) => $paidOn($p)->isSameMonth($lastMonthDate))->sum('amount');
    $thisMonth = $monthly[now()->month];
    $dash = [
        'revenue_total' => $verified->sum('amount'),
        'revenue_month' => $thisMonth,
        'revenue_change' => $lastMonth > 0 ? (int) round(($thisMonth - $lastMonth) / $lastMonth * 100) : null,
        'active' => $stats['Booking aktif'],
        'active_week' => $open->where('created_at', '>=', now()->subWeek())->count(),
        'pending_payments' => $stats['Menunggu verifikasi bayar'],
        'pending_amount' => $pendingPayments->sum('amount'),
        'receivable_count' => $open->filter(fn ($b) => $b->remaining > 0)->count(),
    ];
    $statusCounts = collect(\App\Models\Booking::STATUSES)->map(fn ($label, $key) => \App\Models\Booking::where('status', $key)->where('created_at', '>=', now()->subDays(30))->count());

    $hour = now()->hour;
    $greet = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $maxMonth = max(max($monthly), 1);
    $statusColors = ['pending' => '#f5b83d', 'confirmed' => '#7C5CFF', 'completed' => '#0c0f0e', 'cancelled' => '#ff6b81'];
    $statusTotal = max($statusCounts->sum(), 1);
    $short = fn (int $n) => $n >= 1_000_000 ? 'Rp'.rtrim(rtrim(number_format($n / 1_000_000, 1, ',', '.'), '0'), ',').' jt' : rupiah($n);
@endphp

{{-- Sapaan --}}
<div class="flex flex-col md:flex-row md:items-end justify-between gap-3">
    <div>
        <h1 class="text-[26px] font-extrabold tracking-[-.03em]">{{ $greet }}, {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }}</h1>
        <p class="text-[13.5px] text-muted mt-1">{{ now()->locale('id')->translatedFormat('l, j F Y') }}
            @if (feature('booking') && $dash['pending_payments']) · <span class="text-ink font-semibold">{{ $dash['pending_payments'] }} pembayaran butuh verifikasi</span>@endif
        </p>
    </div>
    @if (feature('booking') && auth()->user()->can('bookings.view'))
        <a href="{{ route('admin.bookings.calendar') }}" class="h-11 px-5 rounded-xl grad grad-hover text-white text-[13.5px] font-bold inline-flex items-center gap-2 self-start md:self-auto"><i data-lucide="calendar-days" class="w-4 h-4"></i> Buka kalender</a>
    @endif
</div>

@if (feature('booking'))
{{-- Kartu angka --}}
<div class="grid sm:grid-cols-2 xl:grid-cols-[1.25fr_1fr_1fr_1fr] gap-4 mt-6">
    <div class="relative overflow-hidden rounded-[20px] bg-ink text-white p-5">
        <div class="pointer-events-none absolute -right-16 -top-20 w-64 h-64 rounded-full bg-[radial-gradient(circle,rgba(124,92,255,.6),transparent_65%)]"></div>
        <div class="pointer-events-none absolute -left-10 -bottom-24 w-56 h-56 rounded-full bg-[radial-gradient(circle,rgba(255,61,139,.35),transparent_65%)]"></div>
        <div class="relative flex items-center justify-between text-[13px] text-white/60 font-medium">Pendapatan diterima · {{ $months[now()->month - 1] }}
            <span class="grid place-items-center w-9 h-9 rounded-xl bg-white/10"><i data-lucide="wallet" class="w-4 h-4"></i></span></div>
        <div class="relative text-[30px] font-extrabold tracking-[-.03em] mt-6">{{ rupiah($dash['revenue_month']) }}</div>
        <div class="relative flex items-center gap-2 mt-2 text-[12px] text-white/55">
            @if (! is_null($dash['revenue_change']))
                <span class="px-2 py-0.5 rounded-full font-bold {{ $dash['revenue_change'] >= 0 ? 'bg-emerald-500/20 text-emerald-300' : 'bg-red-500/20 text-red-300' }}">{{ $dash['revenue_change'] >= 0 ? '▲' : '▼' }} {{ abs($dash['revenue_change']) }}%</span> dibanding bulan lalu
            @else
                Total semua waktu {{ rupiah($dash['revenue_total']) }}
            @endif
        </div>
    </div>
    @foreach ([
        ['Booking aktif', $dash['active'], 'calendar-check', 'bg-brand-soft text-brand', $dash['active_week'] ? '<span class="px-2 py-0.5 rounded-full font-bold bg-emerald-50 text-emerald-600">+'.$dash['active_week'].'</span> minggu ini' : 'pending & confirmed'],
        ['Menunggu verifikasi', $dash['pending_payments'], 'clock', 'bg-amber-50 text-amber-600', $dash['pending_amount'] ? '<span class="px-2 py-0.5 rounded-full font-bold bg-amber-50 text-amber-700">'.e($short($dash['pending_amount'])).'</span> bukti transfer' : 'tidak ada antrean'],
        ['Piutang berjalan', $stats['Piutang berjalan'], 'receipt-text', 'bg-brand-soft text-brand', 'dari '.$dash['receivable_count'].' booking belum lunas'],
    ] as [$label, $value, $icon, $iconCls, $foot])
        <div class="rounded-[20px] bg-white border border-line p-5">
            <div class="flex items-center justify-between text-[13px] text-muted font-medium">{{ $label }}
                <span class="grid place-items-center w-9 h-9 rounded-xl {{ $iconCls }}"><i data-lucide="{{ $icon }}" class="w-4 h-4"></i></span></div>
            <div class="text-[26px] 2xl:text-[30px] font-extrabold tracking-[-.03em] mt-6 whitespace-nowrap">{{ $value }}</div>
            <div class="flex items-center gap-2 mt-2 text-[12px] text-muted">{!! $foot !!}</div>
        </div>
    @endforeach
</div>

{{-- Grafik + status --}}
<div class="grid xl:grid-cols-[1.6fr_1fr] gap-4 mt-4">
    <div class="rounded-[20px] bg-white border border-line p-5 sm:p-6">
        <div class="flex items-center justify-between">
            <div><h2 class="text-[16px] font-bold">Pendapatan per bulan</h2><p class="text-[12px] text-muted">Pembayaran terverifikasi, {{ now()->year }}</p></div>
            <span class="text-[12px] font-semibold px-3 py-1.5 rounded-lg bg-soft">Total {{ $short(array_sum($monthly)) }}</span>
        </div>
        <div class="flex items-end gap-2 sm:gap-3 h-[220px] mt-14 border-b border-dashed border-line">
            @foreach ($monthly as $m => $amount)
                @php($on = $m === now()->month)
                <div class="group relative flex-1 h-full flex flex-col justify-end items-center">
                    <span class="absolute -translate-y-full mb-2 text-[11px] font-bold px-2 py-1 rounded-md bg-ink text-white whitespace-nowrap {{ $on ? '' : 'hidden group-hover:block' }}" style="bottom: {{ max($amount / $maxMonth * 100, 3) }}%">{{ $short($amount) }}</span>
                    <span class="block w-full rounded-t-[10px] rounded-b-[4px] {{ $on ? 'bg-[linear-gradient(180deg,#FF5FA2,#B14BFF_45%,#7C5CFF)]' : 'bg-[#e6e1ff] group-hover:bg-brand-light' }} transition" style="height: {{ max($amount / $maxMonth * 100, 3) }}%"></span>
                </div>
            @endforeach
        </div>
        <div class="flex gap-2 sm:gap-3 pt-2">@foreach ($months as $label)<span class="flex-1 text-center text-[11px] text-muted">{{ $label }}</span>@endforeach</div>
    </div>

    <div class="rounded-[20px] bg-white border border-line p-5 sm:p-6">
        <div class="flex items-center justify-between">
            <div><h2 class="text-[16px] font-bold">Status booking</h2><p class="text-[12px] text-muted">30 hari terakhir</p></div>
            @can('bookings.view')<a href="{{ route('admin.bookings.index') }}" class="text-[12.5px] font-semibold text-brand flex items-center gap-1">Lihat semua <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>@endcan
        </div>
        <div class="flex items-center gap-5 mt-5">
            <svg width="112" height="112" viewBox="0 0 42 42" class="shrink-0 -rotate-90">
                <circle cx="21" cy="21" r="15.915" fill="none" stroke="#efebff" stroke-width="5"/>
                @php($offset = 0)
                @foreach ($statusCounts as $key => $count)
                    @php($pct = $count / $statusTotal * 100)
                    @if ($pct > 0)
                        <circle cx="21" cy="21" r="15.915" fill="none" stroke="{{ $statusColors[$key] }}" stroke-width="5" stroke-dasharray="{{ $pct }} {{ 100 - $pct }}" stroke-dashoffset="{{ -$offset }}"/>
                    @endif
                    @php($offset += $pct)
                @endforeach
            </svg>
            <div><div class="text-[28px] font-extrabold tracking-tight leading-none">{{ $statusCounts->sum() }}</div><div class="text-[12px] text-muted mt-1">booking dibuat</div></div>
        </div>
        <div class="space-y-3 mt-5">
            @foreach ($statusCounts as $key => $count)
                <div class="flex items-center gap-3 text-[13px]">
                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background: {{ $statusColors[$key] }}"></span>
                    <span class="w-[88px] shrink-0">{{ ucfirst($key) }}</span>
                    <span class="flex-1 h-2 rounded-full bg-soft overflow-hidden"><span class="block h-full rounded-full" style="width: {{ $count / $statusTotal * 100 }}%; background: {{ $statusColors[$key] }}"></span></span>
                    <b class="w-6 text-right">{{ $count }}</b>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Verifikasi pembayaran + event mendatang --}}
<div class="grid xl:grid-cols-[1.8fr_1fr] gap-4 mt-4">
    <div class="rounded-[20px] bg-white border border-line p-5 sm:p-6 min-w-0">
        <div class="flex items-center justify-between">
            <div><h2 class="text-[16px] font-bold">Pembayaran menunggu verifikasi</h2><p class="text-[12px] text-muted">Cek bukti transfer, lalu verifikasi atau tolak</p></div>
            @if ($pendingPayments->isNotEmpty())<span class="text-[11.5px] font-bold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">{{ $dash['pending_payments'] }} menunggu</span>@endif
        </div>
        <div class="overflow-x-auto mt-4">
            <table class="w-full text-[13px] whitespace-nowrap">
                <thead><tr class="text-left text-[11.5px] text-muted border-b border-line">
                    <th class="font-semibold py-2.5 pr-2.5">Booking</th><th class="font-semibold py-2.5 pr-2.5">Customer</th><th class="font-semibold py-2.5 pr-2.5">Nominal</th><th></th>
                </tr></thead>
                <tbody class="divide-y divide-line">
                @forelse ($pendingPayments as $p)
                    @php($b = $p->booking)
                    @php($isDp = $b->amount_paid < $b->dp_amount)
                    <tr>
                        <td class="py-3 pr-2.5"><a href="{{ route('admin.bookings.show', $b) }}" class="font-bold hover:text-brand">#{{ $b->code }}</a><div class="text-[11px] text-muted">{{ $p->method }} · ref {{ \Illuminate\Support\Str::limit($p->reference ?: '-', 10) }}</div><div class="text-[11px] text-muted">{{ $p->created_at->diffForHumans() }}</div></td>
                        <td class="py-3 pr-2.5">
                            <div class="flex items-center gap-2.5">
                                <span class="grid place-items-center w-8 h-8 rounded-full grad text-white text-[11px] font-bold shrink-0">{{ strtoupper(mb_substr($b->customer_name, 0, 2)) }}</span>
                                <div><div class="font-semibold">{{ $b->customer_name }}</div><div class="text-[11.5px] text-muted">{{ \Illuminate\Support\Str::limit($b->event_name, 18) }} · {{ $b->start_date->locale('id')->translatedFormat('d M') }}</div></div>
                            </div>
                        </td>
                        <td class="py-3 pr-2.5"><div class="flex items-center gap-2"><span class="font-bold">{{ rupiah($p->amount) }}</span><span class="text-[10.5px] font-bold px-2 py-0.5 rounded-full {{ $isDp ? 'bg-brand-soft text-brand' : 'bg-emerald-50 text-emerald-700' }}">{{ $isDp ? 'DP '.$b->dp_percent.'%' : 'Pelunasan' }}</span></div>
                            @if ($p->proof)<a href="{{ media_url($p->proof) }}" target="_blank" class="inline-flex items-center gap-1.5 text-[11.5px] font-semibold text-brand"><img src="{{ media_url($p->proof) }}" alt="Bukti" class="w-6 h-6 rounded object-cover bg-soft"> Lihat bukti</a>@else<span class="text-[11.5px] text-muted">Tanpa bukti</span>@endif
                        </td>
                        <td class="py-3 text-right">
                            @can('finance.manage')
                            <form action="{{ route('admin.payments.verify', $p) }}" method="POST" class="inline-flex gap-1.5">@csrf
                                <button name="action" value="verify" class="h-8 px-3 rounded-lg bg-ink hover:bg-brand transition text-white text-[12px] font-bold inline-flex items-center gap-1"><i data-lucide="check" class="w-3.5 h-3.5"></i> Verifikasi</button>
                                <button name="action" value="reject" class="grid place-items-center w-8 h-8 rounded-lg bg-red-50 text-red-600" title="Tolak pembayaran" aria-label="Tolak pembayaran"><i data-lucide="x" class="w-4 h-4"></i></button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 text-center text-muted"><i data-lucide="circle-check" class="w-6 h-6 mx-auto mb-2 text-emerald-500"></i>Semua pembayaran sudah diverifikasi.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-[20px] bg-white border border-line p-5 sm:p-6 min-w-0">
        <div class="flex items-center justify-between">
            <div><h2 class="text-[16px] font-bold">Event mendatang</h2><p class="text-[12px] text-muted">Booking pending & confirmed</p></div>
            @can('bookings.view')<a href="{{ route('admin.bookings.calendar') }}" class="text-[12.5px] font-semibold text-brand flex items-center gap-1">Kalender <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></a>@endcan
        </div>
        <div class="divide-y divide-line mt-3">
            @forelse ($upcoming as $k => $b)
                <a href="{{ route('admin.bookings.show', $b) }}" class="flex gap-3.5 py-3.5 group">
                    <div class="w-[52px] shrink-0 rounded-[13px] text-center py-1.5 {{ $k === 0 ? 'grad text-white' : 'bg-soft' }}">
                        <div class="text-[10.5px] font-bold uppercase {{ $k === 0 ? 'text-white/75' : 'text-muted' }}">{{ $b->start_date->locale('id')->translatedFormat('D') }}</div>
                        <div class="text-[20px] font-extrabold leading-none mt-0.5">{{ $b->start_date->format('d') }}</div>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-2">
                            <div class="font-bold text-[13.5px] truncate group-hover:text-brand">{{ $b->event_name }}</div>
                            <span class="text-[10.5px] font-bold uppercase px-2 py-0.5 rounded-full shrink-0 {{ $b->status === 'confirmed' ? 'bg-brand-soft text-brand' : 'bg-amber-50 text-amber-700' }}">{{ $b->status }}</span>
                        </div>
                        <div class="text-[12px] text-muted truncate flex items-center gap-1 mt-0.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 shrink-0"></i>#{{ $b->code }} · {{ $b->customer_name }} · {{ $b->venue_name }}</div>
                        <div class="flex gap-1 mt-2" title="{{ \App\Models\Booking::STAGES[$b->stage]['label'] ?? '' }}">
                            @foreach (\App\Models\Booking::STAGES as $i => $stage)
                                <span class="flex-1 h-[5px] rounded-full {{ $i <= $b->stage ? 'grad' : 'bg-line' }}"></span>
                            @endforeach
                        </div>
                    </div>
                </a>
            @empty
                <div class="text-muted text-sm py-8 text-center">Belum ada event mendatang.</div>
            @endforelse
        </div>
    </div>
</div>

@endif

{{-- Ringkasan katalog --}}
<div class="grid grid-cols-3 gap-4 {{ feature('booking') ? 'mt-4' : 'mt-6' }}">
    @foreach ([['Produk & talent', $stats['Produk & talent'], 'speaker', 'admin.products.index'], ['Paket event', $stats['Paket'], 'package', 'admin.packages.index'], ['Customer', $stats['Customer'], 'users', 'admin.users.index']] as [$label, $value, $icon, $route])
        <div class="rounded-[20px] bg-white border border-line px-5 py-4 flex items-center gap-3">
            <span class="grid place-items-center w-10 h-10 rounded-xl bg-soft"><i data-lucide="{{ $icon }}" class="w-4 h-4"></i></span>
            <div><div class="text-[20px] font-extrabold leading-none">{{ $value }}</div><div class="text-[12px] text-muted mt-1">{{ $label }}</div></div>
        </div>
    @endforeach
</div>
@endsection
