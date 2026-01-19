<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeStoreRequest;
use App\Http\Requests\EmployeeUpdateRequest;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index()
    {
        return Employee::with('user:id,name,email,role')->get();
    }

    public function store(EmployeeStoreRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        $employee = Employee::create([
            'user_id' => $user->id,
            'position' => $data['position'] ?? null,
            'department' => $data['department'] ?? null,
        ]);

        return response()->json($employee->load('user:id,name,email,role'), 201);
    }

    public function show(Employee $employee)
    {
        return $employee->load('user:id,name,email,role');
    }

    public function update(EmployeeUpdateRequest $request, Employee $employee)
    {
        $data = $request->validated();

        if (isset($data['name']) || isset($data['email']) || isset($data['role']) || isset($data['password'])) {
            $userData = array_intersect_key($data, array_flip(['name','email','role','password']));
            if (isset($userData['password'])) {
                $userData['password'] = Hash::make($userData['password']);
            }
            $employee->user->update($userData);
        }

        $empData = array_intersect_key($data, array_flip(['position','department']));
        if (!empty($empData)) {
            $employee->update($empData);
        }

        return $employee->load('user:id,name,email,role');
    }

    public function destroy(Employee $employee)
    {
        // kadangi employees.user_id turi cascadeOnDelete, užteks trinti userį
        $employee->user()->delete();
        return response()->json(null, 204);
    }
}
