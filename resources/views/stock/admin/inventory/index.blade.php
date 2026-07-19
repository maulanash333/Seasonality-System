@extends("layouts.executive")
    @section("title", "Inventory | Stock Opname")
@section("page-title", "Inventory")
@section("content")

    <a href="{{ route('stock.admin.inventory.index') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-4 font-label-caps text-label-caps tracking-wider">
        <span class="material-symbols-outlined text-sm">arrow_back</span> BACK TO STOCK
    </a>

    <div class="page-header">
        <div>
            <h1>Kelola Inventory</h1>
            <p class="subtitle">Total: {{ $items->total() }} item</p>
        </div>
        <a href="{{ route('stock.admin.inventory.create') }}" class="btn-secondary">
            <span class="material-symbols-outlined">add</span> Tambah Item
        </a>
    </div>

    <div class="card" style="overflow-x:auto;">
        @if($items->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th>Sub Kategori</th>
                    <th>Satuan</th>
                    <th style="text-align:right;">Stok</th>
                    <th style="text-align:right;">Min</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td><strong>{{ $item->name }}</strong></td>
                    <td>
                        @php
                        $bc = match($item->type) { 'Wet Stock' => 'badge-wet', 'Dry Stock' => 'badge-dry', 'Karung/Ball' => 'badge-karung', 'Others' => 'badge-others', default => '' };
                        @endphp
                        <span class="badge {{ $bc }}">{{ $item->type }}</span>
                    </td>
                    <td><span style="font-size:13px; color:#555;">{{ $item->sub_category ?: '-' }}</span></td>
                    <td>{{ $item->unit }}</td>
                    <td style="text-align:right;">{{ $item->qty_display }}</td>
                    <td style="text-align:right;">{{ $item->low_at }}</td>
                    <td><span class="badge {{ $item->is_low_stock ? 'badge-low' : 'badge-ok' }}">{{ $item->is_low_stock ? 'Low Stock' : 'Tersedia' }}</span></td>
                    <td style="text-align:right;">
                        <div style="display:flex; gap:4px; justify-content:flex-end;">
                            <a href="{{ route('stock.admin.inventory.edit', $item) }}" class="btn-secondary" style="padding:6px 12px; font-size:12px;">
                                <span class="material-symbols-outlined" style="font-size:16px;">edit</span>
                            </a>
                            <form method="POST" action="{{ route('stock.admin.inventory.destroy', $item) }}" onsubmit="return confirm('Hapus {{ $item->name }}?')" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" style="padding:6px 12px; background:white; color:#c62828; border:1px solid #c62828; border-radius:6px; cursor:pointer; display:inline-flex; align-items:center;">
                                    <span class="material-symbols-outlined" style="font-size:16px;">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <span class="material-symbols-outlined">inventory_2</span>
            <p>Belum ada item inventory</p>
        </div>
        @endif
    </div>

    <div class="pagination">
        {{ $items->links() }}
    </div>
@endsection
