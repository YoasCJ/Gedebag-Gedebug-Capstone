<?php

/*
 * Paket fitur per klien.
 *
 * Diatur dari .env server masing-masing klien (bukan dari admin panel), supaya
 * vendor tidak bisa menyalakan fitur di luar paket yang dibeli:
 *
 *   CJ_PLAN=booking                     katalog | booking | bisnis
 *   CJ_ADDONS=wishlist,google_calendar  add-on, dipisah koma
 */

return [
    'plan' => env('CJ_PLAN', 'bisnis'),

    // Website demo: tampilkan panel "Coba paket" supaya tiap pengunjung bisa mencoba paket lain.
    // Pilihan disimpan di cookie browser pengunjung itu saja (30 hari), tidak mengubah server.
    'demo' => (bool) env('DEMO_FEATURE_PANEL', false),

    // Nama dan penjelasan singkat paket, dipakai panel demo.
    'labels' => [
        'katalog' => ['Katalog', 'Etalase alat & paket, pesan lewat WhatsApp'],
        'booking' => ['Booking', 'Keranjang, cek jadwal, DP, invoice, dashboard'],
        'bisnis' => ['Bisnis', 'Booking + akun staf, rekap uang, feedback, audit, backup'],
    ],
    'addon_labels' => [
        'wishlist' => 'Wishlist customer',
        'google_calendar' => 'Sinkron Google Calendar',
    ],

    'addons' => array_values(array_filter(array_map('trim', explode(',', (string) env('CJ_ADDONS', 'wishlist,google_calendar'))))),

    // Fitur yang menyala di tiap paket. Paket Katalog = katalog, paket event, banner, tombol WhatsApp, admin katalog.
    'plans' => [
        'katalog' => [],
        'booking' => ['booking'],
        'bisnis' => ['booking', 'staff', 'cash_receipts', 'feedback', 'audit_log', 'backup'],
    ],

    // Fitur yang hanya bisa ditambahkan lewat CJ_ADDONS.
    'addon_features' => ['wishlist', 'google_calendar'],
];
