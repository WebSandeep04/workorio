<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoBooking extends Model
{
    protected $fillable = [
        'demo_employee_id',
        'booked_by_user_id',
        'demo_slot_id',
        'source_type',
        'source_id',
        'booking_date',
        'client_name',
        'client_phone',
        'title',
        'notes',
        'meeting_link',
        'status',
        'cancel_reason',
        'reminder_sent_at',
    ];

    protected $casts = [
        'booking_date' => 'date',
    ];

    public function demoEmployee()
    {
        return $this->belongsTo(Employee::class, 'demo_employee_id');
    }

    public function demoEmployees()
    {
        return $this->belongsToMany(Employee::class, 'demo_booking_resources', 'demo_booking_id', 'demo_employee_id')
            ->withTimestamps();
    }

    public function bookedBy()
    {
        return $this->belongsTo(User::class, 'booked_by_user_id');
    }

    public function slot()
    {
        return $this->belongsTo(DemoSlot::class, 'demo_slot_id');
    }

    public function rescheduleRequests()
    {
        return $this->hasMany(DemoRescheduleRequest::class, 'demo_booking_id');
    }
}
