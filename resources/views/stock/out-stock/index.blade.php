@extends("layouts.executive")
    @section("title", "Stock Opname | Seasonality System")
@section("page-title", "Stock Opname")
@section("content")

    <a href="{{ route('stock.dashboard') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-4 font-label-caps text-label-caps tracking-wider">
        <span class="material-symbols-outlined text-sm">arrow_back</span> BACK TO STOCK
    </a>

    <div class="page-header">
        <div>
            <h1>Out Stock</h1>
            <p class="subtitle">Catat pemakaian stock hari ini</p>
        </div>
        <button class="btn-secondary" onclick="toggleForm()" type="button">
            <span class="material-symbols-outlined">add</span> Baru
        </button>
    </div>

    <!-- FORM -->
    <div id="outForm" class="card" style="display:none;">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;">
            <h3 style="font-weight:600; font-size:16px;">Input Stock Keluar</h3>
            <button onclick="toggleForm()" style="border:none; background:none; color:#aaa; cursor:pointer; padding:4px;" type="button">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form method="POST" action="{{ route('stock.out-stock.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Tanggal Keluar</label>
                <input type="date" name="date" class="form-input" value="{{ old('date', date('Y-m-d')) }}" required />
                @error('date') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Nama Barang</label>
                <select name="inventory_item_id" class="form-select" required>
                    <option value="">Pilih barang...</option>
                    @foreach(['Wet Stock', 'Dry Stock', 'Karung/Ball', 'Others'] as $type)
                        @php $g = $items->where('type', $type); @endphp
                        @if($g->count() > 0)
                        <optgroup label="{{ $type }}">
                            @foreach($g as $item)
                            <option value="{{ $item->id }}" {{ old('inventory_item_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}  —  {{ $item->qty_display }} {{ $item->unit }}
                            </option>
                            @endforeach
                        </optgroup>
                        @endif
                    @endforeach
                </select>
                @error('inventory_item_id') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Jumlah / Qty</label>
                <input type="number" name="qty" class="form-input" placeholder="0" min="0" step="0.1" value="{{ old('qty') }}" required />
                @error('qty') <div style="color:#c62828; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <textarea name="notes" class="form-textarea" placeholder="Catatan (opsional)">{{ old('notes') }}</textarea>
            </div>
            <button type="submit" class="btn-primary">
                <span class="material-symbols-outlined">check</span> Konfirmasi Outgoing Stock
            </button>
        </form>
    </div>

    <!-- LEDGER -->
    <div class="card">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
            <h3 style="font-weight:600; font-size:12px; text-transform:uppercase; letter-spacing:0.5px; color:#888;">Live Ledger &mdash; Hari Ini</h3>
            <span style="font-size:12px; color:#aaa;">{{ $todayEntries->count() }} item</span>
        </div>
        <div>
            @forelse($todayEntries as $entry)
            <div class="ledger-item">
                <div class="ledger-left">
                    <div class="ledger-name">{{ $entry->inventoryItem->name }}</div>
                    <div class="ledger-meta">
                        <span class="material-symbols-outlined" style="font-size:12px;vertical-align:middle">calendar_today</span>
                        {{ $entry->date->format('d M Y') }}
                        @if($entry->notes) &middot; {{ $entry->notes }} @endif
                    </div>
                </div>
                <div class="ledger-right">
                    <div class="ledger-qty">-{{ rtrim(rtrim(number_format($entry->qty, 2, ',', '.'), '0'), ',') }} {{ $entry->unit }}</div>
                    <div class="ledger-type">{{ $entry->type }}</div>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <span class="material-symbols-outlined">inbox</span>
                <p>Belum ada transaksi hari ini</p>
            </div>
            @endforelse
        </div>
    </div>

    @push('scripts')
    <script>
        function toggleForm() {
            var f = document.getElementById('outForm');
            f.style.display = f.style.display === 'none' ? 'block' : 'none';
            if (f.style.display === 'block') f.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        @if(old('inventory_item_id'))
        document.addEventListener('DOMContentLoaded', function(){ document.getElementById('outForm').style.display = 'block'; });
        @endif
    </script>
    @endpush
@endsection
