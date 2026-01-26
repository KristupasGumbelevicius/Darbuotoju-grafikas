<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Check schedules with employee relationships
$schedules = App\Models\Schedule::with('employee.user')
    ->whereYear('date', 2026)
    ->whereMonth('date', 1)
    ->take(5)
    ->get();

echo "Total schedules: " . $schedules->count() . "\n\n";

foreach ($schedules as $schedule) {
    echo "Schedule ID: {$schedule->id}\n";
    echo "  Date: {$schedule->date}\n";
    echo "  Employee ID: {$schedule->employee_id}\n";
    echo "  Employee exists: " . ($schedule->employee ? 'YES' : 'NO') . "\n";
    
    if ($schedule->employee) {
        echo "  Employee user_id: {$schedule->employee->user_id}\n";
        echo "  User exists: " . ($schedule->employee->user ? 'YES' : 'NO') . "\n";
        if ($schedule->employee->user) {
            echo "  User name: {$schedule->employee->user->name}\n";
        }
    }
    echo "\n";
}
