<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::latest()->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $departments = \App\Models\Employee::select('department')
            ->whereNotNull('department')
            ->distinct()
            ->pluck('department')
            ->filter()
            ->values();

        return view('employees.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'department' => 'nullable|required_without:new_department',
            'new_department' => 'nullable|required_without:department',
        ]);

        $department = $request->input('new_department') ?: $request->input('department');

        Employee::create([
            'name' => $request->input('name'),
            'position' => $request->input('position'),
            'department' => $department,
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Data karyawan berhasil ditambahkan');
    }

    public function edit(Employee $employee)
    {
        $departments = \App\Models\Employee::select('department')
            ->whereNotNull('department')
            ->distinct()
            ->pluck('department')
            ->filter()
            ->values();

        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'department' => 'nullable|required_without:new_department',
            'new_department' => 'nullable|required_without:department',
        ]);

        $department = $request->input('new_department') ?: $request->input('department');

        $employee->update([
            'name' => $request->input('name'),
            'position' => $request->input('position'),
            'department' => $department,
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Data berhasil dihapus');
    }
}