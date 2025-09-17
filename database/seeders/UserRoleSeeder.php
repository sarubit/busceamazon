<?php

namespace Database\Seeders;

use App\Models\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userRoles = [
            [
                'role' => 'administrador'
            ],
            [
                'role' => 'normal'
            ],
        ];

        foreach ($userRoles as $role) {
            UserRole::updateOrCreate(
                ['role' => $role['role']],

            );
        }
    }
}
