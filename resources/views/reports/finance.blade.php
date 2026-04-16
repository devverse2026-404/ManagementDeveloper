@extends('layouts.premium')

@section('title', 'Laporan Keuangan')
@section('page_title', 'Finance Analytics')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    {{-- Print Only Kop Surat --}}
    <div class="print-only">
        @include('partials.kop_surat')
        <div class="text-center mb-8">
            <h2 class="text-xl font-bold uppercase">Laporan Keuangan Proyek</h2>
            <p class="text-sm">Proyek: {{ $project->name }} | Tanggal: {{ now()->format('d/m/Y') }}</p>
        </div>
    </div>

    {{-- Screen Header --}}
    <div class="flex justify-between items-center no-print">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-emerald-500/10 rounded-2xl flex items-center justify-center border border-emerald-500/20">
                <i data-lucide="wallet" class="text-emerald-500 w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-xl font-black italic text-white uppercase tracking-tight">Ringkasan Keuangan</h3>
                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-0.5">Project: {{ $project->name }}</p>
            </div>
        </div>
        <div class="flex gap-3">
            <button onclick="window.print()" class="bg-slate-800 border border-slate-700 text-slate-300 px-6 py-2.5 rounded-2xl font-bold text-xs uppercase tracking-widest flex items-center gap-2 hover:bg-slate-700 transition-all">
                <i data-lucide="printer" class="w-4 h-4"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="card-glass p-6 rounded-3xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i data-lucide="arrow-down-left" class="w-12 h-12 text-emerald-500"></i>
            </div>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Total Pemasukan</p>
            <h4 class="text-2xl font-black text-emerald-500 italic tabular-nums">Rp {{ number_format($totalCashIn, 0, ',', '.') }}</h4>
        </div>

        <div class="card-glass p-6 rounded-3xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i data-lucide="arrow-up-right" class="w-12 h-12 text-rose-500"></i>
            </div>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Total Pengeluaran</p>
            <h4 class="text-2xl font-black text-rose-500 italic tabular-nums">Rp {{ number_format($totalCashOut, 0, ',', '.') }}</h4>
        </div>

        <div class="card-glass p-6 rounded-3xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i data-lucide="scale" class="w-12 h-12 text-blue-500"></i>
            </div>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Saldo Akhir</p>
            <h4 class="text-2xl font-black text-blue-500 italic tabular-nums">Rp {{ number_format($balance, 0, ',', '.') }}</h4>
        </div>

        <div class="card-glass p-6 rounded-3xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i data-lucide="trending-up" class="w-12 h-12 text-amber-500"></i>
            </div>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Estimasi Laba</p>
            <h4 class="text-2xl font-black text-amber-500 italic tabular-nums">Rp {{ number_format($profit, 0, ',', '.') }}</h4>
        </div>
    </div>

    <div class="card-glass p-10 rounded-[2.5rem] border border-slate-700/50">
        <div class="flex items-center gap-3 mb-8">
            <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
            <h3 class="font-black tracking-tight text-lg italic text-white uppercase">Riwayat Transaksi</h3>
        </div>

        @if ($finances->isEmpty())
            <div class="py-20 text-center text-slate-500">
                <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-4 opacity-20"></i>
                <p class="font-bold">Belum ada catatan transaksi.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-y-3">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Tipe</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Keterangan</th>
                            <th class="px-6 py-4 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @foreach ($finances as $finance)
                            <tr class="group hover:bg-slate-800/30 transition-colors">
                                <td class="px-6 py-4 bg-slate-900/30 rounded-l-2xl border-y border-l border-slate-800/50 text-slate-400 font-medium">
                                    {{ $finance->transaction_date->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50">
                                    <span class="px-3 py-1 rounded-full border text-[9px] font-black uppercase tracking-widest italic {{ $finance->type === 'cash_in' ? 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20' : 'bg-rose-500/10 text-rose-500 border-rose-500/20' }}">
                                        {{ $finance->type === 'cash_in' ? 'Masuk' : 'Keluar' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-300 font-bold">
                                    {{ ucfirst(str_replace('_', ' ', $finance->category)) }}
                                </td>
                                <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400">
                                    {{ $finance->description }}
                                </td>
                                <td class="px-6 py-4 bg-slate-900/30 rounded-r-2xl border-y border-r border-slate-800/50 text-right tabular-nums font-black {{ $finance->type === 'cash_in' ? 'text-emerald-500' : 'text-rose-500' }}">
                                    {{ $finance->type === 'cash_in' ? '+' : '-' }} Rp {{ number_format($finance->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
