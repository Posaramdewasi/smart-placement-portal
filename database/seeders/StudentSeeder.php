<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'enrollment_number' => 'EN2024001',
                'first_name' => 'Aarav',
                'last_name' => 'Sharma',
                'email' => 'aarav.sharma@college.edu',
                'phone' => '9876543210',
                'date_of_birth' => '2002-05-14',
                'gender' => 'male',
                'department' => 'Computer Science',
                'semester' => 8,
                'cgpa' => 8.72,
                'address' => '12 MG Road',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'pincode' => '411001',
                'placement_status' => 'ready',
            ],
            [
                'enrollment_number' => 'EN2024002',
                'first_name' => 'Priya',
                'last_name' => 'Patel',
                'email' => 'priya.patel@college.edu',
                'phone' => '9876543211',
                'date_of_birth' => '2002-09-22',
                'gender' => 'female',
                'department' => 'Information Technology',
                'semester' => 8,
                'cgpa' => 9.10,
                'address' => '45 Ring Road',
                'city' => 'Ahmedabad',
                'state' => 'Gujarat',
                'pincode' => '380015',
                'placement_status' => 'placed',
            ],
            [
                'enrollment_number' => 'EN2024003',
                'first_name' => 'Rohan',
                'last_name' => 'Verma',
                'email' => 'rohan.verma@college.edu',
                'phone' => '9876543212',
                'date_of_birth' => '2003-01-08',
                'gender' => 'male',
                'department' => 'Electronics',
                'semester' => 6,
                'cgpa' => 7.85,
                'address' => '78 Civil Lines',
                'city' => 'Jaipur',
                'state' => 'Rajasthan',
                'pincode' => '302006',
                'placement_status' => 'pending',
            ],
        ];

        foreach ($students as $student) {
            Student::query()->updateOrCreate(
                ['enrollment_number' => $student['enrollment_number']],
                $student,
            );
        }
    }
}
