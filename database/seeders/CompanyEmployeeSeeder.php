<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanyEmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company1 = \App\Models\Company::create([
            'name' => 'Gaza Tech',
            'email' => 'info@gazatech.ps',
            'password' => bcrypt('password123'),
            'location' => 'Gaza',
            'industry' => 'IT'
        ]);

        $company2 = \App\Models\Company::create([
            'name' => 'Sky News',
            'email' => 'jobs@sky.ps',
            'password' => bcrypt('password123'),
            'location' => 'Ramallah',
            'industry' => 'Media'
        ]);

        // create 3 employees for each company
        for ($i = 1; $i <= 3; $i++) {
            \App\Models\Employee::create([
                'name' => "Emp $i Company 1",
                'email' => "emp$i.c1@test.com",
                'password' => bcrypt('123456'),
                'position' => 'Developer',
                'salary' => 1500 + ($i * 100),
                'company_id' => $company1->id
            ]);

            \App\Models\Employee::create([
                'name' => "Emp $i Company 2",
                'email' => "emp$i.c2@test.com",
                'password' => bcrypt('123456'),
                'position' => 'Designer',
                'salary' => 1200 + ($i * 100),
                'company_id' => $company2->id
            ]);
        }
    }
}
