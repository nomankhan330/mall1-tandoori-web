<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalUser extends Model
{
    protected $fillable = [
        'uid', 'full_name', 'username', 'password',
        'designation', 'section', 'permission', 'is_admin',
    ];

    protected $casts = [
        'is_admin' => 'boolean',
    ];
}
