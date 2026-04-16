@extends('layouts.premium')

@php
    $isActualTab = isset($tab) && $tab === 'actual';
@endphp

@section('title', $isActualTab ? 'Data Actual' : 'Data Plan')
@section('page_title', ($isActualTab ? 'Data Actual' : 'Data Plan'))

@section('content')
<!-- Action Buttons -->
<div class="flex flex-wrap gap-4 mb-8">
    <a href="{{ route('budget.create', $project) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-2xl font-bold text-sm flex items-center gap-2 transition-all shadow-lg shadow-emerald-900/20">
        <i data-lucide="plus-circle" class="w-5 h-5"></i> Tambah Item
    </a>

    <form method="POST" action="{{ route('budget.loadTemplate', $project) }}" class="inline">
        @csrf
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-2xl font-bold text-sm flex items-center gap-2 transition-all shadow-lg shadow-blue-900/20">
            <i data-lucide="layout-list" class="w-5 h-5"></i> Muat Template Plan
        </button>
    </form>

    <a href="{{ route('budget.export', $project) }}" class="bg-slate-800 border border-slate-700 text-slate-300 px-6 py-2.5 rounded-2xl font-bold text-sm flex items-center gap-2 transition-all hover:bg-slate-700">
        <i data-lucide="download-cloud" class="w-5 h-5"></i> Export PDF
    </a>

    <a href="{{ route('budget.print', $project) }}" target="_blank" class="bg-slate-800 border border-slate-700 text-slate-300 px-6 py-2.5 rounded-2xl font-bold text-sm flex items-center gap-2 transition-all hover:bg-slate-700">
        <i data-lucide="printer" class="w-5 h-5"></i> Print
    </a>
</div>

@if($isActualTab)
    <div class="bg-blue-500/10 border border-blue-500/20 rounded-2xl p-4 mb-8 flex items-center gap-3">
        <i data-lucide="info" class="w-5 h-5 text-blue-500"></i>
        <p class="text-sm text-blue-400 font-medium">Anda sedang melihat kolom <strong>Actual</strong>. Silakan kunci / ubah nilai pada bagian Actual untuk merealisasikan anggaran.</p>
    </div>
@endif

<!-- Summary Row -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="card-glass p-6 rounded-3xl border-l-4 border-blue-500 relative overflow-hidden group">
        <div class="flex justify-between items-center mb-6">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Plan Budget</span>
            <i data-lucide="wallet" class="w-4 h-4 text-blue-500"></i>
        </div>
        <div class="space-y-1">
            <h4 class="text-xl font-black">Rp {{ number_format($totalPlan, 0, ',', '.') }}</h4>
        </div>
    </div>

    <div class="card-glass p-6 rounded-3xl border-l-4 border-emerald-500 relative overflow-hidden">
        <div class="flex justify-between items-center mb-6">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Actual</span>
            <i data-lucide="credit-card" class="w-4 h-4 text-emerald-500"></i>
        </div>
        <div class="space-y-1">
            <h4 class="text-xl font-black">Rp {{ number_format($totalActual, 0, ',', '.') }}</h4>
        </div>
    </div>

    <div class="card-glass p-6 rounded-3xl border-l-4 border-blue-400 relative overflow-hidden">
        <div class="flex justify-between items-center mb-4">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Progress</span>
            <i data-lucide="bolt" class="w-4 h-4 text-blue-500"></i>
        </div>
        <div class="space-y-2">
            <h4 class="text-xl font-black">{{ $progress }}%</h4>
            <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                <div class="bg-blue-500 h-full transition-all duration-1000" style="width: {{ $progress }}%"></div>
            </div>
        </div>
    </div>

    <div class="card-glass p-6 rounded-3xl border-l-4 border-yellow-400 relative overflow-hidden">
        <div class="flex justify-between items-center mb-6">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Deviasi</span>
            <i data-lucide="alert-circle" class="w-4 h-4 text-yellow-400"></i>
        </div>
        <div class="space-y-1">
            <h4 class="text-xl font-black {{ ($totalActual - $totalPlan) > 0 ? 'text-rose-500' : 'text-emerald-500' }}">
                Rp {{ number_format($totalActual - $totalPlan, 0, ',', '.') }}
            </h4>
        </div>
    </div>
</div>

<div class="bg-slate-900/70 rounded-[2rem] border border-slate-700/50 p-6 mb-10">
    <h3 class="text-white text-lg font-black mb-4">Ringkasan Kas & Profit</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="card-glass p-5 rounded-3xl border border-slate-700/50">
            <p class="text-[10px] text-slate-400 uppercase tracking-widest">Total Cash In</p>
            <h4 class="text-2xl font-black text-emerald-400">Rp {{ number_format($totalCashIn, 0, ',', '.') }}</h4>
        </div>
        <div class="card-glass p-5 rounded-3xl border border-slate-700/50">
            <p class="text-[10px] text-slate-400 uppercase tracking-widest">Total Cash Out</p>
            <h4 class="text-2xl font-black text-rose-400">Rp {{ number_format($totalCashOut, 0, ',', '.') }}</h4>
        </div>
        <div class="card-glass p-5 rounded-3xl border border-slate-700/50">
            <p class="text-[10px] text-slate-400 uppercase tracking-widest">Saldo Kas</p>
            <h4 class="text-2xl font-black text-sky-400">Rp {{ number_format($balance, 0, ',', '.') }}</h4>
        </div>
        <div class="card-glass p-5 rounded-3xl border border-slate-700/50">
            <p class="text-[10px] text-slate-400 uppercase tracking-widest">Profit</p>
            <h4 class="text-2xl font-black {{ $profit >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">Rp {{ number_format($profit, 0, ',', '.') }}</h4>
        </div>
    </div>
    <div class="mt-6 text-sm text-slate-400">
        <p>Catatan: Input <strong>Plan</strong> di tabel anggaran. Isi <strong>Actual</strong> untuk merealisasikan anggaran. Cash In / Cash Out dicatat di modul keuangan untuk menghitung profit secara nyata.</p>
    </div>
</div>

<!-- Budget Detail (Excel Template Format) -->
@if ($parentGroups->flatten()->isEmpty())
    <div class="card-glass p-20 text-center rounded-[2rem] border border-slate-700/50">
        <i data-lucide="file-warning" class="w-16 h-16 mx-auto mb-6 text-slate-700"></i>
        <p class="text-slate-500 font-bold mb-4">Belum ada data budget.</p>
        <form method="POST" action="{{ route('budget.loadTemplate', $project) }}">
            @csrf
            <button type="submit" class="text-emerald-500 font-black uppercase tracking-widest text-xs hover:underline cursor-pointer">Muat Template Plan</button>
        </form>
    </div>
@else
    <div class="card-glass rounded-[2rem] border border-slate-700/50 overflow-hidden shadow-2xl">
        <div class="table-container-responsive">
            <table class="w-full text-xs text-slate-300 pointer-events-auto border-collapse border border-slate-700/50">
                <thead class="bg-slate-900/90 text-white font-black uppercase text-center relative z-10">
                    <tr>
                        <th rowspan="2" class="border border-slate-700 px-2 py-3 w-10 sticky left-0 bg-slate-900 shadow-[2px_0_5px_rgba(0,0,0,0.5)] z-20">NO</th>
                        <th rowspan="2" class="border border-slate-700 px-4 py-3 text-left sticky left-[40px] bg-slate-900 shadow-[2px_0_5px_rgba(0,0,0,0.5)] z-20 min-w-[300px]">DESKRIPSI</th>
                        <th colspan="3" class="border border-slate-700 px-4 py-2 bg-blue-900/40 text-blue-400">PLAN</th>
                        <th colspan="4" class="border border-slate-700 px-4 py-2 bg-emerald-900/40 text-emerald-400">ACTUAL</th>
                        <th rowspan="2" class="border border-slate-700 px-4 py-3 text-yellow-500 w-32">DEVIASI</th>
                        <th rowspan="2" class="border border-slate-700 px-4 py-3 text-emerald-500 w-24">PROGRES</th>
                        @if(auth()->user()->isPegawai() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                        <th rowspan="2" class="border border-slate-700 px-4 py-3 w-20">AKSI</th>
                        @endif
                    </tr>
                    <tr class="text-[10px] tracking-widest">
                        <th class="border border-slate-700 px-3 py-2 bg-blue-900/20 text-blue-200">Qty</th>
                        <th class="border border-slate-700 px-3 py-2 bg-blue-900/20 text-blue-200">Unit Price</th>
                        <th class="border border-slate-700 px-3 py-2 bg-blue-900/20 text-blue-200">SUM</th>
                        <th class="border border-slate-700 px-3 py-2 bg-emerald-900/20 text-emerald-200">Qty</th>
                        <th class="border border-slate-700 px-3 py-2 bg-emerald-900/20 text-emerald-200">Unit Price</th>
                        <th class="border border-slate-700 px-3 py-2 bg-emerald-900/20 text-emerald-200">SUM</th>
                        <th class="border border-slate-700 px-3 py-2 bg-slate-900/20 text-slate-200">JUMLAH REALISASI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @foreach($parentGroups as $parentName => $categories)
                        <!-- HARGA POKOK PRODUKSI / OVERHEAD COST (Yellow Banner) -->
                        <tr class="bg-yellow-500/20 text-yellow-300 font-black uppercase text-sm hover-glow-row">
                            <td colspan="{{ (auth()->user()->isPegawai() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) ? 12 : 11 }}" class="border border-slate-700 px-4 py-3 sticky left-0 transition-all">{{ $parentName }}</td>
                        </tr>

                        @php
                            $parentPlanSum = 0;
                            $parentActualSum = 0;
                        @endphp

                        @foreach($categories as $catName => $items)
                            <!-- Kategori (Ex: A BIAYA HARGA DASAR LAHAN) -->
                            <tr class="bg-slate-800/80 font-bold uppercase text-slate-200 hover-glow-row">
                                <td class="border border-slate-700 px-2 py-2 text-center text-emerald-500 sticky left-0 bg-slate-800/80 z-10 shadow-[2px_0_5px_rgba(0,0,0,0.5)] transition-all">•</td>
                                <td colspan="{{ (auth()->user()->isPegawai() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) ? 11 : 10 }}" class="border border-slate-700 px-4 py-2 sticky left-[40px] bg-slate-800/80 z-10 shadow-[2px_0_5px_rgba(0,0,0,0.5)] text-xs transition-all">{{ $catName }}</td>
                            </tr>

                            @php
                                $catPlanSum = 0;
                                $catActualSum = 0;
                            @endphp

                            @foreach($items as $index => $item)
                                @php
                                    $catPlanSum += $item->plan_total;
                                    $catActualSum += $item->actual_total;
                                    $deviasi = $item->actual_total - $item->plan_total;
                                    
                                    // Row highligher for focus
                                    $rowHighlight = ($isActualTab && $item->actual_total > 0) ? 'bg-emerald-500/5 hover:bg-emerald-500/10' : 'hover:bg-slate-800/30';
                                @endphp
                                <tr class="{{ $item->isSubHeader() ? 'bg-slate-700/40 font-bold italic' : $rowHighlight }} transition-all group hover-glow-row">
                                    <td class="border border-slate-700 px-2 py-2 text-center text-slate-500 sticky left-0 {{ $item->isSubHeader() ? 'bg-slate-700/40' : $rowHighlight }} bg-[#0f172a] shadow-[2px_0_5px_rgba(0,0,0,0.5)] group-hover:bg-[#1e293b] transition-all z-10">{{ $index + 1 }}</td>
                                    <td class="border border-slate-700 px-4 py-2 sticky left-[40px] {{ $item->isSubHeader() ? 'bg-slate-700/40' : $rowHighlight }} bg-[#0f172a] shadow-[2px_0_5px_rgba(0,0,0,0.5)] group-hover:bg-[#1e293b] transition-all z-10">
                                        <div class="font-medium {{ $item->isSubHeader() ? 'text-emerald-400' : 'text-slate-200' }}">{{ $item->item_name }}</div>
                                    </td>
                                    
                                    @if($item->isSubHeader())
                                        <td colspan="{{ (auth()->user()->isPegawai() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) ? 10 : 9 }}" class="border border-slate-700 px-3 py-2 bg-slate-900/50"></td>
                                    @else
                                        <!-- PLAN COLUMNS -->
                                        <td class="border border-slate-700 px-3 py-2 text-center text-slate-400 tabular-nums">
                                            {{ floatval($item->plan_qty) > 0 ? floatval($item->plan_qty) . ' ' . $item->plan_unit : '-' }}
                                        </td>
                                        <td class="border border-slate-700 px-3 py-2 text-right text-slate-400 tabular-nums">
                                            {!! $item->plan_unit_price > 0 ? 'Rp&nbsp;' . number_format($item->plan_unit_price, 0, ',', '.') : '<span class="text-slate-600">-</span>' !!}
                                        </td>
                                        <td class="border border-slate-700 px-3 py-2 text-right font-black text-blue-400 tabular-nums bg-blue-900/10">
                                            {!! $item->plan_total > 0 ? 'Rp&nbsp;' . number_format($item->plan_total, 0, ',', '.') : '<span class="text-slate-600">-</span>' !!}
                                        </td>
                                        
                                        <!-- ACTUAL COLUMNS -->
                                        <td class="border border-slate-700 px-3 py-2 text-center tabular-nums {{ $item->actual_qty > 0 ? 'text-emerald-300 font-bold' : 'text-slate-400' }}">
                                            {{ floatval($item->actual_qty) > 0 ? floatval($item->actual_qty) . ' ' . $item->actual_unit : '-' }}
                                        </td>
                                        <td class="border border-slate-700 px-3 py-2 text-right tabular-nums {{ $item->actual_unit_price > 0 ? 'text-emerald-300 font-bold' : 'text-slate-400' }}">
                                            {!! $item->actual_unit_price > 0 ? 'Rp&nbsp;' . number_format($item->actual_unit_price, 0, ',', '.') : '<span class="text-slate-600">-</span>' !!}
                                        </td>
                                        <td class="border border-slate-700 px-3 py-2 text-right font-black tabular-nums bg-emerald-900/10 {{ $item->actual_total > 0 ? 'text-emerald-400' : 'text-slate-500' }}">
                                            {!! $item->actual_total > 0 ? 'Rp&nbsp;' . number_format($item->actual_total, 0, ',', '.') : '<span class="text-slate-600">-</span>' !!}
                                        </td>
                                        <td class="border border-slate-700 px-3 py-2 text-right font-black tabular-nums bg-slate-900/10 {{ $isActualTab && $item->actual_total > 0 ? 'text-slate-100' : 'text-slate-600' }}">
                                            {!! $isActualTab && $item->actual_total > 0 ? 'Rp&nbsp;' . number_format($item->actual_total, 0, ',', '.') : '<span class="text-slate-600">-</span>' !!}
                                        </td>
                                        
                                        <!-- DEVIASI & PROGRES -->
                                        <td class="border border-slate-700 px-3 py-2 text-right font-black tabular-nums {{ $deviasi > 0 ? 'text-rose-400' : ($deviasi < 0 ? 'text-blue-400' : 'text-slate-600') }}">
                                            {!! $deviasi != 0 ? 'Rp&nbsp;' . number_format($deviasi, 0, ',', '.') : '-' !!}
                                        </td>
                                        <td class="border border-slate-700 px-3 py-2 text-center font-black tabular-nums">
                                            <span class="{{ $item->getProgressPercentage() >= 100 ? 'text-emerald-400' : ($item->getProgressPercentage() > 0 ? 'text-amber-400' : 'text-slate-600') }}">
                                                {{ $item->getProgressPercentage() > 0 ? $item->getProgressPercentage() . '%' : '-' }}
                                            </span>
                                        </td>
                                        
                                        <!-- AKSI -->
                                        @if(auth()->user()->isPegawai() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                                        <td class="border border-slate-700 px-2 py-2 text-center bg-slate-800/30">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('budget.edit', [$project, $item]) }}" class="text-blue-500 hover:text-blue-300 transition-colors" title="Edit Data">
                                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                                </a>
                                                <form action="{{ route('budget.destroy', [$project, $item]) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus item ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-rose-500 hover:text-rose-300 transition-colors" title="Hapus Data">
                                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                        @endif
                                    @endif
                                </tr>
                            @endforeach
                            
                            @php
                                $catDeviasi = $catActualSum - $catPlanSum;
                                $parentPlanSum += $catPlanSum;
                                $parentActualSum += $catActualSum;
                            @endphp
                            
                            <!-- JUMLAH PER KATEGORI -->
                            <tr class="bg-slate-900/95 font-bold text-[10px] uppercase tracking-widest text-slate-300">
                                <td colspan="2" class="border border-slate-700 px-4 py-3 text-right sticky left-0 bg-slate-900/95 shadow-[2px_0_5px_rgba(0,0,0,0.5)] z-10">JUMLAH</td>
                                <td colspan="2" class="border border-slate-700 bg-slate-900/50"></td>
                                <td class="border border-slate-700 px-3 py-3 text-right text-blue-400 font-black tabular-nums">Rp {{ number_format($catPlanSum, 0, ',', '.') }}</td>
                                <td colspan="2" class="border border-slate-700 bg-slate-900/50"></td>
                                <td class="border border-slate-700 px-3 py-3 text-right text-emerald-400 font-black tabular-nums">Rp {{ number_format($catActualSum, 0, ',', '.') }}</td>
                                <td class="border border-slate-700 px-3 py-3 text-right font-black tabular-nums {{ $catActualSum > 0 ? 'text-slate-100' : 'text-slate-600' }}">
                                    {!! $isActualTab && $catActualSum > 0 ? 'Rp&nbsp;' . number_format($catActualSum, 0, ',', '.') : '<span class="text-slate-600">-</span>' !!}
                                </td>
                                <td class="border border-slate-700 px-3 py-3 text-right font-black tabular-nums {{ $catDeviasi > 0 ? 'text-rose-400' : ($catDeviasi < 0 ? 'text-blue-400' : 'text-slate-500') }}">
                                    {!! $catDeviasi != 0 ? 'Rp&nbsp;' . number_format($catDeviasi, 0, ',', '.') : '-' !!}
                                </td>
                                <td colspan="{{ (auth()->user()->isPegawai() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) ? 2 : 1 }}" class="border border-slate-700 bg-slate-900/50"></td>
                            </tr>
                        @endforeach

                        <!-- TOTAL PER PARENT -->
                        <tr class="bg-yellow-500/10 text-yellow-500 font-black uppercase text-xs">
                            <td colspan="2" class="border border-yellow-600/30 px-4 py-4 text-right sticky left-0 bg-[#161a0f] shadow-[2px_0_5px_rgba(0,0,0,0.5)] z-10">TOTAL {{ $parentName }}</td>
                            <td colspan="2" class="border border-yellow-600/30"></td>
                            <td class="border border-yellow-600/30 px-3 py-4 text-right tabular-nums">Rp {{ number_format($parentPlanSum, 0, ',', '.') }}</td>
                            <td colspan="2" class="border border-yellow-600/30"></td>
                            <td class="border border-yellow-600/30 px-3 py-4 text-right tabular-nums">Rp {{ number_format($parentActualSum, 0, ',', '.') }}</td>
                            <td class="border border-yellow-600/30 px-3 py-4 text-right font-black tabular-nums {{ $parentActualSum > 0 ? 'text-slate-100' : 'text-slate-600' }}">
                                {!! $isActualTab && $parentActualSum > 0 ? 'Rp&nbsp;' . number_format($parentActualSum, 0, ',', '.') : '<span class="text-slate-600">-</span>' !!}
                            </td>
                            <td class="border border-yellow-600/30 px-3 py-4 text-right tabular-nums">Rp {{ number_format($parentActualSum - $parentPlanSum, 0, ',', '.') }}</td>
                            <td colspan="{{ auth()->user()->isPegawai() ? 2 : 1 }}" class="border border-yellow-600/30"></td>
                        </tr>
                        <!-- SPACER -->
                        <tr><td colspan="{{ (auth()->user()->isPegawai() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()) ? 12 : 11 }}" class="h-4 border-none bg-transparent"></td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Obsolete toggles removed as we now use an Excel-style full table.
    });
</script>
@endsection
