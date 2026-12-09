<?php

use App\Models\Setting;
use Illuminate\Support\Carbon;

if (! function_exists('media_url')) {
    /** URL gambar: mendukung URL eksternal maupun file upload di storage/public. */
    function media_url(?string $path): string
    {
        if (! $path) {
            return asset('images/placeholder.svg');
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}

if (! function_exists('rupiah')) {
    function rupiah($amount): string
    {
        return 'Rp '.number_format((int) $amount, 0, ',', '.');
    }
}

if (! function_exists('wa_number')) {
    /** Ubah nomor HP ke format wa.me: hanya angka, awalan 0 → 62. */
    function wa_number(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);

        return str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
    }
}

if (! function_exists('guest_order_ids')) {
    /** ID pesanan yang dibuat dari browser ini tanpa login (disimpan di cookie terenkripsi). */
    function guest_order_ids(): array
    {
        $ids = json_decode((string) request()->cookie('guest_orders', '[]'), true);

        return array_values(array_unique(array_filter(array_map('intval', is_array($ids) ? $ids : []))));
    }
}

if (! function_exists('remember_guest_order')) {
    /** Simpan pesanan ke cookie browser agar muncul di My Bookings walau tanpa login. */
    function remember_guest_order(int $bookingId): void
    {
        $ids = array_values(array_unique([...guest_order_ids(), $bookingId]));
        \Illuminate\Support\Facades\Cookie::queue('guest_orders', json_encode(array_slice($ids, -50)), 60 * 24 * 365);
    }
}

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        if ($key === 'site_name' && ($vendor = demo_vendor())) {
            return $vendor;
        }
        try {
            return Setting::get($key, $default);
        } catch (\Throwable) {
            return $default;
        }
    }
}

if (! function_exists('rental_dates')) {
    /** Tanggal sewa aktif yang dipilih user lewat "Event Availability Engine". */
    function rental_dates(): array
    {
        $start = session('rental_start') ? Carbon::parse(session('rental_start')) : now()->addDays(7)->startOfDay();
        $end = session('rental_end') ? Carbon::parse(session('rental_end')) : $start->copy()->addDays(2);
        if ($end->lt($start)) {
            $end = $start->copy();
        }

        return [$start, $end, (int) $start->diffInDays($end) + 1];
    }
}

if (! function_exists('rental_range_label')) {
    function rental_range_label(): string
    {
        [$s, $e] = rental_dates();

        return $s->format('m') === $e->format('m') ? $s->format('j').'–'.$e->format('j M') : $s->format('j M').'–'.$e->format('j M');
    }
}

if (! function_exists('active_plan')) {
    /**
     * Paket yang sedang berlaku: dari .env (CJ_PLAN, CJ_ADDONS), atau di website demo
     * dari pilihan pengunjung di panel "Coba paket" (cookie browser).
     *
     * @return array{plan: string, addons: array<int, string>, demo: bool}
     */
    function active_plan(): array
    {
        $plans = array_keys(config('plans.plans', []));
        $plan = config('plans.plan', 'bisnis');
        $addons = (array) config('plans.addons', []);
        $demo = false;

        if (config('plans.demo') && app()->bound('request')) {
            $chosen = request()->cookie('cj_demo_plan');
            if (is_string($chosen) && in_array($chosen, $plans, true)) {
                $plan = $chosen;
                $addons = array_values(array_intersect(
                    explode(',', (string) request()->cookie('cj_demo_addons', '')),
                    config('plans.addon_features', [])
                ));
                $demo = true;
            }
        }

        return ['plan' => in_array($plan, $plans, true) ? $plan : 'bisnis', 'addons' => $addons, 'demo' => $demo];
    }
}

if (! function_exists('feature')) {
    /**
     * Apakah fitur menyala untuk klien ini (paket + add-on, lihat active_plan()).
     * Fitur: booking, staff, cash_receipts, feedback, audit_log, backup, wishlist, google_calendar.
     */
    function feature(string $name): bool
    {
        ['plan' => $plan, 'addons' => $addons] = active_plan();
        $enabled = array_merge(config("plans.plans.$plan", []), $addons);

        // Add-on hanya berarti kalau fitur dasarnya juga menyala (Google Calendar butuh booking).
        if ($name === 'google_calendar' && ! in_array('booking', $enabled, true)) {
            return false;
        }

        return in_array($name, $enabled, true);
    }
}

if (! function_exists('wa_link')) {
    /** Link wa.me ke nomor WhatsApp website dengan pesan yang sudah terisi. */
    function wa_link(string $message = ''): string
    {
        return 'https://wa.me/'.wa_number(setting('whatsapp', '')).($message !== '' ? '?text='.rawurlencode($message) : '');
    }
}


if (! function_exists('demo_vendor')) {
    /** Nama vendor dari link personal /untuk/{slug} (cookie), hanya di website demo. */
    function demo_vendor(): ?string
    {
        if (! config('plans.demo')) {
            return null;
        }
        $name = request()->attributes->get('demo_vendor') ?? request()->cookie('cj_demo_vendor');

        return is_string($name) && $name !== '' ? mb_substr($name, 0, 40) : null;
    }
}

if (! function_exists('vendor_name_from_slug')) {
    /** "rakasound-sys" -> "Rakasound Sys", bagian ALLCAPS tetap. */
    function vendor_name_from_slug(string $slug): string
    {
        $slug = preg_replace('/[^A-Za-z0-9-]/', '', $slug);
        $parts = array_filter(explode('-', mb_substr($slug, 0, 40)));

        return implode(' ', array_map(fn ($w) => $w === strtoupper($w) ? $w : ucfirst(strtolower($w)), $parts));
    }
}
