<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestLead extends Model
{
    protected $table = 'lead_requests';

    protected $fillable = [
        'uid',
        'requester_name',
        'phone_no',
        'reason_for_request',
        'remarks',
        'old_owner_id',
        'old_owner_name',
        'old_owner_email',
        'new_owner_id',
        'new_owner_name',
        'new_owner_email',
        'transfer_status',
        'transfer_message',
        'user_id',
        'approved_by_id',
    ];

    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
