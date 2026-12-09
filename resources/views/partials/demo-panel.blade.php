{{-- Panel "Coba paket" — hanya di website demo (DEMO_FEATURE_PANEL=true).
     Pilihan disimpan di cookie browser pengunjung ini saja, jadi pengunjung lain tidak terpengaruh. --}}
@php
    ['plan' => $demoPlan, 'addons' => $demoAddons, 'demo' => $demoChosen] = active_plan();
@endphp
<div x-data="{ open: false }" class="fixed right-4 bottom-4 z-[60] no-print" @keydown.escape.window="open = false">
    <button type="button" @click="open = !open" :aria-expanded="open"
            class="h-11 pl-3 pr-4 rounded-full grad grad-hover text-white text-[13px] font-bold flex items-center gap-2 shadow-[0_14px_30px_-12px_rgba(124,92,255,.9)]">
        <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
        Coba paket: {{ config("plans.labels.$demoPlan.0", ucfirst($demoPlan)) }}
    </button>

    <div x-cloak x-show="open" x-transition @click.outside="open = false"
         class="absolute right-0 bottom-14 w-[330px] max-w-[calc(100vw-2rem)] bg-white text-ink border border-line rounded-2xl shadow-2xl p-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <div class="text-[15px] font-extrabold">Coba paket website</div>
                <p class="text-[12px] text-muted mt-0.5">Pilihan ini cuma berlaku di browser kamu, pengunjung lain tidak terpengaruh.</p>
            </div>
            <button type="button" @click="open = false" class="grid place-items-center w-8 h-8 rounded-lg hover:bg-soft shrink-0" aria-label="Tutup"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>

        <form action="{{ route('demo.plan') }}" method="POST" class="mt-3 space-y-2">@csrf
            @foreach (config('plans.labels') as $key => [$name, $desc])
                <label class="flex items-start gap-3 rounded-xl border p-3 cursor-pointer transition {{ $demoPlan === $key ? 'border-brand bg-brand-soft' : 'border-line hover:bg-soft' }}">
                    <input type="radio" name="plan" value="{{ $key }}" @checked($demoPlan === $key) class="mt-1 accent-[#7C5CFF]">
                    <span>
                        <span class="block text-[13.5px] font-bold">{{ $name }}</span>
                        <span class="block text-[12px] text-muted">{{ $desc }}</span>
                    </span>
                </label>
            @endforeach

            <div class="text-[11px] font-bold tracking-[.1em] uppercase text-muted pt-2">Add-on</div>
            @foreach (config('plans.addon_labels') as $key => $name)
                <label class="flex items-center gap-2 text-[13px] cursor-pointer">
                    <input type="checkbox" name="addons[]" value="{{ $key }}" @checked(in_array($key, $demoAddons, true)) class="accent-[#7C5CFF]">
                    {{ $name }}
                    @if ($key === 'google_calendar')<span class="text-[11px] text-muted">(butuh paket Booking)</span>@endif
                </label>
            @endforeach

            <button class="mt-2 w-full h-11 rounded-xl grad grad-hover text-white text-[13px] font-bold">Terapkan</button>
        </form>

        @if ($demoChosen)
            <form action="{{ route('demo.plan') }}" method="POST" class="mt-2">@csrf
                <input type="hidden" name="reset" value="1">
                <button class="w-full h-10 rounded-xl bg-soft hover:bg-line text-[12.5px] font-semibold">Kembali ke semua fitur</button>
            </form>
        @endif
    </div>
</div>
