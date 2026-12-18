<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.google.client_id' => 'test-id', 'services.google.client_secret' => 'test-secret']);
    }

    /** Pura-pura Google mengembalikan akun dengan email ini. */
    private function fakeGoogle(string $email, string $name = 'Akun Google'): void
    {
        $user = (new GoogleUser)->map(['id' => '123', 'name' => $name, 'email' => $email]);
        Socialite::shouldReceive('driver->user')->andReturn($user);
    }

    public function test_landing_and_login_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('TOEFL Prediction Test');
        $this->get('/login')->assertOk()->assertSee('Selamat datang')->assertSee('Masuk dengan Google');
    }

    public function test_registered_user_can_login_with_google_and_logout(): void
    {
        $user = User::factory()->create(['email' => 'budi@gmail.com']);
        $this->fakeGoogle('Budi@Gmail.com');

        $this->get('/auth/google/callback')->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')->assertOk()->assertSee($user->name);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_unregistered_google_account_is_sent_to_register(): void
    {
        $this->fakeGoogle('asing@gmail.com', 'Orang Asing');
        $this->get('/auth/google/callback')
            ->assertRedirect('/daftar')
            ->assertSessionHasErrors('email')
            ->assertSessionHasInput('email', 'asing@gmail.com');
        $this->assertGuest();
    }

    public function test_inactive_google_account_is_rejected(): void
    {
        User::factory()->create(['email' => 'nonaktif@gmail.com', 'active' => false]);
        $this->fakeGoogle('nonaktif@gmail.com');
        $this->get('/auth/google/callback')->assertRedirect('/login')->assertSessionHasErrors('google');
        $this->assertGuest();
    }

    public function test_guest_registers_then_confirms_with_matching_google_account(): void
    {
        $this->get('/daftar')->assertOk()->assertSee('Buat akun')->assertDontSee('Ulangi password');

        $this->post('/daftar', [
            'name' => 'Siti Aminah',
            'email' => 'Siti@Gmail.com',
            'phone' => '0857 1234 5678',
        ])->assertRedirect(route('google.redirect'));

        $this->assertDatabaseCount('users', 0); // belum dibuat sebelum konfirmasi Google

        $this->fakeGoogle('siti@gmail.com');
        $this->get('/auth/google/callback')->assertRedirect('/dashboard');

        $user = User::where('phone', '085712345678')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('siti@gmail.com', $user->email);
        $this->assertSame(User::ROLE_PESERTA, $user->role);
        $this->assertNull($user->password);
    }

    public function test_registration_fails_when_google_email_differs(): void
    {
        $this->post('/daftar', ['name' => 'Siti', 'email' => 'siti@gmail.com', 'phone' => '085712345678']);

        $this->fakeGoogle('orang.lain@gmail.com');
        $this->get('/auth/google/callback')->assertRedirect('/daftar')->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    public function test_register_rejects_duplicate_or_invalid_phone(): void
    {
        User::factory()->create(['phone' => '081234567890', 'email' => 'budi@gmail.com']);

        $this->post('/daftar', ['name' => 'Budi Lain', 'email' => 'budi@gmail.com', 'phone' => '6281234567890'])
            ->assertSessionHasErrors(['email', 'phone']);

        $this->post('/daftar', ['name' => 'Asal', 'email' => 'asal@gmail.com', 'phone' => '12345'])
            ->assertSessionHasErrors('phone');

        $this->assertGuest();
    }

    public function test_dashboard_requires_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
