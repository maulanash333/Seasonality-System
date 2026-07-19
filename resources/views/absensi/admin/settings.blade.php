@extends('absensi.admin.layouts.admin')
@section('title', 'Pengaturan')
@section('page-title', 'System Settings')

@section('content')
<div class="grid" style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
    {{-- Settings Form --}}
    <div class="card">
        <div class="card-header">
            <h3>Konfigurasi Aplikasi</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('absensi.admin.settings.update') }}">
                @csrf
                <div class="form-group">
                    <label>Nama Aplikasi</label>
                    <input type="text" name="app_name" class="form-control" value="{{ $settings['app_name'] }}">
                </div>
                <div class="form-group">
                    <label>Zona Waktu</label>
                    <select name="timezone" class="form-control">
                        <option value="Asia/Jakarta" {{ $settings['timezone'] == 'Asia/Jakarta' ? 'selected' : '' }}>Asia/Jakarta (WIB)</option>
                        <option value="Asia/Makassar" {{ $settings['timezone'] == 'Asia/Makassar' ? 'selected' : '' }}>Asia/Makassar (WITA)</option>
                        <option value="Asia/Jayapura" {{ $settings['timezone'] == 'Asia/Jayapura' ? 'selected' : '' }}>Asia/Jayapura (WIT)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Hari Libur (Akhir Pekan)</label>
                    <input type="text" name="weekend_days" class="form-control" value="{{ $settings['weekend_days'] }}" placeholder="Saturday,Sunday">
                    <span class="text-xs text-muted">Pisahkan dengan koma</span>
                </div>
                <div class="form-group">
                    <label>Batas Telat (menit)</label>
                    <input type="number" name="late_threshold" class="form-control" value="{{ $settings['late_threshold'] }}">
                </div>
                <div class="form-group">
                    <label>Arsip Otomatis (bulan)</label>
                    <input type="number" name="auto_archive_months" class="form-control" value="{{ $settings['auto_archive_months'] }}">
                    <span class="text-xs text-muted">0 = nonaktif</span>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Pengaturan
                </button>
            </form>
        </div>
    </div>

    {{-- System Info --}}
    <div class="card">
        <div class="card-header">
            <h3>Informasi Sistem</h3>
        </div>
        <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:12px">
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border)">
                    <span class="text-muted">Total Karyawan</span>
                    <span class="fw-600">{{ $totalEmployees }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border)">
                    <span class="text-muted">Total Absensi</span>
                    <span class="fw-600">{{ $totalAttendances }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border)">
                    <span class="text-muted">Database</span>
                    <span class="fw-600">MySQL</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border)">
                    <span class="text-muted">Penyimpanan Foto</span>
                    <span class="fw-600">{{ $storageUsed }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border)">
                    <span class="text-muted">Laravel Version</span>
                    <span class="fw-600">{{ app()->version() }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border)">
                    <span class="text-muted">PHP Version</span>
                    <span class="fw-600">{{ PHP_VERSION }}</span>
                </div>
            </div>
        </div>

        <div class="card-header" style="border-top:1px solid var(--border);border-bottom:none;margin-top:16px">
            <h3>Export Data</h3>
        </div>
        <div class="card-body" style="display:flex;gap:8px">
            <a href="{{ route('absensi.admin.export.excel') }}" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>
            <a href="{{ route('absensi.admin.export.csv') }}" class="btn btn-outline btn-sm">
                <i class="fas fa-file-csv"></i> Export CSV
            </a>
        </div>
    </div>
</div>
@endsection
