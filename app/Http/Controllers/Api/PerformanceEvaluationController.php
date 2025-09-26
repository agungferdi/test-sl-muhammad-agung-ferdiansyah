<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PerformanceEvaluation;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PerformanceEvaluationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = PerformanceEvaluation::with(['employee.department', 'employee.position', 'evaluator']);

        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->has('evaluator_id')) {
            $query->where('evaluator_id', $request->evaluator_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('period_from') && $request->has('period_to')) {
            $query->whereBetween('evaluation_period_start', [$request->period_from, $request->period_to]);
        }

        $evaluations = $query->orderBy('evaluation_period_start', 'desc')->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'message' => 'Performance evaluations retrieved successfully',
            'data' => $evaluations
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'evaluator_id' => 'required|exists:employees,id',
            'evaluation_period_start' => 'required|date',
            'evaluation_period_end' => 'required|date|after:evaluation_period_start',
            'technical_skills' => 'required|numeric|min:1|max:5',
            'communication_skills' => 'required|numeric|min:1|max:5',
            'teamwork' => 'required|numeric|min:1|max:5',
            'leadership' => 'required|numeric|min:1|max:5',
            'punctuality' => 'required|numeric|min:1|max:5',
            'goals_achieved' => 'nullable|string',
            'areas_for_improvement' => 'nullable|string',
            'comments' => 'nullable|string',
            'status' => 'required|in:draft,completed,approved'
        ]);

        // Validate evaluator is not the same as employee
        if ($validated['employee_id'] === $validated['evaluator_id']) {
            return response()->json([
                'success' => false,
                'message' => 'Employee cannot evaluate themselves.',
            ], 422);
        }

        $evaluation = PerformanceEvaluation::create($validated);
        $evaluation->load(['employee', 'evaluator']);

        return response()->json([
            'success' => true,
            'message' => 'Performance evaluation created successfully',
            'data' => $evaluation
        ], 201);
    }

    public function show(PerformanceEvaluation $performanceEvaluation): JsonResponse
    {
        $performanceEvaluation->load(['employee.department', 'employee.position', 'evaluator']);

        return response()->json([
            'success' => true,
            'message' => 'Performance evaluation retrieved successfully',
            'data' => $performanceEvaluation
        ]);
    }

    public function update(Request $request, PerformanceEvaluation $performanceEvaluation): JsonResponse
    {
        $validated = $request->validate([
            'evaluation_period_start' => 'required|date',
            'evaluation_period_end' => 'required|date|after:evaluation_period_start',
            'technical_skills' => 'required|numeric|min:1|max:5',
            'communication_skills' => 'required|numeric|min:1|max:5',
            'teamwork' => 'required|numeric|min:1|max:5',
            'leadership' => 'required|numeric|min:1|max:5',
            'punctuality' => 'required|numeric|min:1|max:5',
            'goals_achieved' => 'nullable|string',
            'areas_for_improvement' => 'nullable|string',
            'comments' => 'nullable|string',
            'status' => 'required|in:draft,completed,approved'
        ]);

        $performanceEvaluation->update($validated);
        $performanceEvaluation->load(['employee', 'evaluator']);

        return response()->json([
            'success' => true,
            'message' => 'Performance evaluation updated successfully',
            'data' => $performanceEvaluation
        ]);
    }

    public function destroy(PerformanceEvaluation $performanceEvaluation): JsonResponse
    {
        if ($performanceEvaluation->status === 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete approved performance evaluation.',
            ], 422);
        }

        $performanceEvaluation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Performance evaluation deleted successfully'
        ]);
    }

    public function approve(PerformanceEvaluation $performanceEvaluation): JsonResponse
    {
        if ($performanceEvaluation->status === 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Performance evaluation is already approved.',
            ], 422);
        }

        $performanceEvaluation->update(['status' => 'approved']);

        return response()->json([
            'success' => true,
            'message' => 'Performance evaluation approved successfully',
            'data' => $performanceEvaluation
        ]);
    }
}
