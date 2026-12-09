<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\Rule;

/**
 * Panel "Coba paket" di website demo: pengunjung memilih paket dan add-on,
 * pilihannya disimpan di cookie browser mereka sendiri selama 30 hari.
 */
class DemoPlanController extends Controller
{
    private const MINUTES = 60 * 24 * 30;

    public function update(Request $request)
    {
        abort_unless(config('plans.demo'), 404);

        if ($request->boolean('reset')) {
            Cookie::queue(Cookie::forget('cj_demo_plan'));
            Cookie::queue(Cookie::forget('cj_demo_addons'));

            return back()->with('success', 'Kembali ke tampilan semua fitur.');
        }

        $data = $request->validate([
            'plan' => ['required', Rule::in(array_keys(config('plans.plans')))],
            'addons' => ['array'],
            'addons.*' => [Rule::in(config('plans.addon_features'))],
        ]);

        Cookie::queue('cj_demo_plan', $data['plan'], self::MINUTES);
        Cookie::queue('cj_demo_addons', implode(',', $data['addons'] ?? []), self::MINUTES);

        $label = config("plans.labels.{$data['plan']}.0", $data['plan']);

        return back()->with('success', "Sekarang kamu melihat paket {$label}.");
    }

    /** Link personal: /untuk/nama-vendor -> website demo dengan nama vendor tsb. */
    public function vendor(Request $request, string $slug)
    {
        abort_unless(config('plans.demo'), 404);
        $name = vendor_name_from_slug($slug);
        abort_if($name === '', 404);

        Cookie::queue('cj_demo_vendor', $name, self::MINUTES);

        return redirect()->route('home');
    }
}
