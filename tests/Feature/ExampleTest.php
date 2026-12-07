<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureRole;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware([
            'web',
            'auth',
            EnsureRole::class . ':admin',
        ])->get('/_test/admin-only', fn () => response('ok'));
    }

    /**
     * Pengunjung yang belum login diarahkan ke halaman login.
     */
    public function test_guest_is_redirected_to_login_page(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    /**
     * Akun aktif dengan role yang sesuai boleh mengakses route.
     */
    public function test_active_admin_can_access_protected_route(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get('/_test/admin-only')
            ->assertOk()
            ->assertSee('ok');
    }

    /**
     * Akun yang dinonaktifkan tidak boleh melanjutkan sesi.
     */
    public function test_inactive_admin_is_logged_out_from_protected_route(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Simulasikan akun dinonaktifkan setelah login.
        $user->update(['is_active' => false]);

        $this->actingAs($user->fresh())
            ->get('/_test/admin-only')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Akun Anda telah dinonaktifkan.');
    }

    /**
     * Akun aktif dengan role yang tidak sesuai tetap ditolak.
     */
    public function test_user_with_wrong_role_cannot_access_admin_route(): void
    {
        $user = User::factory()->create([
            'role' => 'siswa',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get('/_test/admin-only')
            ->assertForbidden();
    }
}