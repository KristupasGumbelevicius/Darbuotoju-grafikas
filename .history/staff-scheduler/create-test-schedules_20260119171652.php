<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\Employee;
use App\Models\Schedule;
use App\Models\User;

$employee = Employee::first();
$admin = User::where('email', 'admin@test.lt')->first();

if ($employee && $admin) {
    Schedule::where('employee_id', $employee->id)->delete();
    
    // Sukurkite grafikus
    $shifts = [
        ['start' => '08:00', 'end' => '16:00'],
        ['start' => '14:00', 'end' => '22:00'],
        ['start' => '22:00', 'end' => '06:00'],
    ];
    
    for ($day = 1; $day <= 31; $day++) {
        if ($day % 6 != 0) { // Praleisti kas 6-ą dieną (poilsis)
            $shift = $shifts[array_rand($shifts)];
            Schedule::create([
                'employee_id' => $employee->id,
                'date' => "2026-01-{$day}",
                'start_time' => $shift['start'],
                'end_time' => $shift['end'],
                'created_by' => $admin->id,
            ]);
        }
    }
    echo "Sukurta grafikų darbuotojui: " . $employee->user->name . "\n";
    echo "Bendras skaičius: " . Schedule::where('employee_id', $employee->id)->count() . "\n";
} else {
    echo "Klaida: nėra employee arba admin\n";
}
