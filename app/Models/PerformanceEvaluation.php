<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceEvaluation extends Model
{
    protected $fillable = [
        'employee_id',
        'evaluator_id',
        'evaluation_period_start',
        'evaluation_period_end',
        'overall_rating',
        'technical_skills',
        'communication_skills',
        'teamwork',
        'leadership',
        'punctuality',
        'goals_achieved',
        'areas_for_improvement',
        'comments',
        'status'
    ];

    protected $casts = [
        'evaluation_period_start' => 'date',
        'evaluation_period_end' => 'date',
        'overall_rating' => 'decimal:2',
        'technical_skills' => 'decimal:2',
        'communication_skills' => 'decimal:2',
        'teamwork' => 'decimal:2',
        'leadership' => 'decimal:2',
        'punctuality' => 'decimal:2',
    ];

    /**
     * Get the employee being evaluated
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * Get the evaluator (employee conducting the evaluation)
     */
    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'evaluator_id');
    }

    /**
     * Calculate average rating from all skill categories
     */
    public function calculateAverageRating(): float
    {
        $ratings = [
            $this->technical_skills,
            $this->communication_skills,
            $this->teamwork,
            $this->leadership,
            $this->punctuality
        ];

        $validRatings = array_filter($ratings, function($rating) {
            return $rating !== null && $rating > 0;
        });

        return count($validRatings) > 0 
            ? round(array_sum($validRatings) / count($validRatings), 2) 
            : 0;
    }

    /**
     * Get performance level based on overall rating
     */
    public function getPerformanceLevelAttribute(): string
    {
        $rating = $this->overall_rating;
        
        if ($rating >= 4.5) return 'Excellent';
        if ($rating >= 3.5) return 'Good';
        if ($rating >= 2.5) return 'Satisfactory';
        if ($rating >= 1.5) return 'Needs Improvement';
        
        return 'Poor';
    }

    /**
     * Scope to get evaluations for a specific period
     */
    public function scopeForPeriod($query, $startDate, $endDate)
    {
        return $query->where('evaluation_period_start', '>=', $startDate)
                    ->where('evaluation_period_end', '<=', $endDate);
    }

    /**
     * Scope to get completed evaluations
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope to get approved evaluations
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Boot method to auto-calculate overall rating
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($evaluation) {
            if (!$evaluation->overall_rating) {
                $evaluation->overall_rating = $evaluation->calculateAverageRating();
            }
        });
    }
}
