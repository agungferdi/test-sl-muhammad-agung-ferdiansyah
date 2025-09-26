<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Position extends Model
{
    protected $fillable = [
        'title',
        'description',
        'department_id',
        'min_salary',
        'max_salary'
    ];

    protected $casts = [
        'min_salary' => 'decimal:2',
        'max_salary' => 'decimal:2',
    ];

    /**
     * Get the department this position belongs to
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get all employees holding this position
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    /**
     * Get the total number of employees in this position
     */
    public function getTotalEmployeesAttribute(): int
    {
        return $this->employees()->count();
    }

    /**
     * Get the active employees count in this position
     */
    public function getActiveEmployeesAttribute(): int
    {
        return $this->employees()->where('status', 'active')->count();
    }

    /**
     * Check if a salary is within the position's range
     */
    public function isValidSalary(float $salary): bool
    {
        if ($this->min_salary && $salary < $this->min_salary) {
            return false;
        }
        
        if ($this->max_salary && $salary > $this->max_salary) {
            return false;
        }
        
        return true;
    }
}
