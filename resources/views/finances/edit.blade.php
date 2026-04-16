@extends('layouts.premium')

@section('title', 'Edit Transaksi Keuangan')
@section('page_title', 'Edit Transaksi Keuangan')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <div class="card-glass rounded-[2.5rem] border border-slate-700/50 p-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400 mb-2">Edit Transaksi</p>
                <h1 class="text-3xl font-black text-white">Edit Transaksi Keuangan</h1>
                <p class="text-sm text-slate-400 mt-2">Ubah detail transaksi untuk proyek <span class="font-bold text-slate-100">{{ $finance->project->name }}</span>.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('finances.show', $finance) }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-700/50 bg-slate-800 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-slate-300 hover:bg-slate-700 transition-all">
                    <i data-lucide="eye" class="w-4 h-4"></i> Lihat Detail
                </a>
                <a href="{{ route('finances.index', ['project_id' => $finance->project_id]) }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-700/50 bg-slate-800 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-slate-300 hover:bg-slate-700 transition-all">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
            <div class="rounded-[2rem] bg-slate-950/70 border border-slate-700/50 p-5">
                <p class="text-[10px] uppercase tracking-[0.25em] text-slate-500 mb-2">Tipe Transaksi</p>
                <div class="inline-flex items-center gap-2 rounded-full border border-slate-700/60 bg-slate-800 px-4 py-3 text-sm font-black text-white">
                    <span>{{ ucfirst(str_replace('_', ' ', $finance->type)) }}</span>
                    <span class="inline-flex h-2 w-2 rounded-full {{ $finance->type === 'cash_out' ? 'bg-rose-400' : 'bg-emerald-400' }}"></span>
                </div>
            </div>
            <div class="rounded-[2rem] bg-slate-950/70 border border-slate-700/50 p-5">
                <p class="text-[10px] uppercase tracking-[0.25em] text-slate-500 mb-2">Kategori</p>
                <p class="text-sm text-slate-200 font-black">{{ ucfirst(str_replace('_', ' ', $finance->category)) }}</p>
            </div>
            <div class="rounded-[2rem] bg-slate-950/70 border border-slate-700/50 p-5">
                <p class="text-[10px] uppercase tracking-[0.25em] text-slate-500 mb-2">Jumlah Saat Ini</p>
                <p class="text-sm font-black {{ $finance->type === 'cash_in' ? 'text-emerald-400' : 'text-rose-400' }}">
                    Rp {{ number_format($finance->amount, 0, ',', '.') }}
                </p>
            </div>
        </div>

        @if($finance->receipt_image)
        <div class="rounded-[2rem] bg-slate-950/70 border border-slate-700/50 p-6 mb-8">
            <p class="text-[10px] uppercase tracking-[0.25em] text-slate-500 mb-4">GAMBAR BUKTI SAAT INI</p>
            <div class="flex items-center gap-4">
                <img src="{{ asset('storage/' . $finance->receipt_image) }}" alt="Bukti Pembayaran" class="w-20 h-20 object-cover rounded-lg border border-slate-700/50">
                <div class="flex-1">
                    <p class="text-sm text-slate-200 font-medium">Gambar bukti pembayaran sudah ada</p>
                    <p class="text-xs text-slate-500 mt-1">Upload gambar baru jika ingin mengganti</p>
                </div>
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('finances.update', $finance) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <label class="block">
                    <span class="text-sm font-bold text-slate-300">Kode Nota / Invoice</span>
                    <input type="text" id="invoice_code" name="invoice_code" value="{{ old('invoice_code', $finance->invoice_code) }}" placeholder="INV-2026-001" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500" />
                    @error('invoice_code') <small class="text-rose-400">{{ $message }}</small> @enderror
                </label>

                <label class="block">
                    <span class="text-sm font-bold text-slate-300">Jumlah (Rp) *</span>
                    <input type="number" id="amount" name="amount" value="{{ old('amount', $finance->amount) }}" step="0.01" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500" required />
                    @error('amount') <small class="text-rose-400">{{ $message }}</small> @enderror
                </label>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <label class="block">
                    <span class="text-sm font-bold text-slate-300">Tanggal Transaksi *</span>
                    <input type="date" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', $finance->transaction_date->format('Y-m-d')) }}" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500" required />
                    @error('transaction_date') <small class="text-rose-400">{{ $message }}</small> @enderror
                </label>

                <label class="block">
                    <span class="text-sm font-bold text-slate-300">Saldo / Bank *</span>
                    <select id="payment_method" name="payment_method" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500" required>
                        <option value="">Pilih Rekening / Saldo</option>
                        <option value="BCA" {{ old('payment_method', $finance->payment_method) === 'BCA' ? 'selected' : '' }}>BCA</option>
                        <option value="BTN" {{ old('payment_method', $finance->payment_method) === 'BTN' ? 'selected' : '' }}>BTN</option>
                        <option value="BSN" {{ old('payment_method', $finance->payment_method) === 'BSN' ? 'selected' : '' }}>BSN</option>
                        <option value="Petty Cash" {{ old('payment_method', $finance->payment_method) === 'Petty Cash' ? 'selected' : '' }}>Petty Cash</option>
                        <option value="Dana Pinjaman Bank" {{ old('payment_method', $finance->payment_method) === 'Dana Pinjaman Bank' ? 'selected' : '' }}>Dana Pinjaman Bank</option>
                    </select>
                    @error('payment_method') <small class="text-rose-400">{{ $message }}</small> @enderror
                </label>
            </div>

            <label class="block">
                <span class="text-sm font-bold text-slate-300">Deskripsi *</span>
                <textarea id="description" name="description" rows="4" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500" required>{{ old('description', $finance->description) }}</textarea>
                @error('description') <small class="text-rose-400">{{ $message }}</small> @enderror
            </label>

            <label class="block">
                <span class="text-sm font-bold text-slate-300">Catatan</span>
                <textarea id="notes" name="notes" rows="3" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500">{{ old('notes', $finance->notes) }}</textarea>
                @error('notes') <small class="text-rose-400">{{ $message }}</small> @enderror
            </label>

            <label class="block">
                <span class="text-sm font-bold text-slate-300">Upload Gambar Bukti Baru</span>
                <input type="file" id="receipt_image" name="receipt_image" accept="image/*" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500" />
                <p class="text-xs text-slate-500 mt-2">JPG/PNG max 2MB - Kosongkan jika tidak ingin mengganti gambar</p>
                @error('receipt_image') <small class="text-rose-400">{{ $message }}</small> @enderror
            </label>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-slate-700/50">
                <div class="text-slate-400 text-sm">Pastikan data sudah benar sebelum menyimpan perubahan.</div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('finances.index', ['project_id' => $finance->project_id]) }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-700 bg-slate-800 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-slate-200 hover:bg-slate-700 transition-all">
                        <i data-lucide="x" class="w-4 h-4"></i> Batal
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-2xl bg-blue-500 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-white hover:bg-blue-400 transition-all">
                        <i data-lucide="save" class="w-4 h-4"></i> Update Transaksi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
