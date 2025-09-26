<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees with filtering and search
     */
    public function index(Request $request): JsonResponse
    {
        $query = Employee::with(['department', 'position']);

        // Search by name or employee number
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by department
        if ($request->has('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Filter by position
        if ($request->has('position_id')) {
            $query->where('position_id', $request->position_id);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by salary range
        if ($request->has('min_salary')) {
            $query->where('salary', '>=', $request->min_salary);
        }
        if ($request->has('max_salary')) {
            $query->where('salary', '<=', $request->max_salary);
        }

        // Sort by specified column
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $employees = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'message' => 'Employees retrieved successfully',
            'data' => $employees
        ]);
    }

    /**
     * Store a newly created employee
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_number' => 'required|string|max:255|unique:employees,employee_number',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'hire_date' => 'required|date|before_or_equal:today',
            'department_id' => 'required|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'salary' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive,terminated',
            'address' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20'
        ]);

        // Validate position belongs to department
        $position = \App\Models\Position::find($validated['position_id']);
        if ($position->department_id != $validated['department_id']) {
            return response()->json([
                'success' => false,
                'message' => 'Selected position does not belong to the selected department',
            ], 422);
        }

        // Validate salary is within position range
        if (!$position->isValidSalary($validated['salary'])) {
            return response()->json([
                'success' => false,
                'message' => 'Salary is not within the position\'s salary range',
            ], 422);
        }

        $employee = Employee::create($validated);
        $employee->load(['department', 'position']);

        return response()->json([
            'success' => true,
            'message' => 'Employee created successfully',
            'data' => $employee
        ], 201);
    }

    /**
     * Display the specified employee
     */
    public function show(Employee $employee): JsonResponse
    {
        $employee->load([
            'department',
            'position',
            'attendance' => function($query) {
                $query->latest()->limit(10);
            },
            'salaries' => function($query) {
                $query->latest()->limit(5);
            },
            'evaluations' => function($query) {
                $query->with('evaluator')->latest()->limit(3);
            }
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Employee retrieved successfully',
            'data' => $employee
        ]);
    }

    /**
     * Update the specified employee
     */
    public function update(Request $request, Employee $employee): JsonResponse
    {
        $validated = $request->validate([
            'employee_number' => ['required', 'string', 'max:255', Rule::unique('employees')->ignore($employee->id)],
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('employees')->ignore($employee->id)],
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'hire_date' => 'required|date|before_or_equal:today',
            'department_id' => 'required|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'salary' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive,terminated',
            'address' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20'
        ]);

        // Validate position belongs to department
        $position = \App\Models\Position::find($validated['position_id']);
        if ($position->department_id != $validated['department_id']) {
            return response()->json([
                'success' => false,
                'message' => 'Selected position does not belong to the selected department',
            ], 422);
        }

        // Validate salary is within position range
        if (!$position->isValidSalary($validated['salary'])) {
            return response()->json([
                'success' => false,
                'message' => 'Salary is not within the position\'s salary range',
            ], 422);
        }

        $employee->update($validated);
        $employee->load(['department', 'position']);

        return response()->json([
            'success' => true,
            'message' => 'Employee updated successfully',
            'data' => $employee
        ]);
    }

    /**
     * Remove the specified employee
     */
    public function destroy(Employee $employee): JsonResponse
    {
        // Check if employee is a department head
        if ($employee->headedDepartment) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete employee who is a department head. Please assign a new department head first.',
            ], 422);
        }

        // Check if employee has conducted evaluations
        if ($employee->conductedEvaluations()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete employee who has conducted performance evaluations.',
            ], 422);
        }

        // Instead of hard delete, set status to terminated
        $employee->update(['status' => 'terminated']);

        return response()->json([
            'success' => true,
            'message' => 'Employee status set to terminated successfully'
        ]);
    }

    /**
     * Get employee dashboard data
     */
    public function dashboard(Employee $employee): JsonResponse
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        $data = [
            'employee' => $employee->load(['department', 'position']),
            'attendance_summary' => [
                'this_month' => $employee->attendance()
                    ->whereYear('date', $currentYear)
                    ->whereMonth('date', $currentMonth)
                    ->count(),
                'present_days' => $employee->attendance()
                    ->whereYear('date', $currentYear)
                    ->whereMonth('date', $currentMonth)
                    ->where('status', 'present')
                    ->count(),
                'total_hours' => $employee->attendance()
                    ->whereYear('date', $currentYear)
                    ->whereMonth('date', $currentMonth)
                    ->sum('total_hours'),
                'overtime_hours' => $employee->attendance()
                    ->whereYear('date', $currentYear)
                    ->whereMonth('date', $currentMonth)
                    ->sum('overtime_hours')
            ],
            'latest_salary' => $employee->salaries()->latest()->first(),
            'recent_evaluations' => $employee->evaluations()
                ->with('evaluator')
                ->latest()
                ->limit(3)
                ->get(),
            'years_of_service' => $employee->years_of_service
        ];

        return response()->json([
            'success' => true,
            'message' => 'Employee dashboard data retrieved successfully',
            'data' => $data
        ]);
    }
}
