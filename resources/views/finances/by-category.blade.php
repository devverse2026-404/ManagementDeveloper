@extends('layouts.premium')

@section('title', 'Transaksi - ' . ucfirst(str_replace('_', ' ', $category)))
@section('page_title', 'Transaksi ' . ucfirst(str_replace('_', ' ', $category)))

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    <!-- Header -->
    <div class="card-glass p-6 md:p-8 rounded-[2.5rem] border border-slate-700/50 flex flex-col lg:flex-row lg:items-start justify-between gap-6 relative overflow-hidden">
        <div class="flex items-start gap-5">
            <div class="w-16 h-16 bg-slate-800/40 rounded-3xl flex items-center justify-center border border-slate-700/50 shrink-0">
                <i data-lucide="filter" class="text-emerald-500 w-8 h-8"></i>
            </div>
            <div>
                <p class="text-[10px] uppercase tracking-[0.3em] text-slate-500 mb-3">FILTER KATEGORI</p>
                <h2 class="text-3xl font-black text-white tracking-tight">Transaksi {{ ucfirst(str_replace('_', ' ', $category)) }}</h2>
                <p class="text-sm text-slate-400 mt-2">Daftar semua transaksi dengan kategori {{ ucfirst(str_replace('_', ' ', $category)) }}.</p>
                @if($project)
                <div class="mt-4 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Total Transaksi</p>
                        <p class="text-lg font-black text-white">{{ $finances->total() }}</p>
                    </div>
                    <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Total Nominal</p>
                        <p class="text-lg font-black text-emerald-400">Rp {{ number_format($finances->sum('amount'), 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Rata-rata</p>
                        <p class="text-lg font-black text-blue-400">Rp {{ $finances->count() > 0 ? number_format($finances->sum('amount') / $finances->count(), 0, ',', '.') : '0' }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
        <div class="flex flex-col gap-3 self-start">
            <a href="{{ route('finances.index', ['project_id' => $project ? $project->id : null]) }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-600 bg-slate-800 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-slate-200 hover:bg-slate-700 transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Semua Transaksi
            </a>
            <a href="{{ route('finances.create') }}?type={{ $category == 'penjualan' || $category == 'pemasukan_lain' ? 'cash_in' : 'cash_out' }}&project_id={{ $project ? $project->id : '' }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-emerald-300 hover:bg-emerald-500/20 transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Transaksi
            </a>
        </div>
    </div>

    <!-- Transactions List -->
    @if ($finances->isEmpty())
        <div class="card-glass p-12 rounded-[2.5rem] border border-slate-700/50 text-center">
            <div class="w-20 h-20 bg-slate-800/40 rounded-3xl flex items-center justify-center border border-slate-700/50 mx-auto mb-6">
                <i data-lucide="search-x" class="text-slate-500 w-10 h-10"></i>
            </div>
            <h3 class="text-xl font-black text-white mb-2">Tidak Ada Transaksi</h3>
            <p class="text-slate-400 mb-6">Belum ada transaksi dengan kategori {{ ucfirst(str_replace('_', ' ', $category)) }}.</p>
            <div class="flex gap-3 justify-center">
                <a href="{{ route('finances.index', ['project_id' => $project ? $project->id : null]) }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-600 bg-slate-800 px-6 py-3 text-sm font-black uppercase tracking-[0.2em] text-slate-200 hover:bg-slate-700 transition-all">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Semua Transaksi
                </a>
                <a href="{{ route('finances.create') }}?type={{ $category == 'penjualan' || $category == 'pemasukan_lain' ? 'cash_in' : 'cash_out' }}&project_id={{ $project ? $project->id : '' }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-6 py-3 text-sm font-black uppercase tracking-[0.2em] text-emerald-300 hover:bg-emerald-500/20 transition-all">
                    <i data-lucide="plus" class="w-4 h-4"></i> Buat Transaksi Baru
                </a>
            </div>
        </div>
    @else
        <div class="card-glass p-6 md:p-8 rounded-[2.5rem] border border-slate-700/50 space-y-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-[10px] uppercase tracking-[0.3em] text-slate-500 mb-3">DAFTAR TRANSAKSI</p>
                    <h3 class="text-xl font-black text-white">Kategori: {{ ucfirst(str_replace('_', ' ', $category)) }}</h3>
                </div>
                <div class="text-sm text-slate-400">
                    Total: {{ $finances->total() }} transaksi
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-slate-700/50">
                            <th class="text-left py-4 px-2 text-xs font-black uppercase tracking-[0.2em] text-slate-500">Tanggal</th>
                            <th class="text-left py-4 px-2 text-xs font-black uppercase tracking-[0.2em] text-slate-500">Tipe</th>
                            <th class="text-left py-4 px-2 text-xs font-black uppercase tracking-[0.2em] text-slate-500">Deskripsi</th>
                            <th class="text-left py-4 px-2 text-xs font-black uppercase tracking-[0.2em] text-slate-500">Invoice</th>
                            <th class="text-center py-4 px-2 text-xs font-black uppercase tracking-[0.2em] text-slate-500">Bukti</th>
                            <th class="text-right py-4 px-2 text-xs font-black uppercase tracking-[0.2em] text-slate-500">Jumlah</th>
                            <th class="text-left py-4 px-2 text-xs font-black uppercase tracking-[0.2em] text-slate-500">Oleh</th>
                            <th class="text-center py-4 px-2 text-xs font-black uppercase tracking-[0.2em] text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/30">
                        @foreach ($finances as $finance)
                            <tr class="hover:bg-slate-800/20 transition-colors">
                                <td class="py-4 px-2">
                                    <div class="text-sm font-black text-white">{{ $finance->transaction_date->format('d M Y') }}</div>
                                    <div class="text-xs text-slate-500">{{ $finance->transaction_date->format('H:i') }}</div>
                                </td>
                                <td class="py-4 px-2">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-[0.1em] {{
                                        $finance->type === 'cash_in'
                                            ? 'bg-emerald-500/10 text-emerald-300 border border-emerald-500/30'
                                            : 'bg-rose-500/10 text-rose-300 border border-rose-500/30'
                                    }}">
                                        <i data-lucide="{{ $finance->type === 'cash_in' ? 'arrow-up' : 'arrow-down' }}" class="w-3 h-3"></i>
                                        {{ ucfirst(str_replace('_', ' ', $finance->type)) }}
                                    </span>
                                </td>
                                <td class="py-4 px-2">
                                    <div class="text-sm text-white font-medium">{{ $finance->description }}</div>
                                    @if($finance->notes)
                                        <div class="text-xs text-slate-500 mt-1">{{ Str::limit($finance->notes, 50) }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-2">
                                    @if($finance->invoice_code)
                                        <span class="text-xs font-black text-blue-400 bg-blue-500/10 px-2 py-1 rounded-lg border border-blue-500/30">
                                            {{ $finance->invoice_code }}
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-500">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-2 text-center">
                                    @if($finance->receipt_image)
                                        <a href="{{ route('finances.receipt', $finance) }}" target="_blank" class="inline-block">
                                            <img src="{{ asset('storage/' . $finance->receipt_image) }}" alt="Bukti Pembayaran" class="w-12 h-12 object-cover rounded-lg border border-slate-700/50 hover:border-emerald-500/50 transition-all" title="Klik untuk melihat gambar penuh">
                                        </a>
                                    @else
                                        <div class="w-12 h-12 rounded-lg border border-slate-700/50 bg-slate-800/50 flex items-center justify-center">
                                            <i data-lucide="image-off" class="w-6 h-6 text-slate-500"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-4 px-2 text-right">
                                    <span class="text-sm font-black {{
                                        $finance->type === 'cash_in' ? 'text-emerald-400' : 'text-rose-400'
                                    }}">
                                        {{ $finance->type === 'cash_in' ? '+' : '-' }} Rp {{ number_format($finance->amount, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="py-4 px-2">
                                    <span class="text-sm text-slate-200">{{ $finance->createdBy->name }}</span>
                                </td>
                                <td class="py-4 px-2">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('finances.show', $finance) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-xl border border-slate-600 bg-slate-800 text-slate-200 hover:bg-slate-700 transition-all">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>
                                        <a href="{{ route('finances.edit', $finance) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-xl border border-blue-500/30 bg-blue-500/10 text-blue-300 hover:bg-blue-500/20 transition-all">
                                            <i data-lucide="edit" class="w-4 h-4"></i>
                                        </a>
                                        <form method="POST" action="{{ route('finances.destroy', $finance) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-xl border border-rose-500/30 bg-rose-500/10 text-rose-300 hover:bg-rose-500/20 transition-all">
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

            <!-- Pagination -->
            @if($finances->hasPages())
                <div class="flex items-center justify-between pt-6 border-t border-slate-700/50">
                    <div class="text-sm text-slate-400">
                        Menampilkan {{ $finances->firstItem() }}-{{ $finances->lastItem() }} dari {{ $finances->total() }} transaksi
                    </div>
                    <div class="flex gap-2">
                        @if($finances->onFirstPage())
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-700/50 bg-slate-800/50 text-slate-500 cursor-not-allowed">
                                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                            </span>
                        @else
                            <a href="{{ $finances->previousPageUrl() }}" class="inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-700/50 bg-slate-800 hover:bg-slate-700 text-slate-200 transition-all">
                                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                            </a>
                        @endif

                        @foreach($finances->getUrlRange(1, $finances->lastPage()) as $page => $url)
                            <a href="{{ $url }}" class="inline-flex items-center justify-center w-10 h-10 rounded-xl border {{ $page == $finances->currentPage() ? 'border-blue-500/50 bg-blue-500/10 text-blue-300' : 'border-slate-700/50 bg-slate-800 hover:bg-slate-700 text-slate-200' }} transition-all">
                                {{ $page }}
                            </a>
                        @endforeach

                        @if($finances->hasMorePages())
                            <a href="{{ $finances->nextPageUrl() }}" class="inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-700/50 bg-slate-800 hover:bg-slate-700 text-slate-200 transition-all">
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        @else
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-700/50 bg-slate-800/50 text-slate-500 cursor-not-allowed">
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection