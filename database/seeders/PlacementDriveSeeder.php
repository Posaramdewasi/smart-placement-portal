<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\PlacementDrive;
use Illuminate\Database\Seeder;

class PlacementDriveSeeder extends Seeder
{
    public function run(): void
    {
        // Get companies
        $companies = Company::all();

        if ($companies->isEmpty()) {
            $this->command->warn('No companies found. Please run CompanySeeder first.');
            return;
        }

        // Create placement drives
        $positions = [
            'Software Engineer',
            'Data Analyst',
            'Full Stack Developer',
            'Frontend Developer',
            'DevOps Engineer',
            'Cloud Architect'
        ];

        foreach ($companies->take(3) as $company) {
            foreach (array_slice($positions, 0, 2) as $position) {
                PlacementDrive::create([
                    'company_id' => $company->id,
                    'title' => "{$company->name} - {$position} Drive",
                    'position_title' => $position,
                    'position' => $position,
                    'package' => rand(600000, 1500000) / 100000, // 6L to 15L
                    'no_of_positions' => rand(3, 10),
                    'min_cgpa' => number_format(rand(6, 8), 2),
                    'max_backlog' => rand(0, 2),
                    'eligible_branches' => json_encode(['CSE', 'IT', 'ECE']),
                    'registration_deadline' => now()->addDays(rand(5, 15)),
                    'interview_date' => now()->addDays(rand(20, 30)),
                    'status' => 'active',
                    'description' => "Exciting opportunity as {$position} at {$company->name}.",
                ]);
            }
        }

        $this->command->info('Placement drives created successfully.');
    }
}
