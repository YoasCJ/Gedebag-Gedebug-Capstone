<?php

/*
 * Entry point untuk Vercel (runtime vercel-php).
 *
 * Di Vercel hanya folder /tmp yang bisa ditulis, jadi database SQLite demo,
 * view yang sudah dikompilasi dan cache framework disimpan di sana.
 * Saat server baru menyala (cold start) dan database belum ada, database
 * dibuat ulang dari migrasi + data contoh supaya demo selalu rapi.
 */

$database = getenv('DB_DATABASE') ?: '/tmp/database.sqlite';

foreach (['/tmp/views', '/tmp/storage/framework/cache', '/tmp/storage/framework/sessions', '/tmp/storage/framework/views', '/tmp/storage/logs', '/tmp/storage/app/public'] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

if (! file_exists($database) || filesize($database) === 0) {
    $lock = fopen('/tmp/demo-seed.lock', 'c');
    flock($lock, LOCK_EX);

    if (! file_exists($database) || filesize($database) === 0) {
        touch($database);
        $artisan = escapeshellarg(dirname(__DIR__).'/artisan');
        exec(escapeshellarg(PHP_BINARY).' '.$artisan.' migrate --force --seed --no-interaction 2>&1', $output, $code);

        if ($code !== 0) {
            error_log('[demo-seed] gagal: '.implode("\n", $output));
            @unlink($database);
        }
    }

    flock($lock, LOCK_UN);
    fclose($lock);
}

// Sama seperti public/index.php. File itu tidak ikut di-deploy (lihat .vercelignore)
// supaya Vercel tidak menyajikannya sebagai file statis di halaman "/".
define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(\Illuminate\Http\Request::capture());
