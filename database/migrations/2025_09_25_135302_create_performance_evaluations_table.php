<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('performance_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('evaluator_id')->constrained('employees')->onUpdate('cascade')->onDelete('restrict');
            $table->date('evaluation_period_start');
            $table->date('evaluation_period_end');
            $table->decimal('overall_rating', 3, 2); // Scale 1-5 with 2 decimal places
            $table->decimal('technical_skills', 3, 2);
            $table->decimal('communication_skills', 3, 2);
            $table->decimal('teamwork', 3, 2);
            $table->decimal('leadership', 3, 2);
            $table->decimal('punctuality', 3, 2);
            $table->text('goals_achieved')->nullable();
            $table->text('areas_for_improvement')->nullable();
            $table->text('comments')->nullable();
            $table->enum('status', ['draft', 'completed', 'approved'])->default('draft');
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index('employee_id');
            $table->index('evaluator_id');
            $table->index('evaluation_period_start');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_evaluations');
    }
};
