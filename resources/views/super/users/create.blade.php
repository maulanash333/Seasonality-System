@extends('admin.layouts.admin')
@section('title', 'Tambah User')
@section('page-title', 'Tambah User Baru')

@section('content')
<div class="card" style="max-width:500px">
    <div class="card-header">
        <h3>Buat Akun Baru</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('super.users.store') }}">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name') <span class="text-xs" style="color:var(--danger)">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email') <span class="text-xs" style="color:var(--danger)">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
                @error('password') <span class="text-xs" style="color:var(--danger)">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="admin">Admin (mengelola data sendiri)</option>
                    <option value="super_admin">Super Admin (mengelola semua)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;margin-top:8px">
                <i class="fas fa-save"></i> Simpan User
            </button>
        </form>
    </div>
</div>
@endsection
