<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $fillable = [
        'uid', 'emp_uuid', 'emp_id', 'emp_name', 'section',
        'leave_type', 'from_date', 'to_date', 'days', 'reason',
        'status', 'source', 'created_by', 'decided_by', 'decided_at',
    ];

    protected $casts = [
        'days' => 'float',
        'decided_at' => 'datetime',
    ];
}
