<?php

namespace App\Http\Controllers\Absensi\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = $this->getSettings();
        $totalEmployees = Employee::ownedBy(auth()->id())->count();
        $totalAttendances = \App\Models\Attendance::ownedBy(auth()->id())->count();
        $storageUsed = $this->getStorageUsed();
        return view('absensi.admin.settings', compact('settings', 'totalEmployees', 'totalAttendances', 'storageUsed'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'app_name' => 'required|string|max:255',
            'timezone' => 'required|string|max:50',
            'weekend_days' => 'required|string',
            'late_threshold' => 'required|integer|min:0|max:240',
            'auto_archive_months' => 'required|integer|min:0|max:60',
        ]);

        $path = storage_path('app/settings.json');
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    private function getSettings()
    {
        $path = storage_path('app/settings.json');
        $defaults = [
            'app_name' => 'Absensi',
            'timezone' => 'Asia/Jakarta',
            'weekend_days' => 'Saturday,Sunday',
            'late_threshold' => 60,
            'auto_archive_months' => 12,
        ];

        if (file_exists($path)) {
            $saved = json_decode(file_get_contents($path), true);
            if (is_array($saved)) {
                return array_merge($defaults, $saved);
            }
        }

        return $defaults;
    }

    private function getStorageUsed()
    {
        $path = storage_path('app/public/attendance');
        if (!is_dir($path)) return '0 KB';

        $size = 0;
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path));
        foreach ($files as $file) {
            if ($file->isFile()) {
                $size += $file->getSize();
            }
        }

        if ($size < 1024) return round($size) . ' KB';
        if ($size < 1048576) return round($size / 1024, 1) . ' KB';
        return round($size / 1048576, 1) . ' MB';
    }
}
