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

        // Kuriame grafikus TIK darbuotojams (employee role), ne manager ir admin
        $employeeUsers = $employees->filter(function($emp) {
            return $emp->user->role === 'employee';
        });

        if ($employeeUsers->isEmpty()) {
            $this->command->warn('Nėra darbuotojų su "employee" role.');
            return;
        }

        // Priskiriame skirtingas pamainas skirtingiems darbuotojams
        foreach ($employeeUsers as $index => $employee) {
            $consecutiveDays = 0;
            $isWorking = true; // Pradedame nuo darbo dienų
            
            // Nustatome pamainą pagal darbuotojo indeksą
            // Lyginiai gauna dienines, nelyginiai - naktines
            $isDayShift = $index % 2 === 0;
            
            for ($day = 1; $day <= 31; $day++) {
                $date = Carbon::create($year, $month, $day);
                
                // 4 dienos dirba, 4 dienos poilsis
                if ($isWorking && $consecutiveDays < 4) {
                    // Darbo diena - pasirenkame pamainą
                    $shift = $isDayShift ? $shifts[0] : $shifts[1];
                    
                    Schedule::create([
                        'employee_id' => $employee->id,
                        'date' => $date->toDateString(),
                        'start_time' => $shift['start'],
                        'end_time' => $shift['end'],
                        'created_by' => $admin->id,
                    ]);
                    
                    $consecutiveDays++;
                } elseif (!$isWorking && $consecutiveDays < 4) {
                    // Poilsio diena
                    $consecutiveDays++;
                } else {
                    // Perjungiame režimą po 4 dienų
                    $isWorking = !$isWorking;
                    $consecutiveDays = 0;
                    
                    // Jei dabar darbo režimas, sukuriame šios dienos įrašą
                    if ($isWorking) {
                        $shift = $isDayShift ? $shifts[0] : $shifts[1];
                        
                        Schedule::create([
                            'employee_id' => $employee->id,
                            'date' => $date->toDateString(),
                            'start_time' => $shift['start'],
                            'end_time' => $shift['end'],
                            'created_by' => $admin->id,
                        ]);
                        
                        $consecutiveDays++;
                    } else {
                        $consecutiveDays++;
                    }
                }
            }
        }

        $this->command->info('Sukurta ' . Schedule::count() . ' grafikų įrašų.');
    }
}
