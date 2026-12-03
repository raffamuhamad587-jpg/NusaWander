<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) env('ADMIN_EMAIL', 'admin@nusawander.test');
        $password = (string) env('ADMIN_PASSWORD', 'password123');

        $admin = User::updateOrCreate(
            ['email' => $email],
            [
                'nama' => 'Admin NusaWander',
                'password_hash' => Hash::make($password),
            ]
        );

        $admin->role = 'admin';
        $admin->email_verified_at = $admin->email_verified_at ?? now();
        $admin->save();
    }
}
