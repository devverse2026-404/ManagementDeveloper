@extends('layouts.premium')

@section('title', 'Detail Transaksi')
@section('page_title', 'Detail Transaksi Keuangan')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Header -->
    <div class="card-glass p-6 md:p-8 rounded-[2.5rem] border border-slate-700/50 flex flex-col lg:flex-row lg:items-start justify-between gap-6 relative overflow-hidden">
        <div class="flex items-start gap-5">
            <div class="w-16 h-16 bg-slate-800/40 rounded-3xl flex items-center justify-center border border-slate-700/50 shrink-0">
                <i data-lucide="receipt" class="text-emerald-500 w-8 h-8"></i>
            </div>
            <div>
                <p class="text-[10px] uppercase tracking-[0.3em] text-slate-500 mb-3">DETAIL TRANSAKSI</p>
                <h2 class="text-3xl font-black text-white tracking-tight">{{ $finance->description }}</h2>
                <p class="text-sm text-slate-400 mt-2">Transaksi {{ ucfirst(str_replace('_', ' ', $finance->type)) }} pada {{ $finance->transaction_date->format('d M Y') }}</p>
                <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Jumlah</p>
                        <p class="text-lg font-black {{ $finance->type === 'cash_in' ? 'text-emerald-400' : 'text-rose-400' }}">
                            {{ $finance->type === 'cash_in' ? '+' : '-' }} Rp {{ number_format($finance->amount, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Kategori</p>
                        <p class="text-lg font-black text-white">{{ ucfirst(str_replace('_', ' ', $finance->category)) }}</p>
                    </div>
                    <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Metode Bayar</p>
                        <p class="text-lg font-black text-white">{{ $finance->payment_method ?: '-' }}</p>
                    </div>
                    <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Invoice</p>
                        <p class="text-lg font-black text-blue-400">{{ $finance->invoice_code ?: '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-col gap-3 self-start">
            <a href="{{ route('finances.edit', $finance) }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-blue-500/30 bg-blue-500/10 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-blue-300 hover:bg-blue-500/20 transition-all">
                <i data-lucide="edit" class="w-4 h-4"></i> Edit
            </a>
            <a href="{{ route('finances.index', ['project_id' => $finance->project_id]) }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-600 bg-slate-800 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-slate-200 hover:bg-slate-700 transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
            </a>
            <form method="POST" action="{{ route('finances.destroy', $finance) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-rose-500/30 bg-rose-500/10 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-rose-300 hover:bg-rose-500/20 transition-all">
                    <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Transaction Details -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Basic Information -->
        <div class="card-glass p-6 md:p-8 rounded-[2.5rem] border border-slate-700/50 space-y-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-slate-800/40 rounded-2xl flex items-center justify-center border border-slate-700/50">
                    <i data-lucide="info" class="text-blue-500 w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-[0.3em] text-slate-500 mb-1">INFORMASI DASAR</p>
                    <h3 class="text-lg font-black text-white">Detail Transaksi</h3>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex justify-between items-center py-3 border-b border-slate-700/30">
                    <span class="text-sm text-slate-400">ID Transaksi</span>
                    <span class="text-sm font-black text-white">#{{ $finance->id }}</span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-slate-700/30">
                    <span class="text-sm text-slate-400">Tanggal Transaksi</span>
                    <span class="text-sm font-black text-white">{{ $finance->transaction_date->format('d M Y H:i') }}</span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-slate-700/30">
                    <span class="text-sm text-slate-400">Tipe Transaksi</span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-[0.1em] {{
                        $finance->type === 'cash_in'
                            ? 'bg-emerald-500/10 text-emerald-300 border border-emerald-500/30'
                            : 'bg-rose-500/10 text-rose-300 border border-rose-500/30'
                    }}">
                        <i data-lucide="{{ $finance->type === 'cash_in' ? 'arrow-up' : 'arrow-down' }}" class="w-3 h-3"></i>
                        {{ ucfirst(str_replace('_', ' ', $finance->type)) }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-slate-700/30">
                    <span class="text-sm text-slate-400">Kategori</span>
                    <span class="text-sm font-black text-white">{{ ucfirst(str_replace('_', ' ', $finance->category)) }}</span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-slate-700/30">
                    <span class="text-sm text-slate-400">Metode Pembayaran</span>
                    <span class="text-sm font-black text-white">{{ $finance->payment_method ?: '-' }}</span>
                </div>
                @if($finance->invoice_code)
                <div class="flex justify-between items-center py-3 border-b border-slate-700/30">
                    <span class="text-sm text-slate-400">Kode Invoice</span>
                    <span class="text-sm font-black text-blue-400">{{ $finance->invoice_code }}</span>
                </div>
                @endif
                <div class="flex justify-between items-center py-3">
                    <span class="text-sm text-slate-400">Dibuat Oleh</span>
                    <span class="text-sm font-black text-white">{{ $finance->createdBy->name }}</span>
                </div>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="card-glass p-6 md:p-8 rounded-[2.5rem] border border-slate-700/50 space-y-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-slate-800/40 rounded-2xl flex items-center justify-center border border-slate-700/50">
                    <i data-lucide="file-text" class="text-purple-500 w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-[0.3em] text-slate-500 mb-1">INFORMASI TAMBAHAN</p>
                    <h3 class="text-lg font-black text-white">Catatan & Lampiran</h3>
                </div>
            </div>

            <div class="space-y-4">
                @if($finance->notes)
                <div class="rounded-2xl bg-slate-900/70 border border-slate-700/50 p-4">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">CATATAN</p>
                    <p class="text-sm text-white leading-relaxed">{{ $finance->notes }}</p>
                </div>
                @else
                <div class="rounded-2xl bg-slate-900/70 border border-slate-700/50 p-4 text-center">
                    <p class="text-sm text-slate-400">Tidak ada catatan tambahan</p>
                </div>
                @endif

                @if($finance->receipt_image)
                <div class="rounded-2xl bg-slate-900/70 border border-slate-700/50 p-4">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-3">BUKTI PEMBAYARAN</p>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-slate-800/40 rounded-xl flex items-center justify-center border border-slate-700/50">
                            <i data-lucide="image" class="text-emerald-500 w-6 h-6"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-black text-white">Receipt Image</p>
                            <p class="text-xs text-slate-400">{{ basename($finance->receipt_image) }}</p>
                        </div>
                        <a href="{{ route('finances.receipt', $finance) }}" target="_blank" class="inline-flex items-center justify-center w-10 h-10 rounded-xl border border-blue-500/30 bg-blue-500/10 text-blue-300 hover:bg-blue-500/20 transition-all">
                            <i data-lucide="eye" class="w-5 h-5"></i>
                        </a>
                    </div>
                </div>
                @else
                <div class="rounded-2xl bg-slate-900/70 border border-slate-700/50 p-4 text-center">
                    <div class="w-12 h-12 bg-slate-800/40 rounded-xl flex items-center justify-center border border-slate-700/50 mx-auto mb-3">
                        <i data-lucide="image-off" class="text-slate-500 w-6 h-6"></i>
                    </div>
                    <p class="text-sm text-slate-400">Tidak ada lampiran bukti pembayaran</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Project Information -->
    @if($finance->project)
    <div class="card-glass p-6 md:p-8 rounded-[2.5rem] border border-slate-700/50">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-12 h-12 bg-slate-800/40 rounded-2xl flex items-center justify-center border border-slate-700/50">
                <i data-lucide="folder-kanban" class="text-yellow-500 w-6 h-6"></i>
            </div>
            <div>
                <p class="text-[10px] uppercase tracking-[0.3em] text-slate-500 mb-1">INFORMASI PROYEK</p>
                <h3 class="text-lg font-black text-white">Proyek Terkait</h3>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Nama Proyek</p>
                <p class="text-sm font-black text-white">{{ $finance->project->name }}</p>
            </div>
            <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Lokasi</p>
                <p class="text-sm font-black text-white">{{ $finance->project->location }}</p>
            </div>
            <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Status</p>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-[0.1em] {{
                    $finance->project->status === 'completed'
                        ? 'bg-emerald-500/10 text-emerald-300 border border-emerald-500/30'
                        : ($finance->project->status === 'on_progress'
                            ? 'bg-blue-500/10 text-blue-300 border border-blue-500/30'
                            : 'bg-amber-500/10 text-amber-300 border border-amber-500/30')
                }}">
                    {{ ucfirst(str_replace('_', ' ', $finance->project->status)) }}
                </span>
            </div>
            <div class="rounded-3xl bg-slate-900/70 border border-slate-700/50 p-4">
                <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500 mb-2">Total Unit</p>
                <p class="text-sm font-black text-white">{{ $finance->project->getTotalUnits() }}</p>
            </div>
        </div>

        <div class="mt-6 flex justify-center">
            <a href="{{ route('projects.show', $finance->project) }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-600 bg-slate-800 px-6 py-3 text-sm font-black uppercase tracking-[0.2em] text-slate-200 hover:bg-slate-700 transition-all">
                <i data-lucide="external-link" class="w-4 h-4"></i> Lihat Detail Proyek
            </a>
        </div>
    </div>
    @endif
</div>
@endsection