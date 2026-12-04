<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallingCallAttempt extends Model
{
    protected $table = 'calling_call_attempts';

    protected $fillable = [
        'calling_id',
        'calling_campaign_id',
        'user_id',
        'phone_number',
        'device_id',
        'attempt_uuid',
        'status',
        'initiated_at',
        'dialing_at',
        'answered_at',
        'disconnected_at',
        'duration_seconds',
        'tracking_source',
        'verification_status',
        'disconnect_cause',
        'metadata',
    ];

    protected $casts = [
        'initiated_at' => 'datetime',
        'dialing_at' => 'datetime',
        'answered_at' => 'datetime',
        'disconnected_at' => 'datetime',
        'duration_seconds' => 'integer',
        'metadata' => 'array',
    ];

    public function calling()
    {
        return $this->belongsTo(Calling::class, 'calling_id');
    }

    public function campaign()
    {
        return $this->belongsTo(CallingCampaign::class, 'calling_campaign_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
