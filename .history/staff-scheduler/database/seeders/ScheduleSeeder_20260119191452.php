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
        // 4 darbuotojai su skirtingomis pamainom
        $users = [
            ['email' => 'jonas@test.lt', 'name' => 'Jonas', 'role' => 'employee'],
            ['email' => 'petras@test.lt', 'name' => 'Petras', 'role' => 'employee'],
            ['email' => 'ona@test.lt', 'name' => 'Ona', 'role' => 'employee'],
            ['email' => 'inga@test.lt', 'name' => 'Inga', 'role' => 'employee'],
        ];

        foreach ($users as $userData) {
            $user = User::where('email', $userData['email'])->first();
            if ($user && !$user->employee) {
                Employee::create([
                    'user_id' => $user->id,
                    'position' => 'Darbuotojas',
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
            
            // Offset grafiką: tęstinis (slenkantis) iš praeito mėnesio
            // Nustatome ciklo poziciją pagal paskutinę praeito mėnesio dieną
            $cyclePosition = $this->getCyclePositionForEmployee($employee->id, $year, $month);
            
            for ($day = 1; $day <= 31; $day++) {
                // Dabarinis ciklo pozicija: tęsiame nuo praeito mėnesio
                $adjustedDay = ($cyclePosition + $day - 1) % 8; // 8 dienų ciklas (4 dirba, 4 poilsis)
                
                // Pirmos 4 dienos (0-3) - darbas, sekančios 4 (4-7) - poilsis
                $isWorking = $adjustedDay < 4;
                
                $date = Carbon::create($year, $month, $day);
                
                // Sukuriame records VISIEMS dienoms - darbo ir poilsio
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
                } else {
                    // Poilsio diena - sukuriame record su NULL times
                    Schedule::create([
                        'employee_id' => $employee->id,
                        'date' => $date->toDateString(),
                        'start_time' => null,
                        'end_time' => null,
                        'created_by' => $admin->id,
                    ]);
                }
            }
        }

        $this->command->info('✅ Sukurti staigrami grafikų su offset šablonu - negreka niekada neturi sutapti!');
    }

    /**
     * Nustatyti ciklo poziciją darbuotojui pagal paskutinę praeito mėnesio dieną
     * Grąžina poziciją 0-7 (0-3 dirba, 4-7 poilsis)
     */
    private function getCyclePositionForEmployee($employeeId, $year, $month)
    {
        // Jei yra praeito mėnesio grafikas, raskite ciklo poziciją
        if ($month === 1) {
            // Sausis - nėra praeito mėnesio, pradedame nuo offset
            // 4 darbuotojai - kiekvienas pradeda iš naujo su offset
            // Jonas (0) pradeda 0, Petras (1) pradeda 1, Ona (2) pradeda 2, Inga (3) pradeda 3
            $employees = Employee::where('user_id', auth()->id() ?? 1)->first();
            $allEmployees = Employee::all();
            $index = 0;
            foreach ($allEmployees as $i => $emp) {
                if ($emp->id === $employeeId) {
                    $index = $i;
                    break;
                }
            }
            return $index % 4; // Offset - kiekvienas pradeda kitoje pozicijoje
        }

        $targetDate = Carbon::create($year, $month, 1);
        $previousDate = $targetDate->copy()->subDay();
        
        // Tikriname, ar yra grafikas praeito mėnesio paskutinę dieną
        $lastSchedule = Schedule::where('employee_id', $employeeId)
            ->where('date', $previousDate->toDateString())
            ->first();
        
        if ($lastSchedule) {
            // Jei dirbo praeito mėnesio paskutinę dieną, raskime kiek dienų jau dirbo iš eilės
            $daysWorked = 1;
            $checkDate = $previousDate->copy()->subDay();
            
            while ($daysWorked <= 4) {
                $schedule = Schedule::where('employee_id', $employeeId)
                    ->where('date', $checkDate->toDateString())
                    ->first();
                
                if (!$schedule) {
                    break;
                }
                
                $daysWorked++;
                $checkDate->subDay();
            }
            
            return $daysWorked - 1;
        } else {
            // Nėra grafiko - reiškia buvo poilsis. Raskime kiek poilsėjo
            $daysRest = 1;
            $checkDate = $previousDate->copy()->subDay();
            
            while ($daysRest <= 4) {
                $schedule = Schedule::where('employee_id', $employeeId)
                    ->where('date', $checkDate->toDateString())
                    ->first();
                
                if ($schedule) {
                    break;
                }
                
                $daysRest++;
                $checkDate->subDay();
            }
            
            return 4 + $daysRest - 1;
        }
    }
}
