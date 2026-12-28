<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Buat akun admin dari environment variable ADMIN_EMAIL & ADMIN_PASSWORD.
     * Password selalu disimpan dalam bentuk hash.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@linguacenter.test');
        $password = env('ADMIN_PASSWORD', 'password-admin');

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin Lingua Center',
                'password' => $password,
                'is_admin' => true,
            ],
        );
    }
}
