@extends('layouts.premium')

@section('title', 'Pusat Laporan & Analytics')
@section('page_title', 'Report Generation Hub')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-emerald-500/10 rounded-[1.5rem] flex items-center justify-center border border-emerald-500/20 shadow-lg shadow-emerald-500/5">
                <i data-lucide="bar-chart-3" class="text-emerald-500 w-7 h-7"></i>
            </div>
            <div>
                <h3 class="text-2xl font-black italic text-white uppercase tracking-tight">Generate Laporan</h3>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Pilih proyek untuk melihat analisis data lengkap</p>
            </div>
        </div>

        {{-- Search Input --}}
        <div class="relative w-full md:w-80 group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-emerald-500 transition-colors">
                <i data-lucide="search" class="w-4 h-4"></i>
            </div>
            <input type="text" id="projectSearch" placeholder="Cari proyek..." 
                   class="w-full bg-slate-900/50 border border-slate-800 rounded-2xl py-3 pl-11 pr-4 text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all placeholder:text-slate-600">
        </div>
    </div>

    @if($projects->isEmpty())
        <div class="card-glass py-24 text-center rounded-[2.5rem]">
            <div class="w-20 h-20 bg-slate-800/50 rounded-full flex items-center justify-center mx-auto mb-6">
                <i data-lucide="folder-search" class="w-10 h-10 text-slate-600"></i>
            </div>
            <h4 class="text-xl font-bold text-slate-400 mb-2">Tidak Ada Proyek Tersedia</h4>
            <p class="text-sm text-slate-500 max-w-xs mx-auto">Silakan buat proyek terlebih dahulu untuk mulai melihat laporan.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4" id="projectList">
            @foreach($projects as $project)
            <div class="project-card group card-glass p-1 rounded-[2.2rem] transition-all hover:bg-slate-800/40" data-name="{{ strtolower($project->name) }}">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between p-6 lg:p-4 gap-6">
                    {{-- Project Info --}}
                    <div class="flex items-center gap-5 lg:pl-4">
                        <div class="w-14 h-14 bg-slate-900/80 rounded-2xl flex items-center justify-center border border-slate-700/50 group-hover:border-emerald-500/50 transition-all">
                            <span class="text-xl font-black italic text-emerald-500">{{ strtoupper(substr($project->name, 0, 1)) }}</span>
                        </div>
                        <div>
                            <h4 class="text-lg font-black italic text-white uppercase tracking-tight">{{ $project->name }}</h4>
                            <div class="flex items-center gap-3 mt-1">
                                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest flex items-center gap-1">
                                    <i data-lucide="map-pin" class="w-3 h-3"></i> {{ $project->location ?? 'Unknown Location' }}
                                </span>
                                <span class="w-1 h-1 bg-slate-700 rounded-full"></span>
                                <span class="text-[10px] font-black text-emerald-500 uppercase tracking-widest">Active</span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Links --}}
                    <div class="flex flex-wrap items-center gap-3 lg:pr-4">
                        <div class="flex flex-col lg:flex-row gap-2">
                            <div class="flex gap-1">
                                <a href="{{ route('reports.finance', $project) }}" class="flex-1 lg:flex-none flex items-center justify-center gap-2 bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 px-4 py-2 rounded-xl font-black text-[9px] uppercase tracking-widest hover:bg-emerald-500 hover:text-white transition-all shadow-sm">
                                    View Finance
                                </a>
                                <a href="{{ route('reports.export', ['project' => $project, 'type' => 'finance']) }}" title="Download PDF" class="flex items-center justify-center w-10 h-10 bg-emerald-500/5 text-emerald-500 rounded-xl border border-emerald-500/10 hover:bg-emerald-500 hover:text-white transition-all">
                                    <i data-lucide="download" class="w-4 h-4"></i>
                                </a>
                            </div>
                            <div class="flex gap-1">
                                <a href="{{ route('reports.sales', $project) }}" class="flex-1 lg:flex-none flex items-center justify-center gap-2 bg-blue-500/10 border border-blue-500/20 text-blue-500 px-4 py-2 rounded-xl font-black text-[9px] uppercase tracking-widest hover:bg-blue-500 hover:text-white transition-all shadow-sm">
                                    View Sales
                                </a>
                                <a href="{{ route('reports.export', ['project' => $project, 'type' => 'sales']) }}" title="Download PDF" class="flex items-center justify-center w-10 h-10 bg-blue-500/5 text-blue-500 rounded-xl border border-blue-500/10 hover:bg-blue-500 hover:text-white transition-all">
                                    <i data-lucide="download" class="w-4 h-4"></i>
                                </a>
                            </div>
                            <div class="flex gap-1">
                                <a href="{{ route('reports.project', $project) }}" class="flex-1 lg:flex-none flex items-center justify-center gap-2 bg-amber-500/10 border border-amber-500/20 text-amber-500 px-4 py-2 rounded-xl font-black text-[9px] uppercase tracking-widest hover:bg-amber-500 hover:text-white transition-all shadow-sm">
                                    View Progress
                                </a>
                                <a href="{{ route('reports.export', ['project' => $project, 'type' => 'project']) }}" title="Download PDF" class="flex items-center justify-center w-10 h-10 bg-amber-500/5 text-amber-500 rounded-xl border border-amber-500/10 hover:bg-amber-500 hover:text-white transition-all">
                                    <i data-lucide="download" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

@section('scripts')
<script>
    document.getElementById('projectSearch').addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase();
        const cards = document.querySelectorAll('.project-card');
        
        cards.forEach(card => {
            const name = card.getAttribute('data-name');
            if (name.includes(query)) {
                card.style.display = 'block';
                card.classList.add('animate-fade-in');
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>
<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
</style>
@endsection
@endsection
