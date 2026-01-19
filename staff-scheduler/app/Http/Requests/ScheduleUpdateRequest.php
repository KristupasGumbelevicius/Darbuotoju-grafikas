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
}
