@extends('layouts.premium')

@section('title', 'Laporan Ringkasan Keuangan')
@section('page_title', 'Ringkasan Keuangan - ' . $project->name)

@section('content')
<div class="max-w-7xl mx-auto space-y-8">

    <!-- Header / Navigation -->
    <div class="card-glass p-6 md:p-8 rounded-[2.5rem] border border-slate-700/50 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
        <div class="flex items-center gap-6">
            <div class="w-16 h-16 bg-slate-800/40 rounded-2xl flex items-center justify-center border border-slate-700/50 shrink-0">
                <i data-lucide="file-text" class="text-emerald-500 w-8 h-8"></i>
            </div>
            <div>
                <h3 class="text-2xl font-black italic text-white uppercase tracking-tight">Ringkasan Keuangan</h3>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Proyek: {{ $project->name }}</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('projects.show', $project) }}" class="bg-slate-800 text-slate-400 border border-slate-700 hover:bg-slate-700 hover:text-white px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest flex items-center gap-2 transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Proyek
            </a>
            <a href="{{ route('reports.finance.cash-in', $project) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest flex items-center gap-2 transition-all">
                <i data-lucide="arrow-up" class="w-4 h-4"></i> Detail Cash In
            </a>
            <a href="{{ route('reports.finance.cash-out', $project) }}" class="bg-rose-500 hover:bg-rose-600 text-white px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest flex items-center gap-2 transition-all">
                <i data-lucide="arrow-down" class="w-4 h-4"></i> Detail Cash Out
            </a>
            <a href="{{ route('reports.finance.export-pdf', $project) }}" class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest flex items-center gap-2 transition-all">
                <i data-lucide="download" class="w-4 h-4"></i> Export PDF
            </a>
        </div>
    </div>

    <!-- Finance Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="card-glass p-6 rounded-[2rem] border border-slate-700/50">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <p class="text-[10px] text-slate-400 uppercase tracking-[0.25em]">Total Pendapatan</p>
                    <h3 class="text-2xl font-black text-emerald-400">Rp {{ number_format($totalCashIn, 0, ',', '.') }}</h3>
                </div>
                <i data-lucide="dollar-sign" class="w-6 h-6 text-emerald-500"></i>
            </div>
            <p class="text-xs text-slate-500">{{ $cashInData->count() }} kategori</p>
        </div>

        <div class="card-glass p-6 rounded-[2rem] border border-slate-700/50">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <p class="text-[10px] text-slate-400 uppercase tracking-[0.25em]">Total Pengeluaran</p>
                    <h3 class="text-2xl font-black text-rose-400">Rp {{ number_format($totalCashOut, 0, ',', '.') }}</h3>
                </div>
                <i data-lucide="credit-card" class="w-6 h-6 text-rose-500"></i>
            </div>
            <p class="text-xs text-slate-500">{{ $cashOutData->count() }} kategori</p>
        </div>

        <div class="card-glass p-6 rounded-[2rem] border border-slate-700/50">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <p class="text-[10px] text-slate-400 uppercase tracking-[0.25em]">Total Saldo</p>
                    <h3 class="text-2xl font-black text-sky-400">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</h3>
                </div>
                <i data-lucide="bank" class="w-6 h-6 text-sky-500"></i>
            </div>
            <p class="text-xs text-slate-500">{{ $accounts->count() }} rekening</p>
        </div>

        <div class="card-glass p-6 rounded-[2rem] border border-slate-700/50">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <p class="text-[10px] text-slate-400 uppercase tracking-[0.25em]">Profit</p>
                    <h3 class="text-2xl font-black {{ $profit >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">Rp {{ number_format($profit, 0, ',', '.') }}</h3>
                </div>
                <i data-lucide="trending-up" class="w-6 h-6 text-yellow-400"></i>
            </div>
            <p class="text-xs text-slate-500">Rp {{ number_format($profitPerUnit, 0, ',', '.') }} / unit</p>
        </div>
    </div>

    <!-- Unit Status -->
    <div class="card-glass p-6 rounded-[2.5rem] border border-slate-700/50">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-[0.25em] font-bold">Status Unit</p>
                <h2 class="text-xl font-black text-white">Detail unit berdasarkan status</h2>
            </div>
            <div class="grid grid-cols-4 gap-3 w-full lg:w-auto">
                <div class="text-center p-4 rounded-2xl bg-slate-900/40 border border-slate-700/50">
                    <div class="text-2xl font-black text-white">{{ $totalUnits }}</div>
                    <div class="text-[10px] text-slate-500 uppercase tracking-[0.25em] mt-2">Total</div>
                </div>
                <div class="text-center p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20">
                    <div class="text-2xl font-black text-emerald-400">{{ $soldUnits }}</div>
                    <div class="text-[10px] text-emerald-200 uppercase tracking-[0.25em] mt-2">Sold</div>
                </div>
                <div class="text-center p-4 rounded-2xl bg-sky-500/10 border border-sky-500/20">
                    <div class="text-2xl font-black text-sky-400">{{ $readyUnits }}</div>
                    <div class="text-[10px] text-sky-200 uppercase tracking-[0.25em] mt-2">Ready</div>
                </div>
                <div class="text-center p-4 rounded-2xl bg-yellow-500/10 border border-yellow-500/20">
                    <div class="text-2xl font-black text-yellow-400">{{ $onProgressUnits }}</div>
                    <div class="text-[10px] text-yellow-200 uppercase tracking-[0.25em] mt-2">Progress</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="rounded-[2rem] bg-slate-900/40 p-6 border border-slate-700/50">
                <p class="text-xs text-slate-400 uppercase tracking-[0.2em] font-bold mb-3">Nomor Rekening</p>
                <p class="text-sm text-slate-300">Jumlah rekening aktif</p>
                <p class="mt-4 text-3xl font-black text-white">{{ $accounts->count() }}</p>
            </div>
            <div class="rounded-[2rem] bg-slate-900/40 p-6 border border-slate-700/50">
                <p class="text-xs text-slate-400 uppercase tracking-[0.2em] font-bold mb-3">Saldo Total</p>
                <p class="text-sm text-slate-300">Total balance di semua bank</p>
                <p class="mt-4 text-3xl font-black text-sky-400">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-[2rem] bg-slate-900/40 p-6 border border-slate-700/50">
                <p class="text-xs text-slate-400 uppercase tracking-[0.2em] font-bold mb-3">Laba (Profit)</p>
                <p class="text-sm text-slate-300">Profit ringkas per unit</p>
                <p class="mt-4 text-3xl font-black {{ $profit >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">Rp {{ number_format($profitPerUnit, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Saldo Per Rekening -->
    <div class="card-glass p-6 rounded-[2.5rem] border border-slate-700/50">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-[0.25em] font-bold">Saldo Bank</p>
                <h3 class="text-xl font-black text-white">Saldo per Rekening</h3>
            </div>
            <a href="{{ route('reports.finance.cash-in', $project) }}" class="text-xs font-black text-blue-400 uppercase tracking-widest hover:text-blue-200">Lihat Cash In</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-700/50">
                        <th class="py-4 text-xs uppercase tracking-[0.2em] text-slate-500">Rekening / Bank</th>
                        <th class="py-4 text-xs uppercase tracking-[0.2em] text-slate-500 text-right">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts as $account)
                        <tr class="border-b border-slate-700/20">
                            <td class="py-4 text-sm text-slate-200">{{ $account->nama_akun }}</td>
                            <td class="py-4 text-sm font-bold text-right text-white">Rp {{ number_format($account->saldo, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="py-8 text-center text-slate-500">Belum ada data rekening</td>
                        </tr>
                    @endforelse
                </tbody>
                @if($accounts->isNotEmpty())
                <tfoot>
                    <tr class="border-t border-slate-700/50">
                        <td class="py-4 text-sm font-black text-slate-200">Total Saldo</td>
                        <td class="py-4 text-sm font-black text-right text-white">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

</div>
@endsection
