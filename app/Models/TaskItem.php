<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskItem extends Model
{
    protected $table = 'tasks';

    protected $fillable = [
        'uid', 'assigned_to_uuid', 'handover_to_uuid', 'assigned_by_role',
        'details', 'qty', 'deadline', 'status', 'rating', 'payload',
    ];

    protected $casts = [
        'payload' => 'array',
    ];
}
