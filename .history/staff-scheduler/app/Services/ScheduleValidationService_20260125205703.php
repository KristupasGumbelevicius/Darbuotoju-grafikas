<?php

namespace App\Services;

use App\Models\Schedule;
use App\Models\Employee;
use Carbon\Carbon;

/**
 * Darbo grafiko validavimas pagal Lietuvos darbo kodeksą (DK)
 * 
 * Pagrindiniai reikalavimai:
 * - Standartinis darbo laikas: 8 val./dieną, 40 val./savaitę
 * - Maksimalus darbo laikas su viršvalandžiais: 12 val./dieną
 * - Maksimalus darbo laikas per savaitę: 48 val. (vidutiniškai per 7 dienas)
 * - Minimalus paros poilsis: 11 val. nepertraukiamas
 * - Minimalus savaitės poilsis: 35 val. nepertraukiamas
 * - Viršvalandžiai: max 180 val./metais, negali viršyti 12 val./parą kartu su normaliuoju
 */
class ScheduleValidationService
{
    private const MAX_DAILY_HOURS = 12;              // Maksimalus darbo laikas per dieną (įskaitant viršvalandžius)
    private const MAX_WEEKLY_HOURS = 48;             // Maksimalus darbo laikas per savaitę (vidutiniškai per 7 dienas)
    private const MAX_MONTHLY_HOURS = 208;           // Maksimalus darbo laikas per mėnesį (~48val * 4.33 savaitės)
    private const MAX_CONSECUTIVE_DAYS = 6;          // Maksimalus iš eilės dirbti dienų (prieš 35val poilsį)
    private const MIN_WEEKLY_REST_HOURS = 35;        // Minimalus savaitės poilsis valandomis
    private const MIN_REST_DAYS_PER_WEEK = 1;        // Mažiausiai 1 poilsio diena per savaitę

    /**
     * Validuoti naujo grafiko elementą
     */
    public function validateScheduleEntry(
        Employee $employee,
        Carbon $date,
        string $startTime,
        string $endTime,
        ?Schedule $existingSchedule = null
    ): array {
        $errors = [];

        // 1. Validuoti dieninio darbo valandų limitą
        $dailyHours = $this->calculateWorkingHours($startTime, $endTime);
        if ($dailyHours > self::MAX_DAILY_HOURS) {
            $errors[] = sprintf(
                'Vienos dienos darbo laikas negali viršyti %d valandų. Jūs nurodėte %.1f valandas.',
                self::MAX_DAILY_HOURS,
                $dailyHours
            );
        }

        // 2. Validuoti savaitinio darbo valandų limitą
        $weeklyHours = $this->getWeeklyWorkingHours($employee, $date, $existingSchedule);
        if ($weeklyHours + $dailyHours > self::MAX_WEEKLY_HOURS) {
            $errors[] = sprintf(
                'Savaitės darbo laikas negali viršyti %d valandų. Šią savaitę jau suplanuota %.1f valandos.',
                self::MAX_WEEKLY_HOURS,
                $weeklyHours
            );
        }

        // 3. Validuoti mėnesinio darbo valandų limitą
        $monthlyHours = $this->getMonthlyWorkingHours($employee, $date, $existingSchedule);
        if ($monthlyHours + $dailyHours > self::MAX_MONTHLY_HOURS) {
            $errors[] = sprintf(
                'Mėnesio darbo laikas negali viršyti %d valandų. Šį mėnesį jau suplanuota %.1f valandos.',
                self::MAX_MONTHLY_HOURS,
                $monthlyHours
            );
        }

        // 4. Validuoti iš eilės dirbtas dienas
        $consecutiveDays = $this->getConsecutiveWorkingDays($employee, $date);
        if ($consecutiveDays >= self::MAX_CONSECUTIVE_DAYS) {
            $errors[] = sprintf(
                'Darbuotojas negali dirbti daugiau kaip %d iš eilės dienas. Šiuo metu suplanuota %d iš eilės dirbtos dienos.',
                self::MAX_CONSECUTIVE_DAYS,
                $consecutiveDays
            );
        }

        // 5. Validuoti poilsio dienas savaitėje
        $restDays = $this->getRestDaysInWeek($employee, $date);
        if ($restDays < self::MIN_REST_DAYS_PER_WEEK) {
            $errors[] = sprintf(
                'Darbuotojas turi turėti bent %d poilsio dieną per savaitę. Šią savaitę liko tik %d.',
                self::MIN_REST_DAYS_PER_WEEK,
                $restDays
            );
        }

        // 6. Validuoti 4+4 ciklą (4 darbo dienos + 4 išeiginės)
        $cycle44Validation = $this->validate4Plus4Cycle($employee, $date);
        if (!$cycle44Validation['valid']) {
            $errors = array_merge($errors, $cycle44Validation['errors']);
        }

        // 7. Validuoti, kad bent vienas dirba šią dieną
        // Ši validacija taikoma tik kuriant naują grafiką
        if (!$existingSchedule) {
            $dateValidation = $this->validateAtLeastOneWorksOnDate($date, $existingSchedule);
            if (!$dateValidation['valid']) {
                $errors = array_merge($errors, $dateValidation['errors']);
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'stats' => [
                'daily_hours' => $dailyHours,
                'weekly_hours' => $weeklyHours,
                'monthly_hours' => $monthlyHours,
                'consecutive_days' => $consecutiveDays,
                'rest_days' => $restDays,
            ]
        ];
    }

    /**
     * Validuoti 4+4 ciklą: jei dirbo 4 iš eilės dienas, turi turėti 4 išeiginės
     */
    private function validate4Plus4Cycle(Employee $employee, Carbon $targetDate): array
    {
        // Čekuojame iš eilės dirbtus dienas PRIEŠ šią dieną
        $consecutiveWorkDays = 0;
        $currentDate = $targetDate->copy()->subDay();

        while ($consecutiveWorkDays < 10) {
            if (Schedule::where('employee_id', $employee->id)
                ->whereDate('date', $currentDate)
                ->exists()) {
                $consecutiveWorkDays++;
                $currentDate->subDay();
            } else {
                break;
            }
        }

        // Jei jau dirbo 4 iš eilės, turi turėti 4 poilsio dienas
        if ($consecutiveWorkDays >= 4) {
            // Tikriname kiek poilsio dienų po paskutinės darbo dienos
            $lastWorkDate = $targetDate->copy()->subDays($consecutiveWorkDays + 1);
            $consecutiveRestDays = 0;
            $checkDate = $lastWorkDate->copy()->addDay();

            while ($consecutiveRestDays < 10 && $checkDate->lessThan($targetDate)) {
                if (!Schedule::where('employee_id', $employee->id)
                    ->whereDate('date', $checkDate)
                    ->exists()) {
                    $consecutiveRestDays++;
                    $checkDate->addDay();
                } else {
                    $consecutiveRestDays = 0; // Sugrįžta į nulį jei sutinkame darbo dieną
                    $checkDate->addDay();
                }
            }

            if ($consecutiveRestDays < 4) {
                $nextAvailableDate = $lastWorkDate->copy()->addDays(5); // +1 (last work day) + 4 rest days
                return [
                    'valid' => false,
                    'errors' => [
                        sprintf(
                            'Darbuotojas turėjo 4 iš eilės darbo dienas (iki %s). Privalomas 4 dienų poilsis. Gali dirbti nuo %s.',
                            $targetDate->copy()->subDays($consecutiveWorkDays)->toDateString(),
                            $nextAvailableDate->toDateString()
                        )
                    ]
                ];
            }
        }

        return ['valid' => true, 'errors' => []];
    }

    /**
     * Skaičiuoti darbo valandas tarp dviejų laikų
     */
    private function calculateWorkingHours(string $startTime, string $endTime): float
    {
        // Parsime laiką - gali būti H:i arba H:i:s
        $format = strlen($startTime) > 5 ? 'H:i:s' : 'H:i';
        $start = Carbon::createFromFormat($format, $startTime);
        $end = Carbon::createFromFormat($format, $endTime);

        // Jei pabaiga yra kitą dieną (pvz., 22:00 - 06:00)
        if ($end->lessThanOrEqualTo($start)) {
            $end->addDay();
        }

        return $start->diffInMinutes($end) / 60;
    }

    /**
     * Gauti savaitės darbo valandas
     */
    private function getWeeklyWorkingHours(Employee $employee, Carbon $date, ?Schedule $excluding = null): float
    {
        $weekStart = $date->copy()->startOfWeek();
        $weekEnd = $date->copy()->endOfWeek();

        $query = Schedule::where('employee_id', $employee->id)
            ->whereBetween('date', [$weekStart, $weekEnd]);

        if ($excluding) {
            $query->where('id', '!=', $excluding->id);
        }

        $schedules = $query->get();

        return $schedules->sum(function ($schedule) {
            return $this->calculateWorkingHours($schedule->start_time, $schedule->end_time);
        });
    }

    /**
     * Gauti mėnesio darbo valandas
     */
    private function getMonthlyWorkingHours(Employee $employee, Carbon $date, ?Schedule $excluding = null): float
    {
        $monthStart = $date->copy()->startOfMonth();
        $monthEnd = $date->copy()->endOfMonth();

        $query = Schedule::where('employee_id', $employee->id)
            ->whereBetween('date', [$monthStart, $monthEnd]);

        if ($excluding) {
            $query->where('id', '!=', $excluding->id);
        }

        $schedules = $query->get();

        return $schedules->sum(function ($schedule) {
            return $this->calculateWorkingHours($schedule->start_time, $schedule->end_time);
        });
    }

    /**
     * Gauti iš eilės dirbtas dienas
     */
    private function getConsecutiveWorkingDays(Employee $employee, Carbon $targetDate): int
    {
        $consecutiveDays = 0;
        $currentDate = $targetDate->copy();

        // Tikrinti atgal nuo tikslinės dienos
        while ($currentDate->greaterThanOrEqualTo($targetDate->copy()->subDays(10))) {
            if (Schedule::where('employee_id', $employee->id)
                ->where('date', $currentDate)
                ->exists()) {
                $consecutiveDays++;
                $currentDate->subDay();
            } else {
                break;
            }
        }

        return $consecutiveDays;
    }

    /**
     * Gauti poilsio dienas savaitėje
     */
    private function getRestDaysInWeek(Employee $employee, Carbon $date): int
    {
        $weekStart = $date->copy()->startOfWeek();
        $weekEnd = $date->copy()->endOfWeek();

        $workingDays = Schedule::where('employee_id', $employee->id)
            ->whereBetween('date', [$weekStart, $weekEnd])
            ->selectRaw('DISTINCT DATE(date) as date')
            ->count();

        return 7 - $workingDays;
    }

    /**
     * Gauti mėnesio grafiką darbuotojui
     */
    public function getMonthlySchedule(Employee $employee, int $year, int $month): array
    {
        $date = Carbon::createFromDate($year, $month, 1);
        $monthStart = $date->copy()->startOfMonth();
        $monthEnd = $date->copy()->endOfMonth();

        $schedules = Schedule::where('employee_id', $employee->id)
            ->whereBetween('date', [$monthStart, $monthEnd])
            ->get();

        // Group by date string, not date object
        $scheduledByDate = [];
        foreach ($schedules as $schedule) {
            $dateStr = $schedule->date instanceof Carbon ? $schedule->date->toDateString() : $schedule->date;
            if (!isset($scheduledByDate[$dateStr])) {
                $scheduledByDate[$dateStr] = [];
            }
            $scheduledByDate[$dateStr][] = $schedule;
        }

        $monthlyData = [];
        $totalHours = 0;
        $totalDays = 0;

        $current = $monthStart->copy();
        while ($current->lessThanOrEqualTo($monthEnd)) {
            $dateStr = $current->toDateString();
            $dayData = [
                'date' => $dateStr,
                'day_name' => $this->getDayName($current->dayOfWeek),
                'schedules' => [],
                'hours' => 0,
                'is_working_day' => false,
            ];

            if (isset($scheduledByDate[$dateStr])) {
                $dayData['is_working_day'] = true;
                $totalDays++;

                foreach ($scheduledByDate[$dateStr] as $schedule) {
                    $hours = $this->calculateWorkingHours($schedule->start_time, $schedule->end_time);
                    $dayData['hours'] += $hours;
                    $totalHours += $hours;

                    $dayData['schedules'][] = [
                        'id' => $schedule->id,
                        'start_time' => $schedule->start_time,
                        'end_time' => $schedule->end_time,
                        'hours' => $hours,
                    ];
                }
            }

            $monthlyData[] = $dayData;
            $current->addDay();
        }

        return [
            'employee_id' => $employee->id,
            'employee_name' => $employee->user->name,
            'month' => $date->format('Y-m'),
            'month_name' => $this->getMonthName($month),
            'schedule' => $monthlyData,
            'summary' => [
                'total_hours' => $totalHours,
                'working_days' => $totalDays,
                'rest_days' => $monthEnd->day - $totalDays,
                'average_daily_hours' => $totalDays > 0 ? round($totalHours / $totalDays, 2) : 0,
                'compliant' => $totalHours <= self::MAX_MONTHLY_HOURS,
            ]
        ];
    }

    /**
     * Gauti mėnesio pavadinimą
     */
    private function getMonthName(int $month): string
    {
        $months = [
            1 => 'Sausis',
            2 => 'Vasaris',
            3 => 'Kovas',
            4 => 'Balandis',
            5 => 'Gegužė',
            6 => 'Birželis',
            7 => 'Liepa',
            8 => 'Rugpjūtis',
            9 => 'Rugsėjis',
            10 => 'Spalis',
            11 => 'Lapkritis',
            12 => 'Gruodis',
        ];
        return $months[$month] ?? 'Nežinomas mėnuo';
    }

    /**
     * Gauti savaitės dienos pavadinimą (Carbon dayOfWeek 0-6, 0 = Monday)
     */
    private function getDayName(int $dayOfWeek): string
    {
        $days = [
            0 => 'Pirmadienis',
            1 => 'Antradienis',
            2 => 'Trečiadienis',
            3 => 'Ketvirtadienis',
            4 => 'Penktadienis',
            5 => 'Šeštadienis',
            6 => 'Sekmadienis',
        ];
        return $days[$dayOfWeek] ?? 'Nežinoma diena';
    }

    /**
     * Gauti visų darbuotojų mėnesio grafiką
     */
    public function getMonthlyScheduleForAllEmployees(int $year, int $month): array
    {
        $employees = Employee::with('user')
            ->get();

        return $employees->map(function ($employee) use ($year, $month) {
            return $this->getMonthlySchedule($employee, $year, $month);
        })->toArray();
    }

    /**
     * Patikrinti, ar šią dieną bent vienas darbuotojas dirba
     * (negali būti, kad visi ilsisi ir negreka)
     */
    public function hasAnyoneWorkingOnDate(Carbon $date): bool
    {
        return Schedule::where('date', $date)->exists();
    }

    /**
     * Patikrinti, ar šią dieną dirba bent vienas iš jų (išskyrus vienu kuris buvo ką tik pridėtas)
     */
    public function validateAtLeastOneWorksOnDate(
        Carbon $date,
        ?Schedule $existingSchedule = null
    ): array {
        // Gauti visus grafikus šiai dienai
        $query = Schedule::where('date', $date);
        
        if ($existingSchedule) {
            $query->where('id', '!=', $existingSchedule->id);
        }

        $hasSchedules = $query->exists();

        if (!$hasSchedules) {
            return [
                'valid' => false,
                'errors' => ['Bent vienas darbuotojas turi dirbti šią dieną. Negali būti, kad visi ilsisi.'],
            ];
        }

        return [
            'valid' => true,
            'errors' => [],
        ];
    }
}

