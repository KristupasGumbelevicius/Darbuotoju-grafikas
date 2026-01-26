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
        })->values(); // Reindex indeksus

        if ($employeeUsers->isEmpty()) {
            $this->command->warn('Nėra darbuotojų su "employee" role.');
            return;
        }

        // Priskiriame skirtingas pamainas skirtingiems darbuotojams
        // su OFFSET'intais grafikais - tad ne visi turi poilsį tą pačią dieną
        foreach ($employeeUsers as $employeeIndex => $employee) {
            // Nustatome pamainą pagal darbuotojo indeksą
            // Lyginiai gauna dienines, nelyginiai - naktines
            $isDayShift = $employeeIndex % 2 === 0;
            
            // OFFSET grafiką: kiekvienas darbuotojas pradeda kitą dieną
            // Jonas (0): pradeda nuo 1d, Petras (1): nuo 2d, Ona (2): nuo 3d, Inga (3): nuo 4d
            $startOffset = $employeeIndex;
            
            $consecutiveDays = 0;
            $isWorking = true; // Pradedame nuo darbo dienų
            
            for ($day = 1; $day <= 31; $day++) {
                // Dabarinis ciklo pozicija su offset'u
                $adjustedDay = ($day - 1 + $startOffset) % 8; // 8 dienų ciklas (4 dirba, 4 poilsis)
                
                // Pirmos 4 dienos (0-3) - darbas, sekančios 4 (4-7) - poilsis
                $isWorking = $adjustedDay < 4;
                
                $date = Carbon::create($year, $month, $day);
                
                if ($isWorking) {
                    // Darbo diena - pasirenkame pamainą
                    $shift = $isDayShift ? $shifts[0] : $shifts[1];
                    
                    Schedule::create([
                        'employee_id' => $employee->id,
                        'date' => $date->toDateString(),
                        'start_time' => $shift['start'],
                        'end_time' => $shift['end'],
                        'created_by' => $admin->id,
                    ]);
                }
                // Jei poilsis - nesukulame įrašo (šiais laikais null == poilsis)
            }
        }

        $this->command->info('✅ Sukurti stagramai grafikų su offset šablonu - negreka niekada neturi sutapti!');
    }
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
