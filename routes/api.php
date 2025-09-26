<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\PositionController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\SalaryController;
use App\Http\Controllers\Api\PerformanceEvaluationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API v1 routes
Route::prefix('v1')->group(function () {
    
    // Department routes
    Route::apiResource('departments', DepartmentController::class);
    Route::get('departments/{department}/statistics', [DepartmentController::class, 'statistics']);
    
    // Position routes
    Route::apiResource('positions', PositionController::class);
    
    // Employee routes
    Route::apiResource('employees', EmployeeController::class);
    Route::get('employees/{employee}/dashboard', [EmployeeController::class, 'dashboard']);
    
    // Attendance routes
    Route::apiResource('attendance', AttendanceController::class);
    Route::post('attendance/check-in', [AttendanceController::class, 'checkIn']);
    Route::post('attendance/check-out', [AttendanceController::class, 'checkOut']);
    
    // Salary routes
    Route::apiResource('salaries', SalaryController::class);
    Route::patch('salaries/{salary}/mark-as-paid', [SalaryController::class, 'markAsPaid']);
    
    // Performance Evaluation routes
    Route::apiResource('performance-evaluations', PerformanceEvaluationController::class);
    Route::patch('performance-evaluations/{performanceEvaluation}/approve', [PerformanceEvaluationController::class, 'approve']);
    
    // Additional utility routes
    Route::get('employees/{employee}/attendance', function (Request $request, \App\Models\Employee $employee) {
        $query = $employee->attendance();
        
        if ($request->has('month') && $request->has('year')) {
            $query->whereYear('date', $request->year)
                  ->whereMonth('date', $request->month);
        }
        
        $attendance = $query->orderBy('date', 'desc')->paginate(31);
        
        return response()->json([
            'success' => true,
            'message' => 'Employee attendance retrieved successfully',
            'data' => $attendance
        ]);
    });
    
    Route::get('employees/{employee}/salaries', function (Request $request, \App\Models\Employee $employee) {
        $salaries = $employee->salaries()
                            ->orderBy('pay_period_start', 'desc')
                            ->paginate($request->get('per_page', 10));
        
        return response()->json([
            'success' => true,
            'message' => 'Employee salaries retrieved successfully',
            'data' => $salaries
        ]);
    });
    
    Route::get('employees/{employee}/evaluations', function (Request $request, \App\Models\Employee $employee) {
        $evaluations = $employee->evaluations()
                               ->with('evaluator')
                               ->orderBy('evaluation_period_start', 'desc')
                               ->paginate($request->get('per_page', 10));
        
        return response()->json([
            'success' => true,
            'message' => 'Employee evaluations retrieved successfully',
            'data' => $evaluations
        ]);
    });
    
    // Department employees
    Route::get('departments/{department}/employees', function (Request $request, \App\Models\Department $department) {
        $employees = $department->employees()
                               ->with(['position'])
                               ->when($request->status, function ($query, $status) {
                                   $query->where('status', $status);
                               })
                               ->paginate($request->get('per_page', 15));
        
        return response()->json([
            'success' => true,
            'message' => 'Department employees retrieved successfully',
            'data' => $employees
        ]);
    });
    
    // Department positions
    Route::get('departments/{department}/positions', function (Request $request, \App\Models\Department $department) {
        $positions = $department->positions()
                               ->with(['employees'])
                               ->paginate($request->get('per_page', 15));
        
        return response()->json([
            'success' => true,
            'message' => 'Department positions retrieved successfully',
            'data' => $positions
        ]);
    });
    
    // Position employees
    Route::get('positions/{position}/employees', function (Request $request, \App\Models\Position $position) {
        $employees = $position->employees()
                             ->with(['department'])
                             ->when($request->status, function ($query, $status) {
                                 $query->where('status', $status);
                             })
                             ->paginate($request->get('per_page', 15));
        
        return response()->json([
            'success' => true,
            'message' => 'Position employees retrieved successfully',
            'data' => $employees
        ]);
    });
    
    // Dashboard/Statistics routes
    Route::get('dashboard', function () {
        $stats = [
            'total_employees' => \App\Models\Employee::count(),
            'active_employees' => \App\Models\Employee::where('status', 'active')->count(),
            'total_departments' => \App\Models\Department::count(),
            'total_positions' => \App\Models\Position::count(),
            'total_attendance_today' => \App\Models\Attendance::whereDate('date', today())->count(),
            'pending_salaries' => \App\Models\Salary::where('status', 'pending')->count(),
            'pending_evaluations' => \App\Models\PerformanceEvaluation::where('status', 'draft')->count(),
            'average_salary' => \App\Models\Employee::where('status', 'active')->avg('salary'),
            'recent_hires' => \App\Models\Employee::where('hire_date', '>=', now()->subDays(30))->count(),
        ];
        
        return response()->json([
            'success' => true,
            'message' => 'Dashboard statistics retrieved successfully',
            'data' => $stats
        ]);
    });
    
});