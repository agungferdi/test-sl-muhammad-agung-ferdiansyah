<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Salary extends Model
{
    protected $fillable = [
        'employee_id',
        'pay_period_start',
        'pay_period_end',
        'basic_salary',
        'overtime_pay',
        'bonus',
        'deductions',
        'gross_salary',
        'tax',
        'net_salary',
        'payment_date',
        'payment_method',
        'status'
    ];

    protected $casts = [
        'pay_period_start' => 'date',
        'pay_period_end' => 'date',
        'payment_date' => 'date',
        'basic_salary' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'bonus' => 'decimal:2',
        'deductions' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'tax' => 'decimal:2',
        'net_salary' => 'decimal:2',
    ];

    /**
     * Get the employee this salary record belongs to
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Calculate gross salary automatically
     */
    public function calculateGrossSalary(): float
    {
        return $this->basic_salary + $this->overtime_pay + $this->bonus - $this->deductions;
    }

    /**
     * Calculate net salary automatically
     */
    public function calculateNetSalary(): float
    {
        return $this->gross_salary - $this->tax;
    }

    /**
     * Calculate tax (simple 10% tax rate for demonstration)
     */
    public function calculateTax(): float
    {
        $taxableIncome = $this->gross_salary;
        return round($taxableIncome * 0.10, 2); // 10% tax rate
    }

    /**
     * Scope to get salaries for a specific pay period
     */
    public function scopeForPeriod($query, $startDate, $endDate)
    {
        return $query->where('pay_period_start', '>=', $startDate)
                    ->where('pay_period_end', '<=', $endDate);
    }

    /**
     * Scope to get paid salaries
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    /**
     * Scope to get pending salaries
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Boot method to auto-calculate amounts
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($salary) {
            $salary->gross_salary = $salary->calculateGrossSalary();
            $salary->tax = $salary->calculateTax();
            $salary->net_salary = $salary->calculateNetSalary();
        });
    }
}
