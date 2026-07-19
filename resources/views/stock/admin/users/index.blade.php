@extends("layouts.executive")
    @section("title", "Users | Stock Opname")
@section("page-title", "Users")
@section("content")

    <div class="page-header">
        <div>
            <h1>Pengguna</h1>
            <p class="subtitle">Kelola akun pengguna aplikasi</p>
        </div>
        <a href="{{ route('stock.admin.users.create') }}" class="btn-secondary">
            <span class="material-symbols-outlined">add</span> Tambah User
        </a>
    </div>

    <div class="card" style="overflow-x:auto;">
        @if($users->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Dibuat</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td><strong>{{ $user->name }}</strong></td>
                    <td>{{ $user->email }}</td>
                    <td><span class="badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-staff' }}">{{ ucfirst($user->role) }}</span></td>
                    <td>{{ $user->created_at->format('d M Y') }}</td>
                    <td style="text-align:right;">
                        <div style="display:flex; gap:4px; justify-content:flex-end;">
                            <a href="{{ route('stock.admin.users.edit', $user) }}" class="btn-secondary" style="padding:6px 12px; font-size:12px;">
                                <span class="material-symbols-outlined" style="font-size:16px;">edit</span>
                            </a>
                            @if($user->id !== Auth::id())
                            <form method="POST" action="{{ route('stock.admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus user {{ $user->name }}?')" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" style="padding:6px 12px; background:white; color:#c62828; border:1px solid #c62828; border-radius:6px; cursor:pointer;">
                                    <span class="material-symbols-outlined" style="font-size:16px;">delete</span>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state"><span class="material-symbols-outlined">group</span><p>Belum ada pengguna</p></div>
        @endif
    </div>
    <div class="pagination">{{ $users->links() }}</div>
@endsection
