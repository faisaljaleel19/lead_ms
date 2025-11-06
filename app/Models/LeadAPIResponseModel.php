<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadAPIResponseModel extends Model
{
    protected $table = 'ls_api_response';

    protected $fillable = [
        'user_id',
        'ls_url',
        'params',
        'ls_response',
    ];
}
