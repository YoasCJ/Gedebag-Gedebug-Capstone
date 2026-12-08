<?php

use App\Models\ActivityLog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Ganti nama brand "GIE Entertainment" menjadi "CJ Entertainment" pada data yang SUDAH ada di database
 * (pengaturan, paket, produk, akun, booking). Seeder sudah diubah untuk instalasi baru;
 * migrasi ini untuk server yang datanya sudah terisi.
 *
 * Tabel activity_logs sengaja tidak disentuh: audit trail bersifat append-only.
 */
return new class extends Migration
{
    /** Urutan penting: frasa panjang dulu. */
    private const TEXT = [
        'PT GIE Entertainment' => 'PT CJ Entertainment',
        'GIE Entertainment' => 'CJ Entertainment',
        'Owner GIE' => 'Owner CJ',
    ];

    private const TABLES = ['settings', 'users', 'bookings', 'booking_items', 'booking_logs', 'payments', 'products',
        'categories', 'packages', 'package_categories', 'package_items', 'package_addons', 'hero_slides'];

    public function up(): void
    {
        $changed = 0;
        foreach (self::TABLES as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            $columns = collect(Schema::getColumns($table))
                ->filter(fn ($c) => preg_match('/char|text|string/i', $c['type_name'] ?? $c['type']))
                ->pluck('name')->all();
            if (! $columns) {
                continue;
            }

            $rows = DB::table($table)->where(function ($q) use ($columns) {
                foreach ($columns as $col) {
                    $q->orWhere($col, 'like', '%GIE%');
                }
            })->get();

            foreach ($rows as $row) {
                $update = [];
                foreach ($columns as $col) {
                    $value = $row->{$col};
                    if (! is_string($value) || $value === '') {
                        continue;
                    }
                    $new = str_replace(array_keys(self::TEXT), array_values(self::TEXT), $value);
                    if ($new !== $value) {
                        $update[$col] = $new;
                    }
                }
                if ($update) {
                    DB::table($table)->where('id', $row->id)->update($update);
                    $changed++;
                }
            }
        }

        Cache::forget('settings');
        if ($changed) {
            ActivityLog::record('updated', "Rebranding data: GIE Entertainment → CJ Entertainment ({$changed} baris)");
        }
    }

    public function down(): void
    {
        // Perubahan data (rebranding) tidak dibalik otomatis.
    }
};
