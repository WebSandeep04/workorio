<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoRescheduleRequest extends Model
{
    protected $fillable = [
        'demo_booking_id',
        'requested_by_user_id',
        'old_booking_date',
        'old_demo_slot_id',
        'new_booking_date',
        'new_demo_slot_id',
        'reason',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'old_booking_date' => 'date',
        'new_booking_date' => 'date',
        'approved_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(DemoBooking::class, 'demo_booking_id');
    }

    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by_user_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function oldSlot()
    {
        return $this->belongsTo(DemoSlot::class, 'old_demo_slot_id');
    }

    public function newSlot()
    {
        return $this->belongsTo(DemoSlot::class, 'new_demo_slot_id');
    }
}
