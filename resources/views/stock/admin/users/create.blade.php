@extends("layouts.executive")
    @section("title", "Users | Stock Opname")
@section("page-title", "Users")
@section("content")

    <div class="page-header">
        <div>
            <h1>Tambah User Baru</h1>
            <p class="subtitle">Buat akun baru untuk staff atau admin</p>
        </div>
    </div>

    <div class="card" style="max-width:500px;">
        <form method="POST" action="{{ route('stock.admin.users.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-input" value="{{ old('name') }}" required />
                @error('name') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" value="{{ old('email') }}" required />
                @error('email') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" required />
                @error('password') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="staff" {{ old('role','staff') == 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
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
