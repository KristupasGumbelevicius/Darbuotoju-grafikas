<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Sukurti grafikus Sausio 2026 mėnesiui
$year = 2026;
$month = 1;

$shifts = [
    ['start' => '07:00', 'end' => '19:00'],   // Dieninė
    ['start' => '19:00', 'end' => '07:00'],   // Naktinė
];

$allEmployees = App\Models\Employee::with('user')
    ->whereHas('user', function($query) {
        $query->where('role', 'employee');
    })
    ->orderBy('id')
    ->get();

if ($allEmployees->isEmpty()) {
    echo "Nėra darbuotojų su employee role\n";
    exit(1);
}

// Išvalyti esamus grafikus
App\Models\Schedule::whereIn('employee_id', $allEmployees->pluck('id'))
    ->whereYear('date', $year)
    ->whereMonth('date', $month)
    ->delete();

$admin = App\Models\User::where('role', 'admin')->first();
$totalCreated = 0;

foreach ($allEmployees as $employeeIndex => $employee) {
    $isDayShift = $employee->id % 2 === 1;
    
    for ($day = 1; $day <= cal_days_in_month(CAL_GREGORIAN, $month, $year); $day++) {
        $adjustedDay = ($day - 1 + $employeeIndex) % 8;
        $isWorking = $adjustedDay < 4;
        
        if ($isWorking) {
            $date = Carbon\Carbon::create($year, $month, $day);
            $shift = $isDayShift ? $shifts[0] : $shifts[1];
            
            App\Models\Schedule::create([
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

echo "✅ Grafikai sugeneruoti sėkmingai!\n";
echo "Darbuotojai: {$allEmployees->count()}\n";
echo "Sukurti grafikai: {$totalCreated}\n";
