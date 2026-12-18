<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@tazkia.ac.id'], [
            'name' => 'Administrator',
            'phone' => '081200000001',
            'role' => User::ROLE_ADMIN,
            'active' => true,
        ]);

        User::updateOrCreate(['email' => 'peserta@tazkia.ac.id'], [
            'name' => 'Peserta Demo',
            'phone' => '081200000002',
            'role' => User::ROLE_PESERTA,
            'active' => true,
        ]);
    }
}
