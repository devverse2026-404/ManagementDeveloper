@extends('layouts.premium')

@section('title', 'Progress Proyek')
@section('page_title', 'Project Tracking')

@section('content')
<!-- Automated Budget Progress Section -->
@if(isset($budgetItems) && $budgetItems->isNotEmpty())
<div class="card-glass p-8 rounded-[2rem] border border-slate-700/50 mb-10">
    <div class="flex items-center gap-3 mb-8">
        <div class="w-1.5 h-6 bg-blue-500 rounded-full"></div>
        <h3 class="font-black tracking-tight text-lg italic">Automated Budget Progress</h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-separate border-spacing-y-2">
            <thead>
                <tr class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">
                    <th class="px-6 py-4">Kategori / Item</th>
                    <th class="px-6 py-4 text-right">Plan</th>
                    <th class="px-6 py-4 text-right">Actual</th>
                    <th class="px-6 py-4 text-center">Progress</th>
                    <th class="px-6 py-4 text-right">Deviasi</th>
                </tr>
            </thead>
            <tbody class="text-[11px]">
                @foreach($budgetItems as $bi)
                    <tr class="group hover:bg-slate-800/30 transition-colors">
                        <td class="px-6 py-4 bg-slate-900/30 rounded-l-2xl border-y border-l border-slate-800/50">
                            <div class="font-bold text-[9px] text-slate-500 uppercase tracking-tighter">{{ $bi->category }}</div>
                            <div class="font-black text-white italic tracking-tight mt-0.5">{{ $bi->item_name }}</div>
                        </td>
                        <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-right text-slate-400 tabular-nums">
                            Rp {{ number_format($bi->plan_total, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-right text-slate-400 tabular-nums">
                            Rp {{ number_format($bi->actual_total, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-center">
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase {{ $bi->getProgressPercentage() >= 100 ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : 'bg-yellow-500/10 text-yellow-500 border border-yellow-500/20' }}">
                                {{ $bi->getProgressPercentage() }}%
                            </span>
                        </td>
                        <td class="px-6 py-4 bg-slate-900/30 rounded-r-2xl border-y border-r border-slate-800/50 text-right">
                            @php $d = $bi->getDeviation(); @endphp
                            <span class="font-black {{ $d > 0 ? 'text-rose-500' : 'text-emerald-500' }} tabular-nums">
                                Rp {{ number_format($d, 0, ',', '.') }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Manual Milestone Progress Section -->
<div class="mb-6 flex justify-between items-center">
    <div class="flex items-center gap-3">
        <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
        <h3 class="font-black tracking-tight text-lg italic">Manual Milestones</h3>
    </div>
    <a href="{{ route('progress.create', $project) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-xl font-bold text-xs flex items-center gap-2 transition-all">
        <i data-lucide="plus" class="w-4 h-4"></i> Add Milestone
    </a>
</div>

@if(isset($manualProgress) && $manualProgress->isEmpty())
    <div class="card-glass p-20 text-center rounded-[2rem] border border-slate-700/50">
        <i data-lucide="list-checks" class="w-12 h-12 mx-auto mb-4 opacity-20"></i>
        <p class="text-slate-500 font-bold">Belum ada data progress manual.</p>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach ($manualProgress as $item)
            <div class="card-glass p-6 rounded-3xl border border-slate-700/50 relative group">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h4 class="font-black italic text-lg text-white mb-1 uppercase tracking-tight">{{ $item->phase }}</h4>
                        <p class="text-xs text-slate-500 font-medium">{{ $item->description }}</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('progress.edit', [$project, $item]) }}" class="p-2 bg-slate-800 hover:bg-slate-700 rounded-lg border border-slate-700 transition-all">
                            <i data-lucide="edit-3" class="w-4 h-4 text-slate-400 group-hover:text-blue-500"></i>
                        </a>
                        <form method="POST" action="{{ route('progress.destroy', [$project, $item]) }}" class="inline" onsubmit="return confirm('Yakin?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 bg-slate-800 hover:bg-slate-700 rounded-lg border border-slate-700 transition-all">
                                <i data-lucide="trash-2" class="w-4 h-4 text-slate-400 group-hover:text-rose-500"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="flex justify-between text-[10px] font-black uppercase tracking-widest mb-2">
                        <span class="text-slate-500">Completion</span>
                        <span class="text-emerald-500">{{ $item->percentage }}%</span>
                    </div>
                    <div class="h-2 bg-slate-800 rounded-full overflow-hidden p-0.5">
                        <div class="h-full bg-emerald-500 rounded-full shadow-[0_0_10px_rgba(16,185,129,0.3)]" style="width: {{ $item->percentage }}%"></div>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 mt-6 pt-6 border-t border-slate-800/50 text-[10px]">
                    <div>
                        <div class="text-slate-500 font-black uppercase tracking-tighter mb-1">Target</div>
                        <div class="text-white font-bold">{{ $item->target_date?->format('d M Y') ?? 'N/A' }}</div>
                    </div>
                    <div>
                        <div class="text-slate-500 font-black uppercase tracking-tighter mb-1">Actual</div>
                        <div class="text-white font-bold">{{ $item->actual_date?->format('d M Y') ?? 'Pending' }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-slate-500 font-black uppercase tracking-tighter mb-1">Status</div>
                        @php
                            $statusColors = [
                                'completed' => 'text-emerald-500 bg-emerald-500/10 border-emerald-500/20',
                                'in_progress' => 'text-blue-500 bg-blue-500/10 border-blue-500/20',
                                'pending' => 'text-yellow-500 bg-yellow-500/10 border-yellow-500/20'
                            ];
                            $c = $statusColors[$item->status] ?? $statusColors['pending'];
                        @endphp
                        <span class="px-2 py-0.5 rounded-full font-black uppercase border {{ $c }}">
                            {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                        </span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $manualProgress->links() }}
    </div>
@endif
@endsection
