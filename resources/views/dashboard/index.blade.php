@extends('layouts.premium')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Utama')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">

    <!-- Header Overview -->
    <div class="card-glass p-6 md:p-8 rounded-[2.5rem] border border-slate-700/50 relative overflow-hidden">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 bg-slate-800/40 rounded-2xl flex items-center justify-center border border-slate-700/50 shrink-0">
                    <i data-lucide="building-2" class="text-emerald-500 w-8 h-8"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-black italic text-white uppercase tracking-tight">PT. Dian Bangun Negeri</h3>
                    <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Management System Overview</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('projects.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-bold text-sm flex items-center gap-2 transition-all shadow-lg shadow-emerald-900/20">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i> Proyek Baru
                </a>
                <a href="{{ route('reports.index') }}" class="bg-slate-800 text-slate-400 border border-slate-700 hover:bg-slate-700 hover:text-white px-6 py-3 rounded-xl font-bold text-sm flex items-center gap-2 transition-all">
                    <i data-lucide="file-text" class="w-5 h-5"></i> Laporan
                </a>
            </div>
        </div>
    </div>

    <!-- Global Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="card-glass p-6 rounded-2xl border border-slate-700/50 relative overflow-hidden group">
            <div class="flex justify-between items-center mb-4">
                <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Total Proyek</span>
                <i data-lucide="folder-kanban" class="w-5 h-5 text-blue-500"></i>
            </div>
            <div class="space-y-1">
                <h4 class="text-2xl font-black">{{ $totalProjects }}</h4>
                <p class="text-xs text-emerald-500 font-bold flex items-center gap-1">
                    <i data-lucide="trending-up" class="w-3 h-3"></i> {{ $activeProjects }} aktif
                </p>
            </div>
        </div>

        <div class="card-glass p-6 rounded-2xl border border-slate-700/50 relative overflow-hidden group">
            <div class="flex justify-between items-center mb-4">
                <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Total Unit</span>
                <i data-lucide="home" class="w-5 h-5 text-emerald-500"></i>
            </div>
            <div class="space-y-1">
                <h4 class="text-2xl font-black">{{ $totalUnits }}</h4>
                <p class="text-xs text-blue-500 font-bold flex items-center gap-1">
                    <i data-lucide="trending-up" class="w-3 h-3"></i> {{ $soldUnits }} terjual
                </p>
            </div>
        </div>

        <div class="card-glass p-6 rounded-2xl border border-slate-700/50 relative overflow-hidden group">
            <div class="flex justify-between items-center mb-4">
                <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Total Pendapatan</span>
                <i data-lucide="dollar-sign" class="w-5 h-5 text-green-500"></i>
            </div>
            <div class="space-y-1">
                <h4 class="text-xl font-black">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                <p class="text-xs text-emerald-500 font-bold flex items-center gap-1">
                    <i data-lucide="trending-up" class="w-3 h-3"></i> +12.5%
                </p>
            </div>
        </div>

        <div class="card-glass p-6 rounded-2xl border border-slate-700/50 relative overflow-hidden group">
            <div class="flex justify-between items-center mb-4">
                <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Profit Keseluruhan</span>
                <i data-lucide="trending-up" class="w-5 h-5 text-yellow-500"></i>
            </div>
            <div class="space-y-1">
                <h4 class="text-xl font-black">Rp {{ number_format($totalProfit, 0, ',', '.') }}</h4>
                <p class="text-xs text-emerald-500 font-bold flex items-center gap-1">
                    <i data-lucide="trending-up" class="w-3 h-3"></i> +8.3%
                </p>
            </div>
        </div>
    </div>

    <!-- Projects Grid -->
    <div class="card-glass p-6 md:p-8 rounded-[2.5rem] border border-slate-700/50">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-xl font-black text-white uppercase tracking-tight">Proyek Aktif</h3>
            <a href="{{ route('projects.index') }}" class="text-blue-500 text-sm font-bold uppercase tracking-widest hover:underline decoration-2 underline-offset-4">
                Lihat Semua →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
            <a href="{{ route('projects.show', $project) }}" class="card-glass p-6 rounded-2xl border border-slate-700/50 hover:border-slate-600/50 transition-all group block">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-slate-800/40 rounded-xl flex items-center justify-center border border-slate-700/50">
                            <i data-lucide="folder-kanban" class="text-emerald-500 w-5 h-5"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-sm uppercase tracking-tight group-hover:text-emerald-400 transition-colors">{{ $project->name }}</h4>
                            <p class="text-xs text-slate-500 font-medium">{{ $project->location }}</p>
                        </div>
                    </div>
                    <span class="px-2 py-1 bg-{{ $project->status === 'completed' ? 'emerald' : ($project->status === 'on_progress' ? 'blue' : 'amber') }}-500/10 text-{{ $project->status === 'completed' ? 'emerald' : ($project->status === 'on_progress' ? 'blue' : 'amber') }}-400 text-xs font-black rounded-full border border-{{ $project->status === 'completed' ? 'emerald' : ($project->status === 'on_progress' ? 'blue' : 'amber') }}-500/20">
                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                    </span>
                </div>

                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-slate-400 font-medium">Progress</span>
                        <span class="text-xs font-bold text-white">{{ $project->getProgressPercentage() }}%</span>
                    </div>
                    <div class="w-full bg-slate-800/40 rounded-full h-2 overflow-hidden">
                        <div class="bg-emerald-500 h-2 rounded-full transition-all" style="width: {{ $project->getProgressPercentage() }}%; max-width: 100%;"></div>
                    </div>

                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-700/50">
                        <div class="text-center">
                            <p class="text-xs text-slate-500 font-medium">Unit</p>
                            <p class="text-sm font-bold text-white">{{ $project->getTotalUnits() }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs text-slate-500 font-medium">Terjual</p>
                            <p class="text-sm font-bold text-emerald-400">{{ $project->getSoldUnits() }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs text-slate-500 font-medium">Profit</p>
                            <p class="text-sm font-bold text-yellow-400">Rp {{ number_format($project->profit ?? 0, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        @if($projects->isEmpty())
        <div class="text-center py-12">
            <i data-lucide="folder-x" class="w-16 h-16 text-slate-600 mx-auto mb-4"></i>
            <h4 class="text-lg font-bold text-slate-400 mb-2">Belum Ada Proyek</h4>
            <p class="text-sm text-slate-600 mb-6">Mulai dengan membuat proyek pertama Anda</p>
            <a href="{{ route('projects.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-bold text-sm inline-flex items-center gap-2 transition-all">
                <i data-lucide="plus-circle" class="w-5 h-5"></i> Buat Proyek Baru
            </a>
        </div>
        @endif
    </div>

    <!-- Recent Activities -->
    <div class="card-glass p-6 md:p-8 rounded-[2.5rem] border border-slate-700/50">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-xl font-black text-white uppercase tracking-tight">Aktivitas Terbaru</h3>
            <span class="text-xs text-slate-500 font-bold uppercase tracking-widest">Last 7 days</span>
        </div>

        <div class="space-y-4">
            @foreach($recentActivities ?? [] as $activity)
            <div class="flex items-center gap-4 p-4 bg-slate-800/20 rounded-xl border border-slate-700/30">
                <div class="w-10 h-10 bg-slate-800/40 rounded-xl flex items-center justify-center border border-slate-700/50">
                    <i data-lucide="{{ $activity['icon'] ?? 'activity' }}" class="text-emerald-500 w-5 h-5"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-bold text-white">{{ $activity['title'] }}</p>
                    <p class="text-xs text-slate-500">{{ $activity['description'] }}</p>
                </div>
                <span class="text-xs text-slate-600 font-medium">{{ $activity['time'] }}</span>
            </div>
            @endforeach

            @if(empty($recentActivities))
            <div class="text-center py-8">
                <i data-lucide="clock" class="w-12 h-12 text-slate-600 mx-auto mb-3"></i>
                <p class="text-sm text-slate-500">Belum ada aktivitas terbaru</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
