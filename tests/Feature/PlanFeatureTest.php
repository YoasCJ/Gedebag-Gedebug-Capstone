<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Paket fitur per klien (CJ_PLAN / CJ_ADDONS) dan panel "Coba paket" di website demo.
 */
class PlanFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function owner(): User
    {
        return tap(User::where('role', 'owner')->firstOrFail())->update(['must_change_password' => false]);
    }

    public function test_default_plan_has_every_feature(): void
    {
        $this->get('/cart')->assertOk();
        $this->get('/')->assertOk()->assertSee('Tambah ke keranjang')->assertDontSee('Coba paket');
    }

    public function test_katalog_plan_hides_booking_and_uses_whatsapp(): void
    {
        config(['plans.plan' => 'katalog', 'plans.addons' => []]);

        $this->get('/cart')->assertNotFound();
        $this->get('/my-bookings')->assertNotFound();
        $this->get('/')->assertOk()
            ->assertDontSee('Tambah ke keranjang')
            ->assertDontSee('My Bookings')
            ->assertSee('Tanya via WhatsApp');

        $owner = $this->owner();
        $this->actingAs($owner)->get('/admin/bookings')->assertNotFound();
        $this->actingAs($owner)->get('/admin/cash-receipts')->assertNotFound();
        $this->actingAs($owner)->get('/admin')->assertOk()->assertDontSee('Rekap Uang Masuk');
        $this->actingAs($owner)->get('/admin/products')->assertOk();
    }

    public function test_booking_plan_keeps_booking_but_not_business_extras(): void
    {
        config(['plans.plan' => 'booking', 'plans.addons' => []]);

        $owner = $this->owner();
        $this->get('/cart')->assertOk();
        $this->actingAs($owner)->get('/admin/bookings')->assertOk();
        $this->actingAs($owner)->get('/admin/cash-receipts')->assertNotFound();
        $this->actingAs($owner)->get('/admin/activity-logs')->assertNotFound();
        $this->actingAs($owner)->get('/admin/users')->assertNotFound();
    }

    public function test_demo_panel_choice_only_affects_that_browser(): void
    {
        config(['plans.demo' => true]);

        $this->get('/')->assertSee('Coba paket');

        $this->post('/demo/paket', ['plan' => 'katalog'])
            ->assertRedirect()
            ->assertCookie('cj_demo_plan', 'katalog');

        // Browser yang memilih Katalog: halaman booking diarahkan pulang.
        $this->withCookie('cj_demo_plan', 'katalog')->get('/cart')->assertRedirect(route('home'));

        // Browser lain (tanpa cookie) tetap melihat semua fitur.
        $this->defaultCookies = [];
        $this->get('/cart')->assertOk();
    }

    public function test_demo_panel_is_closed_outside_demo(): void
    {
        $this->post('/demo/paket', ['plan' => 'katalog'])->assertNotFound();
    }
}
