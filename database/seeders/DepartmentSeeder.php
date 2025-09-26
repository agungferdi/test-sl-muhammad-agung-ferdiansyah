<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Human Resources',
                'description' => 'Manages employee relations, recruitment, and organizational development',
                'budget' => 500000.00,
            ],
            [
                'name' => 'Information Technology',
                'description' => 'Manages company technology infrastructure and software development',
                'budget' => 1200000.00,
            ],
            [
                'name' => 'Finance & Accounting',
                'description' => 'Manages financial planning, budgeting, and accounting operations',
                'budget' => 800000.00,
            ],
            [
                'name' => 'Marketing & Sales',
                'description' => 'Responsible for marketing strategies, sales, and customer relations',
                'budget' => 950000.00,
            ],
            [
                'name' => 'Operations',
                'description' => 'Manages day-to-day business operations and process optimization',
                'budget' => 750000.00,
            ],
            [
                'name' => 'Research & Development',
                'description' => 'Focuses on innovation, product development, and research initiatives',
                'budget' => 1100000.00,
            ],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}
