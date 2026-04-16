@extends('layouts.premium')

@section('title', isset($defaultType) && $defaultType === 'cash_out' ? 'Tambah Cash Out' : 'Tambah Cash In')
@section('page_title', isset($defaultType) && $defaultType === 'cash_out' ? 'Tambah Cash Out' : 'Tambah Cash In')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <div class="card-glass rounded-[2.5rem] border border-slate-700/50 p-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400 mb-2">Transaksi Keuangan</p>
                <h1 class="text-3xl font-black text-white">{{ isset($defaultType) && $defaultType === 'cash_out' ? 'Tambah Cash Out' : 'Tambah Cash In' }}</h1>
                <p class="text-sm text-slate-400 mt-2">Input transaksi kas untuk proyek <span class="font-bold text-slate-100">{{ $project->name }}</span>. Pastikan pilih kategori yang sesuai dengan jenis transaksi.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('finances.index', ['project_id' => $project->id]) }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-700/50 bg-slate-800 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-slate-300 hover:bg-slate-700 transition-all">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Finance
                </a>
                <a href="{{ route('budget.index', ['project' => $project->id, 'tab' => 'plan']) }}" class="inline-flex items-center gap-2 rounded-2xl border border-blue-500/30 bg-blue-500/10 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-blue-300 hover:bg-blue-500/20 transition-all">
                    Lihat Budget
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
            <div class="rounded-[2rem] bg-slate-950/70 border border-slate-700/50 p-5">
                <p class="text-[10px] uppercase tracking-[0.25em] text-slate-500 mb-2">Tipe Transaksi</p>
                <div class="inline-flex items-center gap-2 rounded-full border border-slate-700/60 bg-slate-800 px-4 py-3 text-sm font-black text-white">
                    <span>{{ isset($defaultType) && $defaultType === 'cash_out' ? 'Cash Out' : 'Cash In' }}</span>
                    <span class="inline-flex h-2 w-2 rounded-full {{ isset($defaultType) && $defaultType === 'cash_out' ? 'bg-rose-400' : 'bg-emerald-400' }}"></span>
                </div>
            </div>
            <div class="rounded-[2rem] bg-slate-950/70 border border-slate-700/50 p-5">
                <p class="text-[10px] uppercase tracking-[0.25em] text-slate-500 mb-2">Proyek</p>
                <p class="text-sm text-slate-200 font-black">{{ $project->name }}</p>
            </div>
            <div class="rounded-[2rem] bg-slate-950/70 border border-slate-700/50 p-5">
                <p class="text-[10px] uppercase tracking-[0.25em] text-slate-500 mb-2">Tanggal</p>
                <p class="text-sm text-slate-200 font-black">{{ now()->format('d M Y') }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('finances.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <input type="hidden" name="project_id" value="{{ $project->id }}">
            @if(isset($defaultType) && in_array($defaultType, ['cash_in', 'cash_out']))
                <input type="hidden" name="type" value="{{ $defaultType }}">
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @if(!isset($defaultType) || !in_array($defaultType, ['cash_in', 'cash_out']))
                    <label class="block">
                        <span class="text-sm font-bold text-slate-300">Tipe Transaksi *</span>
                        <select id="type" name="type" onchange="updateCategories()" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500" required>
                            <option value="">Pilih Tipe</option>
                            <option value="cash_in" {{ old('type') === 'cash_in' ? 'selected' : '' }}>Cash In (Pemasukan)</option>
                            <option value="cash_out" {{ old('type') === 'cash_out' ? 'selected' : '' }}>Cash Out (Pengeluaran)</option>
                        </select>
                        @error('type') <small class="text-rose-400">{{ $message }}</small> @enderror
                    </label>
                @else
                    <div class="rounded-[2rem] border border-slate-700 bg-slate-950 p-5">
                        <p class="text-[10px] uppercase tracking-[0.25em] text-slate-500 mb-2">Tipe Transaksi</p>
                        <div class="text-sm font-black text-slate-200">{{ $defaultType === 'cash_out' ? 'Cash Out (Pengeluaran)' : 'Cash In (Pemasukan)' }}</div>
                    </div>
                @endif

                <label class="block">
                    <span class="text-sm font-bold text-slate-300">Kode Nota / Invoice</span>
                    <input type="text" id="invoice_code" name="invoice_code" value="{{ old('invoice_code') }}" placeholder="INV-2026-001" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500" />
                    @error('invoice_code') <small class="text-rose-400">{{ $message }}</small> @enderror
                </label>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <label class="block">
                    <span class="text-sm font-bold text-slate-300">Kategori *</span>
                    <select id="category" name="category" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500" required>
                        <option value="">Pilih Kategori</option>
                    </select>
                    @error('category') <small class="text-rose-400">{{ $message }}</small> @enderror
                </label>

                <label class="block">
                    <span class="text-sm font-bold text-slate-300">Jumlah (Rp) *</span>
                    <input type="number" id="amount" name="amount" value="{{ old('amount') }}" step="0.01" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500" required />
                    @error('amount') <small class="text-rose-400">{{ $message }}</small> @enderror
                </label>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <label class="block">
                    <span class="text-sm font-bold text-slate-300">Tanggal Transaksi *</span>
                    <input type="date" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', now()->format('Y-m-d')) }}" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500" required />
                    @error('transaction_date') <small class="text-rose-400">{{ $message }}</small> @enderror
                </label>

                <label class="block">
                    <span class="text-sm font-bold text-slate-300">Saldo / Bank</span>
                    <select id="payment_method" name="payment_method" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500" required>
                        <option value="">Pilih Rekening / Saldo</option>
                        <option value="BCA" {{ old('payment_method') === 'BCA' ? 'selected' : '' }}>BCA</option>
                        <option value="BTN" {{ old('payment_method') === 'BTN' ? 'selected' : '' }}>BTN</option>
                        <option value="BSN" {{ old('payment_method') === 'BSN' ? 'selected' : '' }}>BSN</option>
                        <option value="Petty Cash" {{ old('payment_method') === 'Petty Cash' ? 'selected' : '' }}>Petty Cash</option>
                        <option value="Dana Pinjaman Bank" {{ old('payment_method') === 'Dana Pinjaman Bank' ? 'selected' : '' }}>Dana Pinjaman Bank</option>
                    </select>
                    @error('payment_method') <small class="text-rose-400">{{ $message }}</small> @enderror
                </label>
            </div>

            <label class="block">
                <span class="text-sm font-bold text-slate-300">Deskripsi *</span>
                <textarea id="description" name="description" rows="4" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500" required>{{ old('description') }}</textarea>
                @error('description') <small class="text-rose-400">{{ $message }}</small> @enderror
            </label>

            <label class="block">
                <span class="text-sm font-bold text-slate-300">Catatan</span>
                <textarea id="notes" name="notes" rows="3" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none focus:border-blue-500">{{ old('notes') }}</textarea>
                @error('notes') <small class="text-rose-400">{{ $message }}</small> @enderror
            </label>

            <label class="block">
                <span class="text-sm font-bold text-slate-300">Upload Gambar Bukti</span>
                <input type="file" id="receipt_image" name="receipt_image" accept="image/*" class="mt-2 w-full rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-200 outline-none" />
                <p class="text-xs text-slate-500 mt-2">JPG/PNG max 2MB</p>
                @error('receipt_image') <small class="text-rose-400">{{ $message }}</small> @enderror
            </label>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-slate-700/50">
                <div class="text-slate-400 text-sm">Pastikan data kategori dan saldo sesuai jenis transaksi.</div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('finances.index') }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-700 bg-slate-800 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-slate-200 hover:bg-slate-700 transition-all">
                        <i data-lucide="x" class="w-4 h-4"></i> Batal
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-2xl bg-emerald-500 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-white hover:bg-emerald-400 transition-all">
                        <i data-lucide="save" class="w-4 h-4"></i> Simpan Transaksi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
const categories = @json($categories);

function updateCategories() {
    const type = document.getElementById('type').value;
    const categorySelect = document.getElementById('category');
    categorySelect.innerHTML = '<option value="">Pilih Kategori</option>';

    if (type && categories[type]) {
        Object.keys(categories[type]).forEach(cat => {
            const option = document.createElement('option');
            option.value = cat;
            option.textContent = cat;
            categorySelect.appendChild(option);
        });
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const type = typeSelect ? typeSelect.value : null;

    @if(isset($defaultType) && in_array($defaultType, ['cash_in', 'cash_out']))
        const defaultType = "{{ $defaultType }}";
        if (!typeSelect) {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'type';
            hiddenInput.value = defaultType;
            document.querySelector('form').appendChild(hiddenInput);
        }
        const categorySelect = document.getElementById('category');
        categorySelect.innerHTML = '<option value="">Pilih Kategori</option>';
        if (categories[defaultType]) {
            Object.keys(categories[defaultType]).forEach(cat => {
                const option = document.createElement('option');
                option.value = cat;
                option.textContent = cat;
                categorySelect.appendChild(option);
            });
        }
        categorySelect.value = "{{ old('category') }}";
    @elseif(type)
        updateCategories();
        document.getElementById('category').value = "{{ old('category') }}";
    @endif
});
</script>
@endsection