<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $catalog = [
            'Engineering' => [
                'description' => 'Software development and QA teams',
                'designations' => ['Backend Developer', 'Frontend Developer', 'Full Stack Developer', 'QA Engineer'],
            ],
            'Human Resources' => [
                'description' => 'Recruitment, onboarding, and employee relations',
                'designations' => ['HR Manager', 'Recruiter', 'HR Executive'],
            ],
            'Finance' => [
                'description' => 'Accounting, payroll, and budgeting',
                'designations' => ['Accountant', 'Finance Manager', 'Payroll Specialist'],
            ],
            'Marketing' => [
                'description' => 'Brand growth, content, and campaigns',
                'designations' => ['Marketing Manager', 'SEO Specialist', 'Content Writer'],
            ],
        ];

        $departments = [];
        $designations = [];

        foreach ($catalog as $deptName => $info) {
            $dept = Department::firstOrCreate(
                ['name' => $deptName],
                ['description' => $info['description']]
            );
            $departments[$deptName] = $dept;

            foreach ($info['designations'] as $desigName) {
                $desig = Designation::firstOrCreate([
                    'department_id' => $dept->id,
                    'name' => $desigName,
                ]);
                $designations["{$deptName}:{$desigName}"] = $desig;
            }
        }

        $sampleEmployees = [
            ['EMP-001', 'Aarav Sharma', 'aarav.sharma@example.com', '9876543201', 'Engineering', 'Full Stack Developer', 'admin', 'active', 85000, '2024-02-10', 'Ahmedabad, Gujarat'],
            ['EMP-002', 'Priya Verma', 'priya.verma@example.com', '9876543202', 'Human Resources', 'HR Manager', 'manager', 'active', 72000, '2023-07-01', 'Mumbai, Maharashtra'],
            ['EMP-003', 'Rohan Patel', 'rohan.patel@example.com', '9876543203', 'Engineering', 'Backend Developer', 'user', 'active', 60000, '2024-05-15', 'Surat, Gujarat'],
            ['EMP-004', 'Ananya Nair', 'ananya.nair@example.com', '9876543204', 'Finance', 'Finance Manager', 'manager', 'active', 78000, '2023-11-20', 'Kochi, Kerala'],
            ['EMP-005', 'Vikram Singh', 'vikram.singh@example.com', '9876543205', 'Engineering', 'Frontend Developer', 'user', 'on_leave', 56000, '2025-01-08', 'Jaipur, Rajasthan'],
            ['EMP-006', 'Meera Joshi', 'meera.joshi@example.com', '9876543206', 'Marketing', 'Marketing Manager', 'manager', 'active', 70000, '2024-03-18', 'Pune, Maharashtra'],
            ['EMP-007', 'Siddharth Rao', 'siddharth.rao@example.com', '9876543207', 'Engineering', 'QA Engineer', 'user', 'active', 48000, '2025-03-01', 'Hyderabad, Telangana'],
            ['EMP-008', 'Kavya Desai', 'kavya.desai@example.com', '9876543208', 'Human Resources', 'Recruiter', 'user', 'active', 42000, '2025-04-12', 'Vadodara, Gujarat'],
            ['EMP-009', 'Arjun Kulkarni', 'arjun.kulkarni@example.com', '9876543209', 'Finance', 'Accountant', 'user', 'active', 50000, '2024-09-05', 'Bengaluru, Karnataka'],
            ['EMP-010', 'Sneha Gupta', 'sneha.gupta@example.com', '9876543210', 'Marketing', 'SEO Specialist', 'user', 'active', 46000, '2025-06-10', 'Delhi'],
            ['EMP-011', 'Devansh Shah', 'devansh.shah@example.com', '9876543211', 'Marketing', 'Content Writer', 'user', 'inactive', 38000, '2024-01-22', 'Rajkot, Gujarat'],
            ['EMP-012', 'Isha Malhotra', 'isha.malhotra@example.com', '9876543212', 'Finance', 'Payroll Specialist', 'user', 'active', 52000, '2025-08-01', 'Chandigarh'],
        ];

        $createdCount = 0;

        foreach ($sampleEmployees as $row) {
            [$code, $name, $email, $phone, $deptName, $desigName, $role, $status, $salary, $joinDate, $address] = $row;

            $employee = Employee::firstOrCreate(
                ['email' => $email],
                [
                    'employee_code' => $code,
                    'name' => $name,
                    'phone' => $phone,
                    'department_id' => $departments[$deptName]->id,
                    'designation_id' => $designations["{$deptName}:{$desigName}"]->id,
                    'role' => $role,
                    'status' => $status,
                    'salary' => $salary,
                    'join_date' => $joinDate,
                    'address' => $address,
                ]
            );

            if ($employee->wasRecentlyCreated) {
                $createdCount++;
            }
        }

        if ($createdCount > 0 && ActivityLog::count() === 0) {
            ActivityLog::create([
                'employee_id' => null,
                'action' => 'seeded',
                'description' => "Seeded {$createdCount} sample employee(s) across " . count($departments) . ' departments.',
                'source' => 'seeder',
            ]);
        }
    }
}
