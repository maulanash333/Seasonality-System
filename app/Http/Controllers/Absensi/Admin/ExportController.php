<?php

namespace App\Http\Controllers\Absensi\Admin;

use App\Http\Controllers\Controller;
use App\Exports\AttendanceExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function excel(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);
        $userId = auth()->id();

        return Excel::download(
            new AttendanceExport($month, $year, $userId),
            "absensi_{$month}_{$year}.xlsx"
        );
    }

    public function csv(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);
        $userId = auth()->id();

        return Excel::download(
            new AttendanceExport($month, $year, $userId),
            "absensi_{$month}_{$year}.csv",
            \Maatwebsite\Excel\Excel::CSV
        );
    }
}
