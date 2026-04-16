@extends('layouts.premium')

@section('title', 'Edit Penjualan')
@section('page_title', 'Sales Modification')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card-glass p-10 rounded-[2.5rem] border border-slate-700/50 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-blue-500/10 blur-[100px] rounded-full"></div>
        
        <div class="flex items-center gap-4 mb-10 relative">
            <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center border border-blue-500/20">
                <i data-lucide="edit-3" class="text-blue-500 w-7 h-7"></i>
            </div>
            <div>
                <h3 class="text-2xl font-black italic text-white uppercase tracking-tight">Edit Transaksi Penjualan</h3>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Perbarui Detail Penjualan Pembeli: <span class="text-blue-500">{{ $sale->buyer_name }}</span></p>
            </div>
        </div>

        <form method="POST" action="{{ route('sales.update', $sale) }}" class="space-y-8 relative">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="buyer_name" class="form-label-premium">Nama Pembeli</label>
                    <input type="text" id="buyer_name" name="buyer_name" value="{{ old('buyer_name', $sale->buyer_name) }}" required class="form-input-premium">
                    @error('buyer_name') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="form-label-premium opacity-50">Unit (Read Only)</label>
                    <input type="text" value="{{ $sale->unit->unit_name }}" readonly class="form-input-premium bg-slate-950/50 border-slate-800 text-slate-500 cursor-not-allowed">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="buyer_phone" class="form-label-premium">No. Telepon</label>
                    <input type="text" id="buyer_phone" name="buyer_phone" value="{{ old('buyer_phone', $sale->buyer_phone) }}" class="form-input-premium">
                    @error('buyer_phone') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="buyer_email" class="form-label-premium">Alamat Email</label>
                    <input type="email" id="buyer_email" name="buyer_email" value="{{ old('buyer_email', $sale->buyer_email) }}" class="form-input-premium">
                    @error('buyer_email') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="sale_date" class="form-label-premium">Tanggal Penjualan</label>
                    <input type="date" id="sale_date" name="sale_date" value="{{ old('sale_date', $sale->sale_date->format('Y-m-d')) }}" required class="form-input-premium bg-slate-900">
                    @error('sale_date') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="sale_price" class="form-label-premium">Harga Jual Disepakati (Rp)</label>
                    <input type="number" id="sale_price" name="sale_price" value="{{ old('sale_price', $sale->sale_price) }}" step="0.01" required class="form-input-premium tabular-nums">
                    @error('sale_price') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="down_payment" class="form-label-premium">Down Payment (Rp)</label>
                    <input type="number" id="down_payment" name="down_payment" value="{{ old('down_payment', $sale->down_payment) }}" step="0.01" class="form-input-premium tabular-nums">
                    @error('down_payment') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="payment_status" class="form-label-premium">Status Pembayaran</label>
                    <select id="payment_status" name="payment_status" required class="form-input-premium appearance-none bg-slate-900 border-slate-700">
                        <option value="unpaid" {{ old('payment_status', $sale->payment_status) === 'unpaid' ? 'selected' : '' }}>Not Paid</option>
                        <option value="partial" {{ old('payment_status', $sale->payment_status) === 'partial' ? 'selected' : '' }}>Partial</option>
                        <option value="paid" {{ old('payment_status', $sale->payment_status) === 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                    @error('payment_status') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="notes" class="form-label-premium">Catatan Penjualan</label>
                <textarea id="notes" name="notes" rows="3" class="form-input-premium">{{ old('notes', $sale->notes) }}</textarea>
                @error('notes') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4 pt-10">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all shadow-lg shadow-blue-900/40">
                    <i data-lucide="refresh-cw" class="w-5 h-5"></i> Perbarui Transaksi
                </button>
                <a href="{{ route('sales.index') }}" class="bg-slate-800 border border-slate-700 text-slate-400 px-8 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all hover:bg-slate-700 hover:text-white">
                    <i data-lucide="x" class="w-4 h-4"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
