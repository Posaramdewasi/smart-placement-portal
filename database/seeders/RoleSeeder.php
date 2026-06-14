<?php

namespace Database\Seeders;

use App\Enums\RoleType;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => RoleType::SuperAdmin->label(),
                'slug' => RoleType::SuperAdmin->value,
                'description' => 'Full system access and administration.',
            ],
            [
                'name' => RoleType::PlacementOfficer->label(),
                'slug' => RoleType::PlacementOfficer->value,
                'description' => 'Manages placement drives, companies, and student placements.',
            ],
            [
                'name' => RoleType::Faculty->label(),
                'slug' => RoleType::Faculty->value,
                'description' => 'Monitors student progress and academic readiness.',
            ],
            [
                'name' => RoleType::Student->label(),
                'slug' => RoleType::Student->value,
                'description' => 'Applies for placements and manages personal profile.',
            ],
            [
                'name' => RoleType::CompanyHr->label(),
                'slug' => RoleType::CompanyHr->value,
                'description' => 'Posts jobs and reviews student applications.',
            ],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(
                ['slug' => $role['slug']],
                $role,
            );
        }
    }
}
