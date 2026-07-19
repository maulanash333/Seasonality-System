@extends("layouts.executive")
    @section("title", "Users | Stock Opname")
@section("page-title", "Users")
@section("content")

    <div class="page-header">
        <div>
            <h1>Edit User: {{ $user->name }}</h1>
            <p class="subtitle">Perbarui data akun pengguna</p>
        </div>
    </div>

    <div class="card" style="max-width:500px;">
        <form method="POST" action="{{ route('stock.admin.users.update', $user) }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required />
                @error('name') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required />
                @error('email') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Password <span style="font-weight:400; text-transform:none; color:#aaa;">(kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password" class="form-input" />
                @error('password') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div style="display:flex; gap:8px; margin-top:8px;">
                <a href="{{ route('stock.admin.users.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary" style="width:auto; flex:1;">Simpan</button>
            </div>
        </form>
    </div>
@endsection
