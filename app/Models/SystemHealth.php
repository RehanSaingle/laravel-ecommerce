<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemHealth extends Model
{
    protected $table = 'system_health';

    protected $fillable = [
        'check_name',
        'status',
        'message',
    ];
}
