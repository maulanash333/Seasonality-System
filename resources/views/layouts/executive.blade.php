<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Seasonality System') | Executive Hub</title>

    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    {{-- Select2 for searchable dropdowns --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "secondary-container": "#e2dfde",
                        "on-secondary-container": "#636262",
                        "on-surface-variant": "#43474c",
                        "surface-dim": "#dadada",
                        "on-secondary-fixed": "#1c1b1b",
                        "tertiary-container": "#4d391c",
                        "on-surface": "#1a1c1c",
                        "surface-variant": "#e2e2e2",
                        "tertiary-fixed-dim": "#e0c29b",
                        "secondary": "#5f5e5e",
                        "inverse-surface": "#2f3131",
                        "surface-container-high": "#e8e8e8",
                        "on-error-container": "#93000a",
                        "inverse-on-surface": "#f1f1f1",
                        "tertiary": "#352408",
                        "secondary-fixed": "#e5e2e1",
                        "on-primary-fixed-variant": "#37485b",
                        "on-primary-fixed": "#0a1d2d",
                        "outline": "#74777d",
                        "primary-container": "#2d3e50",
                        "outline-variant": "#c4c6cd",
                        "surface-container": "#eeeeee",
                        "surface-bright": "#f9f9f9",
                        "tertiary-fixed": "#feddb5",
                        "surface": "#f9f9f9",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary": "#ffffff",
                        "error-container": "#ffdad6",
                        "surface-container-low": "#f3f3f3",
                        "on-tertiary-fixed-variant": "#584325",
                        "on-tertiary-container": "#bfa37e",
                        "on-secondary": "#ffffff",
                        "primary": "#172839",
                        "error": "#ba1a1a",
                        "primary-fixed": "#d2e4fb",
                        "on-tertiary-fixed": "#281801",
                        "background": "#f9f9f9",
                        "surface-tint": "#4f6073",
                        "surface-container-highest": "#e2e2e2",
                        "on-secondary-fixed-variant": "#474746",
                        "on-background": "#1a1c1c",
                        "inverse-primary": "#b6c8df",
                        "primary-fixed-dim": "#b6c8df",
                        "on-primary-container": "#97a9be",
                        "on-error": "#ffffff",
                        "on-primary": "#ffffff",
                        "secondary-fixed-dim": "#c8c6c5"
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                    spacing: {
                        gutter: "24px",
                        "container-padding-mb": "20px",
                        base: "8px",
                        "section-gap": "64px",
                        "container-padding-dt": "40px"
                    },
                    fontFamily: {
                        "headline-sm": ["Playfair Display"],
                        "display-lg": ["Playfair Display"],
                        "headline-sm-mobile": ["Playfair Display"],
                        "headline-md": ["Playfair Display"],
                        "body-md": ["Inter"],
                        "label-caps": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "body-sm": ["Inter"]
                    },
                    fontSize: {
                        "headline-sm": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "headline-sm-mobile": ["20px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "headline-md": ["32px", {"lineHeight": "1.2", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}],
                        "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "600"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "label-md": ["13px", {"lineHeight": "1", "fontWeight": "500"}],
                        "body-sm": ["14px", {"lineHeight": "1.5", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>

    <style>
        .material-symbols-outlined { display:none; }
        .material-symbols-outlined.fill { display:none; }
        .brutalist-pop {
            box-shadow: 4px 4px 0px 0px #172839;
        }
        .executive-border {
            border: 1px solid #e2e2e2;
        }
        .hover-card:hover {
            border-color: #172839;
            background-color: #f3f3f3;
        }
        .status-bar {
            width: 4px;
            height: 100%;
            position: absolute;
            left: 0;
            top: 0;
        }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        body {
            background-color: #f9f9f9;
            font-family: 'Inter', sans-serif;
            color: #1a1c1c;
            min-height: max(884px, 100dvh);
        }
        .material-symbols-outlined.fill {
            font-variation-settings: 'FILL' 1, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }
        .hard-shadow {
            box-shadow: 4px 4px 0px 0px rgba(23, 40, 57, 1);
        }
        /* Shared stock styles */
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .page-header h1 { font-size: 24px; font-weight: 700; font-family: 'Playfair Display', serif; color: #172839; }
        .page-header .subtitle { font-size: 14px; color: #43474c; margin-top: 2px; }
        .card { background: #fff; border: 1px solid #e2e2e2; border-radius: 8px; padding: 24px; margin-bottom: 20px; }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 12px; font-weight: 600; color: #5f5e5e; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-input, .form-select { width: 100%; padding: 10px 14px; border: 1px solid #c4c6cd; border-radius: 6px; font-size: 14px; font-family: 'Inter', sans-serif; background: #fff; color: #1a1c1c; }
        .form-input:focus, .form-select:focus { outline: none; border-color: #172839; box-shadow: 0 0 0 3px rgba(23,40,57,0.1); }
        .btn-secondary { display: inline-flex; align-items: center; gap: 6px; padding: 10px 20px; background: #172839; color: #fff; border-radius: 6px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; text-decoration: none; transition: all 0.15s; }
        .btn-secondary:hover { background: #2d3e50; }
        table.w-full { width: 100%; border-collapse: collapse; font-size: 14px; }
        table.w-full th { text-align: left; padding: 12px 16px; font-weight: 600; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: #5f5e5e; border-bottom: 1px solid #e2e2e2; background: #f3f3f3; }
        table.w-full td { padding: 12px 16px; border-bottom: 1px solid #e2e2e2; }
        table.w-full tr:hover td { background: #f9f9f9; }
        .with-border { border: 1px solid #e2e2e2; border-radius: 8px; overflow: hidden; }
        /* Stock inventory items */
        .search-box { display: flex; align-items: center; gap: 8px; background: #fff; border: 1px solid #e2e2e2; border-radius: 8px; padding: 10px 16px; margin-bottom: 16px; }
        .search-box input { flex: 1; border: none; outline: none; font-size: 14px; font-family: 'Inter', sans-serif; background: transparent; }
        .category-header { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background: #172839; color: #fff; border-radius: 8px 8px 0 0; font-family: 'Playfair Display', serif; font-size: 16px; font-weight: 600; }
        .inv-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; border-bottom: 1px solid #f0f0f0; }
        .inv-item:last-child { border-bottom: none; }
        .inv-info { flex: 1; min-width: 0; }
        .inv-name { font-size: 14px; font-weight: 600; color: #1a1c1c; }
        .inv-unit { font-size: 12px; color: #868e96; margin-top: 1px; }
        .inv-qty { font-size: 14px; font-weight: 700; color: #172839; text-align: right; white-space: nowrap; padding-left: 16px; }
        .inv-qty.low-stock { color: #c0392b; }
        .header-actions { display: flex; gap: 8px; }
        .tab-btn { transition: all 0.2s; cursor: pointer; }
        table.table { width: 100%; border-collapse: collapse; font-size: 14px; }
        table.table th { text-align: left; padding: 12px 16px; font-weight: 600; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: #5f5e5e; border-bottom: 1px solid #e2e2e2; background: #f3f3f3; }
        table.table td { padding: 12px 16px; border-bottom: 1px solid #e2e2e2; }
        table.table tr:hover td { background: #f9f9f9; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }
        .badge-ok { background: #e8f8ef; color: #1a8a4a; }
        .badge-low { background: #fde8e8; color: #c0392b; }
        .badge-wet { background: #e3f2fd; color: #1565c0; }
        .badge-dry { background: #fff3e0; color: #e65100; }
        .badge-karung { background: #e8f5e9; color: #2e7d32; }
        .badge-others { background: #f3e5f5; color: #7b1fa2; }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .summary-card { background: #fff; border: 1px solid #e2e2e2; border-radius: 8px; padding: 20px; }
        .summary-card .label { font-size: 12px; color: #868e96; text-transform: uppercase; letter-spacing: 0.8px; font-weight: 600; }
        .summary-card .value { font-size: 28px; font-weight: 700; margin-top: 4px; color: #172839; font-family: 'Playfair Display', serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-background text-on-background selection:bg-primary-fixed selection:text-primary">

    {{-- Sidebar (Desktop) --}}
    <aside class="hidden md:flex h-full w-80 fixed left-0 top-0 z-[60] bg-surface border-r border-outline-variant flex-col p-6 space-y-4 shadow-[4px_0_0_0_rgba(0,0,0,0.05)]">
        <div class="mb-6">
            <a href="{{ route('dashboard') }}" class="font-display-lg text-headline-md text-primary uppercase tracking-widest no-underline hover:opacity-80">Seasonality</a>
        </div>
        <div class="flex flex-col space-y-2 flex-grow">
            <a href="{{ route('dashboard') }}" class="flex items-center text-on-surface-variant px-4 py-3 hover:bg-surface-container transition-all group {{ request()->routeIs('dashboard') ? 'bg-primary text-on-primary font-bold' : '' }}">
                <span class="material-symbols-outlined mr-4 group-hover:scale-110 transition-transform {{ request()->routeIs('dashboard') ? 'fill' : '' }}">grid_view</span>
                <span class="font-label-caps">HUB</span>
            </a>
            <a href="{{ route('absensi.admin.dashboard') }}" class="flex items-center text-on-surface-variant px-4 py-3 hover:bg-surface-container transition-all group {{ request()->routeIs('absensi.*') ? 'bg-primary text-on-primary font-bold' : '' }}">
                <span class="material-symbols-outlined mr-4 group-hover:scale-110 transition-transform {{ request()->routeIs('absensi.*') ? 'fill' : '' }}">schedule</span>
                <span class="font-label-caps">ATTENDANCE</span>
            </a>
            <a href="{{ route('cogs.index') }}" class="flex items-center text-on-surface-variant px-4 py-3 hover:bg-surface-container transition-all group {{ request()->routeIs('cogs.*') ? 'bg-primary text-on-primary font-bold' : '' }}">
                <span class="material-symbols-outlined mr-4 group-hover:scale-110 transition-transform {{ request()->routeIs('cogs.*') ? 'fill' : '' }}">payments</span>
                <span class="font-label-caps">COGS</span>
            </a>
            <a href="{{ route('hpp.index') }}" class="flex items-center text-on-surface-variant px-4 py-3 hover:bg-surface-container transition-all group {{ request()->routeIs('hpp.*') ? 'bg-primary text-on-primary font-bold' : '' }}">
                <span class="material-symbols-outlined mr-4 group-hover:scale-110 transition-transform {{ request()->routeIs('hpp.*') ? 'fill' : '' }}">analytics</span>
                <span class="font-label-caps">HPP</span>
            </a>
            <a href="{{ route('stock.dashboard') }}" class="flex items-center text-on-surface-variant px-4 py-3 hover:bg-surface-container transition-all group {{ request()->routeIs('stock.*') ? 'bg-primary text-on-primary font-bold' : '' }}">
                <span class="material-symbols-outlined mr-4 group-hover:scale-110 transition-transform {{ request()->routeIs('stock.*') ? 'fill' : '' }}">inventory_2</span>
                <span class="font-label-caps">STOCK</span>
            </a>
        </div>
        <div class="mt-auto border-t border-outline-variant pt-6">
            <div class="flex items-center gap-4 px-2">
                <div class="w-10 h-10 bg-primary-container flex items-center justify-center text-on-primary-container font-bold text-sm">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div class="flex flex-col">
                    <span class="font-label-caps text-on-surface font-bold">{{ Auth::user()->name }}</span>
                    <span class="text-xs text-on-surface-variant">{{ ucfirst(Auth::user()->role) }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                    @csrf
                    <button type="submit" class="material-symbols-outlined text-on-surface-variant hover:text-primary cursor-pointer" title="Logout">logout</button>
                </form>
            </div>
        </div>
    </aside>

    {{-- TopBar (Mobile + Desktop) --}}
    <header class="fixed top-0 w-full z-50 bg-surface border-b border-outline-variant flex justify-between items-center h-16 px-gutter md:static md:bg-transparent md:border-none md:mt-8 md:mb-4 md:pl-[22rem] md:pr-gutter">
        <div class="flex items-center gap-4">
            <span class="material-symbols-outlined md:hidden text-primary cursor-pointer" id="mobileMenuBtn" onclick="document.getElementById('mobileNav').classList.toggle('hidden')">menu</span>
            <h1 class="font-display-lg text-headline-sm md:text-headline-md uppercase tracking-widest text-primary">@yield('page-title', 'Executive Hub')</h1>
        </div>
        <div class="flex items-center gap-4">
            <span class="material-symbols-outlined text-on-surface-variant hidden md:block">search</span>
            <div class="w-8 h-8 bg-primary-container flex items-center justify-center text-on-primary-container font-bold text-xs md:hidden">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                @csrf
                <button type="submit" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors uppercase">Logout</button>
            </form>
        </div>
    </header>

    {{-- Mobile Navigation Overlay --}}
    <nav id="mobileNav" class="md:hidden fixed top-16 left-0 w-full bg-surface border-b border-outline-variant z-50 shadow-lg hidden">
        <div class="flex flex-col p-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-surface-container transition-all group {{ request()->routeIs('dashboard') ? 'bg-primary text-on-primary' : 'text-on-surface-variant' }}">
                <span class="material-symbols-outlined">grid_view</span>
                <span class="font-label-caps">HUB</span>
            </a>
            <a href="{{ route('absensi.admin.dashboard') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-surface-container transition-all group {{ request()->routeIs('absensi.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant' }}">
                <span class="material-symbols-outlined">schedule</span>
                <span class="font-label-caps">ATTENDANCE</span>
            </a>
            <a href="{{ route('stock.dashboard') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-surface-container transition-all group {{ request()->routeIs('stock.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant' }}">
                <span class="material-symbols-outlined">inventory_2</span>
                <span class="font-label-caps">STOCK</span>
            </a>
            <a href="{{ route('cogs.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-surface-container transition-all group {{ request()->routeIs('cogs.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant' }}">
                <span class="material-symbols-outlined">payments</span>
                <span class="font-label-caps">COGS</span>
            </a>
            <a href="{{ route('hpp.index') }}" class="flex items-center gap-4 px-4 py-3 hover:bg-surface-container transition-all group {{ request()->routeIs('hpp.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant' }}">
                <span class="material-symbols-outlined">analytics</span>
                <span class="font-label-caps">HPP</span>
            </a>
            <div class="border-t border-outline-variant pt-4 mt-2 px-4 flex items-center justify-between">
                <span class="text-sm text-on-surface-variant">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="font-label-caps text-label-caps text-error uppercase">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="pt-16 md:pt-0 md:pl-80 pb-28 md:pb-0">
        <div class="px-gutter max-w-7xl mx-auto py-8 md:py-10">
            @yield('content')
        </div>
    </main>

    {{-- BottomNavBar (Mobile) --}}
    <nav class="md:hidden fixed bottom-0 w-full z-50 h-20 bg-surface border-t border-outline-variant">
        <div class="flex justify-around items-center h-full px-4 w-full max-w-7xl mx-auto">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center pt-2 {{ request()->routeIs('dashboard') ? 'text-primary border-t-2 border-primary' : 'text-secondary' }}">
                <span class="material-symbols-outlined {{ request()->routeIs('dashboard') ? 'fill' : '' }}">grid_view</span>
                <span class="font-label-caps text-[10px] mt-1">Hub</span>
            </a>
            <a href="{{ route('absensi.admin.dashboard') }}" class="flex flex-col items-center justify-center pt-2 {{ request()->routeIs('absensi.*') ? 'text-primary border-t-2 border-primary' : 'text-secondary' }}">
                <span class="material-symbols-outlined {{ request()->routeIs('absensi.*') ? 'fill' : '' }}">schedule</span>
                <span class="font-label-caps text-[10px] mt-1">Attendance</span>
            </a>
            <a href="{{ route('stock.dashboard') }}" class="flex flex-col items-center justify-center pt-2 {{ request()->routeIs('stock.*') ? 'text-primary border-t-2 border-primary' : 'text-secondary' }}">
                <span class="material-symbols-outlined {{ request()->routeIs('stock.*') ? 'fill' : '' }}">inventory_2</span>
                <span class="font-label-caps text-[10px] mt-1">Stock</span>
            </a>
            <a href="{{ route('cogs.index') }}" class="flex flex-col items-center justify-center pt-2 {{ request()->routeIs('cogs.*') ? 'text-primary border-t-2 border-primary' : 'text-secondary' }}">
                <span class="material-symbols-outlined {{ request()->routeIs('cogs.*') ? 'fill' : '' }}">payments</span>
                <span class="font-label-caps text-[10px] mt-1">COGS</span>
            </a>
            <a href="{{ route('hpp.index') }}" class="flex flex-col items-center justify-center pt-2 {{ request()->routeIs('hpp.*') ? 'text-primary border-t-2 border-primary' : 'text-secondary' }}">
                <span class="material-symbols-outlined {{ request()->routeIs('hpp.*') ? 'fill' : '' }}">analytics</span>
                <span class="font-label-caps text-[10px] mt-1">HPP</span>
            </a>
        </div>
    </nav>

    {{-- Visual Accents --}}
    <div class="fixed top-0 left-0 w-1 h-full bg-primary opacity-5 pointer-events-none"></div>
    <div class="fixed top-0 right-0 w-px h-full bg-outline-variant pointer-events-none"></div>

    <script>
        // Micro-interaction for cards
        document.querySelectorAll('.hover-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-4px)';
                card.classList.add('brutalist-pop');
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0px)';
                card.classList.remove('brutalist-pop');
            });
        });

        // Close mobile nav when clicking a link
        document.querySelectorAll('#mobileNav a').forEach(link => {
            link.addEventListener('click', () => {
                document.getElementById('mobileNav').classList.add('hidden');
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
