<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Position;
use App\Models\Department;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = Department::all()->keyBy('name');

        $positions = [
            // HR Department
            [
                'title' => 'HR Director',
                'description' => 'Oversees all human resources operations and strategy',
                'department_id' => $departments['Human Resources']->id,
                'min_salary' => 90000.00,
                'max_salary' => 120000.00,
            ],
            [
                'title' => 'HR Manager',
                'description' => 'Manages HR processes and employee relations',
                'department_id' => $departments['Human Resources']->id,
                'min_salary' => 60000.00,
                'max_salary' => 80000.00,
            ],
            [
                'title' => 'Recruitment Specialist',
                'description' => 'Handles talent acquisition and recruitment processes',
                'department_id' => $departments['Human Resources']->id,
                'min_salary' => 40000.00,
                'max_salary' => 55000.00,
            ],

            // IT Department
            [
                'title' => 'IT Director',
                'description' => 'Leads technology strategy and IT operations',
                'department_id' => $departments['Information Technology']->id,
                'min_salary' => 110000.00,
                'max_salary' => 150000.00,
            ],
            [
                'title' => 'Senior Software Engineer',
                'description' => 'Develops and maintains software applications',
                'department_id' => $departments['Information Technology']->id,
                'min_salary' => 80000.00,
                'max_salary' => 110000.00,
            ],
            [
                'title' => 'Software Engineer',
                'description' => 'Develops software solutions and applications',
                'department_id' => $departments['Information Technology']->id,
                'min_salary' => 60000.00,
                'max_salary' => 85000.00,
            ],
            [
                'title' => 'DevOps Engineer',
                'description' => 'Manages deployment pipelines and infrastructure',
                'department_id' => $departments['Information Technology']->id,
                'min_salary' => 70000.00,
                'max_salary' => 95000.00,
            ],
            [
                'title' => 'System Administrator',
                'description' => 'Maintains and monitors IT infrastructure',
                'department_id' => $departments['Information Technology']->id,
                'min_salary' => 50000.00,
                'max_salary' => 70000.00,
            ],

            // Finance Department
            [
                'title' => 'Finance Director',
                'description' => 'Oversees financial planning and accounting operations',
                'department_id' => $departments['Finance & Accounting']->id,
                'min_salary' => 100000.00,
                'max_salary' => 130000.00,
            ],
            [
                'title' => 'Senior Accountant',
                'description' => 'Manages complex accounting processes and reporting',
                'department_id' => $departments['Finance & Accounting']->id,
                'min_salary' => 55000.00,
                'max_salary' => 75000.00,
            ],
            [
                'title' => 'Financial Analyst',
                'description' => 'Analyzes financial data and creates reports',
                'department_id' => $departments['Finance & Accounting']->id,
                'min_salary' => 45000.00,
                'max_salary' => 65000.00,
            ],

            // Marketing Department
            [
                'title' => 'Marketing Director',
                'description' => 'Leads marketing strategy and brand management',
                'department_id' => $departments['Marketing & Sales']->id,
                'min_salary' => 85000.00,
                'max_salary' => 115000.00,
            ],
            [
                'title' => 'Sales Manager',
                'description' => 'Manages sales team and customer relationships',
                'department_id' => $departments['Marketing & Sales']->id,
                'min_salary' => 65000.00,
                'max_salary' => 85000.00,
            ],
            [
                'title' => 'Marketing Specialist',
                'description' => 'Develops and executes marketing campaigns',
                'department_id' => $departments['Marketing & Sales']->id,
                'min_salary' => 40000.00,
                'max_salary' => 60000.00,
            ],

            // Operations Department
            [
                'title' => 'Operations Director',
                'description' => 'Oversees daily operations and process optimization',
                'department_id' => $departments['Operations']->id,
                'min_salary' => 90000.00,
                'max_salary' => 120000.00,
            ],
            [
                'title' => 'Operations Manager',
                'description' => 'Manages operational processes and teams',
                'department_id' => $departments['Operations']->id,
                'min_salary' => 60000.00,
                'max_salary' => 80000.00,
            ],

            // R&D Department
            [
                'title' => 'R&D Director',
                'description' => 'Leads research and development initiatives',
                'department_id' => $departments['Research & Development']->id,
                'min_salary' => 105000.00,
                'max_salary' => 140000.00,
            ],
            [
                'title' => 'Research Scientist',
                'description' => 'Conducts research and develops new products',
                'department_id' => $departments['Research & Development']->id,
                'min_salary' => 70000.00,
                'max_salary' => 95000.00,
            ],
            [
                'title' => 'Product Manager',
                'description' => 'Manages product development lifecycle',
                'department_id' => $departments['Research & Development']->id,
                'min_salary' => 75000.00,
                'max_salary' => 100000.00,
            ],
        ];

        foreach ($positions as $position) {
            Position::create($position);
        }
    }
}
