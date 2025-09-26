<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Employee extends Model
{
    protected $fillable = [
        'employee_number',
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'hire_date',
        'department_id',
        'position_id',
        'salary',
        'status',
        'address',
        'emergency_contact',
        'emergency_phone'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'hire_date' => 'date',
        'salary' => 'decimal:2',
    ];

    /**
     * Get the department this employee belongs to
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the position this employee holds
     */
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * Get all attendance records for this employee
     */
    public function attendance(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get all salary records for this employee
     */
    public function salaries(): HasMany
    {
        return $this->hasMany(Salary::class);
    }

    /**
     * Get all performance evaluations for this employee
     */
    public function evaluations(): HasMany
    {
        return $this->hasMany(PerformanceEvaluation::class, 'employee_id');
    }

    /**
     * Get all performance evaluations conducted by this employee
     */
    public function conductedEvaluations(): HasMany
    {
        return $this->hasMany(PerformanceEvaluation::class, 'evaluator_id');
    }

    /**
     * Get the department this employee heads (if any)
     */
    public function headedDepartment(): HasOne
    {
        return $this->hasOne(Department::class, 'head_employee_id');
    }

    /**
     * Get the full name of the employee
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Get the years of service
     */
    public function getYearsOfServiceAttribute(): float
    {
        return $this->hire_date->diffInYears(now());
    }

    /**
     * Scope to get only active employees
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to get employees by department
     */
    public function scopeInDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    /**
     * Scope to get employees by position
     */
    public function scopeInPosition($query, $positionId)
    {
        return $query->where('position_id', $positionId);
    }
}
