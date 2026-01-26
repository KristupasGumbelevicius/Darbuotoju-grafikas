<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== EMPLOYEES ===\n";
$employees = DB::table('employees')->get();
foreach ($employees as $e) {
    echo "Employee ID: {$e->id}, User ID: {$e->user_id}, Position: {$e->position}\n";
}

echo "\n=== USERS ===\n";
$users = DB::table('users')->get();
foreach ($users as $u) {
    echo "User ID: {$u->id}, Name: {$u->name}, Role: {$u->role}\n";
}

echo "\n=== TESTING API RESPONSE ===\n";
$year = 2026;
$month = 1;

$schedules = App\Models\Schedule::with('employee.user')
    ->whereYear('date', $year)
    ->whereMonth('date', $month)
    ->orderBy('date')
    ->get();

$groupedByDate = [];
foreach ($schedules as $schedule) {
    $dateStr = (string) $schedule->date;
    if (!isset($groupedByDate[$dateStr])) {
        $groupedByDate[$dateStr] = [];
    }
    $groupedByDate[$dateStr][] = [
        'id' => $schedule->id,
        'employee_name' => $schedule->employee?->user?->name ?? 'Unknown',
        'start_time' => $schedule->start_time,
        'end_time' => $schedule->end_time,
    ];
}

echo "Total dates: " . count($groupedByDate) . "\n";
echo "First 3 dates:\n";
$count = 0;
foreach ($groupedByDate as $date => $daySchedules) {
    if ($count++ >= 3) break;
    echo "  $date: " . count($daySchedules) . " schedules\n";
    foreach ($daySchedules as $s) {
        echo "    - {$s['employee_name']}: {$s['start_time']} - {$s['end_time']}\n";
    }
}
