<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@test.lt'],
            ['name' => 'Admin', 'role' => 'admin', 'password' => Hash::make('password')]
        );

        $manager = User::updateOrCreate(
            ['email' => 'manager@test.lt'],
            ['name' => 'Manager', 'role' => 'manager', 'password' => Hash::make('password')]
        );

        $employeeUser = User::updateOrCreate(
            ['email' => 'employee@test.lt'],
            ['name' => 'Employee', 'role' => 'employee', 'password' => Hash::make('password')]
        );

        Employee::updateOrCreate(
            ['user_id' => $employeeUser->id],
            ['position' => 'Consultant', 'department' => 'Sales']
        );
    }
}
