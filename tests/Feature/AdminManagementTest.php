<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(array $attrs = []): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, ...$attrs]);
    }

    public function test_only_admin_can_open_admin_page(): void
    {
        $this->get('/admin/akun-admin')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin/akun-admin')->assertForbidden();
        $this->actingAs($this->admin(['active' => false]))->get('/admin/akun-admin')->assertForbidden();

        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/akun-admin')->assertOk()->assertSee('Kelola admin')->assertSee($admin->email);
        $this->actingAs($admin)->get('/dashboard')->assertSee('Kelola admin');
    }

    public function test_peserta_does_not_see_admin_menu_and_cannot_add_admin(): void
    {
        $peserta = User::factory()->create();
        $this->actingAs($peserta)->get('/dashboard')->assertOk()->assertDontSee('Kelola admin');
        $this->actingAs($peserta)->post('/admin/akun-admin', ['name' => 'X', 'email' => 'x@gmail.com'])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'x@gmail.com']);
    }

    public function test_admin_can_add_new_admin_without_phone(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/akun-admin', ['name' => 'Dosen Baru', 'email' => ' Dosen@Tazkia.ac.id '])
            ->assertRedirect('/admin/akun-admin')
            ->assertSessionHas('status');

        $new = User::where('email', 'dosen@tazkia.ac.id')->firstOrFail();
        $this->assertTrue($new->isAdmin());
        $this->assertNull($new->phone);
        $this->assertNull($new->password);
    }

    public function test_existing_peserta_is_promoted_and_duplicate_admin_rejected(): void
    {
        $admin = $this->admin();
        $peserta = User::factory()->create(['email' => 'siti@gmail.com', 'phone' => '085712345678']);

        $this->actingAs($admin)->post('/admin/akun-admin', ['name' => 'Siti', 'email' => 'siti@gmail.com', 'phone' => '085712345678'])
            ->assertSessionHasNoErrors();
        $this->assertTrue($peserta->fresh()->isAdmin());
        $this->assertDatabaseCount('users', 2);

        $this->actingAs($admin)->post('/admin/akun-admin', ['name' => 'Siti', 'email' => 'siti@gmail.com'])
            ->assertSessionHasErrors('email');
    }

    public function test_invalid_input_is_rejected(): void
    {
        User::factory()->create(['phone' => '081111111111']);

        $this->actingAs($this->admin())
            ->post('/admin/akun-admin', ['name' => '', 'email' => 'bukan-email', 'phone' => '081111111111'])
            ->assertSessionHasErrors(['name', 'email', 'phone']);
    }

    public function test_admin_can_revoke_other_admin_but_not_self(): void
    {
        $admin = $this->admin();
        $other = $this->admin();

        $this->actingAs($admin)->delete("/admin/akun-admin/{$admin->id}")->assertSessionHasErrors('admin');
        $this->assertTrue($admin->fresh()->isAdmin());

        $this->actingAs($admin)->delete("/admin/akun-admin/{$other->id}")->assertRedirect('/admin/akun-admin');
        $this->assertSame(User::ROLE_PESERTA, $other->fresh()->role);

        $this->actingAs($admin)->delete("/admin/akun-admin/{$other->id}")->assertNotFound();
    }

    public function test_new_admin_can_login_with_google(): void
    {
        config(['services.google.client_id' => 'x', 'services.google.client_secret' => 'y']);
        $this->actingAs($this->admin())->post('/admin/akun-admin', ['name' => 'Baru', 'email' => 'baru@tazkia.ac.id']);
        auth()->logout();

        $google = (new \Laravel\Socialite\Two\User)->map(['id' => '1', 'name' => 'Baru', 'email' => 'baru@tazkia.ac.id']);
        \Laravel\Socialite\Facades\Socialite::shouldReceive('driver->user')->andReturn($google);

        $this->get('/auth/google/callback')->assertRedirect('/dashboard');
        $this->assertTrue(auth()->user()->isAdmin());
    }

    public function test_artisan_command_creates_admin(): void
    {
        $this->artisan('admin:create', ['email' => 'Kepala@Tazkia.ac.id', 'name' => 'Kepala LC'])->assertSuccessful();
        $this->assertTrue(User::where('email', 'kepala@tazkia.ac.id')->firstOrFail()->isAdmin());

        $this->artisan('admin:create', ['email' => 'salah'])->assertFailed();
    }
}
