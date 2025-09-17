<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => env('DEFAULT_ADMIN_EMAIL'),
            ],
            [
                'user_role_id' => 1,
                'active' => true,
                'login_attempts' => 0,
                'name' => 'Admin',
                'email_verified_at' => now(),
                'password' => Hash::make(env('DEFAULT_ADMIN_PASSWORD'))
            ]
        );
    }
}
