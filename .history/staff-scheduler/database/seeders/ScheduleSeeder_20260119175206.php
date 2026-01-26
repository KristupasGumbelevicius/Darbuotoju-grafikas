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

        // Priskiriame skirtingas pamainas skirtingiems darbuotojams
        foreach ($employees as $index => $employee) {
            $consecutiveDays = 0;
            $isWorking = true; // Pradedame nuo darbo dienų
            
            // Nustatome pamainą pagal darbuotojo indeksą
            // 0 - tik dieninė, 1 - tik naktinė, 2 - mišri (keičiasi kas savaitę)
            $shiftPattern = $index % 3;
            $weekCount = 0;
            
            for ($day = 1; $day <= 31; $day++) {
                $date = Carbon::create($year, $month, $day);
                
                // Kas 8 dienas perjungiame savaitę (4 darbo + 4 poilsio)
                if ($day > 1 && ($day - 1) % 8 === 0) {
                    $weekCount++;
                }
                
                // 4 dienos dirba, 4 dienos poilsis
                if ($isWorking && $consecutiveDays < 4) {
                    // Darbo diena - pasirenkame pamainą
                    if ($shiftPattern === 0) {
                        // Tik dieninė
                        $shift = $shifts[0];
                    } elseif ($shiftPattern === 1) {
                        // Tik naktinė
                        $shift = $shifts[1];
                    } else {
                        // Mišri - keičiasi kas savaitę
                        $shift = $weekCount % 2 === 0 ? $shifts[0] : $shifts[1];
                    }
                    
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
                        if ($shiftPattern === 0) {
                            $shift = $shifts[0];
                        } elseif ($shiftPattern === 1) {
                            $shift = $shifts[1];
                        } else {
                            $shift = $weekCount % 2 === 0 ? $shifts[0] : $shifts[1];
                        }
                        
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
