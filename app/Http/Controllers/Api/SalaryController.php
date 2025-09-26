<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Salary;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SalaryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Salary::with(['employee.department', 'employee.position']);

        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('period_from') && $request->has('period_to')) {
            $query->whereBetween('pay_period_start', [$request->period_from, $request->period_to]);
        }

        $salaries = $query->orderBy('pay_period_start', 'desc')->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'message' => 'Salary records retrieved successfully',
            'data' => $salaries
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'pay_period_start' => 'required|date',
            'pay_period_end' => 'required|date|after:pay_period_start',
            'basic_salary' => 'required|numeric|min:0',
            'overtime_pay' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'payment_date' => 'nullable|date',
            'payment_method' => 'required|in:bank_transfer,cash,check',
            'status' => 'required|in:pending,paid,cancelled'
        ]);

        // Check for overlapping pay periods
        $overlapping = Salary::where('employee_id', $validated['employee_id'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('pay_period_start', [$validated['pay_period_start'], $validated['pay_period_end']])
                      ->orWhereBetween('pay_period_end', [$validated['pay_period_start'], $validated['pay_period_end']])
                      ->orWhere(function ($query) use ($validated) {
                          $query->where('pay_period_start', '<=', $validated['pay_period_start'])
                                ->where('pay_period_end', '>=', $validated['pay_period_end']);
                      });
            })->exists();

        if ($overlapping) {
            return response()->json([
                'success' => false,
                'message' => 'Salary period overlaps with existing record.',
            ], 422);
        }

        $salary = Salary::create($validated);
        $salary->load(['employee']);

        return response()->json([
            'success' => true,
            'message' => 'Salary record created successfully',
            'data' => $salary
        ], 201);
    }

    public function show(Salary $salary): JsonResponse
    {
        $salary->load(['employee.department', 'employee.position']);

        return response()->json([
            'success' => true,
            'message' => 'Salary record retrieved successfully',
            'data' => $salary
        ]);
    }

    public function update(Request $request, Salary $salary): JsonResponse
    {
        $validated = $request->validate([
            'pay_period_start' => 'required|date',
            'pay_period_end' => 'required|date|after:pay_period_start',
            'basic_salary' => 'required|numeric|min:0',
            'overtime_pay' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'payment_date' => 'nullable|date',
            'payment_method' => 'required|in:bank_transfer,cash,check',
            'status' => 'required|in:pending,paid,cancelled'
        ]);

        $salary->update($validated);
        $salary->load(['employee']);

        return response()->json([
            'success' => true,
            'message' => 'Salary record updated successfully',
            'data' => $salary
        ]);
    }

    public function destroy(Salary $salary): JsonResponse
    {
        if ($salary->status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete paid salary record.',
            ], 422);
        }

        $salary->delete();

        return response()->json([
            'success' => true,
            'message' => 'Salary record deleted successfully'
        ]);
    }

    public function markAsPaid(Salary $salary): JsonResponse
    {
        if ($salary->status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Salary is already marked as paid.',
            ], 422);
        }

        $salary->update([
            'status' => 'paid',
            'payment_date' => now()->format('Y-m-d')
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Salary marked as paid successfully',
            'data' => $salary
        ]);
    }
}
