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

        // Sukuriame kelis darbuotojus
        $employees = [
            ['email' => 'employee@test.lt', 'name' => 'Employee Test', 'position' => 'Darbuotojas', 'department' => 'Gamyba'],
            ['email' => 'jonas@test.lt', 'name' => 'Jonas Jonaitis', 'position' => 'Darbuotojas', 'department' => 'Gamyba'],
            ['email' => 'petras@test.lt', 'name' => 'Petras Petraitis', 'position' => 'Darbuotojas', 'department' => 'Gamyba'],
            ['email' => 'ona@test.lt', 'name' => 'Ona Onaitė', 'position' => 'Darbuotojas', 'department' => 'Gamyba'],
            ['email' => 'inga@test.lt', 'name' => 'Inga Ingaitė', 'position' => 'Darbuotojas', 'department' => 'Gamyba'],
        ];

        foreach ($employees as $empData) {
            $user = User::updateOrCreate(
                ['email' => $empData['email']],
                ['name' => $empData['name'], 'role' => 'employee', 'password' => Hash::make('password')]
            );

            Employee::updateOrCreate(
                ['user_id' => $user->id],
                ['position' => $empData['position'], 'department' => $empData['department']]
            );
        }
        
        $this->command->info('Sukurti: 1 admin, 1 manager, 4 darbuotojai');
    }
}
