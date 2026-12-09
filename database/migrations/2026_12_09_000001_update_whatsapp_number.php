<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Data: ganti nomor WhatsApp contoh lama ke nomor CJ Entertainment,
 * supaya database yang sudah ada ikut berubah tanpa perlu seed ulang.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')
            ->where('key', 'whatsapp')
            ->where('value', '6282198838172')
            ->update(['value' => '6282139945557', 'updated_at' => now()]);

        Cache::forget('settings');
    }

    public function down(): void
    {
        DB::table('settings')
            ->where('key', 'whatsapp')
            ->where('value', '6282139945557')
            ->update(['value' => '6282198838172', 'updated_at' => now()]);

        Cache::forget('settings');
    }
};
