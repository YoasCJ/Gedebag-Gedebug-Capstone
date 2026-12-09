<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Data: semua pengaturan yang masih berisi nomor lama (format apa pun:
 * 6282198838172, 082198838172, +62 821-9883-8172, dll.) diganti ke nomor baru.
 */
return new class extends Migration
{
    private const NEW_NUMBER = '6282139945557';

    public function up(): void
    {
        DB::table('settings')->get(['id', 'key', 'value'])->each(function ($row) {
            $digits = preg_replace('/\D/', '', (string) $row->value);
            if ($digits !== '' && str_contains($digits, '8219883817')) {
                $value = $row->key === 'whatsapp' ? self::NEW_NUMBER : '+62 821-3994-5557';
                DB::table('settings')->where('id', $row->id)->update(['value' => $value, 'updated_at' => now()]);
            }
        });

        Cache::forget('settings');
    }

    public function down(): void
    {
        // Tidak dikembalikan: nomor lama bukan milik pemilik website.
    }
};
