<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'uuid', 'emp_id', 'name', 'section', 'role', 'whatsapp', 'cnic',
        'fixed_duty_start', 'fixed_duty_hours', 'break_limit_mins',
        'login_password', 'shift', 'notes', 'photo_url', 'cnic_doc_url',
        'status', 'duty_in_time', 'duty_in_timestamp', 'is_late', 'late_minutes',
        'absent_reason', 'leave_type', 'total_worked_minutes',
        'monthly_leaves_count', 'weekly_leaves_count', 'sequential_absent_days',
        'hidden_from_panel', 'is_resigned', 'payload',
    ];

    protected $casts = [
        'fixed_duty_hours' => 'float',
        'is_late' => 'boolean',
        'hidden_from_panel' => 'boolean',
        'is_resigned' => 'boolean',
        'payload' => 'array',
    ];
}
