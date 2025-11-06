<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginLogs extends Model
{
    protected $table = 'login_logs';

    protected $fillable = [
        'name',
        'email',
        'microsoft_id',
        'job_title',
        'department',
        'device',
        'ip_address',
    ];

}
