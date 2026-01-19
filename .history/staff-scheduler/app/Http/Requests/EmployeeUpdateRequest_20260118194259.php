<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $userId = $this->route('employee')?->user_id; // Employee model binding
        return [
            'name' => ['sometimes','string','max:255'],
            'email' => ['sometimes','email','max:255',"unique:users,email,{$userId}"],
            'password' => ['sometimes','string','min:6'],
            'role' => ['sometimes','in:admin,manager,employee'],
            'position' => ['sometimes','nullable','string','max:255'],
            'department' => ['sometimes','nullable','string','max:255'],
        ];
    }
}
