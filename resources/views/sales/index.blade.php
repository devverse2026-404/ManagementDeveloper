@extends('layouts.premium')

@section('title', 'Data Penjualan')
@section('page_title', 'Sales Management')

@section('content')
<div class="card-glass p-8 rounded-[2rem] border border-slate-700/50">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 sm:mb-8">
        <div class="flex items-center gap-3">
            <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
            <h3 class="font-black tracking-tight text-base sm:text-lg italic">Daftar Penjualan</h3>
        </div>
        <div class="flex gap-3 sm:gap-4 w-full sm:w-auto">
            <a href="{{ route('sales.create') }}" class="flex-1 sm:flex-none bg-blue-600 hover:bg-blue-700 text-white px-4 sm:px-6 py-2.5 rounded-2xl font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all shadow-lg shadow-blue-900/20" style="color:#fff!important;">
                <i data-lucide="shopping-cart" class="w-4 h-4 sm:w-5 sm:h-5"></i> Tambah Penjualan
            </a>
            <a href="{{ route('sales.importForm') }}" class="flex-1 sm:flex-none bg-slate-800 border border-slate-700 text-slate-300 px-4 sm:px-6 py-2.5 rounded-2xl font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all hover:bg-slate-700">
                <i data-lucide="upload-cloud" class="w-4 h-4 sm:w-5 sm:h-5"></i> Import
            </a>
        </div>
    </div>

    @if ($sales->isEmpty())
        <div class="py-20 text-center text-slate-500">
            <i data-lucide="shopping-bag" class="w-12 h-12 mx-auto mb-4 opacity-20"></i>
            <p class="font-bold">Belum ada data penjualan.</p>
            <a href="{{ route('sales.create') }}" class="text-emerald-500 hover:underline">Buat penjualan baru</a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-3">
                <thead>
                    <tr class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">
                        <th class="px-6 py-4">Pembeli</th>
                        <th class="px-6 py-4">Unit</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Harga Jual</th>
                        <th class="px-6 py-4">DP</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($sales as $sale)
                        <tr class="group hover:bg-slate-800/30 transition-colors">
                            <td class="px-6 py-4 bg-slate-900/30 rounded-l-2xl border-y border-l border-slate-800/50">
                                <span class="font-black text-white italic tracking-tight">{{ $sale->buyer_name }}</span>
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400 font-medium">
                                {{ $sale->unit->unit_name }}
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400 font-medium">
                                {{ $sale->sale_date->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-200 font-black tabular-nums text-right">
                                Rp {{ number_format($sale->sale_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400 font-medium text-right">
                                Rp {{ number_format($sale->down_payment ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-center">
                                @php
                                    $paymentClasses = [
                                        'paid' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
                                        'partial' => 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20',
                                        'unpaid' => 'bg-rose-500/10 text-rose-500 border-rose-500/20'
                                    ];
                                    $c = $paymentClasses[$sale->payment_status] ?? 'bg-slate-500/10 text-slate-500 border-slate-500/20';
                                @endphp
                                <span class="px-3 py-1 {{ $c }} text-[9px] font-black rounded-full border uppercase tracking-widest italic">
                                    {{ ucfirst($sale->payment_status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 rounded-r-2xl border-y border-r border-slate-800/50 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('sales.edit', $sale) }}" class="w-9 h-9 flex items-center justify-center bg-blue-500/10 text-blue-500 rounded-xl border border-blue-500/20 hover:bg-blue-500 hover:text-white transition-all">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <form method="POST" action="{{ route('sales.destroy', $sale) }}" class="inline" onsubmit="return confirm('Yakin?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-9 h-9 flex items-center justify-center bg-rose-500/10 text-rose-500 rounded-xl border border-rose-500/20 hover:bg-rose-500 hover:text-white transition-all">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-8">
            {{ $sales->links() }}
        </div>
    @endif
</div>
@endsection
