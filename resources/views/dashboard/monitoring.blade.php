@extends('layouts.premium')

@section('title', 'Project Monitoring')
@section('page_title', 'Dashboard')

@section('content')
        <!-- Dynamic Content Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 lg:mb-8">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 sm:w-12 sm:h-12 card-glass rounded-2xl flex items-center justify-center border border-slate-700/50">
                    <i data-lucide="building-2" class="text-slate-300 w-5 h-5 sm:w-6 sm:h-6"></i>
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-bold">{{ $project->name ?? 'PT. Dian Bangun Negeri' }}</h3>
                    <p class="text-[10px] sm:text-xs text-slate-400 font-medium">Project Monitoring System</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="hidden sm:flex items-center gap-2">
                    <a href="{{ route('finances.create') }}?type=cash_in" class="btn btn-success px-3 py-2 rounded-full text-[11px] font-bold uppercase tracking-widest hover:bg-emerald-600">
                        <i data-lucide="arrow-up" class="w-4 h-4"></i> Cash In
                    </a>
                    <a href="{{ route('finances.create') }}?type=cash_out" class="btn btn-danger px-3 py-2 rounded-full text-[11px] font-bold uppercase tracking-widest hover:bg-red-600">
                        <i data-lucide="arrow-down" class="w-4 h-4"></i> Cash Out
                    </a>
                </div>
                <div class="relative">
                    <button id="notificationBtn" class="focus:outline-none transition-all active:scale-95 hover:shadow-[0_0_15px_rgba(59,130,246,0.4)] rounded-full p-1">
                        <i data-lucide="bell" class="w-5 h-5 sm:w-6 sm:h-6 text-slate-500 hover:text-slate-300 cursor-pointer"></i>
                        <span class="absolute top-0 right-0 w-2 h-2 bg-yellow-400 rounded-full border-2" style="border-color:var(--bg-body);"></span>
                    </button>
                    <!-- Notification Dropdown -->
                    <div id="notificationDropdown" class="notification-dropdown">
                        <div class="notification-header flex justify-between items-center">
                            <h4 class="text-[10px] font-black uppercase tracking-widest text-slate-400">Notifikasi</h4>
                            <span class="text-[8px] font-black text-blue-500 uppercase cursor-pointer">Tandai semua dibaca</span>
                        </div>
                        <div class="max-h-[350px] overflow-y-auto">
                            <!-- Notification 1: Warning -->
                            <a href="{{ route('budget.index', $project->id ?? 1) }}" class="notification-item">
                                <div class="notification-icon-wrapper bg-rose-500/10 text-rose-500">
                                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-[11px] font-bold text-slate-200 leading-tight mb-1">Peringatan Anggaran: Pengadaan Material</p>
                                    <p class="text-[10px] text-slate-500 font-medium">Pengeluaran telah mencapai 95% dari rencana anggaran.</p>
                                    <p class="text-[9px] text-slate-600 font-black uppercase mt-2">2 JAM YANG LALU</p>
                                </div>
                                <div class="notification-dot bg-rose-500 shadow-[0_0_10px_rgba(244,63,94,0.5)]"></div>
                            </a>
                            <!-- Notification 2: Update -->
                            <a href="{{ route('sales.index') }}" class="notification-item">
                                <div class="notification-icon-wrapper bg-emerald-500/10 text-emerald-500">
                                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-[11px] font-bold text-slate-200 leading-tight mb-1">5 Unit Terjual di Tahap 1</p>
                                    <p class="text-[10px] text-slate-500 font-medium">Input penjualan baru terdeteksi for {{ $project->name ?? 'Proyek' }}.</p>
                                    <p class="text-[9px] text-slate-600 font-black uppercase mt-2">KEMARIN</p>
                                </div>
                            </a>
                            <!-- Notification 3: System -->
                            <a href="{{ route('reports.index') }}" class="notification-item">
                                <div class="notification-icon-wrapper bg-blue-500/10 text-blue-500">
                                    <i data-lucide="file-text" class="w-4 h-4"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-[11px] font-bold text-slate-200 leading-tight mb-1">Laporan Bulanan Siap</p>
                                    <p class="text-[10px] text-slate-500 font-medium">Laporan pemantauan bulan Februari kini sudah tersedia.</p>
                                    <p class="text-[9px] text-slate-600 font-black uppercase mt-2">3 HARI YANG LALU</p>
                                </div>
                            </a>
                        </div>
                        <div class="p-4 bg-slate-900/30 text-center border-t border-slate-800">
                            <a href="{{ route('reports.index') }}" class="text-[9px] font-black text-slate-500 uppercase tracking-widest cursor-pointer hover:text-blue-500 transition-colors">Lihat Semua Notifikasi</a>
                        </div>
                    </div>
                </div>
                <button id="searchBtn" class="focus:outline-none transition-all active:scale-95 hover:shadow-[0_0_15px_rgba(59,130,246,0.4)] rounded-full p-1">
                    <i data-lucide="search" class="w-5 h-5 sm:w-6 sm:h-6 text-slate-500 hover:text-slate-300 cursor-pointer"></i>
                </button>
            </div>
        </div>

        <!-- Search Overlay -->
        <div id="searchOverlay" class="search-overlay">
            <div class="search-input-container">
                <input type="text" id="searchInput" class="search-input-premium" placeholder="CARI PROYEK, UNIT, ATAU PEGAWAI...">
                
                <div class="search-results-section">
                    <!-- Quick Actions -->
                    <div>
                        <span class="search-section-title">Aksi Cepat</span>
                        <div class="space-y-2">
                            <a href="{{ route('budget.create', $project->id ?? 1) }}" class="search-item group">
                                <div class="search-action-icon"><i data-lucide="plus-square" class="w-4 h-4"></i></div>
                                <div>
                                    <p class="text-xs font-black text-slate-200 uppercase tracking-tighter">Tambah Item Anggaran</p>
                                    <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">Pintasan ke perencanaan</p>
                                </div>
                            </a>
                            <a href="{{ route('budget.export', $project->id ?? 1) }}" class="search-item group">
                                <div class="search-action-icon"><i data-lucide="file-down" class="w-4 h-4"></i></div>
                                <div>
                                    <p class="text-xs font-black text-slate-200 uppercase tracking-tighter">Ekspor PDF Proyek</p>
                                    <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">Unduh status saat ini</p>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Recent items -->
                    <div>
                        <span class="search-section-title">Proyek Terakhir</span>
                        <div class="space-y-2">
                            <div class="search-item">
                                <div class="w-8 h-8 rounded-lg bg-emerald-500/20 text-emerald-500 flex items-center justify-center font-black text-[10px]">{{ substr($project->name ?? 'P', 0, 1) }}</div>
                                <div>
                                    <p class="text-xs font-black text-slate-200 uppercase tracking-tighter">{{ $project->name ?? 'Proyek Saat Ini' }}</p>
                                    <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">Terakhir dilihat 5 menit lalu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest text-center mt-12 opacity-50">Tekan ESC untuk menutup atau klik di luar kotak</p>
            </div>
        </div>

        <!-- 4 Columns Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-6 lg:mb-8">
            <!-- Total Budget -->
            <div class="card-glass p-4 sm:p-6 rounded-2xl sm:rounded-3xl border-l-4 border-blue-500 relative overflow-hidden group">
                <div class="flex justify-between items-center mb-3 sm:mb-6">
                    <span class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Budget</span>
                    <i data-lucide="wallet" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-blue-500"></i>
                </div>
                <div class="space-y-1">
                    <h4 class="text-lg sm:text-2xl font-black">{{ $totalBudgetPlanFormatted }}</h4>
                    <p class="text-[10px] sm:text-xs text-emerald-500 font-bold flex items-center gap-1">
                        <i data-lucide="trending-up" class="w-3 h-3"></i> +5.2%
                    </p>
                </div>
            </div>

            <!-- Actual -->
            <div class="card-glass p-4 sm:p-6 rounded-2xl sm:rounded-3xl border-l-4 border-emerald-500 relative overflow-hidden">
                <div class="flex justify-between items-center mb-3 sm:mb-6">
                    <span class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-widest">Actual</span>
                    <i data-lucide="credit-card" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-500"></i>
                </div>
                <div class="space-y-1">
                    <h4 class="text-lg sm:text-2xl font-black">{{ $totalBudgetActualFormatted }}</h4>
                    <p class="text-[10px] sm:text-xs text-emerald-500 font-bold flex items-center gap-1">
                        <i data-lucide="trending-up" class="w-3 h-3"></i> +3.1%
                    </p>
                </div>
            </div>

            <!-- Deviasi -->
            <div class="card-glass p-4 sm:p-6 rounded-2xl sm:rounded-3xl border-l-4 border-yellow-400 relative overflow-hidden">
                <div class="flex justify-between items-center mb-3 sm:mb-6">
                    <span class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-widest">Deviasi</span>
                    <i data-lucide="alert-circle" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-yellow-400"></i>
                </div>
                <div class="space-y-1">
                    <h4 class="text-lg sm:text-2xl font-black">{{ $budgetDeviationFormatted }}</h4>
                    <p class="text-[10px] sm:text-xs text-rose-500 font-bold flex items-center gap-1">
                        <i data-lucide="trending-down" class="w-3 h-3"></i> -1.2%
                    </p>
                </div>
            </div>

            <!-- Progress -->
            <div class="card-glass p-4 sm:p-6 rounded-2xl sm:rounded-3xl border-l-4 border-blue-400 relative overflow-hidden">
                <div class="flex justify-between items-center mb-3 sm:mb-6">
                    <span class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-widest">Progress</span>
                    <i data-lucide="bolt" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-blue-500"></i>
                </div>
                <div class="space-y-1">
                    <h4 class="text-lg sm:text-2xl font-black">{{ number_format($budgetProgress, 2, ',', '.') }}%</h4>
                    <p class="text-[10px] sm:text-xs text-blue-400 font-bold flex items-center gap-1">
                        <i data-lucide="trending-up" class="w-3 h-3"></i> +2.5%
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6 items-stretch">
            <!-- Unit Summary Circular -->
            <div class="lg:col-span-7 card-glass p-5 sm:p-8 rounded-2xl sm:rounded-[2rem] border border-slate-700/50">
                <div class="flex justify-between items-center mb-6 sm:mb-10">
                    <h3 class="font-black tracking-tight text-base sm:text-lg">Unit Summary</h3>
                    <i data-lucide="more-horizontal" class="text-slate-500"></i>
                </div>
                <div class="flex flex-col sm:flex-row items-center gap-6 sm:gap-12">
                    <div class="relative w-28 h-28 sm:w-36 sm:h-36">
                        <svg class="w-full h-full" viewBox="0 0 100 100">
                            <circle class="text-slate-800" stroke-width="8" stroke="currentColor" fill="transparent" r="40" cx="50" cy="50"/>
                            <circle class="text-emerald-500 progress-circle" stroke-width="8" stroke-dasharray="251.2" stroke-dashoffset="{{ 251.2 * (1 - $circularProgress / 100) }}" stroke-linecap="round" stroke="currentColor" fill="transparent" r="40" cx="50" cy="50"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-2xl sm:text-3xl font-black">{{ $circularProgress }}%</span>
                        </div>
                    </div>
                    <div class="space-y-4 text-center sm:text-left">
                        <div>
                            <h4 class="font-black text-base sm:text-lg">Overall Unit Progress</h4>
                            <p class="text-xs text-slate-400 font-medium opacity-80 mt-1">High completion rate in Phase 1</p>
                        </div>
                        <div class="flex flex-wrap justify-center sm:justify-start gap-2 sm:gap-3">
                            <span class="px-3 sm:px-4 py-1.5 bg-emerald-500/10 text-emerald-500 text-[9px] sm:text-[10px] font-black rounded-full border border-emerald-500/20">PHASE 1: 92%</span>
                            <span class="px-3 sm:px-4 py-1.5 bg-yellow-500/10 text-yellow-500 text-[9px] sm:text-[10px] font-black rounded-full border border-yellow-500/20">PHASE 2: 28%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sales Target -->
            <div class="lg:col-span-5 card-glass p-5 sm:p-8 rounded-2xl sm:rounded-[2rem] border border-slate-700/50">
                <div class="flex justify-between items-center mb-6 sm:mb-8">
                    <h3 class="font-black tracking-tight text-base sm:text-lg">Sales Target</h3>
                    <div class="flex gap-3 sm:gap-4">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                            <span class="text-[9px] sm:text-[10px] uppercase font-black text-slate-500 tracking-tighter">Target</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 bg-yellow-400 rounded-full"></span>
                            <span class="text-[9px] sm:text-[10px] uppercase font-black text-slate-500 tracking-tighter">Achieved</span>
                        </div>
                    </div>
                </div>
                <div class="h-32 sm:h-40 flex items-end justify-between gap-1 relative mt-4 px-4">
                    @php
                        $months = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN'];
                        $targets = [60, 100, 70, 80, 65, 70];
                        $achieved = [40, 65, 55, 60, 75, 50];
                    @endphp
                    @foreach($months as $i => $month)
                    <div class="flex-1 flex flex-col items-center gap-2 group">
                        <div class="w-full flex justify-center gap-0.5 sm:gap-1 items-end h-[80px] sm:h-[100px]">
                            <div class="w-2 sm:w-2.5 bg-emerald-500 rounded-sm hover:brightness-125 transition-all" style="height: {{ $targets[$i] }}%"></div>
                            <div class="w-2 sm:w-2.5 bg-yellow-400 rounded-sm hover:brightness-125 transition-all" style="height: {{ $achieved[$i] }}%"></div>
                        </div>
                        <span class="text-[8px] sm:text-[9px] font-black text-slate-600 tracking-tighter">{{ $month }}</span>
                    </div>
                    @endforeach
                    <div class="absolute -left-2 top-0 bottom-8 flex flex-col justify-between text-[7px] sm:text-[8px] font-black text-slate-700">
                        <span>20</span><span>15</span><span>10</span><span>5</span><span>0</span>
                    </div>
                </div>
            </div>

            <!-- Unit Detail Grid -->
            <div class="lg:col-span-7 card-glass p-5 sm:p-8 rounded-2xl sm:rounded-[2rem] border border-slate-700/50">
                <div class="flex items-center gap-3 mb-6 sm:mb-10">
                    <div class="w-1.5 h-6 bg-blue-500 rounded-full"></div>
                    <h3 class="font-black tracking-tight text-base sm:text-lg">Unit Summary</h3>
                </div>
                <div class="flex items-end justify-between mb-8 sm:mb-12">
                    <div class="space-y-1">
                        <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Rencana Unit</p>
                        <h4 class="text-4xl sm:text-6xl font-black tabular-nums">{{ $totalUnits }}</h4>
                    </div>
                    <div class="w-16 h-16 sm:w-20 sm:h-20 bg-blue-600/10 rounded-full flex items-center justify-center border-4 border-blue-500/20 shadow-[0_0_30px_rgba(59,130,246,0.15)]">
                        <span class="text-blue-500 font-black text-2xl sm:text-3xl">{{ $totalUnits }}</span>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4 sm:gap-8 p-2 sm:p-4 mb-6">
                    <div class="text-center">
                        <p class="text-[9px] sm:text-[10px] font-black text-blue-500 uppercase tracking-[0.15em] sm:tracking-[0.2em] mb-2">Sold</p>
                        <p class="text-2xl sm:text-4xl font-black">{{ $soldUnits }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-[9px] sm:text-[10px] font-black text-blue-500 uppercase tracking-[0.15em] sm:tracking-[0.2em] mb-2">Ready</p>
                        <p class="text-2xl sm:text-4xl font-black">{{ $readyStockUnits }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-[9px] sm:text-[10px] font-black text-orange-500 uppercase tracking-[0.15em] sm:tracking-[0.2em] mb-2">Progress</p>
                        <p class="text-2xl sm:text-4xl font-black">{{ $progressUnits }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 sm:gap-4">
                    <a href="{{ route('units.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white py-3 sm:py-4 rounded-xl sm:rounded-2xl font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all shadow-lg shadow-emerald-900/20" style="color:#fff!important;">
                        <i data-lucide="plus-circle" class="w-4 h-4 sm:w-5 sm:h-5"></i> Tambah Unit
                    </a>
                    <a href="{{ route('sales.create') }}" class="bg-slate-800 border border-slate-700 text-slate-300 py-3 sm:py-4 rounded-xl sm:rounded-2xl font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all hover:bg-slate-700">
                        <i data-lucide="shopping-cart" class="w-4 h-4 sm:w-5 sm:h-5"></i> Penjualan
                    </a>
                </div>
            </div>

            <!-- Actual / Realisasi -->
            <div class="lg:col-span-5 card-glass p-5 sm:p-8 rounded-2xl sm:rounded-[2rem] border border-slate-700/50">
                <div class="flex justify-between items-center mb-6 sm:mb-10">
                    <h3 class="font-black tracking-tight text-base sm:text-lg">Actual / Realisasi</h3>
                    <a href="{{ route('budget.index', ['project' => $project->id, 'tab' => 'actual']) }}" class="text-blue-500 text-[10px] sm:text-xs font-black uppercase tracking-widest hover:underline decoration-2 underline-offset-4">View Detail</a>
                </div>
                <div class="space-y-6 sm:space-y-8">
                    <div class="group">
                        <div class="flex justify-between text-[9px] sm:text-[10px] font-black uppercase tracking-widest mb-3">
                            <span class="text-slate-500 group-hover:text-slate-300">Material Procurement</span>
                            <span class="text-emerald-500">{{ $materialProgress }}%</span>
                        </div>
                        <div class="h-2 sm:h-2.5 bg-slate-900 border border-slate-800 rounded-full p-0.5 overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full shadow-[0_0_15px_rgba(16,185,129,0.4)] transition-all duration-1000" style="width: {{ min(100, $materialProgress) }}%"></div>
                        </div>
                    </div>
                    <div class="group">
                        <div class="flex justify-between text-[9px] sm:text-[10px] font-black uppercase tracking-widest mb-3">
                            <span class="text-slate-500 group-hover:text-slate-300">Labor Distribution</span>
                            <span class="text-yellow-400">{{ $laborProgress }}%</span>
                        </div>
                        <div class="h-2 sm:h-2.5 bg-slate-900 border border-slate-800 rounded-full p-0.5 overflow-hidden">
                            <div class="h-full bg-yellow-400 rounded-full shadow-[0_0_15px_rgba(250,204,21,0.4)] transition-all duration-1000" style="width: {{ min(100, $laborProgress) }}%"></div>
                        </div>
                    </div>
                    <div class="group">
                        <div class="flex justify-between text-[9px] sm:text-[10px] font-black uppercase tracking-widest mb-3">
                            <span class="text-slate-500 group-hover:text-slate-300">Site Development</span>
                            <span class="text-blue-500">{{ $siteProgress }}%</span>
                        </div>
                        <div class="h-2 sm:h-2.5 bg-slate-900 border border-slate-800 rounded-full p-0.5 overflow-hidden">
                            <div class="h-full bg-blue-500 rounded-full shadow-[0_0_15px_rgba(59,130,246,0.4)] transition-all duration-1000" style="width: {{ min(100, $siteProgress) }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const notifBtn = document.getElementById('notificationBtn');
        const notifDropdown = document.getElementById('notificationDropdown');
        const searchBtn = document.getElementById('searchBtn');
        const searchOverlay = document.getElementById('searchOverlay');
        const searchInput = document.getElementById('searchInput');

        // Toggle Notifications
        notifBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            notifDropdown.classList.toggle('active');
        });

        // Toggle Search
        searchBtn.addEventListener('click', function() {
            searchOverlay.classList.add('active');
            setTimeout(() => searchInput.focus(), 100);
        });

        // Close on outside click
        document.addEventListener('click', function(e) {
            if (!notifDropdown.contains(e.target) && e.target !== notifBtn) {
                notifDropdown.classList.remove('active');
            }
            if (e.target === searchOverlay) {
                searchOverlay.classList.remove('active');
            }
        });

        // Close search on ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                searchOverlay.classList.remove('active');
            }
        });
    });
</script>
@endsection
