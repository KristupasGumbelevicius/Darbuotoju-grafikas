<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ScheduleStoreRequest;
use App\Http\Requests\ScheduleUpdateRequest;
use App\Models\Schedule;
use App\Models\Employee;
use App\Services\ScheduleValidationService;
use App\Mail\ScheduleNotification;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class ScheduleController extends Controller
{
    protected $validationService;

    public function __construct(ScheduleValidationService $validationService)
    {
        $this->validationService = $validationService;
    }

    // Admin/Manager: visi grafikai
    public function index()
    {
        return Schedule::with(['employee.user:id,name,email,role','creator:id,name'])
            ->orderBy('date')
            ->get();
    }

    // Employee: tik savo grafikas
    public function mySchedule(Request $request)
    {
        $user = $request->user();

        if (!$user->employee) {
            return response()->json(['error' => 'Employee profile not found'], 404);
        }

        return Schedule::with(['creator:id,name'])
            ->where('employee_id', $user->employee->id)
            ->orderBy('date')
            ->get();
    }

    /**
     * Gauti darbuotojo mėnesio grafiką (su validacija pagal Lietuvos įstatymus)
     * GET /api/schedules/monthly/{employeeId}?year=2026&month=1
     */
    public function monthlySchedule(Request $request, $employeeId)
    {
        $request->validate([
            'year' => 'nullable|integer|min:2000|max:2100',
            'month' => 'nullable|integer|min:1|max:12',
        ]);

        $employee = Employee::findOrFail($employeeId);
        $year = $request->query('year', now()->year);
        $month = $request->query('month', now()->month);

        $monthlyData = $this->validationService->getMonthlySchedule($employee, $year, $month);

        return response()->json($monthlyData);
    }

    /**
     * Gauti visų darbuotojų mėnesio grafiką
     */
    public function monthlyScheduleAll(Request $request)
    {
        $request->validate([
            'year' => 'nullable|integer|min:2000|max:2100',
            'month' => 'nullable|integer|min:1|max:12',
        ]);

        $year = $request->query('year', now()->year);
        $month = $request->query('month', now()->month);

        
        $schedules = Schedule::with('employee.user')
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date')
            ->get();

        // Group by date for easier display
        $groupedByDate = [];
        foreach ($schedules as $schedule) {
            $rawDate = $schedule->date;
            $dateStr = is_string($rawDate) ? $rawDate : Carbon::parse($rawDate)->format('Y-m-d');
            if (!isset($groupedByDate[$dateStr])) {
                $groupedByDate[$dateStr] = [];
            }
            $groupedByDate[$dateStr][] = [
                'id' => $schedule->id,
                'employee_id' => $schedule->employee_id,
                'employee_name' => $schedule->employee?->user?->name ?? 'Unknown',
                'start_time' => $schedule->start_time,
                'end_time' => $schedule->end_time,
            ];
        }

        return response()->json([
            'month' => Carbon::createFromDate($year, $month, 1)->format('Y-m'),
            'schedules' => $groupedByDate,
        ]);
    }

    /**
     * Gauti mano mėnesio grafiką (su validacija)
     */
    public function myMonthlySchedule(Request $request)
    {
        $user = $request->user();

        if (!$user->employee) {
            return response()->json(['error' => 'Employee profile not found'], 404);
        }

        $request->validate([
            'year' => 'nullable|integer|min:2000|max:2100',
            'month' => 'nullable|integer|min:1|max:12',
        ]);

        $year = $request->query('year', now()->year);
        $month = $request->query('month', now()->month);

        $monthlyData = $this->validationService->getMonthlySchedule($user->employee, $year, $month);

        return response()->json($monthlyData);
    }

    public function store(ScheduleStoreRequest $request)
    {
        $data = $request->validated();
        $employee = Employee::findOrFail($data['employee_id']);
        $date = Carbon::createFromFormat('Y-m-d', $data['date']);

        // Patikrinti, ar darbuotojas jau turi pamainu ta diena
        $existingSchedule = Schedule::where('employee_id', $data['employee_id'])
            ->where('date', $data['date'])
            ->first();

        if ($existingSchedule) {
            return response()->json([
                'message' => 'Darbuotojas jau turi pamainu sia diena. Viena diena - viena pamaina.',
                'errors' => ['date' => 'Darbuotojas jau turi pamainu sia diena'],
            ], 422);
        }

        // Validuoti pagal Lietuvos darbo kodeksą
        $validation = $this->validationService->validateScheduleEntry(
            $employee,
            $date,
            $data['start_time'],
            $data['end_time']
        );

        if (!$validation['valid']) {
            return response()->json([
                'message' => 'Grafikas neatitinka Lietuvos darbo įstatymų',
                'errors' => $validation['errors'],
                'stats' => $validation['stats'],
            ], 422);
        }

        $schedule = Schedule::create([
            'employee_id' => $data['employee_id'],
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'created_by' => $request->user()->id,
        ]);

        
        try {
            $employeeUser = $employee->user;
            if ($employeeUser && $employeeUser->email) {
                Mail::to($employeeUser->email)->send(
                    new ScheduleNotification($schedule, 'created', $employeeUser->name)
                );
            }
        } catch (\Exception $e) {
           
            \Log::error('Schedule notification email failed: ' . $e->getMessage());
        }

        return response()->json(
            $schedule->load(['employee.user:id,name,email,role','creator:id,name']),
            201
        );
    }

    public function show(Schedule $schedule)
    {
        return $schedule->load(['employee.user:id,name,email,role','creator:id,name']);
    }

    public function update(ScheduleUpdateRequest $request, Schedule $schedule)
    {
        $data = $request->validated();

                $start = $data['start_time'] ?? $schedule->getAttribute('start_time');
        $end = $data['end_time'] ?? $schedule->getAttribute('end_time');

        
        if (isset($data['start_time']) || isset($data['end_time']) || isset($data['date'])) {
            $date = isset($data['date']) ? Carbon::createFromFormat('Y-m-d', $data['date']) : $schedule->date;
            
            $validation = $this->validationService->validateScheduleEntry(
                $schedule->employee,
                $date,
                $start,
                $end,
                $schedule
            );

            if (!$validation['valid']) {
                return response()->json([
                    'message' => 'Grafikas neatitinka Lietuvos darbo įstatymų',
                    'errors' => $validation['errors'],
                    'stats' => $validation['stats'],
                ], 422);
            }
        }

        $schedule->update($data);

        
        try {
            $employeeUser = $schedule->employee->user;
            if ($employeeUser && $employeeUser->email) {
                Mail::to($employeeUser->email)->send(
                    new ScheduleNotification($schedule, 'updated', $employeeUser->name)
                );
            }
        } catch (\Exception $e) {
            \Log::error('Schedule notification email failed: ' . $e->getMessage());
        }

        return $schedule->load(['employee.user:id,name,email,role','creator:id,name']);
    }

    public function destroy(Schedule $schedule)
    {
        
        try {
            $employeeUser = $schedule->employee->user;
            if ($employeeUser && $employeeUser->email) {
                Mail::to($employeeUser->email)->send(
                    new ScheduleNotification($schedule, 'deleted', $employeeUser->name)
                );
            }
        } catch (\Exception $e) {
            \Log::error('Schedule notification email failed: ' . $e->getMessage());
        }

        $schedule->delete();
        return response()->json(null, 204);
    }

    /**
     * Generuoti mėnesio grafiką visiem darbuotojams su tęstiniu ciklu
     */
    public function generateMonthlyScheduleBatch(Request $request)
    {
        $request->validate([
            'year' => 'required|integer|min:2000|max:2100',
            'month' => 'required|integer|min:1|max:12',
        ]);

        $year = $request->year;
        $month = $request->month;

        // Pamainos - 12 valandų darbo
        $shifts = [
            ['start' => '07:00', 'end' => '19:00'],   // Dieninė
            ['start' => '19:00', 'end' => '07:00'],   // Naktinė
        ];

        // Gauti visus darbuotojus (tik employee role)
        $allEmployees = Employee::with('user')
            ->whereHas('user', function($query) {
                $query->where('role', 'employee');
            })
            ->orderBy('id')
            ->get();

        if ($allEmployees->isEmpty()) {
            return response()->json([
                'message' => 'Nėra darbuotojų su employee role',
            ], 422);
        }

        // Išvalyti esamus grafikus šiam mėnesiui
        Schedule::whereIn('employee_id', $allEmployees->pluck('id'))
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->delete();

        $admin = auth()->user();
        $totalCreated = 0;

        foreach ($allEmployees as $employeeIndex => $employee) {
            // pamainą pagal darbuotojo ID
            $isDayShift = $employee->id % 2 === 1;

            // Nustatyti ciklo poziciją - tęstinis iš praeito mėnesio
            $cyclePosition = $this->getCyclePositionForEmployee($employee->id, $year, $month);

            for ($day = 1; $day <= cal_days_in_month(CAL_GREGORIAN, $month, $year); $day++) {
                // Ciklo pozicija su tęstinumu iš praeito mėnesio
                $adjustedDay = ($cyclePosition + $day - 1) % 8;

                // Pirmos 4 dienos (0-3) - darbas, sekančios 4 (4-7) - poilsis
                $isWorking = $adjustedDay < 4;

                if ($isWorking) {
                    $date = Carbon::create($year, $month, $day);
                    $shift = $isDayShift ? $shifts[0] : $shifts[1];

                    Schedule::create([
                        'employee_id' => $employee->id,
                        'date' => $date->toDateString(),
                        'start_time' => $shift['start'],
                        'end_time' => $shift['end'],
                        'created_by' => $admin->id,
                    ]);
                    $totalCreated++;
                }
            }
        }

        return response()->json([
            'message' => "Grafikai sugeneruoti sėkmingai",
            'employees_count' => $allEmployees->count(),
            'total_schedules' => $totalCreated,
            'year' => $year,
            'month' => $month,
        ]);
    }

    /**
     * Nustatyti ciklo poziciją darbuotojui pagal paskutinę praeito mėnesio dieną
     */
    private function getCyclePositionForEmployee($employeeId, $year, $month)
    {
        $targetDate = Carbon::create($year, $month, 1);
        $previousDate = $targetDate->copy()->subDay();

        // ar yra grafikas praeito mėnesio paskutinę dieną
        $lastSchedule = Schedule::where('employee_id', $employeeId)
            ->where('date', $previousDate->toDateString())
            ->first();

        if ($lastSchedule) {
            // Dirbo praeito mėnesio paskutinę dieną - raskime kiek dienų iš eilės dirbo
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

            // gražiną poziciją (0-3 intervale - dar dirba)
            return $daysWorked - 1;
        } else {
            // Nebuvo grafiko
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

            // Grąžiname poziciją (4-7 intervale - dar poilsis)
            return 4 + $daysRest - 1;
        }
    }

    /**
     * Generuoti mėnesio grafiką darbuotojui pagal offset šabloną
     */
    public function generateMonthlySchedule(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'year' => 'required|integer|min:2000|max:2100',
            'month' => 'required|integer|min:1|max:12',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $year = $request->year;
        $month = $request->month;

        // Pamainos - 12 valandų darbo
        $shifts = [
            ['start' => '07:00', 'end' => '19:00'],   // Dieninė
            ['start' => '19:00', 'end' => '07:00'],   // Naktinė
        ];

        // Nustatome pamainą pagal darbuotojo ID
        $isDayShift = $employee->id % 2 === 1;

        // Offset = kiek darbuotojai jau yra (apytiksliai pagal ID)
        // Skaičiuojame darbuotojų indeksą pagal jų eilę
        $allEmployees = Employee::where('user_id', '!=', null)->orderBy('id')->get();
        $employeeIndex = $allEmployees->search(fn($e) => $e->id === $employee->id) ?? 0;
        $startOffset = $employeeIndex;

        // Išvalyti esamus grafikus šiam mėnesiui
        Schedule::where('employee_id', $employee->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->delete();

        $admin = auth()->user();
        $created = 0;

        for ($day = 1; $day <= cal_days_in_month(CAL_GREGORIAN, $month, $year); $day++) {
            // Ciklo pozicija su offset'u
            $adjustedDay = ($day - 1 + $startOffset) % 8;
            $isWorking = $adjustedDay < 4;

            if ($isWorking) {
                $date = Carbon::create($year, $month, $day);
                $shift = $isDayShift ? $shifts[0] : $shifts[1];

                Schedule::create([
                    'employee_id' => $employee->id,
                    'date' => $date->toDateString(),
                    'start_time' => $shift['start'],
                    'end_time' => $shift['end'],
                    'created_by' => $admin->id,
                ]);
                $created++;
            }
        }

        return response()->json([
            'message' => "Sugeneruota $created grafikų įrašų darbuotojui {$employee->user->name}",
            'employee_name' => $employee->user->name,
            'employee_id' => $employee->id,
            'created_schedules' => $created,
            'year' => $year,
            'month' => $month,
        ]);
    }

    /**
     * Išvalyti visus grafikus konkrečiam mėnesiui
     * DELETE /api/schedules/clear-monthly?year=2026&month=1
     */
    public function clearMonthlySchedules(Request $request)
    {
        $request->validate([
            'year' => 'required|integer|min:2020|max:2030',
            'month' => 'required|integer|min:1|max:12',
        ]);

        $year = $request->year;
        $month = $request->month;

        // Tikrina ar bandoma ištrintį praeitus mėnesius
        $now = now();
        $currentYear = $now->year;
        $currentMonth = $now->month;
        
        if ($year < $currentYear || ($year === $currentYear && $month < $currentMonth)) {
            return response()->json([
                'message' => 'Negalima ištrinti praeitų mėnesių grafikų. Galite trinti tik dabartinį arba ateinančius mėnesius.',
            ], 422);
        }

        // Sukurti datos ribas mėnesiui
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        // Ištrinti visus grafikus šiam mėnesiui
        $deletedCount = Schedule::whereBetween('date', [$startDate, $endDate])->delete();

        return response()->json([
            'message' => "Išvalyti $deletedCount grafikų įrašai už $year-$month mėnesį",
            'deleted_count' => $deletedCount,
            'year' => $year,
            'month' => $month,
        ]);
    }
}

