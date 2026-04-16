@extends('layouts.premium')

@section('title', 'Detail Pendapatan (Cash In)')
@section('page_title', 'Detail Pendapatan - ' . $project->name)

@section('content')
<div class="space-y-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="space-y-2">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Finance Detail</p>
            <h1 class="text-3xl font-black text-white">Rincian Pendapatan</h1>
            <p class="text-sm text-slate-400">Lihat seluruh transaksi cash in untuk proyek <strong>{{ $project->name }}</strong>.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('finances.create') }}?type=cash_in&project_id={{ $project->id }}" class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500 text-emerald-200 px-5 py-3 rounded-2xl hover:bg-emerald-500/20 transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i> Input Cash In
            </a>
            <a href="{{ route('finances.create') }}?type=cash_out&project_id={{ $project->id }}" class="inline-flex items-center gap-2 bg-rose-500/10 border border-rose-500 text-rose-200 px-5 py-3 rounded-2xl hover:bg-rose-500/20 transition-all">
                <i data-lucide="minus" class="w-4 h-4"></i> Input Cash Out
            </a>
            <a href="{{ route('reports.finance.summary', $project) }}" class="inline-flex items-center gap-2 bg-slate-800 border border-slate-700 text-slate-200 px-5 py-3 rounded-2xl hover:bg-slate-700 transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Summary
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="card-glass p-6 rounded-[2rem] border border-slate-700/50">
            <p class="text-[10px] text-slate-400 uppercase tracking-[0.25em] mb-3">Total Pendapatan</p>
            <h2 class="text-3xl font-black text-emerald-400">Rp {{ number_format($totalCashIn, 0, ',', '.') }}</h2>
            <p class="text-xs text-slate-500 mt-3">Jumlah transaksi: {{ $finances->flatten(1)->count() }}</p>
        </div>
        <div class="card-glass p-6 rounded-[2rem] border border-slate-700/50">
            <p class="text-[10px] text-slate-400 uppercase tracking-[0.25em] mb-3">Kategori</p>
            <h2 class="text-3xl font-black text-emerald-400">{{ $finances->count() }}</h2>
            <p class="text-xs text-slate-500 mt-3">Kategori cash in yang tercatat</p>
        </div>
        <div class="card-glass p-6 rounded-[2rem] border border-slate-700/50">
            <p class="text-[10px] text-slate-400 uppercase tracking-[0.25em] mb-3">Jenis Transaksi</p>
            <h2 class="text-3xl font-black text-slate-400">Cash In</h2>
            <p class="text-xs text-slate-500 mt-3">Hanya pendapatan masuk, terpisah dari cash out</p>
        </div>
        <div class="card-glass p-6 rounded-[2rem] border border-slate-700/50">
            <p class="text-[10px] text-slate-400 uppercase tracking-[0.25em] mb-3">Status</p>
            <h2 class="text-3xl font-black text-emerald-400">Berbeda dengan Cash Out</h2>
            <p class="text-xs text-slate-500 mt-3">Jaga data input terpisah agar flow lebih jelas</p>
        </div>
    </div>

    <div class="card-glass rounded-[2rem] border border-slate-700/50 overflow-hidden">
        @foreach($finances as $category => $items)
            <div class="border-b border-slate-700/50 last:border-0">
                <div class="bg-blue-950/80 px-6 py-5 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-black text-emerald-300">{{ $category }}</h3>
                        <p class="text-xs text-slate-500">Subtotal: Rp {{ number_format($items->sum('amount'), 0, ',', '.') }}</p>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-emerald-500/10 px-4 py-2 text-emerald-300 text-xs font-bold uppercase tracking-[0.25em]">Cash In</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-slate-300 border-collapse">
                        <thead class="bg-slate-900/90 text-slate-200 uppercase text-[10px] tracking-[0.25em]">
                            <tr>
                                <th class="px-4 py-3 text-left">Tanggal</th>
                                <th class="px-4 py-3 text-left">Deskripsi</th>
                                <th class="px-4 py-3 text-left">Kode Nota</th>
                                <th class="px-4 py-3 text-right">Jumlah</th>
                                <th class="px-4 py-3 text-left">Saldo / Bank</th>
                                <th class="px-4 py-3 text-left">Oleh</th>
                                <th class="px-4 py-3 text-center">Bukti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/70">
                            @foreach($items as $finance)
                                <tr>
                                    <td class="px-4 py-4 text-slate-300">{{ $finance->transaction_date->format('d M Y') }}</td>
                                    <td class="px-4 py-4 text-slate-300">{{ $finance->description }}</td>
                                    <td class="px-4 py-4 text-slate-200">{{ $finance->invoice_code ?? '-' }}</td>
                                    <td class="px-4 py-4 text-right font-black text-emerald-300">Rp {{ number_format($finance->amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-4 text-slate-300">{{ $finance->payment_method ?? '-' }}</td>
                                    <td class="px-4 py-4 text-slate-200">{{ $finance->createdBy->name ?? '-' }}</td>
                                    <td class="px-4 py-4 text-center">
                                        @if($finance->receipt_image)
                                            <a href="{{ route('finances.receipt', $finance) }}" target="_blank" class="inline-flex items-center gap-2 rounded-full border border-slate-700 px-3 py-2 text-[11px] text-slate-200 hover:bg-slate-800 transition-all">
                                                <i data-lucide="image" class="w-4 h-4"></i> Lihat
                                            </a>
                                        @else
                                            <span class="text-slate-500">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach

        <div class="px-6 py-5 bg-slate-900/80 text-right font-black text-slate-100">
            TOTAL PENDAPATAN: Rp {{ number_format($totalCashIn, 0, ',', '.') }}
        </div>
    </div>
</div>
@endsection
