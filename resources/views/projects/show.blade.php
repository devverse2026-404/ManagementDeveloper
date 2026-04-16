@extends('layouts.premium')

@section('title', 'Detail Proyek')
@section('page_title', 'Data Proyek: ' . $project->name)

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    <!-- Header / Project Info -->
    <div class="card-glass p-6 md:p-8 rounded-[2.5rem] border border-slate-700/50 flex flex-col lg:flex-row lg:items-start justify-between gap-6 relative overflow-hidden">
        <div class="flex items-start gap-5">
            <div class="w-16 h-16 bg-slate-800/40 rounded-3xl flex items-center justify-center border border-slate-700/50 shrink-0">
                <i data-lucide="folder-kanban" class="text-emerald-500 w-8 h-8"></i>
            </div>
            <div>
                <h3 class="text-3xl font-black text-white tracking-tight">{{ $project->name }}</h3>
                <p class="text-sm text-slate-400 mt-2">Status proyek: <span class="font-black {{ $project->status === 'completed' ? 'text-emerald-400' : ($project->status === 'on_progress' ? 'text-blue-400' : 'text-amber-400') }}">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span></p>
                <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Lokasi</p>
                        <p class="text-sm text-slate-200">{{ $project->location }}</p>
                    </div>
                    <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Mulai</p>
                        <p class="text-sm text-slate-200">{{ $project->start_date->format('d M Y') }}</p>
                    </div>
                    <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Selesai</p>
                        <p class="text-sm text-slate-200">{{ $project->end_date ? $project->end_date->format('d M Y') : '-' }}</p>
                    </div>
                    <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Unit Total</p>
                        <p class="text-sm text-slate-200">{{ $project->getTotalUnits() }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-col gap-3 self-start">
            <a href="{{ route('budget.index', ['project' => $project->id, 'tab' => 'plan']) }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-blue-500/30 bg-blue-500/10 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-blue-300 hover:bg-blue-500/20 transition-all">
                <i data-lucide="layout" class="w-4 h-4"></i> Lihat Budget
            </a>
            <a href="{{ route('reports.finance.summary', $project) }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-emerald-300 hover:bg-emerald-500/20 transition-all">
                <i data-lucide="dollar-sign" class="w-4 h-4"></i> Lihat Finance
            </a>
            @if(auth()->user()->isSuperAdmin() || (auth()->user()->isAdminOperator() && auth()->user()->company_id === $project->company_id))
                <a href="{{ route('projects.edit', $project) }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-600 bg-slate-800 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-slate-200 hover:bg-slate-700 transition-all">
                    <i data-lucide="edit" class="w-4 h-4"></i> Edit Proyek
                </a>
            @endif
        </div>
    </div>

    <!-- Split Budget / Finance Overview -->
    @php
        $totalPlan = $project->budgetItems()->sum('plan_total');
        $totalActual = $project->budgetItems()->sum('actual_total');
        $deviasi = $totalActual - $totalPlan;
        $progress = $project->getProgressPercentage();
        $cashInTotal = $project->getTotalCashIn();
        $cashOutTotal = $project->getTotalCashOut();
        $balance = $project->getBalance();
        $profit = $project->getProfit();
    @endphp

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
        <div class="card-glass p-8 rounded-[2.5rem] border border-slate-700/50 space-y-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[10px] uppercase tracking-[0.3em] text-slate-500 mb-3">PLAN</p>
                    <h2 class="text-2xl font-black text-white">Rencana Anggaran</h2>
                    <p class="text-sm text-slate-400 mt-2">Target anggaran sesuai perencanaan proyek dan perbandingan realisasi.</p>
                </div>
                <div class="inline-flex gap-2 flex-wrap">
                    <a href="{{ route('budget.index', ['project' => $project->id, 'tab' => 'plan']) }}" class="rounded-2xl border border-blue-500/30 bg-blue-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.2em] text-blue-300 hover:bg-blue-500/20 transition-all">Manage Plan</a>
                    <a href="{{ route('budget.index', ['project' => $project->id, 'tab' => 'actual']) }}" class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.2em] text-emerald-300 hover:bg-emerald-500/20 transition-all">Manage Actual</a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-3xl border border-slate-700/50 bg-slate-950/80 p-5">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Total Plan</p>
                    <p class="text-2xl font-black text-blue-400">Rp {{ number_format($totalPlan, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-3xl border border-slate-700/50 bg-slate-950/80 p-5">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Total Realisasi</p>
                    <p class="text-2xl font-black text-emerald-400">Rp {{ number_format($totalActual, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-3xl border border-slate-700/50 bg-slate-950/80 p-5">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Deviasi</p>
                    <p class="text-2xl font-black {{ $deviasi >= 0 ? 'text-rose-400' : 'text-blue-400' }}">Rp {{ number_format($deviasi, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-3xl border border-slate-700/50 bg-slate-950/80 p-5">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Progress</p>
                    <p class="text-2xl font-black text-white">{{ $progress }}%</p>
                </div>
            </div>

            <div class="rounded-[2rem] border border-slate-700/50 bg-slate-900/70 p-6">
                <p class="text-sm text-slate-400">Keterangan: Plan untuk target cost, Actual untuk realisasi pengeluaran. Gunakan halaman Budget untuk mengisi kedua data secara terpisah namun saling berkaitan.</p>
            </div>
        </div>

        <div class="card-glass p-8 rounded-[2.5rem] border border-slate-700/50 space-y-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[10px] uppercase tracking-[0.3em] text-slate-500 mb-3">ACTUAL / REALISASI</p>
                    <h2 class="text-2xl font-black text-white">Realisasi Keuangan</h2>
                    <p class="text-sm text-slate-400 mt-2">Catat realisasi kas masuk dan keluar secara terpisah untuk menghitung profit nyata.</p>
                </div>
                <div class="inline-flex gap-2 flex-wrap">
                    <a href="{{ route('finances.create') }}?type=cash_in&project_id={{ $project->id }}" class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.2em] text-emerald-300 hover:bg-emerald-500/20 transition-all">Cash In</a>
                    <a href="{{ route('finances.create') }}?type=cash_out&project_id={{ $project->id }}" class="rounded-2xl border border-rose-500/30 bg-rose-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.2em] text-rose-300 hover:bg-rose-500/20 transition-all">Cash Out</a>
                    <a href="{{ route('reports.finance.summary', $project) }}" class="rounded-2xl border border-slate-600 bg-slate-800 px-4 py-2 text-xs font-black uppercase tracking-[0.2em] text-slate-200 hover:bg-slate-700 transition-all">Detail Finance</a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-3xl border border-slate-700/50 bg-slate-950/80 p-5">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Cash In</p>
                    <p class="text-2xl font-black text-emerald-400">Rp {{ number_format($cashInTotal, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-3xl border border-slate-700/50 bg-slate-950/80 p-5">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Cash Out</p>
                    <p class="text-2xl font-black text-rose-400">Rp {{ number_format($cashOutTotal, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-3xl border border-slate-700/50 bg-slate-950/80 p-5">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Saldo Kas</p>
                    <p class="text-2xl font-black text-sky-400">Rp {{ number_format($balance, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-3xl border border-slate-700/50 bg-slate-950/80 p-5">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Profit</p>
                    <p class="text-2xl font-black {{ $profit >= 0 ? 'text-yellow-400' : 'text-rose-400' }}">Rp {{ number_format($profit, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="rounded-[2rem] border border-slate-700/50 bg-slate-900/70 p-6">
                <p class="text-sm text-slate-400">Keterangan: Cash In dan Cash Out dicatat di halaman Finance. Profit dihitung secara langsung dari selisih kedua nilai ini.</p>
            </div>
        </div>
    </div>

    <div class="card-glass p-8 rounded-[2.5rem] border border-slate-700/50 space-y-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-[10px] uppercase tracking-[0.3em] text-slate-500 mb-3">Sales Bulanan</p>
                <h2 class="text-2xl font-black text-white">Data Sales Plan vs Realitas</h2>
                <p class="text-sm text-slate-400 mt-2">Masukkan target penjualan (plan) dan realisasi (reality) per bulan untuk analisis sales proyek.</p>
            </div>
            <div class="inline-flex gap-2 flex-wrap">
                <a href="{{ route('reports.sales', $project) }}" class="rounded-2xl border border-blue-500/30 bg-blue-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.2em] text-blue-300 hover:bg-blue-500/20 transition-all">Laporan Sales</a>
            </div>
        </div>

        <form action="{{ route('projects.sales.store', $project) }}" method="POST" class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
            @csrf
            <div class="grid gap-4">
                <div class="grid gap-2">
                    <label class="text-xs uppercase tracking-[0.2em] text-slate-500">Periode</label>
                    <input type="month" name="period" value="{{ old('period') }}" class="w-full rounded-2xl border border-slate-700 bg-slate-900/80 px-4 py-3 text-slate-100 outline-none focus:border-blue-500" required>
                </div>
                @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminOperator())
                    <div class="grid gap-2">
                        <label class="text-xs uppercase tracking-[0.2em] text-slate-500">Target Penjualan (Unit)</label>
                        <input type="number" step="1" min="0" name="plan_amount" value="{{ old('plan_amount') }}" placeholder="Contoh: 120" class="w-full rounded-2xl border border-slate-700 bg-slate-900/80 px-4 py-3 text-slate-100 outline-none focus:border-blue-500">
                    </div>
                @endif
                <div class="grid gap-2">
                    <label class="text-xs uppercase tracking-[0.2em] text-slate-500">Realisasi Penjualan (Unit)</label>
                    <input type="number" step="1" min="0" name="actual_amount" value="{{ old('actual_amount') }}" placeholder="Contoh: 90" class="w-full rounded-2xl border border-slate-700 bg-slate-900/80 px-4 py-3 text-slate-100 outline-none focus:border-blue-500">
                </div>
                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="rounded-2xl bg-emerald-500 px-6 py-3 text-xs font-black uppercase tracking-[0.2em] text-white hover:bg-emerald-400 transition-all">Simpan Sales</button>
                    <p class="text-xs text-slate-500 self-center">Pegawai hanya dapat mengisi kolom realisasi. Admin Operator dapat mengisi target dan realisasi.</p>
                </div>
                @if($errors->any())
                    <div class="rounded-2xl border border-rose-500/30 bg-rose-500/10 p-4 text-rose-100">
                        <ul class="list-disc list-inside text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="rounded-[2rem] border border-slate-700/50 bg-slate-950/80 p-6">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-500 mb-4">Rangkuman Sales</p>
                <div class="grid gap-4">
                    <div class="rounded-3xl border border-slate-700/50 bg-slate-900/80 p-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Jumlah Periode</p>
                        <p class="text-2xl font-black text-white">{{ $projectSales->count() }}</p>
                    </div>
                    <div class="rounded-3xl border border-slate-700/50 bg-slate-900/80 p-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Total Target</p>
                        <p class="text-2xl font-black text-blue-400">{{ number_format($projectSales->sum('plan_amount'), 0, ',', '.') }} Unit</p>
                    </div>
                    <div class="rounded-3xl border border-slate-700/50 bg-slate-900/80 p-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Total Realisasi</p>
                        <p class="text-2xl font-black text-emerald-400">{{ number_format($projectSales->sum('actual_amount'), 0, ',', '.') }} Unit</p>
                    </div>
                </div>
            </div>
        </form>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Filter Tahun</p>
                <form method="GET" action="{{ route('projects.show', $project) }}" class="flex items-center gap-3">
                    <select name="year" class="rounded-2xl border border-slate-700 bg-slate-900/80 px-4 py-3 text-slate-100 outline-none focus:border-blue-500">
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}" @selected($year == $selectedYear)>{{ $year }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-2xl border border-blue-500/30 bg-blue-500/10 px-4 py-3 text-xs font-black uppercase tracking-[0.2em] text-blue-300 hover:bg-blue-500/20 transition-all">Terapkan</button>
                </form>
            </div>
            <div class="text-xs text-slate-500">Menampilkan data sales untuk tahun <span class="font-black text-white">{{ $selectedYear }}</span>.</div>
        </div>

        <div class="space-y-6">
            <div class="rounded-[2rem] border border-slate-700/50 bg-slate-950/80 p-6">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-500 mb-4">Chart Perbandingan Sales</p>
                @if($projectSales->isEmpty())
                    <div class="flex h-72 w-full items-center justify-center rounded-3xl border border-slate-700/50 bg-slate-900 text-slate-400 text-sm">
                        Tidak ada data sales untuk tahun {{ $selectedYear }}. Tambahkan target dan realisasi terlebih dahulu.
                    </div>
                @else
                    <div class="relative h-72" id="projectChartErrorWrapper">
                        <canvas id="projectSalesChart" class="w-full h-full"></canvas>
                    </div>
                @endif
            </div>

            <div class="rounded-[2rem] border border-slate-700/50 bg-slate-900/70 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500">Riwayat Sales</p>
                        <h3 class="text-lg font-black text-white">Data per Bulan</h3>
                    </div>
                </div>

                @if($projectSales->isEmpty())
                    <p class="text-sm text-slate-400">Belum ada data sales bulanan yang dimasukkan.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="text-[10px] uppercase tracking-[0.2em] text-slate-500 border-b border-slate-700/50">
                                <tr>
                                    <th class="py-3 px-2">Periode</th>
                                    <th class="py-3 px-2 text-right">Target (Unit)</th>
                                    <th class="py-3 px-2 text-right">Realisasi (Unit)</th>
                                    <th class="py-3 px-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($projectSales as $sale)
                                    <tr class="border-b border-slate-800/50 hover:bg-slate-800/40 transition-colors">
                                        <td class="py-3 px-2 text-slate-200">{{ $sale->period->format('M Y') }}</td>
                                        <td class="py-3 px-2 text-right text-blue-300">{{ $sale->plan_amount !== null ? number_format($sale->plan_amount, 0, ',', '.') : '-' }}</td>
                                        <td class="py-3 px-2 text-right text-emerald-300">{{ $sale->actual_amount !== null ? number_format($sale->actual_amount, 0, ',', '.') : '-' }}</td>
                                        <td class="py-3 px-2 text-center space-x-2">
                                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminOperator())
                                                <a href="{{ route('projects.sales.edit', [$project, $sale]) }}" class="text-xs font-black uppercase tracking-[0.2em] text-blue-300 hover:text-blue-200">Edit</a>
                                            @endif
                                            <form action="{{ route('projects.sales.destroy', [$project, $sale]) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus data sales untuk periode {{ $sale->period->format('M Y') }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-black uppercase tracking-[0.2em] text-rose-300 hover:text-rose-100">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Detail & Unit Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 card-glass p-8 rounded-[2.5rem] border border-slate-700/50 space-y-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-[10px] uppercase tracking-[0.3em] text-slate-500 mb-3">JUMLAH UNIT BANGUNAN</p>
                    <h2 class="text-xl font-black text-white">Jumlah Unit Bangunan</h2>
                </div>
                <a href="{{ route('progress.index', $project) }}" class="text-xs font-black uppercase tracking-[0.2em] text-blue-300 hover:underline">Lihat Progress</a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="rounded-3xl bg-slate-950/80 border border-slate-700/50 p-5 text-center">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Total</p>
                    <p class="text-3xl font-black text-white">{{ $project->getTotalUnits() }}</p>
                </div>
                <div class="rounded-3xl bg-slate-950/80 border border-slate-700/50 p-5 text-center">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Sold</p>
                    <p class="text-3xl font-black text-emerald-400">{{ $project->getSoldUnits() }}</p>
                </div>
                <div class="rounded-3xl bg-slate-950/80 border border-slate-700/50 p-5 text-center">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Ready</p>
                    <p class="text-3xl font-black text-blue-400">{{ $project->getReadyStockUnits() }}</p>
                </div>
                <div class="rounded-3xl bg-slate-950/80 border border-slate-700/50 p-5 text-center">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Progress</p>
                    <p class="text-3xl font-black text-yellow-400">{{ $project->getProgressUnits() }}</p>
                </div>
            </div>
        </div>

        <div class="card-glass p-8 rounded-[2.5rem] border border-slate-700/50 space-y-6">
            <div>
                <p class="text-[10px] uppercase tracking-[0.3em] text-slate-500 mb-3">Informasi Proyek</p>
                <h2 class="text-xl font-black text-white">Detail Proyek</h2>
            </div>
            <div class="space-y-4">
                <div class="rounded-3xl bg-slate-950/80 border border-slate-700/50 p-5">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Lokasi</p>
                    <p class="text-sm text-slate-200">{{ $project->location }}</p>
                </div>
                <div class="rounded-3xl bg-slate-950/80 border border-slate-700/50 p-5">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Tanggal Mulai</p>
                    <p class="text-sm text-slate-200">{{ $project->start_date->format('d M Y') }}</p>
                </div>
                <div class="rounded-3xl bg-slate-950/80 border border-slate-700/50 p-5">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Tanggal Selesai</p>
                    <p class="text-sm text-slate-200">{{ $project->end_date ? $project->end_date->format('d M Y') : '-' }}</p>
                </div>
            </div>
            @if($project->description)
                <div class="rounded-3xl bg-slate-950/80 border border-slate-700/50 p-5">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Deskripsi</p>
                    <p class="text-sm text-slate-200">{{ $project->description }}</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Chart === 'undefined') {
            document.getElementById('projectChartErrorWrapper').innerHTML = '<div class="p-4 text-rose-500 font-bold text-sm bg-slate-900 rounded-2xl flex items-center justify-center h-full">Library Chart.js gagal dimuat. Periksa koneksi internet atau matikan ekstensi AdBlock Anda.</div>';
            return;
        }

        try {
            if (typeof ChartDataLabels !== 'undefined') {
                Chart.register(ChartDataLabels);
            }
        } catch (e) {
            console.warn('Failed to register ChartDataLabels:', e);
        }

        try {
            const salesChartLabels = @json($projectSales->pluck('period')->map(fn($d) => $d->format('M-y'))->values());
            const salesPlanData = @json($projectSales->pluck('plan_amount')->map(fn($value) => $value ?? 0)->values());
            const salesActualData = @json($projectSales->pluck('actual_amount')->map(fn($value) => $value ?? 0)->values());

            const ctx = document.getElementById('projectSalesChart');
            if (!ctx || !salesChartLabels.length) return;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: salesChartLabels,
                    datasets: [
                        {
                            label: 'Plan',
                            data: salesPlanData,
                            backgroundColor: 'rgba(59, 130, 246, 0.85)',
                            borderColor: 'rgba(59, 130, 246, 1)',
                            borderWidth: 1,
                            borderRadius: 6,
                            datalabels: {
                                align: 'end',
                                anchor: 'end',
                                color: '#3b82f6',
                                font: { weight: 'bold', size: 10 }
                            }
                        },
                        {
                            label: 'Reality',
                            data: salesActualData,
                            backgroundColor: 'rgba(148, 163, 184, 0.85)',
                            borderColor: 'rgba(148, 163, 184, 1)',
                            borderWidth: 1,
                            borderRadius: 6,
                            datalabels: {
                                align: 'end',
                                anchor: 'end',
                                color: '#94a3b8',
                                font: { weight: 'bold', size: 10 }
                            }
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            top: 25,
                            bottom: 10
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                    scales: {
                        x: {
                            ticks: { color: '#94a3b8', font: { size: 10, weight: '600' } },
                            grid: { display: false, drawBorder: false }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: '#94a3b8',
                                stepSize: 1,
                                callback: function (value) { return value.toLocaleString('id-ID'); }
                            },
                            grid: { color: 'rgba(148, 163, 184, 0.1)', drawBorder: false }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#cbd5e1',
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 20,
                                font: { size: 11, weight: 'bold' }
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleColor: '#fff',
                            bodyColor: '#cbd5e1',
                            borderColor: 'rgba(51, 65, 85, 0.5)',
                            borderWidth: 1,
                            padding: 12,
                            boxPadding: 8,
                            usePointStyle: true,
                            callbacks: {
                                label: function (context) {
                                    return ' ' + context.dataset.label + ': ' + Number(context.parsed.y).toLocaleString('id-ID') + ' unit';
                                }
                            }
                        }
                    }
                }
            });
        } catch (e) {
            document.getElementById('projectChartErrorWrapper').innerHTML = '<div class="p-4 text-rose-500 font-bold text-sm bg-slate-900 rounded-2xl flex items-center justify-center h-full">Gagal merender grafik: ' + e.message + '</div>';
            console.error('Chart Exception:', e);
        }
    });
</script>
@endsection
<!-- cache clear force -->
