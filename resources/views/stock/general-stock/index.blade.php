@extends("layouts.executive")
    @section("title", "Stock Opname | Seasonality System")
@section("page-title", "Stock Opname")
@section("content")

    @push('styles')
    <style>
        .sub-header {
            font-weight: 600; font-size: 13px; color: #2d3e50;
            padding: 10px 0 6px 16px; margin-top: 4px;
            border-bottom: 1px solid #e5e5e5;
            display: flex; justify-content: space-between; align-items: center;
            background: #f5f7fa; border-radius: 6px 6px 0 0;
        }
    </style>
    @endpush

    <a href="{{ route('stock.dashboard') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-4 font-label-caps text-label-caps tracking-wider">
        <span class="material-symbols-outlined text-sm">arrow_back</span> BACK TO STOCK
    </a>

    <div class="page-header">
        <div>
            <h1>General Stock</h1>
            <p class="subtitle">Semua stock yang tersedia</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('stock.data.import') }}" class="btn-secondary">
                <span class="material-symbols-outlined">upload</span> Upload
            </a>
            <a href="{{ route('stock.data.export') }}" class="btn-secondary">
                <span class="material-symbols-outlined">download</span> Excel
            </a>
        </div>
    </div>

    <!-- Search -->
    <div class="search-box">
        <span class="material-symbols-outlined">search</span>
        <input type="text" id="searchStock" placeholder="Cari bahan..." oninput="filterStock()" />
    </div>

    <!-- Category Tabs -->
    <div style="display:flex;gap:8px;overflow-x:auto;margin-bottom:16px;padding-bottom:4px" id="categoryTabs">
        <button onclick="filterByType('all')" class="tab-btn tab-active" data-type="all" style="padding:8px 16px;border-radius:20px;border:1px solid #2d3e50;background:#2d3e50;color:white;font-family:'Inter',sans-serif;font-size:13px;font-weight:600;cursor:pointer;white-space:nowrap;transition:all 0.2s">
            Semua
        </button>
        @php $typeColors = ['Wet Stock' => ['#e3f2fd','#1565c0'], 'Dry Stock' => ['#fff3e0','#e65100'], 'Karung/Ball' => ['#e8f5e9','#2e7d32'], 'Others' => ['#f3e5f5','#7b1fa2']]; @endphp
        @foreach(['Wet Stock', 'Dry Stock', 'Karung/Ball', 'Others'] as $t)
        <button onclick="filterByType('{{ $t }}')" class="tab-btn" data-type="{{ $t }}" style="padding:8px 16px;border-radius:20px;border:1px solid {{ $typeColors[$t][1] }};background:white;color:{{ $typeColors[$t][1] }};font-family:'Inter',sans-serif;font-size:13px;font-weight:600;cursor:pointer;white-space:nowrap;transition:all 0.2s">
            <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:{{ $typeColors[$t][1] }};margin-right:6px"></span>
            {{ $t }}
        </button>
        @endforeach
    </div>

    <!-- Inventory -->
    <div class="inventory-scroll" id="inventoryContainer">
        @php $types = ['Wet Stock', 'Dry Stock', 'Karung/Ball', 'Others']; @endphp

        @foreach($types as $type)
            <div class="type-section" data-type="{{ $type }}">
            @php
                $typed = $items->where('type', $type);
                $subs = $typed->groupBy(function($item) { return $item->sub_category ?: '-'; });
            @endphp
            <div class="category-header">
                <span>{{ $type }}</span>
                <span class="text-sm font-sans font-normal text-gray-400">{{ $typed->count() }} item</span>
            </div>
            <div class="card">
                @if($typed->count() > 0)
                    @foreach($subs as $sub => $subItems)
                        {{-- Sub category header --}}
                        <div class="sub-header">
                            <span>{{ $sub }}</span>
                            <span class="text-xs text-gray-400">{{ $subItems->count() }} item</span>
                        </div>
                        {{-- Items in this sub category --}}
                        @foreach($subItems as $item)
                        <div class="inv-item" data-name="{{ strtolower($item->name) }}" data-sub="{{ strtolower($sub) }}" data-type="{{ $type }}">
                            <div class="inv-info">
                                <div class="inv-name">{{ $item->name }}</div>
                                <div class="inv-unit">Satuan: {{ $item->unit }}</div>
                            </div>
                            <div class="inv-qty @if($item->is_low_stock) low-stock @endif">
                                {{ $item->qty_display }} {{ $item->unit }}
                            </div>
                        </div>
                        @endforeach
                    @endforeach
                @else
                <div class="empty-state" style="padding:16px"><p style="font-size:12px">Tidak ada item</p></div>
                @endif
            </div>
            </div>
        @endforeach
    </div>

    @push('scripts')
    <script>
        // Category tab filter
        function filterByType(type) {
            // Update tab buttons
            document.querySelectorAll('.tab-btn').forEach(function(btn) {
                var isActive = (type === 'all' && btn.dataset.type === 'all') || btn.dataset.type === type;
                if (isActive) {
                    btn.style.background = '#2d3e50';
                    btn.style.color = 'white';
                    btn.style.borderColor = '#2d3e50';
                } else {
                    var c = btn.dataset.type;
                    var colors = {'Wet Stock': '#1565c0', 'Dry Stock': '#e65100', 'Karung/Ball': '#2e7d32', 'Others': '#7b1fa2'};
                    btn.style.background = 'white';
                    btn.style.color = colors[c] || '#2d3e50';
                    btn.style.borderColor = colors[c] || '#2d3e50';
                }
            });

            // Show/hide type sections
            document.querySelectorAll('.type-section').forEach(function(section) {
                section.style.display = (type === 'all' || section.dataset.type === type) ? '' : 'none';
            });

            // Reset search
            var input = document.getElementById('searchStock');
            if (input) { input.value = ''; }
        }

        // Search filter (works within visible sections)
        function filterStock() {
            var input = document.getElementById('searchStock').value.toLowerCase().trim();
            document.querySelectorAll('.inv-item').forEach(function(el) {
                var name = el.getAttribute('data-name') || '';
                var sub = el.getAttribute('data-sub') || '';
                var match = !input || name.indexOf(input) !== -1 || sub.indexOf(input) !== -1;
                el.style.display = match ? '' : 'none';
            });
            // Hide empty sub-headers (only within visible sections)
            document.querySelectorAll('.type-section[style*="display: none"]').forEach(function(s) { s.style.display = 'none'; });
            document.querySelectorAll('.sub-header').forEach(function(h) {
                var el = h.nextElementSibling;
                var visible = false;
                while (el && el.classList.contains('inv-item')) {
                    if (el.style.display !== 'none') { visible = true; break; }
                    el = el.nextElementSibling;
                }
                h.style.display = visible ? '' : 'none';
            });
        }
    </script>
    @endpush
@endsection
