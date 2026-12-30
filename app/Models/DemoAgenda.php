<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoAgenda extends Model
{
    protected $fillable = [
        'title',
        'description',
        'whatsapp_template_name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
