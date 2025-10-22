<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    // Display the list of all employees
 // Find this function in EmployeeController.php
    public function index(Request $request)
    {
        // Start a query to get employees
        $query = Employee::query();

        // Handle the search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where(function ($q) use ($searchTerm) {
                // Search by first name, last name, or department
                $q->where('first_name', 'like', "%{$searchTerm}%")
                  ->orWhere('last_name', 'like', "%{$searchTerm}%")
                  ->orWhere('department', 'like', "%{$searchTerm}%");
            });
        }

        // Get the employees, newest first, and paginate them (10 per page)
        $employees = $query->latest()->paginate(10);

        // For each employee, find their attendance status for today
        foreach ($employees as $employee) {
            $today_attendance = $employee->attendances()->whereDate('date', today())->first();
            $employee->status_today = $today_attendance ? $today_attendance->status : 'Absent';
        }

        // Send the employee data to the view
        return view('employees.index', compact('employees'));
    }

    // Show the form to register a new employee
    public function create()
    {
        return view('employees.create');
    }

    // Store the new employee in the database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'face_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('face_picture')) {
            $validated['face_picture'] = $request->file('face_picture')->store('employee_pictures', 'public');
        }

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Employee registered successfully.');
    }

    // Show the employee details and their attendance history
    // Find this function in EmployeeController.php and replace it
    public function show(Employee $employee)
    {
        // Get all attendance records for this employee, newest first
        $attendances = $employee->attendances()->orderBy('date', 'desc')->paginate(9); // 9 records to fit a 3x3 grid

        // Calculate total present days
        $totalPresent = $employee->attendances()->whereIn('status', ['Present', 'Late'])->count();

        // Calculate total hours worked
        $totalMinutes = 0;
        foreach ($employee->attendances as $attendance) {
            if ($attendance->check_in_time && $attendance->check_out_time) {
                $checkIn = \Carbon\Carbon::parse($attendance->check_in_time);
                $checkOut = \Carbon\Carbon::parse($attendance->check_out_time);
                $totalMinutes += $checkOut->diffInMinutes($checkIn);
            }
        }
        // Format total hours for display (e.g., 64:40:40)
        $totalHoursFormatted = sprintf(
            '%02d:%02d:%02d',
            floor($totalMinutes / 60), // Hours
            $totalMinutes % 60,       // Minutes
            0                         // Seconds (optional)
        );

        // Get today's status
        $statusToday = $employee->attendances()->whereDate('date', today())->first()?->status ?? 'Absent';

        // Send all the data to the view
        return view('employees.details', compact('employee', 'attendances', 'totalPresent', 'totalHoursFormatted', 'statusToday'));
    }
}