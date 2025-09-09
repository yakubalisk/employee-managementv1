<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Employee;
use App\Models\Transfer;
use App\Models\Promotion;
use App\Models\FinancialUpgradation;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Master and Admin users
        User::create([
            'name' => 'Master Admin',
            'email' => 'master@admin.com',
            'password' => Hash::make('password'),
            'role' => 'master',
        ]);

        User::create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create sample employees
        $employee1 = Employee::create([
            'emp_code' => '130228',
            'emp_id' => 295,
            'salutation' => 'Dr.',
            'name' => 'K S MURALIDHARA',
            'gender' => 'MALE',
            'category' => 'OBC',
            'education' => "M.SC.(PHY,ECO-ENVI)\nPH.D.(SCIENCE)",
            'mobile' => '9967533770',
            'email' => 'texcomlabmural@gmail.com',
            'nic_email' => 'ks.muralidhara@gov.in',
            'date_of_appointment' => '2001-04-19',
            'designation_at_appointment' => 'QAO (LAB)',
            'designation_at_present' => 'JT. DIRECTOR (LAB)',
            'present_posting' => 'MUMBAI',
            'date_of_birth' => '1973-04-14',
            'date_of_retirement' => '2033-04-30',
            'home_town' => 'KRISHNA RAJA NAGARA, MYSORE',
            'status' => 'EXISTING',
            'phd_holder' => true,
            'personal_file_no' => '206',
            'department_section_incharge' => 'SYSTEM CELL & RSA',
            'office_landline_number' => '02266527524',
        ]);

        // Create transfer record
        Transfer::create([
            'employee_id' => $employee1->id,
            'present_region' => 'MUMBAI',
            'date_of_joining' => '2001-04-19',
            'duration' => '24 YEARS AND 5 MONTHS',
        ]);

        // Create promotion records
        Promotion::create([
            'employee_id' => $employee1->id,
            'promotion_type' => 'APAR',
            'from_designation' => 'QAO (LAB)',
            'to_designation' => 'JT. DIRECTOR (LAB)',
            'promotion_date' => '2009-04-01',
            'year' => '2009',
            'score' => 7.48,
            'performance_rating' => 'Very Good',
        ]);

        Promotion::create([
            'employee_id' => $employee1->id,
            'promotion_type' => 'ACR',
            'from_designation' => 'Assistant',
            'to_designation' => 'QAO (LAB)',
            'promotion_date' => '2008-03-01',
            'year' => '2008',
            'performance_rating' => 'Very Good',
        ]);

        // Create financial upgradation
        FinancialUpgradation::create([
            'employee_id' => $employee1->id,
            'financial_upgradation_type' => 'MACP',
            'dt_of_promotion_acp_macp' => '2022-08-27',
            'dt_of_in_this_grade' => '2012-08-27',
            'no_of_financial_upgradation' => 1,
            'existing_scale' => 'Level-11 (67700-208700)',
        ]);

        // Add more sample employees
        for ($i = 2; $i <= 50; $i++) {
            Employee::create([
                'emp_code' => '130' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'emp_id' => 295 + $i,
                'salutation' => ['Mr.', 'Ms.', 'Dr.'][rand(0, 2)],
                'name' => 'Employee ' . $i,
                'gender' => ['MALE', 'FEMALE'][rand(0, 1)],
                'category' => ['OBC', 'SC', 'ST', 'GENERAL'][rand(0, 3)],
                'education' => 'B.Tech/M.Tech',
                'mobile' => '999' . rand(1000000, 9999999),
                'email' => 'employee' . $i . '@gov.in',
                'date_of_appointment' => date('Y-m-d', strtotime('-' . rand(1, 20) . ' years')),
                'designation_at_appointment' => 'Assistant',
                'designation_at_present' => ['Officer', 'Senior Officer', 'Manager'][rand(0, 2)],
                'present_posting' => ['MUMBAI', 'DELHI', 'CHENNAI', 'KOLKATA'][rand(0, 3)],
                'date_of_birth' => date('Y-m-d', strtotime('-' . rand(25, 60) . ' years')),
                'status' => ['EXISTING', 'RETIRED'][rand(0, 1)],
                'phd_holder' => rand(0, 1),
                'personal_file_no' => str_pad($i, 3, '0', STR_PAD_LEFT),
            ]);
        }
    }
}