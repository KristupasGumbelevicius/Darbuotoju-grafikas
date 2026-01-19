<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'employee_id' => ['required','exists:employees,id'],
            'date' => ['required','date'],
            'start_time' => ['required','date_format:H:i'],
            'end_time' => ['required','date_format:H:i','after:start_time'],
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.required' => 'Darbuotojas yra reikalingas',
            'employee_id.exists' => 'Šis darbuotojas neegzistuoja',
            'date.required' => 'Data yra reikalinga',
            'date.date' => 'Neteisinga datos formato. Naudokite Y-m-d formatą',
            'start_time.required' => 'Pradžios laikas yra reikalingas',
            'start_time.date_format' => 'Pradžios laikas turi būti HH:mm formatą',
            'end_time.required' => 'Pabaigos laikas yra reikalingas',
            'end_time.date_format' => 'Pabaigos laikas turi būti HH:mm formatą',
            'end_time.after' => 'Pabaigos laikas turi būti po pradžios laiko',
        ];
    }
}
