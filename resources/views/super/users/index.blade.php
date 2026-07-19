@php
    $settingsPath = storage_path('app/settings.json');
    $settings = file_exists($settingsPath) ? json_decode(file_get_contents($settingsPath), true) : [];
@endphp
@extends('admin.layouts.admin')
@section('title', 'Super Admin - Users')
@section('page-title', 'Kelola User / Perusahaan')

@section('content')
{{-- Stats --}}
<div class="stat-grid" style="grid-template-columns:repeat(4,1fr)">
    <div class="stat-card">
        <div class="label">Total User</div>
        <div class="value" style="color:var(--accent)">{{ $stats['total_users'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">Admin</div>
        <div class="value" style="color:var(--success)">{{ $stats['total_admins'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">Total Karyawan</div>
        <div class="value" style="color:var(--warning)">{{ $stats['total_employees'] }}</div>
    </div>
    <div class="stat-card">
        <div class="label">Total Absensi</div>
        <div class="value" style="color:var(--danger)">{{ $stats['total_attendances'] }}</div>
    </div>
</div>

<div class="flex-between mb-4">
    <p class="text-sm text-muted">Semua user/company yang terdaftar</p>
    <a href="{{ route('super.users.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah User
    </a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Karyawan</th>
                    <th>Absensi</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($userData as $user)
                <tr>
                    <td><span class="fw-600">{{ $user->name }}</span></td>
                    <td class="text-muted">{{ $user->email }}</td>
                    <td>
                        @if($user->isSuperAdmin())
                        <span class="badge badge-danger">Super Admin</span>
                        @else
                        <span class="badge badge-info">Admin</span>
                        @endif
                    </td>
                    <td><span class="badge badge-info">{{ $user->employees_count }}</span></td>
                    <td><span class="badge badge-info">{{ $user->attendances_count }}</span></td>
                    <td class="text-muted">{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('super.impersonate', $user) }}" class="btn btn-outline btn-sm" title="Login sebagai user ini">
                                <i class="fas fa-user-check"></i>
                            </a>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('super.users.destroy', $user) }}"
                                  onsubmit="return confirm('Yakin hapus user {{ $user->name }}? Semua data karyawan & absensi akan ikut terhapus!')" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">Belum ada user.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<p class="text-xs text-muted mt-4">
    <i class="fas fa-info-circle"></i> Fitur impersonate (login sebagai user) memungkinkan Super Admin melihat dashboard user lain.
</p>
@endsection
