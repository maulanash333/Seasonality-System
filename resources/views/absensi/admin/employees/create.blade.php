@extends('absensi.admin.layouts.admin')
@section('title', 'Tambah Karyawan')
@section('page-title', 'Tambah Karyawan')

@section('content')
<div class="card" style="max-width:500px">
    <div class="card-header">
        <h3>Form Karyawan Baru</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('absensi.admin.employees.store') }}">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap <span style="color:var(--danger)">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required class="form-control">
                @error('name') <div style="color:var(--danger);font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Posisi</label>
                <input type="text" name="position" value="{{ old('position') }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Catatan</label>
                <textarea name="notes" rows="3" class="form-control">{{ old('notes') }}</textarea>
            </div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;text-transform:none;letter-spacing:0;font-size:13px">
                    <input type="checkbox" name="is_active" value="1" checked style="width:16px;height:16px;border-radius:4px;border:1px solid var(--border)">
                    Aktif
                </label>
            </div>
            <div class="flex-between" style="display:flex;gap:8px">
                <a href="{{ route('absensi.admin.employees.index') }}" class="btn btn-outline btn-sm">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
