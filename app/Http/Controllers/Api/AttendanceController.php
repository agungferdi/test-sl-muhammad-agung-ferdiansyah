<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AttendanceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Attendance::with(['employee']);

        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->has('date_from') && $request->has('date_to')) {
            $query->whereBetween('date', [$request->date_from, $request->date_to]);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $attendance = $query->orderBy('date', 'desc')->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'message' => 'Attendance records retrieved successfully',
            'data' => $attendance
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i|after:break_start',
            'status' => 'required|in:present,absent,late,sick_leave,vacation',
            'notes' => 'nullable|string'
        ]);

        // Check for duplicate attendance record
        $exists = Attendance::where('employee_id', $validated['employee_id'])
                            ->where('date', $validated['date'])
                            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Attendance record already exists for this employee on this date.',
            ], 422);
        }

        $attendance = Attendance::create($validated);
        $attendance->load(['employee']);

        return response()->json([
            'success' => true,
            'message' => 'Attendance record created successfully',
            'data' => $attendance
        ], 201);
    }

    public function show(Attendance $attendance): JsonResponse
    {
        $attendance->load(['employee.department', 'employee.position']);

        return response()->json([
            'success' => true,
            'message' => 'Attendance record retrieved successfully',
            'data' => $attendance
        ]);
    }

    public function update(Request $request, Attendance $attendance): JsonResponse
    {
        $validated = $request->validate([
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i|after:break_start',
            'status' => 'required|in:present,absent,late,sick_leave,vacation',
            'notes' => 'nullable|string'
        ]);

        $attendance->update($validated);
        $attendance->load(['employee']);

        return response()->json([
            'success' => true,
            'message' => 'Attendance record updated successfully',
            'data' => $attendance
        ]);
    }

    public function destroy(Attendance $attendance): JsonResponse
    {
        $attendance->delete();

        return response()->json([
            'success' => true,
            'message' => 'Attendance record deleted successfully'
        ]);
    }

    public function checkIn(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'check_in' => 'nullable|date_format:H:i'
        ]);

        $today = now()->format('Y-m-d');
        $checkInTime = $validated['check_in'] ?? now()->format('H:i');

        $attendance = Attendance::updateOrCreate(
            [
                'employee_id' => $validated['employee_id'],
                'date' => $today
            ],
            [
                'check_in' => $checkInTime,
                'status' => 'present'
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Check-in recorded successfully',
            'data' => $attendance
        ]);
    }

    public function checkOut(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'check_out' => 'nullable|date_format:H:i'
        ]);

        $today = now()->format('Y-m-d');
        $checkOutTime = $validated['check_out'] ?? now()->format('H:i');

        $attendance = Attendance::where('employee_id', $validated['employee_id'])
                                ->where('date', $today)
                                ->first();

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'No check-in record found for today.',
            ], 422);
        }

        $attendance->update(['check_out' => $checkOutTime]);

        return response()->json([
            'success' => true,
            'message' => 'Check-out recorded successfully',
            'data' => $attendance
        ]);
    }
}
