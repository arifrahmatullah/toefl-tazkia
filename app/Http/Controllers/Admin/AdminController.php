<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Kelola akun admin. Admin login lewat Google, jadi yang dicatat cukup nama + email Google.
 * Email yang sudah terdaftar sebagai peserta akan dinaikkan menjadi admin.
 */
class AdminController extends Controller
{
    public function index(): View
    {
        return view('admin.admins', [
            'admins' => User::where('role', User::ROLE_ADMIN)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
            'phone' => $request->filled('phone') ? User::normalizePhone($request->input('phone')) : null,
        ]);

        $existing = User::where('email', $request->input('email'))->first();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'regex:/^08[0-9]{8,12}$/', Rule::unique('users', 'phone')->ignore($existing)],
        ], [
            'phone.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
            'phone.unique' => 'Nomor HP sudah dipakai akun lain.',
        ], [
            'name' => 'nama',
            'email' => 'email Google',
            'phone' => 'nomor HP',
        ]);

        if ($existing?->isAdmin()) {
            return back()->withInput()->withErrors(['email' => "{$existing->email} sudah menjadi admin."]);
        }

        if ($existing) {
            $existing->update([
                'role' => User::ROLE_ADMIN,
                'active' => true,
                'phone' => $existing->phone ?? $data['phone'],
            ]);

            return redirect()->route('admin.admins.index')
                ->with('status', "{$existing->name} ({$existing->email}) sebelumnya peserta, sekarang menjadi admin.");
        }

        User::create([...$data, 'role' => User::ROLE_ADMIN, 'active' => true]);

        return redirect()->route('admin.admins.index')
            ->with('status', "{$data['name']} ditambahkan sebagai admin. Ia bisa masuk dengan akun Google {$data['email']}.");
    }

    /** Cabut akses admin: akun tetap ada, perannya kembali menjadi peserta. */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isAdmin(), 404);

        if ($user->is($request->user())) {
            return back()->withErrors(['admin' => 'Anda tidak bisa mencabut akses admin akun sendiri.']);
        }

        $user->update(['role' => User::ROLE_PESERTA]);

        return redirect()->route('admin.admins.index')
            ->with('status', "Akses admin {$user->name} dicabut. Akunnya sekarang peserta.");
    }
}
