<?php

namespace App\Http\Controllers\Absensi\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::ownedBy(auth()->id())->withCount('attendances')
            ->orderBy('name')
            ->paginate(20);
        return view('absensi.admin.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('absensi.admin.employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['created_by'] = auth()->id();
        Employee::create($validated);

        return redirect()->route('absensi.admin.employees.index')
            ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(Employee $employee)
    {
        return view('absensi.admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        if ($employee->created_by !== auth()->id()) {
            abort(403);
        }
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:employees,name,' . $employee->id,
            'position' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $employee->update($validated);

        return redirect()->route('absensi.admin.employees.index')
            ->with('success', 'Karyawan berhasil diperbarui.');
    }

    public function attendance(Employee $employee)
    {
        if ($employee->created_by !== auth()->id()) {
            abort(403);
        }
        return $employee->attendances()
            ->orderBy('date', 'desc')
            ->orderBy('time_in', 'desc')
            ->get(['date', 'time_in', 'photo', 'status']);
    }

    public function destroy(Employee $employee)
    {
        if ($employee->created_by !== auth()->id()) {
            abort(403);
        }
        foreach ($employee->attendances as $attendance) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($attendance->photo);
        }
        $employee->attendances()->delete();
        $employee->delete();

        return redirect()->route('absensi.admin.employees.index')
            ->with('success', 'Karyawan berhasil dihapus.');
    }
}
