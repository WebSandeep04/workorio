<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoEmployeeBlock extends Model
{
    protected $fillable = [
        'demo_employee_id',
        'block_date',
        'demo_slot_id',
        'reason',
    ];

    protected $casts = [
        'block_date' => 'date',
    ];

    public function demoEmployee()
    {
        return $this->belongsTo(Employee::class, 'demo_employee_id');
    }

    public function slot()
    {
        return $this->belongsTo(DemoSlot::class, 'demo_slot_id');
    }
}
