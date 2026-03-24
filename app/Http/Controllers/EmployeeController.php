<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    // READ - Get all employees
    public function index() {
        return response()->json(Employee::all());
    }

    // CREATE - Add new employee
    public function store(Request $request) {
        $validated = $request->validate([
            'name'       => 'required|string',
            'position'   => 'required|string',
            'department' => 'required|string',
            'salary'     => 'required|numeric',
        ]);

        $count = Employee::count() + 1;
        $validated['employee_id'] = 'EMP-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        return response()->json(Employee::create($validated), 201);
    }

    // READ ONE - Get single employee
    public function show(Employee $employee) {
        return response()->json($employee);
    }

    // UPDATE - Edit employee
    public function update(Request $request, Employee $employee) {
        $employee->update($request->validate([
            'name'       => 'string',
            'position'   => 'string',
            'department' => 'string',
            'salary'     => 'numeric',
        ]));
        return response()->json($employee);
    }

    // DELETE - Remove employee
    public function destroy(Employee $employee) {
        $employee->delete();
        return response()->json(['message' => 'Employee deleted successfully!']);
    }
}