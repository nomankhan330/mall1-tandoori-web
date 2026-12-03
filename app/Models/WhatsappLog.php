<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappLog extends Model
{
    protected $fillable = ['uid', 'type', 'emp_uuid', 'emp_name', 'title', 'message', 'payload'];

    protected $casts = ['payload' => 'array'];
}
