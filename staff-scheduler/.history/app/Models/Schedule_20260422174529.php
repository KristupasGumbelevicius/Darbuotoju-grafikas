<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $employee_id
 * @property string $date
 * @property string $start_time
 * @property string $end_time
 * @property int $created_by
 * @property \App\Models\Employee $employee
 */
class Schedule extends Model
{
    protected $fillable = ['employee_id', 'date', 'start_time', 'end_time', 'created_by'];

    protected $casts = [
        'date' => 'date:Y-m-d', // Only date, no time
    ];

    protected $visible = ['id', 'employee_id', 'date', 'start_time', 'end_time', 'created_by', 'employee'];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
