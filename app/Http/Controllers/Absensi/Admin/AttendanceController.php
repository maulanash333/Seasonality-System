<?php

namespace App\Http\Controllers\Absensi\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $employees = Employee::ownedBy($userId)->where('is_active', true)->orderBy('name')->get();
        $attendances = Attendance::ownedBy($userId)->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get()
            ->groupBy('employee_id');

        $daysInMonth = now()->setYear($year)->setMonth($month)->daysInMonth;

        return view('absensi.admin.attendance.index', compact(
            'employees', 'attendances', 'month', 'year', 'daysInMonth'
        ));
    }

    public function data(Request $request)
    {
        $userId = auth()->id();
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $employees = Employee::ownedBy($userId)->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn($e) => ['id' => $e->id, 'name' => $e->name]);

        $attendances = Attendance::ownedBy($userId)->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get(['id', 'employee_id', 'date', 'time_in', 'photo']);

        $daysInMonth = now()->setYear($year)->setMonth($month)->daysInMonth;

        return response()->json([
            'employees' => $employees,
            'attendances' => $attendances,
            'daysInMonth' => $daysInMonth,
            'month' => (int) $month,
            'year' => (int) $year,
            'monthName' => \Carbon\Carbon::create($year, $month)->translatedFormat('F'),
        ]);
    }
}
