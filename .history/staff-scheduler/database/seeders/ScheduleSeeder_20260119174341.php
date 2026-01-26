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

        // Pamainos - 12 valandų darbo
        $shifts = [
            ['start' => '07:00', 'end' => '19:00'],   // Dieninė (12h)
            ['start' => '19:00', 'end' => '07:00'],   // Naktinė (12h)
        ];

        $admin = User::where('email', 'admin@test.lt')->first();

        foreach ($employees as $employee) {
            $weeklyHours = 0;
            $weekStart = null;
            
            for ($day = 1; $day <= 31; $day++) {
                $date = Carbon::create($year, $month, $day);
                
                // Pradedame naują savaitę (pirmadienis)
                if ($date->isMonday() || $weekStart === null) {
                    $weekStart = $date->copy();
                    $weeklyHours = 0;
                }
                
                // Maksimalus darbo laikas per savaitę: 48h (4 pamainos po 12h)
                // Dirbame maksimaliai 4 dienas per savaitę
                $daysThisWeek = $date->diffInDays($weekStart);
                
                if ($daysThisWeek < 4 && $weeklyHours < 48) {
                    // Priskiriame 12h pamainą
                    $shift = $shifts[array_rand($shifts)];
                    
                    Schedule::create([
                        'employee_id' => $employee->id,
                        'date' => $date->toDateString(),
                        'start_time' => $shift['start'],
                        'end_time' => $shift['end'],
                        'created_by' => $admin->id,
                    ]);
                    
                    $weeklyHours += 12;
                }
                // Kitu atveju - poilsio diena
            }
        }

        $this->command->info('Sukurta ' . Schedule::count() . ' grafikų įrašų.');
    }
}
