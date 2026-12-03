<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OvertimeLog extends Model
{
    protected $fillable = [
        'uid', 'emp_uuid', 'emp_id', 'emp_name', 'section',
        'fixed_duty_hours', 'date', 'hours', 'rate_type', 'reason',
        'status', 'source', 'created_by', 'decided_by', 'decided_at',
    ];

    protected $casts = [
        'fixed_duty_hours' => 'float',
        'hours' => 'float',
        'decided_at' => 'datetime',
    ];
}
