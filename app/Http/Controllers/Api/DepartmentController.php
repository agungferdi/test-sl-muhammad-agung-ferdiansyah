<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    /**
     * Display a listing of departments with optional filtering
     */
    public function index(Request $request): JsonResponse
    {
        $query = Department::with(['headEmployee', 'employees', 'positions']);

        // Filter by name if provided
        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Filter by budget range if provided
        if ($request->has('min_budget')) {
            $query->where('budget', '>=', $request->min_budget);
        }
        if ($request->has('max_budget')) {
            $query->where('budget', '<=', $request->max_budget);
        }

        $departments = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'message' => 'Departments retrieved successfully',
            'data' => $departments
        ]);
    }

    /**
     * Store a newly created department
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'description' => 'nullable|string',
            'budget' => 'nullable|numeric|min:0',
            'head_employee_id' => 'nullable|exists:employees,id'
        ]);

        $department = Department::create($validated);
        $department->load(['headEmployee', 'employees', 'positions']);

        return response()->json([
            'success' => true,
            'message' => 'Department created successfully',
            'data' => $department
        ], 201);
    }

    /**
     * Display the specified department
     */
    public function show(Department $department): JsonResponse
    {
        $department->load([
            'headEmployee',
            'employees.position',
            'positions.employees'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Department retrieved successfully',
            'data' => $department
        ]);
    }

    /**
     * Update the specified department
     */
    public function update(Request $request, Department $department): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('departments')->ignore($department->id)],
            'description' => 'nullable|string',
            'budget' => 'nullable|numeric|min:0',
            'head_employee_id' => 'nullable|exists:employees,id'
        ]);

        $department->update($validated);
        $department->load(['headEmployee', 'employees', 'positions']);

        return response()->json([
            'success' => true,
            'message' => 'Department updated successfully',
            'data' => $department
        ]);
    }

    /**
     * Remove the specified department
     */
    public function destroy(Department $department): JsonResponse
    {
        // Check if department has employees
        if ($department->employees()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete department that has employees. Please reassign employees first.',
            ], 422);
        }

        // Check if department has positions
        if ($department->positions()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete department that has positions. Please delete positions first.',
            ], 422);
        }

        $department->delete();

        return response()->json([
            'success' => true,
            'message' => 'Department deleted successfully'
        ]);
    }

    /**
     * Get department statistics
     */
    public function statistics(Department $department): JsonResponse
    {
        $stats = [
            'total_employees' => $department->employees()->count(),
            'active_employees' => $department->employees()->where('status', 'active')->count(),
            'total_positions' => $department->positions()->count(),
            'average_salary' => $department->employees()->avg('salary'),
            'budget_utilization' => $department->budget ? 
                ($department->employees()->sum('salary') * 12) / $department->budget * 100 : null
        ];

        return response()->json([
            'success' => true,
            'message' => 'Department statistics retrieved successfully',
            'data' => $stats
        ]);
    }
}
