@extends("layouts.executive")
    @section("title", "Analytics | Seasonality System")
@section("page-title", "Analytics")
@section("content")

    <a href="{{ route('stock.dashboard') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary no-underline mb-4 font-label-caps text-label-caps tracking-wider">
        <span class="material-symbols-outlined text-sm">arrow_back</span> BACK TO STOCK
    </a>

    <div class="page-header">
        <div>
            <h1>Analytics</h1>
            <p class="subtitle">Total penggunaan &amp; tren stock</p>
        </div>
    </div>

    <!-- Summary -->
    <div class="summary-grid" x-data="summaryData()" x-init="load()">
        <div class="summary-card">
            <div class="label">Total Item Terpakai</div>
            <div class="value" x-text="totalUsed">0</div>
            <div class="sub">Bulan ini</div>
        </div>
        <div class="summary-card">
            <div class="label">Rata-rata Pemakaian</div>
            <div class="value" x-text="avgUsage">0</div>
            <div class="sub">Per hari transaksi bulan ini</div>
        </div>
        <div class="summary-card">
            <div class="label">Low Stock Alert</div>
            <div class="value" x-text="lowStockCount">0</div>
            <div class="sub">Item perlu restock</div>
        </div>
        <div class="summary-card">
            <div class="label">Transaksi Hari Ini</div>
            <div class="value" x-text="todayTrans">0</div>
            <div class="sub">Outgoing stock</div>
        </div>
    </div>

    <!-- Chart -->
    <div class="card">
        <h3 style="font-weight:600; font-size:12px; text-transform:uppercase; letter-spacing:0.5px; color:#888; margin-bottom:12px;">Tren Pemakaian (7 Hari)</h3>
        <div class="chart-placeholder">
            <canvas id="usageChart"></canvas>
        </div>
    </div>

    <!-- Top Items -->
    <div class="card">
        <h3 style="font-weight:600; font-size:12px; text-transform:uppercase; letter-spacing:0.5px; color:#888; margin-bottom:8px;">Top Item Terpakai</h3>
        <div id="topItems" x-data="topItemsData()" x-init="load()">
            <div class="empty-state" style="padding:16px" x-show="!items.length">
                <span class="material-symbols-outlined">inbox</span>
                <p style="font-size:12px">Belum ada data pemakaian</p>
            </div>
            <template x-for="(item, idx) in items" :key="idx">
                <div class="trend-item">
                    <div class="trend-rank" x-text="idx + 1"></div>
                    <div class="trend-name" x-text="item.name"></div>
                    <div class="trend-qty" x-text="Number(item.total_qty).toFixed(1)"></div>
                    <div class="trend-bar">
                        <div class="trend-bar-fill" :style="'width:' + (item.total_qty / maxQty * 100) + '%'"></div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function summaryData() {
            return { totalUsed:0, avgUsage:0, lowStockCount:0, todayTrans:0,
                async load() {
                    try { var r=await fetch('{{ route("stock.analytics.summary") }}'); var d=await r.json(); this.totalUsed=d.total_used; this.avgUsage=d.avg_usage; this.lowStockCount=d.low_stock_count; this.todayTrans=d.today_transactions; } catch(e){}
                }
            };
        }
        function topItemsData() {
            return { items:[], maxQty:1,
                async load() {
                    try { var r=await fetch('{{ route("stock.analytics.top-items") }}'); var d=await r.json(); this.items=d.items; this.maxQty=d.max_qty; if(typeof drawChart==='function') setTimeout(drawChart,100); } catch(e){}
                }
            };
        }
        function drawChart() {
            var c=document.getElementById('usageChart'); if(!c) return;
            if(c.parentElement.offsetWidth===0) { setTimeout(drawChart,200); return; }
            fetch('{{ route("stock.analytics.trend") }}').then(function(r){return r.json();}).then(function(data){
                var ctx=c.getContext('2d');
                new Chart(ctx, {
                    type:'bar',
                    data:{ labels:data.map(function(d){return d.label;}), datasets:[{ label:'Pemakaian', data:data.map(function(d){return d.total;}), backgroundColor:'#2d3e50', borderRadius:4 }] },
                    options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{ y:{beginAtZero:true,grid:{display:false}}, x:{grid:{display:false}} } }
                });
            });
        }
        document.addEventListener('DOMContentLoaded', function(){ setTimeout(drawChart,300); });
    </script>
    @endpush
@endsection
