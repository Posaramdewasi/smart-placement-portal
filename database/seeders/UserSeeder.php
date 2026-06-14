<?php

namespace Database\Seeders;

use App\Enums\RoleType;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'admin@portal.com',
                'role' => RoleType::SuperAdmin,
            ],
            [
                'name' => 'Placement Officer',
                'email' => 'placement@portal.com',
                'role' => RoleType::PlacementOfficer,
            ],
            [
                'name' => 'Faculty Member',
                'email' => 'faculty@portal.com',
                'role' => RoleType::Faculty,
            ],
            [
                'name' => 'Student User',
                'email' => 'student@portal.com',
                'role' => RoleType::Student,
            ],
            [
                'name' => 'Company HR',
                'email' => 'hr@company.com',
                'role' => RoleType::CompanyHr,
            ],
        ];

        foreach ($users as $userData) {
            $role = Role::findBySlug($userData['role']);

            User::query()->updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('password'),
                    'role_id' => $role?->id,
                    'email_verified_at' => now(),
                ],
            );
        }
    }
}
