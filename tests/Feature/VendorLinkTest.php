<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_personal_link_shows_vendor_name(): void
    {
        config(['plans.demo' => true]);
        if (\App\Models\User::count() === 0) { $this->seed(); }
        $res = $this->get('/untuk/nova-production');
        $res->assertRedirect(route('home'))->assertCookie('cj_demo_vendor');
        $this->withCookie('cj_demo_vendor', 'Nova Production')->get('/')
            ->assertOk()->assertSee('Contoh website untuk Nova Production');
    }

    public function test_link_disabled_outside_demo(): void
    {
        config(['plans.demo' => false]);
        $this->get('/untuk/nova')->assertNotFound();
    }
}
