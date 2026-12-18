<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Validasi data lalu minta konfirmasi lewat Google.
     * Akun baru dibuat di GoogleController::callback setelah email Google cocok.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
            'phone' => User::normalizePhone($request->input('phone')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'regex:/^08[0-9]{8,12}$/', 'unique:users,phone'],
        ], [
            'email.unique' => 'Email sudah terdaftar. Silakan masuk.',
            'phone.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
            'phone.unique' => 'Nomor HP sudah terdaftar.',
        ], [
            'name' => 'nama lengkap',
            'email' => 'email',
            'phone' => 'nomor HP',
        ]);

        $request->session()->put('pending_registration', $data);

        return redirect()->route('google.redirect');
    }
}
