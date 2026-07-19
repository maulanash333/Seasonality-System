<?php

namespace App\Http\Controllers\Absensi\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $stats = [
            'total_employees' => Employee::ownedBy($userId)->count(),
            'active_employees' => Employee::ownedBy($userId)->where('is_active', true)->count(),
            'today_attendance' => Attendance::ownedBy($userId)->whereDate('date', today())->count(),
            'this_month' => Attendance::ownedBy($userId)->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->count(),
        ];

        // Today's attendance with details
        $todayAttendances = Attendance::ownedBy($userId)->with('employee')
            ->whereDate('date', today())
            ->orderBy('time_in')
            ->get();

        // All employees with today's status
        $employees = Employee::ownedBy($userId)->withCount('attendances')
            ->orderBy('name')
            ->get()
            ->map(function ($emp) use ($todayAttendances) {
                $today = $todayAttendances->firstWhere('employee_id', $emp->id);
                $emp->today_status = $today ? 'present' : 'absent';
                $emp->today_time_in = $today ? $today->time_in : null;
                $emp->today_photo = $today ? $today->photo : null;
                return $emp;
            });

        // Monthly trend data (last 6 months)
        $monthlyTrend = collect();
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = Attendance::ownedBy($userId)->whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->count();
            $monthlyTrend->push([
                'month' => $date->translatedFormat('M'),
                'year' => $date->year,
                'count' => $count,
            ]);
        }

        $recent = Attendance::ownedBy($userId)->with('employee')
            ->latest()
            ->take(10)
            ->get();

        return view('absensi.admin.dashboard', compact(
            'stats', 'employees', 'todayAttendances', 'monthlyTrend', 'recent'
        ));
    }
}
