<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use App\Models\Schedule;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // Pirmiausia sukurkite employee profilius visiems vartotojams
        $users = [
            ['email' => 'employee@test.lt', 'name' => 'Employee', 'role' => 'employee'],
            ['email' => 'manager@test.lt', 'name' => 'Manager', 'role' => 'manager'],
            ['email' => 'admin@test.lt', 'name' => 'Admin', 'role' => 'admin'],
        ];

        foreach ($users as $userData) {
            $user = User::where('email', $userData['email'])->first();
            if ($user && !$user->employee) {
                Employee::create([
                    'user_id' => $user->id,
                    'position' => $userData['role'] === 'employee' ? 'Darbuotojas' : ucfirst($userData['role']),
                    'department' => 'Operations',
                ]);
            }
        }

        $employees = Employee::all();
        
        if ($employees->isEmpty()) {
            $this->command->warn('Nėra darbuotojų. Paleiskite DemoUsersSeeder pirmiau.');
            return;
        }

        // Išvalyti esamus grafikus
        Schedule::truncate();

        $year = 2026;
        $month = 1; // Sausis

        // Pamainos
        $shifts = [
            ['start' => '08:00', 'end' => '16:00'],   // Rytinė
            ['start' => '14:00', 'end' => '22:00'],   // Popietinė
            ['start' => '22:00', 'end' => '06:00'],   // Naktinė
        ];

        $admin = User::where('email', 'admin@test.lt')->first();

        foreach ($employees as $employee) {
            $workingDays = 0;
            $consecutiveDays = 0;
            
            for ($day = 1; $day <= 31; $day++) {
                $date = Carbon::create($year, $month, $day);
                
                // Darbuotojas dirba 5-6 dienas, tada poilsis (1 diena)
                if ($consecutiveDays < 5) {
                    // Priskiriame pamainą
                    $shift = $shifts[array_rand($shifts)];
                    
                    Schedule::create([
                        'employee_id' => $employee->id,
                        'date' => $date->toDateString(),
                        'start_time' => $shift['start'],
                        'end_time' => $shift['end'],
                        'created_by' => $admin->id,
                    ]);
                    
                    $workingDays++;
                    $consecutiveDays++;
                } else {
                    // Poilsis 1 diena, tada reset
                    $consecutiveDays = 0;
                }
            }
        }

        $this->command->info('Sukurta ' . Schedule::count() . ' grafikų įrašų.');
    }
}

