<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Tutup route yang fiturnya tidak termasuk paket klien (404, seolah halaman tidak ada). */
class EnsureFeature
{
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        if (feature($feature)) {
            return $next($request);
        }

        // Di website demo, halaman di luar paket yang sedang dicoba diarahkan pulang dengan pesan,
        // bukan 404, supaya pengunjung paham kenapa halamannya tidak ada.
        if (active_plan()['demo'] && $request->isMethod('GET')) {
            $home = $request->is('admin*') ? route('admin.dashboard') : route('home');

            return redirect($home)->with('success', 'Halaman itu tidak termasuk paket yang sedang kamu coba.');
        }

        abort(404);
    }
}
