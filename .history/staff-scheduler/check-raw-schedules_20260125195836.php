<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Check raw database data
$schedules = DB::table('schedules')->limit(3)->get();

echo "Raw schedules from database:\n\n";
foreach ($schedules as $schedule) {
    print_r($schedule);
    echo "\n";
}
