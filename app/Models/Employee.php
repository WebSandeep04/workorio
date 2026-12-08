<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Country;
use App\Models\Place;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_code',
        'name',
        'email',
        'phone',
        'designation',
        'profile_picture',
        'department',
        'date_of_joining',
        'employment_type',
        'status',
        'work_location',
        'branch_id',
        'department_id',
        'designation_id',
        'employment_type_id',
        'shift_id',
        'state_id',
        'city_id',
        'country_id',
        'date_of_birth',
        'anniversary_date',
        'blood_group',
        'marital_status',
        'personal_email',
        'spouse_name',
        'number_of_dependents',
        'emergency_contact_relation',
        'passport_number',
        'passport_expiry',
        'aadhaar_number',
        'pan_number',
        'highest_qualification',
        'institution_name',
        'field_of_study',
        'graduation_year',
        'grade',
        'previous_employer',
        'previous_job_title',
        'experience_years',
        'skills',
        'bank_name',
        'bank_account_number',
        'ifsc_code',
        'uan_number',
        'pf_number',
        'esi_number',
        'insurance_provider',
        'insurance_policy_number',
        'insurance_valid_till',
        'medical_conditions',
        'allergies',
        'address_line',
        'city',
        'state',
        'country',
        'postal_code',
        'emergency_contact_name',
        'emergency_contact_phone',
        'notes',
        'is_place_allowed',
        'is_tracking',
        'is_field_attendance_enable',
        'is_attendance_anywhere',
        'is_demo_resource',
        'working_type',
        'face_embeddings',
        'is_face_enrolled',
        'approval_status',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'date_of_joining' => 'date',
        'date_of_birth' => 'date',
        'anniversary_date' => 'date',
        'passport_expiry' => 'date',
        'insurance_valid_till' => 'date',
        'approved_at' => 'datetime',
        'experience_years' => 'decimal:2',
        'is_place_allowed' => 'boolean',
        'is_tracking' => 'boolean',
        'is_field_attendance_enable' => 'integer',
        'is_attendance_anywhere' => 'integer',
        'is_demo_resource' => 'integer',
    ];

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function documents()
    {
        return $this->hasMany(EmployeeDocument::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function departmentRelation()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function designationRelation()
    {
        return $this->belongsTo(Designation::class, 'designation_id');
    }

    public function employmentTypeRelation()
    {
        return $this->belongsTo(EmploymentType::class, 'employment_type_id');
    }

    public function shiftRelation()
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    public function stateRelation()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function cityRelation()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function countryRelation()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function places()
    {
        return $this->belongsToMany(Place::class, 'employee_attendance_places')->withTimestamps();
    }

    public function user()
    {
        return $this->hasOne(User::class, 'employee_id');
    }

    public function demoBookings()
    {
        return $this->hasMany(DemoBooking::class, 'demo_employee_id');
    }

    public function scopeDemoResources($query)
    {
        return $query->where('is_demo_resource', 1)->where('status', 'active');
    }

    public function salaries()
    {
        return $this->hasMany(EmployeeSalary::class, 'employee_id')->orderBy('effective_from', 'desc');
    }

    public function loans()
    {
        return $this->hasMany(Loan::class, 'employee_id');
    }

    public function shiftHistory()
    {
        return $this->hasMany(EmployeeShift::class, 'employee_id')
                    ->orderBy('effective_from', 'desc')
                    ->orderBy('id', 'desc');
    }

    public function getShiftForDate($date)
    {
        $targetDate = \Carbon\Carbon::parse($date)->startOfDay();
        
        foreach ($this->shiftHistory as $record) {
            if (\Carbon\Carbon::parse($record->effective_from)->startOfDay()->lte($targetDate)) {
                return $record->shift;
            }
        }
        
        return $this->shiftRelation;
    }

    protected static function booted()
    {
        static::created(function ($employee) {
            if ($employee->shift_id) {
                \App\Models\EmployeeShift::create([
                    'employee_id' => $employee->id,
                    'shift_id' => $employee->shift_id,
                    'effective_from' => $employee->date_of_joining ?: \Carbon\Carbon::today(),
                ]);
            }
        });

        static::updated(function ($employee) {
            if ($employee->wasChanged('shift_id')) {
                $effectiveDate = request('shift_effective_date', \Carbon\Carbon::today());
                \App\Models\EmployeeShift::create([
                    'employee_id' => $employee->id,
                    'shift_id' => $employee->shift_id,
                    'effective_from' => $effectiveDate,
                ]);
            }
        });
    }
}

