<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Management Dashboard</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Inline theme init to prevent flash --}}
    <script>
        (function(){
            var t = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; }

        /* ===== THEME VARIABLES ===== */
        :root[data-theme="dark"] {
            --bg-body: #0a0f1c;
            --bg-sidebar: linear-gradient(180deg, #0f172a 0%, #020617 100%);
            --bg-sidebar-border: rgba(51, 65, 85, 0.5);
            --bg-card: rgba(30, 41, 59, 0.3);
            --bg-card-border: rgba(51, 65, 85, 0.5);
            --bg-input: rgba(15, 23, 42, 0.6);
            --bg-input-focus: rgba(15, 23, 42, 0.8);
            --border-input: rgba(51, 65, 85, 0.8);
            --bg-nav-hover: rgba(30, 41, 59, 0.5);
            --bg-nav-active: rgba(30, 41, 59, 1);
            --bg-table-row: rgba(15, 23, 42, 0.3);
            --bg-scrollbar-track: #0f172a;
            --bg-scrollbar-thumb: #334155;
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --text-input: #f8fafc;
            --text-label: #64748b;
            --border-subtle: rgba(51, 65, 85, 0.5);
            --shadow-card: 0 4px 30px rgba(0, 0, 0, 0.3);
        }
        :root[data-theme="light"] {
            --bg-body: #f1f5f9;
            --bg-sidebar: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            --bg-sidebar-border: #e2e8f0;
            --bg-card: rgba(255, 255, 255, 0.85);
            --bg-card-border: #e2e8f0;
            --bg-input: #ffffff;
            --bg-input-focus: #ffffff;
            --border-input: #cbd5e1;
            --bg-nav-hover: rgba(241, 245, 249, 0.8);
            --bg-nav-active: #f1f5f9;
            --bg-table-row: rgba(248, 250, 252, 0.8);
            --bg-scrollbar-track: #f1f5f9;
            --bg-scrollbar-thumb: #cbd5e1;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #94a3b8;
            --text-input: #0f172a;
            --text-label: #475569;
            --border-subtle: #e2e8f0;
            --shadow-card: 0 4px 30px rgba(0, 0, 0, 0.06);
        }

        /* ===== BASE ===== */
        body { background: var(--bg-body); color: var(--text-primary); transition: background 0.4s, color 0.4s; }
        .sidebar { background: var(--bg-sidebar); border-right: 1px solid var(--bg-sidebar-border); transition: background 0.4s, border-color 0.4s; }
        .nav-item { color: var(--text-secondary); transition: all 0.3s; }
        .nav-item:hover { background: var(--bg-nav-hover); color: var(--text-primary); box-shadow: 0 0 20px rgba(59, 130, 246, 0.4); transform: translateX(5px); }
        .nav-active { background: var(--bg-nav-active); color: #10b981; border-right: 3px solid #10b981; box-shadow: 0 0 15px rgba(16, 185, 129, 0.2); }
        .card-glass { background: var(--bg-card); backdrop-filter: blur(12px); border: 1px solid var(--bg-card-border); box-shadow: var(--shadow-card); transition: transform 0.3s, background 0.4s, border-color 0.4s, box-shadow 0.3s; }
        .card-glass:hover { transform: translateY(-5px); box-shadow: 0 10px 40px rgba(59, 130, 246, 0.25); border-color: rgba(59, 130, 246, 0.4); }

        /* ===== TABLE ROW HOVER ===== */
        .hover-glow-row:hover {
            box-shadow: inset 0 0 20px rgba(59, 130, 246, 0.1), 0 0 15px rgba(59, 130, 246, 0.1) !important;
            background-color: rgba(59, 130, 246, 0.05) !important;
            transition: all 0.3s ease;
        }
        .hover-glow-row:hover td {
            border-color: rgba(59, 130, 246, 0.3) !important;
            color: var(--text-primary) !important;
        }
        @media (max-width: 768px) { .card-glass:hover { transform: none; } }
        .progress-circle { transition: stroke-dashoffset 1s ease-out; }
        main { background: var(--bg-body); transition: background 0.4s; }

        /* ===== FORM INPUTS ===== */
        .form-input-premium { background: var(--bg-input); border: 1px solid var(--border-input); border-radius: 1rem; padding: 0.75rem 1rem; color: var(--text-input); width: 100%; transition: all 0.3s; font-size: 16px; /* prevents iOS zoom */ }
        .form-input-premium:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 20px rgba(59, 130, 246, 0.3); background: var(--bg-input-focus); }
        .form-label-premium { display: block; font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em; color: var(--text-label); margin-bottom: 0.5rem; padding-left: 0.5rem; }

        /* ===== LIGHT MODE OVERRIDES ===== */
        [data-theme="light"] .bg-slate-900\/30 { background: var(--bg-table-row) !important; }
        [data-theme="light"] .border-slate-800\/50 { border-color: var(--border-subtle) !important; }
        [data-theme="light"] .border-slate-700\/50 { border-color: var(--border-subtle) !important; }
        [data-theme="light"] .bg-slate-800\/30 { background: rgba(241,245,249,0.6) !important; }
        [data-theme="light"] .bg-slate-800\/40 { background: rgba(241,245,249,0.8) !important; }
        [data-theme="light"] .bg-slate-800\/60 { background: rgba(226,232,240,0.6) !important; }
        [data-theme="light"] .bg-slate-900\/50 { background: rgba(248,250,252,0.8) !important; }
        [data-theme="light"] .text-white { color: #0f172a !important; }
        [data-theme="light"] .text-slate-200 { color: #1e293b !important; }
        [data-theme="light"] .text-slate-300 { color: #334155 !important; }
        [data-theme="light"] .text-slate-400 { color: #475569 !important; }
        [data-theme="light"] .text-slate-500 { color: #64748b !important; }
        [data-theme="light"] .text-slate-600 { color: #94a3b8 !important; }
        [data-theme="light"] .bg-\[\#0a0f1c\] { background: var(--bg-body) !important; }
        [data-theme="light"] .bg-\[\#1e293b\] { background: #e2e8f0 !important; }
        [data-theme="light"] .border-slate-700 { border-color: #cbd5e1 !important; }
        [data-theme="light"] .border-slate-800 { border-color: #e2e8f0 !important; }
        [data-theme="light"] .bg-slate-800 { background: #e2e8f0 !important; }
        [data-theme="light"] .bg-slate-900 { background: #f1f5f9 !important; }
        [data-theme="light"] .hover\:bg-slate-700:hover { background: #cbd5e1 !important; }
        [data-theme="light"] .divide-slate-800\/50 > * + * { border-color: #e2e8f0 !important; }
        [data-theme="light"] .sidebar { box-shadow: 2px 0 20px rgba(0,0,0,0.05); }
        [data-theme="light"] .bg-emerald-500\/10 { background: rgba(16,185,129,0.08) !important; }
        [data-theme="light"] .bg-blue-500\/10 { background: rgba(59,130,246,0.08) !important; }
        [data-theme="light"] .bg-rose-500\/10 { background: rgba(244,63,94,0.08) !important; }
        [data-theme="light"] .bg-yellow-500\/10 { background: rgba(234,179,8,0.08) !important; }
        [data-theme="light"] .text-slate-800 { color: #e2e8f0 !important; }
        [data-theme="light"] .blur-\[100px\] { opacity: 0.3; }
        [data-theme="light"] .blur-\[120px\] { opacity: 0.3; }

        /* ===== SEARCH OVERLAY ===== */
        .search-overlay { display: none; position: fixed; inset: 0; background: rgba(10, 15, 28, 0.95); backdrop-filter: blur(16px); z-index: 100; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s; padding: 1.5rem; }
        .search-overlay.active { display: flex; opacity: 1; }
        .search-input-container { width: 100%; max-width: 700px; position: relative; max-height: 90vh; overflow-y: auto; padding: 1rem; }
        .search-input-premium { background: transparent; border: none; border-bottom: 2px solid #3b82f6; width: 100%; padding: 1rem; color: #fff; font-size: 1.25rem; sm:font-size: 1.75rem; font-weight: 700; text-align: center; }
        .search-input-premium:focus { outline: none; border-color: #10b981; box-shadow: 0 10px 20px -10px rgba(16, 185, 129, 0.4); }

        /* ===== TABLE RESPONSIVENESS ===== */
        .table-container-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 1rem;
        }
        .table-container-responsive::-webkit-scrollbar { height: 4px; }
        .table-container-responsive::-webkit-scrollbar-track { background: var(--bg-scrollbar-track); }
        .table-container-responsive::-webkit-scrollbar-thumb { background: var(--bg-scrollbar-thumb); border-radius: 10px; }

        /* ===== NOTIFICATION DROPDOWN ===== */
        .notification-dropdown { display: none; position: absolute; top: 100%; right: 0; width: 300px; background: #1e293b; border: 1px solid rgba(51, 65, 85, 0.5); border-radius: 1.5rem; margin-top: 1rem; box-shadow: 0 10px 40px rgba(0,0,0,0.5); z-index: 50; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s; }
        .notification-dropdown.active { display: block; opacity: 1; transform: translateY(0); }
        .notification-header { padding: 1rem 1.5rem; border-bottom: 1px solid rgba(51, 65, 85, 0.5); background: rgba(15, 23, 42, 0.3); }
        .notification-item { padding: 1rem 1.5rem; display: flex; gap: 1rem; align-items: flex-start; transition: background 0.3s; border-bottom: 1px solid rgba(51, 65, 85, 0.3); cursor: pointer; }
        .notification-item:hover { background: rgba(59, 130, 246, 0.05); }
        .notification-dot { width: 8px; h: 8px; border-radius: 50%; flex-shrink: 0; margin-top: 4px; }
        .notification-icon-wrapper { width: 32px; height: 32px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }

        /* ===== QUICK SEARCH ENHANCEMENTS ===== */
        .search-results-section { margin-top: 2rem; sm:margin-top: 3rem; text-align: left; display: grid; grid-template-cols: 1fr; md:grid-template-cols: 1fr 1fr; gap: 1rem; sm:gap: 2rem; width: 100%; }
        .search-section-title { font-[900] text-[10px] uppercase tracking-[0.3em] text-slate-500 mb-4 block; }
        .search-item { display: flex; align-items: center; gap: 1rem; padding: 0.75rem 1rem; border-radius: 1rem; transition: all 0.3s; cursor: pointer; border: 1px solid transparent; }
        .search-item:hover { background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.3); transform: translateX(5px); box-shadow: 0 0 20px rgba(59, 130, 246, 0.1); }
        .search-action-icon { width: 32px; height: 32px; background: rgba(15, 23, 42, 0.6); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #3b82f6; }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-scrollbar-track); }
        ::-webkit-scrollbar-thumb { background: var(--bg-scrollbar-thumb); border-radius: 10px; }

        /* ===== TOGGLE BUTTON ===== */
        .theme-btn { transition: all 0.3s; cursor: pointer; }
        .theme-btn:hover { box-shadow: 0 0 15px rgba(59, 130, 246, 0.4); }

        /* ===== MOBILE SIDEBAR ===== */
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); z-index: 40; opacity: 0; transition: opacity 0.3s; }
        .sidebar-overlay.active { display: block; opacity: 1; }

        @media (max-width: 1023px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.35s cubic-bezier(0.4,0,0.2,1), background 0.4s; width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0 !important; }
        }
        @media (min-width: 1024px) {
            @if(!isset($hideSidebar) || !$hideSidebar)
            .sidebar { transform: translateX(0) !important; position: fixed; inset-y: 0; left: 0; }
            .main-content { margin-left: 280px !important; width: calc(100% - 280px) !important; }
            @else
            .main-content { margin-left: 0 !important; width: 100% !important; }
            @endif
        }

        /* ===== MOBILE HEADER ===== */
        .mobile-hamburger { display: none; }
        @media (max-width: 1023px) {
            .mobile-hamburger { display: flex; }
            .desktop-header-items { display: none; }
        }
        @media (min-width: 1024px) {
            .mobile-bottom-nav { display: none !important; }
            @if(!isset($hideSidebar) || !$hideSidebar)
            #topHeader { left: 280px !important; }
            @endif
        }
        @media print {
            aside, header, .mobile-bottom-nav, .desktop-header-items, .mobile-hamburger, .sidebar-overlay, .theme-toggle, .no-print, .notification-dropdown, .search-overlay, form[action*="logout"] { display: none !important; }
            main, .main-content { margin: 0 !important; padding: 0 !important; background: #fff !important; width: 100% !important; min-height: auto !important; position: static !important; }
            body { background: #fff !important; color: #000 !important; overflow: visible !important; width: 100% !important; height: auto !important; }
            .card-glass { background: transparent !important; box-shadow: none !important; border: 1px solid #eee !important; color: #000 !important; backdrop-filter: none !important; transform: none !important; }
            .print-only { display: block !important; visibility: visible !important; }
            .no-print { visibility: hidden !important; height: 0 !important; overflow: hidden !important; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; border-color: #eee !important; }
            h1, h2, h3, h4, h5, h6, p, span, td, th { color: #000 !important; }
        }
        .print-only { display: none; }

        /* ===== MOBILE PAGE ACTION BUTTONS ===== */
        .mobile-page-actions button,
        .mobile-page-actions a {
            padding: 0.4rem 0.55rem !important;
            border-radius: 0.6rem !important;
            font-size: 0.6rem !important;
        }
        .mobile-page-actions .hidden.sm\:inline {
            display: none !important;
        }
    </style>
    @yield('styles')
</head>
<body class="overflow-x-hidden bg-[var(--bg-body)] text-[var(--text-primary)] transition-colors duration-400">
    <!-- Mobile Sidebar Overlay -->
    @if(!isset($hideSidebar) || !$hideSidebar)
    <div id="sidebarOverlay" class="sidebar-overlay" onclick="closeSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="w-[280px] sidebar flex flex-col h-screen fixed inset-y-0 left-0 z-50">
        <!-- Close button (mobile) -->
        <button onclick="closeSidebar()" class="lg:hidden absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-lg hover:bg-slate-800/50 text-slate-400 z-50">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <div class="p-8 flex flex-col items-center gap-2">
            <div class="w-12 h-12 bg-emerald-500 rounded-[1.2rem] flex items-center justify-center shadow-[0_0_30px_rgba(16,185,129,0.4)]">
                <i data-lucide="line-chart" class="text-white w-7 h-7" style="color:#fff!important"></i>
            </div>
            <div class="text-center mt-2">
                <h1 class="text-xl font-black tracking-tighter uppercase leading-tight text-white">Management</h1>
                <p class="text-[9px] text-slate-500 font-bold tracking-[0.3em] uppercase">Project Monitor</p>
            </div>
        </div>

        <nav class="flex-1 px-6 space-y-8 mt-4 overflow-y-auto">
            <div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-4 px-2">Core</p>
                <a href="{{ route('dashboard') }}" onclick="closeSidebar()" class="nav-item {{ request()->routeIs('dashboard*') ? 'nav-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold">
                    <i data-lucide="layout-grid" class="w-5 h-5 {{ request()->routeIs('dashboard*') ? 'text-emerald-500' : '' }}"></i>
                    Dashboard
                </a>
            </div>

            @if(auth()->user()->isSuperAdmin())
            <div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-4 px-2">Manajemen User</p>
                <a href="{{ route('users.index') }}" onclick="closeSidebar()" class="nav-item {{ request()->routeIs('users.*') ? 'nav-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-400">
                    <i data-lucide="users" class="w-5 h-5 {{ request()->routeIs('users.*') ? 'text-emerald-500' : '' }}"></i>
                    User Control
                </a>
            </div>
            @endif

            <div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-4 px-2">Manajemen Perusahaan</p>
                <a href="{{ route('companies.index') }}" onclick="closeSidebar()" class="nav-item {{ request()->routeIs('companies.*') ? 'nav-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-400">
                    <i data-lucide="building" class="w-5 h-5 {{ request()->routeIs('companies.*') ? 'text-emerald-500' : '' }}"></i>
                    Profil PT
                </a>
                @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminOperator())
                <a href="{{ route('employees.index') }}" onclick="closeSidebar()" class="nav-item {{ request()->routeIs('employees.*') ? 'nav-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-400">
                    <i data-lucide="user-check" class="w-5 h-5 {{ request()->routeIs('employees.*') ? 'text-emerald-500' : '' }}"></i>
                    Pegawai
                </a>
                @endif
                <a href="{{ route('projects.index') }}" onclick="closeSidebar()" class="nav-item {{ request()->routeIs('projects.*') ? 'nav-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-400">
                    <i data-lucide="folder-open" class="w-5 h-5 {{ request()->routeIs('projects.*') ? 'text-emerald-500' : '' }}"></i>
                    Data Proyek
                </a>
            </div>

            <!-- Removed Performance Data from sidebar to force project-first navigation -->

            @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminOperator())
            <div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-4 px-2">Laporan</p>
                <a href="{{ route('reports.index') }}" onclick="closeSidebar()" class="nav-item {{ request()->routeIs('reports.*') ? 'nav-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-400">
                    <i data-lucide="pie-chart" class="w-5 h-5 {{ request()->routeIs('reports.*') ? 'text-emerald-500' : '' }}"></i>
                    Generate Laporan
                </a>
            </div>
            @endif
        </nav>

        <div class="p-6">
            <div class="bg-slate-900/50 rounded-2xl p-4 border border-slate-800 hover:shadow-[0_0_30px_rgba(59,130,246,0.2)] transition-all">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-500"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-tight">System Status</p>
                        <p class="text-xs font-black text-emerald-500">ONLINE</p>
                    </div>
                </div>
                <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                    <div class="bg-emerald-500 h-full w-[95%]"></div>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-6 hidden lg:block">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-2xl border border-rose-900/40 text-rose-500 bg-rose-500/5 hover:bg-rose-500/10 hover:shadow-[0_0_20px_rgba(59,130,246,0.3)] transition-all font-bold text-xs uppercase tracking-widest">
                    <i data-lucide="log-out" class="w-4 h-4 text-rose-500"></i> Logout
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="mt-4 lg:hidden">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-2xl border border-rose-900/40 text-rose-500 bg-rose-500/5 hover:bg-rose-500/10 hover:shadow-[0_0_20px_rgba(59,130,246,0.3)] transition-all font-bold text-xs uppercase tracking-widest">
                    <i data-lucide="log-out" class="w-4 h-4 text-rose-500"></i> Logout
                </button>
            </form>
        </div>
    </aside>
    @endif

    <!-- Main Content -->
    <main class="main-content flex-1 min-h-screen overflow-x-hidden w-full relative">
        <!-- Top Header -->
        <header id="topHeader" class="fixed top-0 left-0 right-0 z-45 bg-[var(--bg-body)]/95 backdrop-blur-md border-b border-[var(--border-subtle)] px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center transition-colors duration-400 shadow-sm">
            <!-- Left: Hamburger + Title -->
            <div class="flex items-center gap-3">
                @if(isset($hideSidebar) && $hideSidebar)
                <a href="{{ route('reports.index') }}" class="w-10 h-10 flex items-center justify-center rounded-xl border transition-all hover:bg-slate-800/10 dark:hover:bg-slate-800/50" style="background:var(--bg-card);border-color:var(--bg-card-border);">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </a>
                @else
                <button onclick="openSidebar()" class="mobile-hamburger w-10 h-10 items-center justify-center rounded-xl border transition-all" style="background:var(--bg-card);border-color:var(--bg-card-border);">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                @endif
                <h2 class="text-base sm:text-lg lg:text-xl font-black uppercase tracking-[0.15em] lg:tracking-[0.2em]">@yield('page_title', 'Dashboard')</h2>
            </div>

            <!-- Right: Desktop Items -->
            <div class="desktop-header-items flex items-center gap-3 lg:gap-4">
                {{-- Injected page actions (e.g. Print, Export buttons) --}}
                @hasSection('header_actions')
                    <div class="flex items-center gap-2 header-page-actions">
                        @yield('header_actions')
                    </div>
                @endif

                <!-- Theme Toggle -->
                <div id="themeToggle" class="flex items-center p-1 rounded-full border" style="background:var(--bg-card);border-color:var(--bg-card-border);">
                    <button id="btnDark" class="theme-btn w-8 h-8 flex items-center justify-center rounded-full" title="Dark Mode">
                        <i data-lucide="moon" class="w-4 h-4"></i>
                    </button>
                    <button id="btnLight" class="theme-btn w-8 h-8 flex items-center justify-center rounded-full" title="Light Mode">
                        <i data-lucide="sun" class="w-4 h-4"></i>
                    </button>
                </div>

                <div class="px-6 py-2.5 rounded-2xl border flex items-center gap-3" style="background:var(--bg-card);border-color:var(--bg-card-border);">
                    <div class="w-2.5 h-2.5 bg-emerald-500 rounded-full shadow-[0_0_10px_rgba(16,185,129,0.5)]"></div>
                    <span class="text-xs font-medium" style="color:var(--text-secondary);">Welcome, <span class="font-black" style="color:var(--text-primary);">{{ auth()->user()->name }}</span></span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-4 py-2.5 rounded-2xl border border-rose-900/40 text-rose-500 bg-rose-500/5 hover:bg-rose-500/10 hover:shadow-[0_0_20px_rgba(59,130,246,0.3)] transition-all font-bold text-xs uppercase tracking-widest">
                        <i data-lucide="log-out" class="w-4 h-4 text-rose-500"></i> Logout
                    </button>
                </form>
            </div>

            <!-- Right: Mobile Items (theme + user + page actions) -->
            <div class="flex items-center gap-2 lg:hidden">
                {{-- Mobile page actions (Print, Export, etc.) --}}
                @hasSection('header_actions')
                    <div class="flex items-center gap-1.5 mobile-page-actions">
                        @yield('header_actions')
                    </div>
                @endif

                <div class="flex items-center p-1 rounded-full border" style="background:var(--bg-card);border-color:var(--bg-card-border);">
                    <button id="btnDarkMobile" class="theme-btn w-7 h-7 flex items-center justify-center rounded-full" title="Dark">
                        <i data-lucide="moon" class="w-3.5 h-3.5"></i>
                    </button>
                    <button id="btnLightMobile" class="theme-btn w-7 h-7 flex items-center justify-center rounded-full" title="Light">
                        <i data-lucide="sun" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
                <div class="w-9 h-9 rounded-xl flex items-center justify-center font-black text-sm" style="background:var(--bg-card);border:1px solid var(--bg-card-border);color:var(--text-primary);">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        <div class="px-4 sm:px-6 lg:px-8 pt-20">
            @if(session('success'))
                <div class="mb-6 p-4 rounded-2xl border text-sm font-bold" style="background:rgba(16,185,129,0.08);border-color:rgba(16,185,129,0.2);color:#10b981;">
                    <i data-lucide="check-circle" class="w-4 h-4 inline-block mr-1"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 p-4 rounded-2xl border text-sm font-bold" style="background:rgba(244,63,94,0.08);border-color:rgba(244,63,94,0.2);color:#f43f5e;">
                    <i data-lucide="alert-circle" class="w-4 h-4 inline-block mr-1"></i> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script>
        // Sidebar Toggle
        function openSidebar() {
            document.getElementById('sidebar').classList.add('open');
            document.getElementById('sidebarOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
            lucide.createIcons();
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('active');
            document.body.style.overflow = '';
        }

        // Theme Toggle Logic
        (function(){
            var html = document.documentElement;
            var btnDark = document.getElementById('btnDark');
            var btnLight = document.getElementById('btnLight');
            var btnDarkM = document.getElementById('btnDarkMobile');
            var btnLightM = document.getElementById('btnLightMobile');

            function getSystemTheme() {
                return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }

            function applyTheme(theme, isManual = true) {
                html.setAttribute('data-theme', theme);
                if (isManual) {
                    localStorage.setItem('theme', theme);
                }
                updateButtons(theme);
                lucide.createIcons();
            }

            function updateButtons(theme) {
                var darks = [btnDark, btnDarkM];
                var lights = [btnLight, btnLightM];
                if (theme === 'dark') {
                    darks.forEach(function(b){ if(b){ b.style.background='#1e293b'; b.style.color='#f8fafc'; b.style.boxShadow='0 2px 8px rgba(0,0,0,0.15)'; }});
                    lights.forEach(function(b){ if(b){ b.style.background='transparent'; b.style.color='#64748b'; b.style.boxShadow='none'; }});
                } else {
                    lights.forEach(function(b){ if(b){ b.style.background='#ffffff'; b.style.color='#0f172a'; b.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'; }});
                    darks.forEach(function(b){ if(b){ b.style.background='transparent'; b.style.color='#94a3b8'; b.style.boxShadow='none'; }});
                }
            }

            // Initialization
            var savedTheme = localStorage.getItem('theme');
            var initialTheme = savedTheme || getSystemTheme();
            applyTheme(initialTheme, !!savedTheme);

            // Listen for system theme changes
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
                if (!localStorage.getItem('theme')) {
                    applyTheme(e.matches ? 'dark' : 'light', false);
                }
            });

            // Manual triggers
            [btnDark, btnDarkM].forEach(function(b){ if(b) b.addEventListener('click', function(){ applyTheme('dark', true); }); });
            [btnLight, btnLightM].forEach(function(b){ if(b) b.addEventListener('click', function(){ applyTheme('light', true); }); });
        })();

        lucide.createIcons();
    </script>
    <script src="https://unpkg.com/chart.js@3.9.1/dist/chart.min.js"></script>
    <script src="https://unpkg.com/chartjs-plugin-datalabels@2.0.0/dist/chartjs-plugin-datalabels.min.js"></script>
    @yield('scripts')
</body>
</html>
