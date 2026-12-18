<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/**
 * Login dan konfirmasi pendaftaran lewat akun Google.
 *
 * - Login: email Google harus sudah terdaftar dan aktif.
 * - Daftar: data form disimpan di session (pending_registration), lalu peserta
 *   diminta masuk Google; akun dibuat hanya jika email Google sama dengan email di form.
 */
class GoogleController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        if (blank(config('services.google.client_id'))) {
            $pending = $request->session()->pull('pending_registration');

            return redirect()->route($pending ? 'register' : 'login')->withInput($pending ?? [])->withErrors([
                'google' => 'Login Google belum dikonfigurasi. Isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di file .env.',
            ]);
        }

        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        $pending = $request->session()->pull('pending_registration');
        $back = $pending ? 'register' : 'login';

        try {
            $google = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);

            return redirect()->route($back)->withInput($pending ?? [])
                ->withErrors(['google' => 'Gagal masuk dengan Google. Silakan coba lagi.']);
        }

        $email = Str::lower((string) $google->getEmail());

        // ---- Konfirmasi pendaftaran ----
        if ($pending) {
            if ($email !== Str::lower($pending['email'])) {
                return redirect()->route('register')->withInput($pending)->withErrors([
                    'email' => "Akun Google yang dipilih ({$email}) berbeda dengan email yang diisi. Pilih akun Google yang sama.",
                ]);
            }

            if (User::where('email', $email)->orWhere('phone', $pending['phone'])->exists()) {
                return redirect()->route('register')->withInput($pending)->withErrors([
                    'email' => 'Email atau nomor HP sudah terdaftar. Silakan masuk.',
                ]);
            }

            $user = User::create([
                'name' => $pending['name'],
                'email' => $email,
                'phone' => $pending['phone'],
                'role' => User::ROLE_PESERTA,
                'active' => true,
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();

            return $this->login($request, $user);
        }

        // ---- Login biasa ----
        $user = User::where('email', $email)->first();

        if (! $user) {
            return redirect()->route('register')
                ->withInput(['name' => $google->getName(), 'email' => $email])
                ->withErrors(['email' => "Email {$email} belum terdaftar. Lengkapi data di bawah untuk mendaftar."]);
        }

        if (! $user->active) {
            return redirect()->route('login')->withErrors(['google' => 'Akun Anda tidak aktif. Hubungi panitia.']);
        }

        return $this->login($request, $user);
    }

    private function login(Request $request, User $user): RedirectResponse
    {
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
}
