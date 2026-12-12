<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutConfirmationDialogTest extends TestCase
{
    use RefreshDatabase;

    public function test_jamaah_layouts_render_logout_confirmation_on_all_logout_places(): void
    {
        $user = User::factory()->create(['role' => 'jamaah']);

        // Navbar + drawer mobile.
        $dashboard = $this->actingAs($user)->get(route('jamaah.dashboard'));
        $dashboard->assertOk();
        $this->assertLogoutDialogRendered($dashboard, 2);
        $dashboard->assertSee('Ya, Keluar');
        $dashboard->assertSee('Batal');
        $dashboard->assertSee('aria-modal="true"', false);
        $dashboard->assertSee('action="' . route('logout') . '"', false);

        // Navbar + drawer mobile + seksi profil.
        $profile = $this->actingAs($user)->get(route('jamaah.profile'));
        $profile->assertOk();
        $this->assertLogoutDialogRendered($profile, 3);
    }

    public function test_admin_layout_renders_logout_confirmation_for_admin_and_super_admin(): void
    {
        foreach (['admin', 'super_admin'] as $role) {
            $user = User::factory()->create(['role' => $role]);

            $response = $this->actingAs($user)->get(route('admin.dashboard'));
            $response->assertOk();
            // Sidebar desktop + header tablet + drawer mobile.
            $this->assertLogoutDialogRendered($response, 3);
            $response->assertSee('action="' . route('admin.logout') . '"', false);
            $response->assertSee('Keluar dari Panel Admin?');
        }
    }

    public function test_agen_layout_renders_logout_confirmation(): void
    {
        $agen = User::factory()->create([
            'role' => 'agen',
            'is_active' => true,
            'agent_status' => 'approved',
        ]);

        $response = $this->actingAs($agen)->get(route('agen.bookings.index'));
        $response->assertOk();
        $this->assertLogoutDialogRendered($response, 3);
        $response->assertSee('action="' . route('admin.logout') . '"', false);
    }

    public function test_admin_logout_route_still_ends_session(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.logout'));

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    private function assertLogoutDialogRendered($response, int $expectedTriggers): void
    {
        $html = $response->getContent();

        $this->assertSame(
            $expectedTriggers,
            substr_count($html, 'aria-haspopup="dialog"'),
            'Jumlah tombol pemicu konfirmasi keluar tidak sesuai.'
        );
        $this->assertSame(
            $expectedTriggers,
            substr_count($html, 'role="dialog"'),
            'Jumlah dialog konfirmasi keluar tidak sesuai.'
        );
        $this->assertSame(
            $expectedTriggers,
            substr_count($html, '>Ya, Keluar<'),
            'Jumlah tombol konfirmasi keluar tidak sesuai.'
        );
    }
}
