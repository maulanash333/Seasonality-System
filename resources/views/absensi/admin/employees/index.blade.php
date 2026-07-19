@extends('absensi.admin.layouts.admin')
@section('title', 'Karyawan')
@section('page-title', 'Data Karyawan')

@section('content')
<div class="flex-between mb-4">
    <p class="text-sm text-muted">Total {{ $employees->total() }} karyawan terdaftar</p>
    <a href="{{ route('absensi.admin.employees.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Karyawan
    </a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Posisi</th>
                    <th>Telepon</th>
                    <th>Total Absensi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td><span class="fw-600">{{ $emp->name }}</span></td>
                    <td class="text-muted">{{ $emp->position ?? '-' }}</td>
                    <td class="text-muted">{{ $emp->phone ?? '-' }}</td>
                    <td><span class="badge badge-info">{{ $emp->attendances_count }}x</span></td>
                    <td>
                        @if($emp->is_active)
                        <span class="badge badge-success">Aktif</span>
                        @else
                        <span class="badge badge-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex gap-2" style="display:flex;gap:6px">
                            <a href="{{ route('absensi.admin.employees.edit', $emp) }}" class="btn btn-outline btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <button onclick="showLogs({{ $emp->id }}, '{{ $emp->name }}')" class="btn btn-outline btn-sm">
                                <i class="fas fa-clock-rotate"></i> Log
                            </button>
                            <form method="POST" action="{{ route('absensi.admin.employees.destroy', $emp) }}"
                                  onsubmit="return confirm('Yakin hapus {{ $emp->name }}?')" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted)">
                        Belum ada data karyawan.
                        <br><a href="{{ route('absensi.admin.employees.create') }}" class="btn btn-primary btn-sm mt-4" style="margin-top:12px;display:inline-flex">Tambah Karyawan</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($employees->hasPages())
    <div style="padding:8px 20px;border-top:1px solid var(--border)">
        {{ $employees->links() }}
    </div>
    @endif
</div>

{{-- LOG MODAL --}}
<div id="logModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;padding:20px" onclick="if(event.target===this)closeLogs()">
    <div style="background:var(--surface);border-radius:12px;width:100%;max-width:600px;max-height:80vh;overflow:hidden;display:flex;flex-direction:column">
        <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
            <h3 style="font-family:'Playfair Display',serif;font-size:16px;font-weight:600">Log Absensi — <span id="logName"></span></h3>
            <button onclick="closeLogs()" style="background:none;border:none;font-size:20px;cursor:pointer;color:var(--text-muted)">&times;</button>
        </div>
        <div id="logContent" style="flex:1;overflow-y:auto;padding:16px 20px">
            <div style="text-align:center;padding:40px;color:var(--text-muted)">Memuat data...</div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showLogs(id, name) {
    document.getElementById('logName').textContent = name;
    document.getElementById('logModal').style.display = 'flex';
    document.getElementById('logContent').innerHTML = '<div style="text-align:center;padding:40px;color:var(--text-muted)">Memuat data...</div>';

    fetch(`/admin/employees/${id}/attendance`)
        .then(r => r.json())
        .then(data => {
            if (data.length === 0) {
                document.getElementById('logContent').innerHTML = '<div style="text-align:center;padding:40px;color:var(--text-muted)">Belum ada riwayat absensi.</div>';
                return;
            }
            let html = '<table class="data"><thead><tr><th>Tanggal</th><th>Jam</th><th>Status</th><th>Foto</th></tr></thead><tbody>';
            data.forEach(a => {
                html += `<tr>
                    <td>${a.date}</td>
                    <td class="fw-600">${a.time_in}</td>
                    <td><span class="badge badge-success">Hadir</span></td>
                    <td><a href="/storage/${a.photo}" target="_blank" class="btn btn-outline btn-sm">Lihat</a></td>
                </tr>`;
            });
            html += '</tbody></table>';
            document.getElementById('logContent').innerHTML = html;
        })
        .catch(() => {
            document.getElementById('logContent').innerHTML = '<div style="text-align:center;padding:40px;color:var(--danger)">Gagal memuat data.</div>';
        });
}

function closeLogs() {
    document.getElementById('logModal').style.display = 'none';
}
</script>
@endpush
@endsection
