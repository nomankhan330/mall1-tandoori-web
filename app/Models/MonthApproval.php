<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthApproval extends Model
{
    protected $fillable = ['approval_key', 'emp_uuid', 'month_prefix', 'status', 'days'];

    protected $casts = ['days' => 'array'];
}
