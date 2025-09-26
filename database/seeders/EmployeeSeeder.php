<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use App\Models\Attendance;
use App\Models\Salary;
use App\Models\PerformanceEvaluation;
use Carbon\Carbon;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = Department::all()->keyBy('name');
        $positions = Position::all()->keyBy('title');

        $employees = [
            // HR Department
            [
                'employee_number' => 'EMP001',
                'first_name' => 'Sarah',
                'last_name' => 'Johnson',
                'email' => 'sarah.johnson@company.com',
                'phone' => '+1-555-0101',
                'date_of_birth' => '1985-03-15',
                'hire_date' => '2020-01-15',
                'department_id' => $departments['Human Resources']->id,
                'position_id' => $positions['HR Director']->id,
                'salary' => 105000.00,
                'status' => 'active',
                'address' => '123 Main St, City, State 12345',
                'emergency_contact' => 'John Johnson',
                'emergency_phone' => '+1-555-0102',
            ],
            [
                'employee_number' => 'EMP002',
                'first_name' => 'Michael',
                'last_name' => 'Davis',
                'email' => 'michael.davis@company.com',
                'phone' => '+1-555-0103',
                'date_of_birth' => '1988-07-22',
                'hire_date' => '2021-03-10',
                'department_id' => $departments['Human Resources']->id,
                'position_id' => $positions['HR Manager']->id,
                'salary' => 72000.00,
                'status' => 'active',
                'address' => '456 Oak Ave, City, State 12345',
                'emergency_contact' => 'Lisa Davis',
                'emergency_phone' => '+1-555-0104',
            ],
            [
                'employee_number' => 'EMP003',
                'first_name' => 'Emily',
                'last_name' => 'Chen',
                'email' => 'emily.chen@company.com',
                'phone' => '+1-555-0105',
                'date_of_birth' => '1992-11-08',
                'hire_date' => '2022-06-01',
                'department_id' => $departments['Human Resources']->id,
                'position_id' => $positions['Recruitment Specialist']->id,
                'salary' => 48000.00,
                'status' => 'active',
                'address' => '789 Pine St, City, State 12345',
                'emergency_contact' => 'David Chen',
                'emergency_phone' => '+1-555-0106',
            ],

            // IT Department
            [
                'employee_number' => 'EMP004',
                'first_name' => 'Robert',
                'last_name' => 'Anderson',
                'email' => 'robert.anderson@company.com',
                'phone' => '+1-555-0107',
                'date_of_birth' => '1982-05-12',
                'hire_date' => '2019-09-15',
                'department_id' => $departments['Information Technology']->id,
                'position_id' => $positions['IT Director']->id,
                'salary' => 135000.00,
                'status' => 'active',
                'address' => '321 Tech Blvd, City, State 12345',
                'emergency_contact' => 'Karen Anderson',
                'emergency_phone' => '+1-555-0108',
            ],
            [
                'employee_number' => 'EMP005',
                'first_name' => 'Jessica',
                'last_name' => 'Williams',
                'email' => 'jessica.williams@company.com',
                'phone' => '+1-555-0109',
                'date_of_birth' => '1987-09-30',
                'hire_date' => '2020-08-20',
                'department_id' => $departments['Information Technology']->id,
                'position_id' => $positions['Senior Software Engineer']->id,
                'salary' => 95000.00,
                'status' => 'active',
                'address' => '654 Code St, City, State 12345',
                'emergency_contact' => 'Mark Williams',
                'emergency_phone' => '+1-555-0110',
            ],
            [
                'employee_number' => 'EMP006',
                'first_name' => 'David',
                'last_name' => 'Martinez',
                'email' => 'david.martinez@company.com',
                'phone' => '+1-555-0111',
                'date_of_birth' => '1990-12-03',
                'hire_date' => '2021-11-15',
                'department_id' => $departments['Information Technology']->id,
                'position_id' => $positions['Software Engineer']->id,
                'salary' => 75000.00,
                'status' => 'active',
                'address' => '987 Dev Ave, City, State 12345',
                'emergency_contact' => 'Maria Martinez',
                'emergency_phone' => '+1-555-0112',
            ],
            [
                'employee_number' => 'EMP007',
                'first_name' => 'Amanda',
                'last_name' => 'Thompson',
                'email' => 'amanda.thompson@company.com',
                'phone' => '+1-555-0113',
                'date_of_birth' => '1989-04-18',
                'hire_date' => '2020-12-01',
                'department_id' => $departments['Information Technology']->id,
                'position_id' => $positions['DevOps Engineer']->id,
                'salary' => 82000.00,
                'status' => 'active',
                'address' => '147 Deploy St, City, State 12345',
                'emergency_contact' => 'Tom Thompson',
                'emergency_phone' => '+1-555-0114',
            ],

            // Finance Department
            [
                'employee_number' => 'EMP008',
                'first_name' => 'Christopher',
                'last_name' => 'Brown',
                'email' => 'christopher.brown@company.com',
                'phone' => '+1-555-0115',
                'date_of_birth' => '1984-08-25',
                'hire_date' => '2019-04-10',
                'department_id' => $departments['Finance & Accounting']->id,
                'position_id' => $positions['Finance Director']->id,
                'salary' => 118000.00,
                'status' => 'active',
                'address' => '258 Money Lane, City, State 12345',
                'emergency_contact' => 'Jennifer Brown',
                'emergency_phone' => '+1-555-0116',
            ],
            [
                'employee_number' => 'EMP009',
                'first_name' => 'Lisa',
                'last_name' => 'Garcia',
                'email' => 'lisa.garcia@company.com',
                'phone' => '+1-555-0117',
                'date_of_birth' => '1986-02-14',
                'hire_date' => '2021-01-25',
                'department_id' => $departments['Finance & Accounting']->id,
                'position_id' => $positions['Senior Accountant']->id,
                'salary' => 68000.00,
                'status' => 'active',
                'address' => '369 Ledger Rd, City, State 12345',
                'emergency_contact' => 'Carlos Garcia',
                'emergency_phone' => '+1-555-0118',
            ],

            // Marketing Department
            [
                'employee_number' => 'EMP010',
                'first_name' => 'Kevin',
                'last_name' => 'Wilson',
                'email' => 'kevin.wilson@company.com',
                'phone' => '+1-555-0119',
                'date_of_birth' => '1983-10-07',
                'hire_date' => '2020-05-15',
                'department_id' => $departments['Marketing & Sales']->id,
                'position_id' => $positions['Marketing Director']->id,
                'salary' => 98000.00,
                'status' => 'active',
                'address' => '741 Brand St, City, State 12345',
                'emergency_contact' => 'Sarah Wilson',
                'emergency_phone' => '+1-555-0120',
            ]
        ];

        foreach ($employees as $employeeData) {
            $employee = Employee::create($employeeData);

            // Create sample attendance records for the last 30 days
            for ($i = 0; $i < 20; $i++) {
                $date = Carbon::now()->subDays($i);
                
                // Skip weekends
                if ($date->isWeekend()) {
                    continue;
                }

                $status = 'present';
                $checkIn = '09:00';
                $checkOut = '17:30';
                
                // Randomly make some days late or absent
                $random = rand(1, 10);
                if ($random == 1) {
                    $status = 'sick_leave';
                    $checkIn = null;
                    $checkOut = null;
                } elseif ($random == 2) {
                    $status = 'late';
                    $checkIn = '09:30';
                }

                Attendance::create([
                    'employee_id' => $employee->id,
                    'date' => $date->format('Y-m-d'),
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'status' => $status,
                ]);
            }

            // Create sample salary records
            for ($month = 1; $month <= 3; $month++) {
                $startDate = Carbon::now()->subMonths($month)->startOfMonth();
                $endDate = Carbon::now()->subMonths($month)->endOfMonth();
                
                Salary::create([
                    'employee_id' => $employee->id,
                    'pay_period_start' => $startDate->format('Y-m-d'),
                    'pay_period_end' => $endDate->format('Y-m-d'),
                    'basic_salary' => $employee->salary,
                    'overtime_pay' => rand(0, 500),
                    'bonus' => $month == 1 ? rand(500, 2000) : 0, // Bonus only for latest month
                    'deductions' => rand(50, 200),
                    'payment_date' => $endDate->addDays(5)->format('Y-m-d'),
                    'payment_method' => 'bank_transfer',
                    'status' => 'paid',
                ]);
            }
        }

        // Set department heads
        $departments['Human Resources']->update(['head_employee_id' => Employee::where('employee_number', 'EMP001')->first()->id]);
        $departments['Information Technology']->update(['head_employee_id' => Employee::where('employee_number', 'EMP004')->first()->id]);
        $departments['Finance & Accounting']->update(['head_employee_id' => Employee::where('employee_number', 'EMP008')->first()->id]);
        $departments['Marketing & Sales']->update(['head_employee_id' => Employee::where('employee_number', 'EMP010')->first()->id]);

        // Create some performance evaluations
        $employees = Employee::limit(5)->get();
        $evaluators = Employee::whereIn('employee_number', ['EMP001', 'EMP004', 'EMP008'])->get();

        foreach ($employees as $employee) {
            if ($evaluators->contains('id', $employee->id)) continue;

            $evaluator = $evaluators->random();
            
            PerformanceEvaluation::create([
                'employee_id' => $employee->id,
                'evaluator_id' => $evaluator->id,
                'evaluation_period_start' => Carbon::now()->subMonths(6)->format('Y-m-d'),
                'evaluation_period_end' => Carbon::now()->subMonths(3)->format('Y-m-d'),
                'technical_skills' => rand(30, 50) / 10,
                'communication_skills' => rand(30, 50) / 10,
                'teamwork' => rand(35, 50) / 10,
                'leadership' => rand(25, 45) / 10,
                'punctuality' => rand(40, 50) / 10,
                'goals_achieved' => 'Met quarterly targets and contributed to team projects successfully.',
                'areas_for_improvement' => 'Continue developing leadership skills and technical expertise.',
                'comments' => 'Good overall performance with room for growth.',
                'status' => 'approved',
            ]);
        }
    }
}
