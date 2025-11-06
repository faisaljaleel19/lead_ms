<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreateLead extends Model
{
    protected $table = 'created_leads';

    protected $fillable = [
        'uid',
        'reason_for_creation',
        'first_name',
        'last_name',
        'email',
        'phone_no',
        'country',
        'lead_category',
        'request_status',
        'create_status_message',
        'requested_by',
    ];

    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by', 'id');
    }
}
