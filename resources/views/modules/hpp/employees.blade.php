@extends('layouts.executive')
@section('title', 'Tenaga Kerja | HPP')
@section('page-title', 'Tenaga Kerja')

@section('content')
<a href="{{ route('hpp.index') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-4 font-label-caps text-label-caps tracking-wider">
    <span class="material-symbols-outlined text-sm">arrow_back</span> BACK TO HPP
</a>

@if(session('success'))<div class="bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg mb-6 text-sm" style="background:#e8f8ef;border-color:#b8ebcc;color:#1a8a4a">{{ session('success') }}</div>@endif

<div class="flex justify-between items-center mb-6">
    <div>
        <h3 class="font-headline-sm text-headline-sm text-primary">Daftar Karyawan</h3>
        <p class="text-body-sm text-on-surface-variant">Total {{ $employees->total() }} orang</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('hpp.employees.template') }}" class="btn-secondary" style="padding:8px 16px;font-size:12px">📥 Template</a>
        <form method="POST" action="{{ route('hpp.employees.import.process') }}" enctype="multipart/form-data" style="display:flex;gap:8px;align-items:center">
            @csrf
            <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="form-input" style="padding:6px 10px;font-size:12px">
            <button type="submit" class="btn-secondary" style="padding:8px 16px;font-size:12px">📤 Import</button>
        </form>
        <button onclick="document.getElementById('modalEmployee').style.display='flex'" class="btn-secondary">+ Tambah</button>
    </div>
</div>

<div class="bg-surface border executive-border overflow-hidden">
    @if($employees->count() > 0)
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-outline-variant bg-surface-container-low">
                <th class="p-4 font-label-caps text-xs text-secondary uppercase">Nama</th>
                <th class="p-4 font-label-caps text-xs text-secondary uppercase">Jabatan</th>
                <th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Gaji</th>
                <th class="p-4 font-label-caps text-xs text-secondary uppercase text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
            @foreach($employees as $emp)
            <tr class="hover:bg-surface-container-low transition-colors">
                <td class="p-4 text-sm font-medium text-primary">{{ $emp->name }}</td>
                <td class="p-4 text-sm text-on-surface-variant">{{ $emp->position ?? '-' }}</td>
                <td class="p-4 text-sm text-right">Rp{{ number_format($emp->salary, 0, ',', '.') }}</td>
                <td class="p-4 text-right">
                    <button onclick="openEditEmp({{ $emp->id }},'{{ $emp->name }}','{{ $emp->position ?? '' }}',{{ $emp->salary }})" class="text-primary font-label-caps text-xs hover:underline" style="background:none;border:none;cursor:pointer">Edit</button>
                    <form method="POST" action="{{ route('hpp.employees.destroy', $emp) }}" style="display:inline" onsubmit="return confirm('Hapus {{ $emp->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-error font-label-caps text-xs hover:underline ml-2" style="background:none;border:none;cursor:pointer;color:#c0392b">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="p-8 text-center"><span class="material-symbols-outlined text-4xl text-on-surface-variant mb-4">badge</span><p class="text-on-surface-variant">Belum ada data karyawan.</p></div>
    @endif
</div>
@if($employees->hasPages())<div class="mt-4">{{ $employees->links() }}</div>@endif

<div id="modalEmployee" class="fixed inset-0 z-50 hidden" style="background:rgba(0,0,0,0.5)" onclick="if(event.target===this)this.style.display='none'">
    <div class="bg-surface max-w-md mx-auto mt-20 rounded-xl p-8 border executive-border">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-headline-sm text-headline-sm text-primary" id="modalEmpTitle">Tambah Karyawan</h3>
            <button onclick="document.getElementById('modalEmployee').style.display='none'" class="text-on-surface-variant hover:text-primary" style="background:none;border:none;cursor:pointer;font-size:22px">&times;</button>
        </div>
        <form method="POST" action="{{ route('hpp.employees.store') }}" id="formEmployee">
            @csrf
            <input type="hidden" name="_method" id="formEmpMethod" value="POST">
            <div class="mb-4"><label class="form-label">Nama</label><input type="text" name="name" id="empName" class="form-input" required></div>
            <div class="mb-4"><label class="form-label">Jabatan</label><input type="text" name="position" id="empPos" class="form-input"></div>
            <div class="mb-4"><label class="form-label">Gaji per Bulan</label><input type="number" name="salary" id="empSalary" class="form-input" step="50000" min="0" required></div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('modalEmployee').style.display='none'" class="btn-secondary" style="background:transparent;border:1px solid #c4c6cd;color:#1a1c1c">Batal</button>
                <button type="submit" class="btn-secondary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditEmp(id, name, pos, salary) {
    document.getElementById('modalEmpTitle').textContent = 'Edit Karyawan';
    document.getElementById('formEmployee').action = '{{ url("hpp/employees") }}/' + id;
    document.getElementById('formEmpMethod').value = 'POST';
    document.getElementById('empName').value = name;
    document.getElementById('empPos').value = pos;
    document.getElementById('empSalary').value = salary;
    document.getElementById('modalEmployee').style.display = 'flex';
}
</script>
@endsection
