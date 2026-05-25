<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorPosAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
    }

    public function test_guest_is_redirected_to_login_when_visiting_pos(): void
    {
        $this->get(route('pos.index'))
            ->assertRedirect(route('login'));
    }

    public function test_vendor_is_redirected_from_home_to_pos(): void
    {
        $vendor = User::factory()->create();

        $this->actingAs($vendor)
            ->get(route('home'))
            ->assertRedirect(route('pos.index'));
    }

    public function test_admin_can_visit_home(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk();
    }

    public function test_vendor_can_use_pos(): void
    {
        $vendor = User::factory()->create();

        $this->actingAs($vendor)
            ->get(route('pos.index'))
            ->assertOk();
    }

    public function test_vendor_login_redirects_to_pos(): void
    {
        $vendor = User::factory()->create([
            'email' => 'vendedor@test.pe',
            'password' => 'password',
        ]);

        $this->post(route('login'), [
            'email' => 'vendedor@test.pe',
            'password' => 'password',
        ])->assertRedirect(route('pos.index'));

        $this->assertAuthenticatedAs($vendor);
    }

    public function test_admin_login_redirects_to_filament_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@test.pe',
            'password' => 'password',
        ]);

        $this->post(route('login'), [
            'email' => 'admin@test.pe',
            'password' => 'password',
        ])->assertRedirect(route('filament.admin.pages.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }
}
