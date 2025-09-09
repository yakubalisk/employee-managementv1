<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['transfers', 'promotions', 'dependents']);
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('emp_code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }
        
        $employees = $query->paginate(15);
        
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'emp_code' => 'required|unique:employees',
            'emp_id' => 'required|integer',
            'salutation' => 'nullable|string',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:MALE,FEMALE,OTHER',
            'category' => 'required|in:OBC,SC,ST,GENERAL',
            'education' => 'nullable|string',
            'mobile' => 'nullable|string|max:15',
            'email' => 'nullable|email',
            'nic_email' => 'nullable|email',
            'date_of_appointment' => 'required|date',
            'designation_at_appointment' => 'required|string',
            'designation_at_present' => 'required|string',
            'present_posting' => 'required|string',
            'residential_address' => 'nullable|string',
            'date_of_birth' => 'required|date',
            'date_of_retirement' => 'nullable|date',
            'home_town' => 'nullable|string',
            'status' => 'required|in:EXISTING,RETIRED,TRANSFERRED,TERMINATED',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('employee_photos', 'public');
        }

        Employee::create($validated);
        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['transfers', 'promotions', 'financialUpgradations', 'dependents']);
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'emp_code' => 'required|unique:employees,emp_code,' . $employee->id,
            'emp_id' => 'required|integer',
            'salutation' => 'nullable|string',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:MALE,FEMALE,OTHER',
            'category' => 'required|in:OBC,SC,ST,GENERAL',
            'education' => 'nullable|string',
            'mobile' => 'nullable|string|max:15',
            'email' => 'nullable|email',
            'nic_email' => 'nullable|email',
            'date_of_appointment' => 'required|date',
            'designation_at_appointment' => 'required|string',
            'designation_at_present' => 'required|string',
            'present_posting' => 'required|string',
            'residential_address' => 'nullable|string',
            'date_of_birth' => 'required|date',
            'date_of_retirement' => 'nullable|date',
            'home_town' => 'nullable|string',
            'status' => 'required|in:EXISTING,RETIRED,TRANSFERRED,TERMINATED',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }
            $validated['photo'] = $request->file('photo')->store('employee_photos', 'public');
        }

        $employee->update($validated);
        return redirect()->route('employees.show', $employee)->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }

    public function report()
    {
        $employees = Employee::with(['transfers', 'promotions', 'dependents'])->get();
        $averageAge = $employees->avg(fn($emp) => $emp->getCurrentAge());
        $totalPromotions = Promotion::count();
        $promotionsThisYear = Promotion::whereYear('promotion_date', date('Y'))->count();
        
        return view('employees.report', compact('employees', 'averageAge', 'totalPromotions', 'promotionsThisYear'));
    }
}