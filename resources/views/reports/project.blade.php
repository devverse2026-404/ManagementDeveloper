@extends('layouts.premium', ['hideSidebar' => true])

@section('title', 'Laporan Proyek')
@section('page_title', 'Project Plan vs Actual Report')

@section('header_actions')
<div class="flex items-center gap-2">
    <button onclick="window.print()" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-700 text-slate-300 font-bold text-xs uppercase tracking-widest hover:bg-slate-800 transition-all" style="background:var(--bg-card);border-color:var(--bg-card-border);">
        <i data-lucide="printer" class="w-4 h-4"></i>
        <span class="hidden sm:inline">Cetak</span>
    </button>
    <a href="{{ route('reports.export', ['project' => $project, 'type' => 'project']) }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500 text-white font-bold text-xs uppercase tracking-widest hover:bg-emerald-600 transition-all shadow-[0_0_15px_rgba(16,185,129,0.3)]">
        <i data-lucide="download" class="w-4 h-4"></i>
        <span class="hidden sm:inline">Export PDF</span>
    </a>
</div>
@endsection

@section('content')
<div class="max-w-full px-4 lg:px-8 space-y-8 w-full">
    {{-- Print Only Kop Surat --}}
    <div class="print-only">
        @include('partials.kop_surat')
        <div class="text-center mb-8">
            <h2 class="text-xl font-bold uppercase">Laporan Plan vs Actual Proyek</h2>
            <p class="text-sm">Proyek: {{ $project->name }} | Tanggal: {{ now()->format('d/m/Y') }}</p>
        </div>
    </div>

    {{-- Search Input --}}
    <div class="no-print relative w-full group">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500 group-focus-within:text-emerald-500 transition-colors">
            <i data-lucide="search" class="w-4 h-4"></i>
        </div>
        <input type="text" id="budgetSearch" placeholder="Cari item budget..." 
               class="w-full bg-slate-900/50 border border-slate-800 rounded-2xl py-3 pl-11 pr-4 text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all placeholder:text-slate-600">
    </div>

    <div class="card-glass p-4 lg:p-10 rounded-[2.5rem] border border-slate-700/50 w-full">
        <div class="flex items-center gap-3 mb-6 lg:mb-10">
            <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
            <h3 class="font-black tracking-tight text-base lg:text-lg italic text-white uppercase">Budget Items - Plan vs Actual</h3>
        </div>

        @if ($budgetItems->isEmpty())
            <div class="py-20 text-center text-slate-500">
                <i data-lucide="file-x" class="w-12 h-12 mx-auto mb-4 opacity-20"></i>
                <p class="font-bold">Belum ada data budget items.</p>
            </div>
        @else
            <div class="w-full overflow-x-auto -mx-4 lg:mx-0 px-4 lg:px-0">
                <div class="min-w-max lg:min-w-full">
                    <table class="w-full text-xs lg:text-sm">
                        <thead>
                            <tr class="border-b border-slate-700/50">
                                <th class="text-left py-3 lg:py-4 px-3 lg:px-4 font-black text-slate-400 uppercase tracking-widest text-[9px] lg:text-[10px]">Category</th>
                                <th class="text-left py-3 lg:py-4 px-3 lg:px-4 font-black text-slate-400 uppercase tracking-widest text-[9px] lg:text-[10px]">Sub Category</th>
                                <th class="text-left py-3 lg:py-4 px-3 lg:px-4 font-black text-slate-400 uppercase tracking-widest text-[9px] lg:text-[10px]">Item Name</th>
                                <th class="text-right py-3 lg:py-4 px-3 lg:px-4 font-black text-slate-400 uppercase tracking-widest text-[9px] lg:text-[10px]">Plan Qty</th>
                                <th class="text-right py-3 lg:py-4 px-3 lg:px-4 font-black text-slate-400 uppercase tracking-widest text-[9px] lg:text-[10px]">Plan Total</th>
                                <th class="text-right py-3 lg:py-4 px-3 lg:px-4 font-black text-slate-400 uppercase tracking-widest text-[9px] lg:text-[10px]">Actual Qty</th>
                                <th class="text-right py-3 lg:py-4 px-3 lg:px-4 font-black text-slate-400 uppercase tracking-widest text-[9px] lg:text-[10px]">Actual Total</th>
                                <th class="text-center py-3 lg:py-4 px-3 lg:px-4 font-black text-slate-400 uppercase tracking-widest text-[9px] lg:text-[10px]">Progress</th>
                            </tr>
                        </thead>
                        <tbody id="budgetTableBody">
                            @foreach ($budgetItems as $item)
                            <tr class="border-b border-slate-800/30 hover:bg-slate-800/20 transition-all budget-row" data-category="{{ strtolower($item->category) }}" data-subcategory="{{ strtolower($item->sub_category) }}" data-item="{{ strtolower($item->item_name) }}">
                                <td class="py-3 lg:py-4 px-3 lg:px-4 text-slate-300 font-medium text-xs lg:text-sm">{{ $item->category }}</td>
                                <td class="py-3 lg:py-4 px-3 lg:px-4 text-slate-300 text-xs lg:text-sm">{{ $item->sub_category }}</td>
                                <td class="py-3 lg:py-4 px-3 lg:px-4 text-white font-semibold text-xs lg:text-sm">{{ $item->item_name }}</td>
                                <td class="py-3 lg:py-4 px-3 lg:px-4 text-right text-slate-400 text-xs lg:text-sm">{{ number_format($item->plan_qty, 2) }} {{ $item->plan_unit }}</td>
                                <td class="py-3 lg:py-4 px-3 lg:px-4 text-right text-emerald-400 font-bold text-xs lg:text-sm whitespace-nowrap">Rp {{ number_format($item->plan_total, 0, ',', '.') }}</td>
                                <td class="py-3 lg:py-4 px-3 lg:px-4 text-right text-slate-400 text-xs lg:text-sm">{{ number_format($item->actual_qty, 2) }} {{ $item->actual_unit }}</td>
                                <td class="py-3 lg:py-4 px-3 lg:px-4 text-right text-blue-400 font-bold text-xs lg:text-sm whitespace-nowrap">Rp {{ number_format($item->actual_total, 0, ',', '.') }}</td>
                                <td class="py-3 lg:py-4 px-3 lg:px-4 text-center">
                                    @php
                                    if (method_exists($item, 'getProgressPercentage')) {
                                        $progress = $item->getProgressPercentage();
                                    } elseif (isset($item->getProgressPercentage) && is_callable($item->getProgressPercentage)) {
                                        $progress = ($item->getProgressPercentage)();
                                    } else {
                                        $progress = $item->plan_total > 0 ? round(($item->actual_total / $item->plan_total) * 100, 2) : 0;
                                    }
                                @endphp
                                    <div class="flex items-center justify-center gap-1 lg:gap-2">
                                        <div class="w-8 lg:w-16 bg-slate-700 rounded-full h-2">
                                            <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $progress }}%"></div>
                                        </div>
                                        <span class="text-[8px] lg:text-xs text-slate-400 font-bold whitespace-nowrap">{{ $progress }}%</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>

@section('scripts')
<script>
    document.getElementById('budgetSearch').addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('.budget-row');
        
        rows.forEach(row => {
            const category = row.dataset.category;
            const subcategory = row.dataset.subcategory;
            const item = row.dataset.item;
            
            const matches = category.includes(query) || 
                          subcategory.includes(query) || 
                          item.includes(query);
            
            row.style.display = matches ? '' : 'none';
        });
    });
</script>
@endsection
