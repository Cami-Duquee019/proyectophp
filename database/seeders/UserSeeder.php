<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'chiqui@chiquinails.com'],
            [
                'name' => 'Chiqui',
                'password' => Hash::make(env('CHIQUI_ADMIN_PASSWORD', 'Cambiar123!')),
                'role' => User::ROLE_ADMIN,
                'phone' => null,
                'email_verified_at' => now(),
            ]
        );
    }
}
