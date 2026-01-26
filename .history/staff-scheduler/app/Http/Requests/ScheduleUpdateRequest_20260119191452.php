<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'date' => ['sometimes','date'],
            'start_time' => ['sometimes','date_format:H:i'],
            'end_time' => ['sometimes','date_format:H:i'],
        ];
    }

    public function messages(): array
    {
        return [
            'date.date' => 'Neteisinga datos formato. Naudokite Y-m-d formatą',
            'start_time.date_format' => 'Pradžios laikas turi būti HH:mm formatą',
            'end_time.date_format' => 'Pabaigos laikas turi būti HH:mm formatą',
        ];
    }
}
