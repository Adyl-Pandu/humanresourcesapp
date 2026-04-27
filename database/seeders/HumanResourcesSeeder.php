<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class HumanResourcesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        DB::table('departments')->insert([
            [
                'name' => 'HR',
                'description' => 'Handles employee relations, recruitment, and training.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'IT',
                'description' => 'Manages technology infrastructure, software development, and support.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'finance',
                'description' => 'Manages financial operations, accounting, and budgeting.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        DB::table('roles')->insert([
            [
                'title' => 'HR',
                'description' => 'Oversees department operations and manages team members.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Developer',
                'description' => 'Writes and maintains code for software applications.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Accountant',
                'description' => 'Manages financial records, prepares reports, and ensures compliance.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
        DB::table('employees')->insert([
            [
                'fullname' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'phone_number' => $faker->phoneNumber(),
                'address' => $faker->address(),
                'birth_date' => $faker->date(),
                'hire_date' => Carbon::now()->subYears(rand(1, 10)),
                'department_id' => rand(1, 3),
                'role_id' => 1,
                'status' => 'active',
                'salary' => $faker->randomFloat(2, 30000, 100000),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'fullname' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'phone_number' => $faker->phoneNumber(),
                'address' => $faker->address(),
                'birth_date' => $faker->date(),
                'hire_date' => Carbon::now()->subYears(rand(1, 10)),
                'department_id' => rand(1, 3),
                'role_id' => 2,
                'status' => 'active',
                'salary' => $faker->randomFloat(2, 30000, 100000),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);

        DB::table('tasks')->insert([
            [
                'title' => $faker->sentence(3),
                'description' => $faker->paragraph(),
                'assigned_to' => 1,
                'due_date' => Carbon::now()->addDays(7),
                'status' => 'pending',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'Develop New Feature',
                'description' => 'Design and implement a new feature for the company\'s software application.',
                'assigned_to' => 2,
                'due_date' => Carbon::now()->addDays(14),
                'status' => 'pending',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);

        DB::table('payroll')->insert([
            [
                'employees_id' => 1,
                'salary' => $faker->randomFloat(2, 3000, 10000),
                'bonus' => $faker->randomFloat(2, 3000, 10000),
                'deductions' => $faker->randomFloat(2, 3000, 10000),
                'net_salary' => $faker->randomFloat(2, 30000, 10000),
                'pay_date' => Carbon::now()->subMonth(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'employees_id' => 2,
                'salary' => $faker->randomFloat(2, 3000, 10000),
                'bonus' => $faker->randomFloat(2, 3000, 10000),
                'deductions' => $faker->randomFloat(2, 3000, 1000),
                'net_salary' => $faker->randomFloat(2, 3000, 10000),
                'pay_date' => Carbon::now()->subMonth(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);

        DB::table('presences')->insert([
            [
                'employees_id' => 1,
                'check_in' => Carbon::now()->subDays(1)->setHour(9)->setMinute(0)->setSecond(0),
                'check_out' => Carbon::now()->subDays(1)->setHour(10)->setMinute(0)->setSecond(0),
                'date' => Carbon::now()->subDays(1),
                'status' => 'present',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'employees_id' => 2,
                'check_in' => Carbon::now()->subDays(1)->setHour(9)->setMinute(0)->setSecond(0),
                'check_out' => Carbon::now()->subDays(1)->setHour(10)->setMinute(0)->setSecond(0),
                'date' => Carbon::now()->subDays(1),
                'status' => 'present',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        DB::table('leave_requests')->insert([
            [
                'employees_id' => 1,
                'leave_type' => 'sick',
                'start_date' => Carbon::now()->addDays(1),
                'end_date' => Carbon::now()->addDays(3),
                'status' => 'pending',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'employees_id' => 2,
                'leave_type' => 'vacation',
                'start_date' => Carbon::now()->addDays(5),
                'end_date' => Carbon::now()->addDays(10),
                'status' => 'pending',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}
