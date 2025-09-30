<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class HumanResourcesSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();  // Initialize Faker

        // Seed Departments table
        DB::table('departments')->insert([
            ['name' => 'HR', 'description' => 'Human Resources', 'status' => 'active', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'IT', 'description' => 'Information Technology', 'status' => 'active', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['name' => 'Sales', 'description' => 'Sales and Marketing', 'status' => 'active', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        // Seed Roles table
        DB::table('roles')->insert([
            ['title' => 'Manager', 'description' => 'Handles team management', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['title' => 'Developer', 'description' => 'Handles software development', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['title' => 'Salesperson', 'description' => 'Handles sales and client communication', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        // Seed Employees table
        DB::table('employees')->insert([
            [
                'fullname' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'phone_number' => $faker->phoneNumber,
                'address' => $faker->address,
                'birth_date' => $faker->dateTimeBetween('-40 years', '-20 years'),
                'hire_date' => Carbon::now(),
                'department_id' => 1,  // HR
                'role_id' => 1,        // Manager
                // 'supervisor_id' => null,
                'status' => 'active',
                'salary' => $faker->randomFloat(2, 3000, 6000),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'deleted_at' => null,
            ],
            [
                'fullname' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'phone_number' => $faker->phoneNumber,
                'address' => $faker->address,
                'birth_date' => $faker->dateTimeBetween('-35 years', '-25 years'),
                'hire_date' => Carbon::now(),
                'department_id' => 2,  // IT
                'role_id' => 2,        // Developer
                // 'supervisor_id' => 1,  // John Doe (Manager)
                'status' => 'active',
                'salary' => $faker->randomFloat(2, 4000, 7000),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'deleted_at' => null,
            ],
        ]);

        // Seed Tasks table
        DB::table('tasks')->insert([
            [
                'title' => $faker->sentence(3),
                'description' => $faker->paragraph,
                'assigned_to' => 1, // John Doe
                'due_date' => Carbon::parse('2025-02-15'),
                'status' => 'pending',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => $faker->sentence(3),
                'description' => $faker->paragraph,
                'assigned_to' => 2, // Jane Smith
                'due_date' => Carbon::parse('2025-02-20'),
                'status' => 'in-progress',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        // Seed Payroll table
        DB::table('payroll')->insert([
            [
                'employee_id' => 1, // John Doe
                'salary' => $faker->randomFloat(2, 4000, 6000),
                'bonuses' => $faker->randomFloat(2, 100, 500),
                'deductions' => $faker->randomFloat(2, 50, 200),
                'net_salary' => $faker->randomFloat(2, 4000, 6000),
                'pay_date' => Carbon::parse('2025-02-01'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'employee_id' => 2, // Jane Smith
                'salary' => $faker->randomFloat(2, 4000, 7000),
                'bonuses' => $faker->randomFloat(2, 100, 500),
                'deductions' => $faker->randomFloat(2, 50, 200),
                'net_salary' => $faker->randomFloat(2, 4000, 7000),
                'pay_date' => Carbon::parse('2025-02-01'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        // Seed Attendance table
        // DB::table('attendance')->insert([
        //     [
        //         'employee_id' => 1, // John Doe
        //         'check_in' => Carbon::parse('2025-02-10 09:00:00'),
        //         'check_out' => Carbon::parse('2025-02-10 17:00:00'),
        //         'date' => Carbon::parse('2025-02-10'),
        //         'status' => 'present',
        //         'created_at' => Carbon::now(),
        //         'updated_at' => Carbon::now(),
        //     ],
        //     [
        //         'employee_id' => 2, // Jane Smith
        //         'check_in' => Carbon::parse('2025-02-10 09:15:00'),
        //         'check_out' => Carbon::parse('2025-02-10 17:00:00'),
        //         'date' => Carbon::parse('2025-02-10'),
        //         'status' => 'present',
        //         'created_at' => Carbon::now(),
        //         'updated_at' => Carbon::now(),
        //     ],
        // ]);

        

        // Seed Leave Requests table
        DB::table('leave_requests')->insert([
            [
                'employee_id' => 1, // John Doe
                'leave_type' => 'Sick Leave',
                'start_date' => Carbon::parse('2025-02-12'),
                'end_date' => Carbon::parse('2025-02-12'),
                'status' => 'approved',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'employee_id' => 2, // Jane Smith
                'leave_type' => 'Vacation',
                'start_date' => Carbon::parse('2025-02-15'),
                'end_date' => Carbon::parse('2025-02-18'),
                'status' => 'pending',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}


// <?php

// namespace Database\Seeders;

// use App\Models\Department;
// use App\Models\Employee;
// use App\Models\LeaveRequest;
// use App\Models\Payroll;
// use App\Models\Presence;
// use App\Models\Role;
// use App\Models\Task;
// use Illuminate\Database\Seeder;
// use Faker\Factory as Faker;
// use Carbon\Carbon;

// class HumanResourceSeeder extends Seeder
// {
//     public function run(): void
//     {
//         $faker = Faker::create();

//         // Seed Departments
//         $departments = [];
//         for ($i = 0; $i < 5; $i++) {
//             $departments[] = Department::create([
//                 'name' => $faker->company,
//                 'description' => $faker->sentence,
//                 'status' => $faker->randomElement(['active', 'inactive']),
//             ]);
//         }

//         // Seed Roles
//         $roles = [];
//         for ($i = 0; $i < 5; $i++) {
//             $roles[] = Role::create([
//                 'title' => $faker->jobTitle,
//                 'description' => $faker->sentence,
//             ]);
//         }

//         // Seed Employees
//         $employees = [];
//         for ($i = 0; $i < 10; $i++) {
//             $employees[] = Employee::create([
//                 'fullname' => $faker->name,
//                 'email' => $faker->unique()->safeEmail,
//                 'phone_number' => $faker->phoneNumber,
//                 'address' => $faker->address,
//                 'birth_date' => $faker->date('Y-m-d', '2000-01-01'),
//                 'hire_date' => $faker->dateTimeBetween('-5 years', 'now'),
//                 'role_id' => $faker->randomElement($roles)->id,
//                 'status' => $faker->randomElement(['active', 'inactive']),
//                 'salary' => $faker->randomFloat(2, 3000, 10000),
//             ]);
//         }

//         // Seed Tasks
//         foreach ($employees as $employee) {
//             for ($j = 0; $j < 3; $j++) {
//                 Task::create([
//                     'title' => $faker->sentence(3),
//                     'description' => $faker->paragraph,
//                     'assigned_to' => $employee->id,
//                     'due_date' => $faker->dateTimeBetween('now', '+1 month'),
//                     'status' => $faker->randomElement(['pending', 'completed', 'in progress']),
//                 ]);
//             }
//         }

//         // Seed Payroll
//         foreach ($employees as $employee) {
//             Payroll::create([
//                 'employee_id' => $employee->id,
//                 'salary' => $employee->salary,
//                 'bonuses' => $bonus = $faker->randomFloat(2, 100, 1000),
//                 'deductions' => $deduction = $faker->randomFloat(2, 50, 500),
//                 'net_salary' => $employee->salary + $bonus - $deduction,
//                 'pay_date' => Carbon::now()->subDays(rand(1, 30)),
//             ]);
//         }

//         // Seed Presences
//         foreach ($employees as $employee) {
//             for ($j = 0; $j < 10; $j++) {
//                 $date = Carbon::now()->subDays(rand(1, 30));
//                 Presence::create([
//                     'employee_id' => $employee->id,
//                     'check_in' => $date,
//                     'check_out' => $date->copy()->addHours(8),
//                     'date' => $date,
//                     'status' => $faker->randomElement(['present', 'absent', 'late']),
//                 ]);
//             }
//         }

//         // Seed Leave Requests
//         foreach ($employees as $employee) {
//             if (rand(0, 1)) {
//                 LeaveRequest::create([
//                     'employee_id' => $employee->id,
//                     'start_date' => Carbon::now()->subDays(rand(10, 20)),
//                     'end_date' => Carbon::now()->subDays(rand(1, 9)),
//                     'status' => $faker->randomElement(['approved', 'pending', 'rejected']),
//                 ]);
//             }
//         }
//     }
// }
