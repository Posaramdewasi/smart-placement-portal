<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            [
                'name' => 'TechNova Solutions',
                'slug' => 'technova-solutions',
                'industry' => 'Information Technology',
                'website' => 'https://technova.example.com',
                'description' => 'Leading software product company hiring full-stack and cloud engineers.',
                'eligibility_criteria' => 'No active backlogs, minimum 75% attendance, strong problem-solving skills.',
                'min_cgpa' => 7.50,
                'allowed_branches' => 'CSE, IT, ECE',
                'package_min' => 8.00,
                'package_max' => 14.00,
                'package_currency' => 'INR',
                'location_city' => 'Bangalore',
                'location_state' => 'Karnataka',
                'location_country' => 'India',
                'location_address' => 'Electronic City Phase 1',
                'hr_name' => 'Neha Kapoor',
                'hr_email' => 'neha.kapoor@technova.example.com',
                'hr_phone' => '9123456780',
                'hr_designation' => 'Talent Acquisition Lead',
                'is_active' => true,
            ],
            [
                'name' => 'Global Finance Corp',
                'slug' => 'global-finance-corp',
                'industry' => 'Banking & Finance',
                'website' => 'https://globalfinance.example.com',
                'description' => 'Financial services firm recruiting analysts and backend developers.',
                'eligibility_criteria' => 'Minimum CGPA 7.0, excellent communication skills, finance electives preferred.',
                'min_cgpa' => 7.00,
                'allowed_branches' => 'CSE, IT, MBA',
                'package_min' => 10.00,
                'package_max' => 18.00,
                'package_currency' => 'INR',
                'location_city' => 'Mumbai',
                'location_state' => 'Maharashtra',
                'location_country' => 'India',
                'location_address' => 'BKC Commercial Complex',
                'hr_name' => 'Arjun Mehta',
                'hr_email' => 'arjun.mehta@globalfinance.example.com',
                'hr_phone' => '9123456781',
                'hr_designation' => 'HR Manager',
                'is_active' => true,
            ],
        ];

        foreach ($companies as $company) {
            Company::query()->updateOrCreate(
                ['slug' => $company['slug']],
                $company,
            );
        }
    }
}
