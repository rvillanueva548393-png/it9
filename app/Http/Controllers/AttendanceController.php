<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // Logic for employee check-in
    public function checkIn(Employee $employee)
    {
        $officeStartTime = '09:00:00'; // Set your company's official start time
        $today = now()->toDateString();

        // Check if the employee has already checked in today
        $existingAttendance = Attendance::where('employee_id', $employee->id)->where('date', $today)->first();

        if ($existingAttendance) {
            return back()->with('error', 'Already checked in for today.');
        }

        // Determine if the employee is late
        $status = now()->toTimeString() > $officeStartTime ? 'Late' : 'Present';

        Attendance::create([
            'employee_id' => $employee->id,
            'date' => $today,
            'check_in_time' => now()->toTimeString(),
            'status' => $status,
        ]);

        return back()->with('success', 'Check-in successful.');
    }

    // Logic for employee check-out
    public function checkOut(Employee $employee)
    {
        $today = now()->toDateString();
        $attendance = Attendance::where('employee_id', $employee->id)->where('date', $today)->first();

        // Check if there is a check-in record
        if (!$attendance) {
            return back()->with('error', 'No check-in record found for today.');
        }

        // Check if already checked out
        if ($attendance->check_out_time) {
            return back()->with('error', 'Already checked out for today.');
        }

        // Update the check-out time
        $attendance->update(['check_out_time' => now()->toTimeString()]);

        return back()->with('success', 'Check-out successful.');
    }
    // Add this entire function to AttendanceController.php
    public function logs()
    {
        // Get all attendance records for today's date
        // 'with('employee')' efficiently loads the employee's name for each record
        $attendances = Attendance::with('employee')
            ->whereDate('date', today())
            ->latest('check_in_time') // Show the most recent check-ins first
            ->get();

        // Send the data to the new logs view
        return view('attendance.logs', compact('attendances'));
    }
}