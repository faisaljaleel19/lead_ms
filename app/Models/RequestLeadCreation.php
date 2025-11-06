<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestLeadCreation extends Model
{
    protected $table = 'requests_for_lead_creation';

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
        'remarks',
        'approved_by',
        'requested_by',
        'ls_status_message'
    ];

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by', 'id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

    protected function requestStatus(): Attribute
    {
        return Attribute::make(
            get: function ($value){
                if($value === 0)
                {
                    return "Rejected";
                }
                elseif($value === 1)
                {
                    return "Approved";
                }
                elseif($value === 2)
                {
                    return "Requested";
                }
                else
                {
                    return "Unknown";
                }
            },
        );
    }
}
