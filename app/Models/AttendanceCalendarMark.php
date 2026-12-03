<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceCalendarMark extends Model
{
    protected $fillable = ['emp_uuid', 'date_key', 'status', 'payload'];

    protected $casts = ['payload' => 'array'];
}
