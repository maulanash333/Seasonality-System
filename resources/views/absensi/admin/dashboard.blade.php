@extends('layouts.executive')
@section('title', 'Absensi | Seasonality System')
@section('page-title', 'Attendance')

@section('content')
{{-- Stat Cards --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar bg-primary"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Total Karyawan</p>
        <p class="font-display-lg text-3xl text-primary font-bold">{{ $stats['total_employees'] }}</p>
        <p class="text-xs text-on-surface-variant mt-1">{{ $stats['active_employees'] }} aktif</p>
    </div>
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar bg-success" style="background:#2ecc71"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Absensi Hari Ini</p>
        <p class="font-display-lg text-3xl font-bold" style="color:#2ecc71">{{ $stats['today_attendance'] }}</p>
        <p class="text-xs text-on-surface-variant mt-1">dari {{ $stats['active_employees'] }} karyawan</p>
    </div>
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar" style="background:#3498db"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Absensi Bulan Ini</p>
        <p class="font-display-lg text-3xl font-bold" style="color:#3498db">{{ $stats['this_month'] }}</p>
        <p class="text-xs text-on-surface-variant mt-1">total kehadiran</p>
    </div>
    <div class="bg-surface border executive-border p-6 relative overflow-hidden">
        <div class="status-bar" style="background:#f39c12"></div>
        <p class="font-label-caps text-xs text-on-surface-variant uppercase tracking-widest mb-1">Efektivitas Hari Ini</p>
        <p class="font-display-lg text-3xl font-bold" style="color:#f39c12">{{ $stats['active_employees'] > 0 ? round(($stats['today_attendance'] / $stats['active_employees']) * 100) : 0 }}%</p>
    </div>
</div>

{{-- Hari Ini --}}
<div class="bg-surface border executive-border p-6 mb-8">
    <h3 class="font-headline-sm text-headline-sm text-primary mb-4">Absensi Hari Ini</h3>
    @if(count($todayAttendances) > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-outline-variant">
                    <th class="py-3 font-label-caps text-xs text-secondary uppercase">Nama</th>
                    <th class="py-3 font-label-caps text-xs text-secondary uppercase">Jam</th>
                    <th class="py-3 font-label-caps text-xs text-secondary uppercase">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($todayAttendances as $a)
                <tr class="border-b border-outline-variant hover:bg-surface-container-low transition-colors">
                    <td class="py-3 text-sm text-primary font-medium">{{ $a->employee->name }}</td>
                    <td class="py-3 text-sm text-on-surface-variant">{{ $a->time_in }}</td>
                    <td class="py-3"><span class="bg-success/10 text-success px-2 py-1 font-label-caps text-xs" style="background:#e8f8ef;color:#1a8a4a">Present</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p class="text-on-surface-variant text-sm">Belum ada absensi hari ini.</p>
    @endif
</div>

{{-- Quick Actions --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <a href="{{ route('absensi.admin.employees.index') }}" class="bg-surface border executive-border p-6 no-underline hover-card transition-all duration-300 group">
        <span class="material-symbols-outlined text-3xl text-primary-container mb-4">groups</span>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Kelola Karyawan</h3>
        <p class="text-body-sm text-on-surface-variant">Tambah, edit, atau hapus data karyawan</p>
        <span class="font-label-caps text-primary text-sm tracking-wider mt-4 inline-block group-hover:ml-2 transition-all">KELOLA →</span>
    </a>
    <a href="{{ route('absensi.admin.attendance.index') }}" class="bg-surface border executive-border p-6 no-underline hover-card transition-all duration-300 group">
        <span class="material-symbols-outlined text-3xl text-primary-container mb-4">calendar_month</span>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Kalender Absensi</h3>
        <p class="text-body-sm text-on-surface-variant">Lihat rekap absensi per bulan</p>
        <span class="font-label-caps text-primary text-sm tracking-wider mt-4 inline-block group-hover:ml-2 transition-all">LIHAT →</span>
    </a>
</div>
@endsection
