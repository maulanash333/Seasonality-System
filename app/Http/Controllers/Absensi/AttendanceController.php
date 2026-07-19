<?php

namespace App\Http\Controllers\Absensi;

use App\Models\Attendance;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    public function create()
    {
        return view('absensi.attendance.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'required|string',
        ]);

        $employee = Employee::firstOrCreate(
            ['name' => trim($validated['name'])],
            ['position' => null, 'is_active' => true, 'created_by' => auth()->id() ?: null]
        );

        $today = now()->toDateString();
        $existing = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        if ($existing) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Anda sudah melakukan absensi hari ini.']);
            }
            return back()->with('error', 'Anda sudah melakukan absensi hari ini.');
        }

        $imageData = $validated['photo'];
        if (str_starts_with($imageData, 'data:image')) {
            $imageData = substr($imageData, strpos($imageData, ',') + 1);
        }
        $imageData = base64_decode($imageData);

        $now = now();
        $filename = 'attendance/' . $employee->id . '/' . $today . '_' . $now->format('His') . '.jpg';
        Storage::disk('public')->put($filename, $imageData);

        Attendance::create([
            'employee_id' => $employee->id,
            'date' => $today,
            'time_in' => $now->format('H:i:s'),
            'photo' => $filename,
            'status' => 'present',
            'created_by' => $employee->created_by ?: auth()->id() ?: null,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Absensi berhasil! Selamat bekerja.']);
        }

        return back()->with('success', 'Absensi berhasil! Selamat bekerja.');
    }
}
