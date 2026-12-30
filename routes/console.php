<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Membuat admin pertama dari terminal (login aplikasi hanya lewat Google, jadi tidak ada password).
Artisan::command('admin:create {email} {name?}', function (string $email, ?string $name = null) {
    $email = Illuminate\Support\Str::lower(trim($email));

    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Email tidak valid.');

        return 1;
    }

    $user = App\Models\User::firstOrNew(['email' => $email]);
    $user->fill([
        'name' => $name ?? $user->name ?? Illuminate\Support\Str::before($email, '@'),
        'role' => App\Models\User::ROLE_ADMIN,
        'active' => true,
    ])->save();

    $this->info("{$user->email} sekarang admin. Masuk dengan akun Google tersebut.");
})->purpose('Jadikan sebuah email Google sebagai admin');
