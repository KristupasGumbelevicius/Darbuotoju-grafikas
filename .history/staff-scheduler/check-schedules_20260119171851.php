<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\Employee;
use App\Models\Schedule;

$employee = Employee::with('schedules')->first();
if ($employee) {
    echo "Employee: " . $employee->user->name . PHP_EOL;
    echo "All schedules count: " . $employee->schedules->count() . PHP_EOL;
    
    $schedules = Schedule::where('employee_id', $employee->id)
        ->where('date', '>=', '2026-01-01')
        ->where('date', '<=', '2026-01-31')
        ->orderBy('date')
        ->get();
    
    echo "January schedules: " . $schedules->count() . PHP_EOL;
    if ($schedules->count() > 0) {
        echo "First 10:\n";
        foreach ($schedules->take(10) as $s) {
            echo "  " . $s->date . " " . $s->start_time . "-" . $s->end_time . PHP_EOL;
        }
    } else {
        echo "No schedules found for January 2026!\n";
    }
} else {
    echo "No employee found!\n";
}
