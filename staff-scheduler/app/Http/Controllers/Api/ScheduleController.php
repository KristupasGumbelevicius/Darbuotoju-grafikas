<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ScheduleStoreRequest;
use App\Http\Requests\ScheduleUpdateRequest;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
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

    public function store(ScheduleStoreRequest $request)
    {
        $data = $request->validated();

        $schedule = Schedule::create([
            'employee_id' => $data['employee_id'],
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'created_by' => $request->user()->id,
        ]);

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

        // papildoma logika: jei atnaujina laikus, validacija „after:start_time“ gali būti nepilna,
        // todėl paprastai darom mažą tikrinimą:
        $start = $data['start_time'] ?? $schedule->start_time;
        $end = $data['end_time'] ?? $schedule->end_time;
        if ($end <= $start) {
            return response()->json(['error' => 'end_time must be after start_time'], 422);
        }

        $schedule->update($data);

        return $schedule->load(['employee.user:id,name,email,role','creator:id,name']);
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return response()->json(null, 204);
    }
}

