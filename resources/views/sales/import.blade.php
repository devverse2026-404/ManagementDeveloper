@extends('layouts.premium')

@section('title', 'Import Penjualan Excel')
@section('page_title', 'Sales Import')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card-glass p-10 rounded-[2.5rem] border border-slate-700/50 relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-emerald-500/10 blur-[100px] rounded-full"></div>

        <div class="flex items-center gap-4 mb-10 relative">
            <div class="w-14 h-14 bg-emerald-500/10 rounded-2xl flex items-center justify-center border border-emerald-500/20">
                <i data-lucide="upload-cloud" class="text-emerald-500 w-7 h-7"></i>
            </div>
            <div>
                <h3 class="text-2xl font-black italic text-white uppercase tracking-tight">Import Data Penjualan</h3>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Upload File Excel (.xlsx, .xls, .csv)</p>
            </div>
        </div>

        <div class="bg-emerald-500/5 border border-emerald-500/20 rounded-2xl p-6 mb-10 relative">
            <div class="flex items-center gap-2 mb-4">
                <i data-lucide="info" class="w-4 h-4 text-emerald-500"></i>
                <span class="text-[10px] font-black text-emerald-500 uppercase tracking-widest">Format File Excel</span>
            </div>
            <p class="text-xs text-slate-400 mb-4">Pastikan file Excel Anda memiliki kolom berikut (header di baris pertama):</p>
            <div class="overflow-x-auto">
                <table class="w-full text-[10px]">
                    <thead>
                        <tr class="text-slate-500 font-black uppercase tracking-widest border-b border-slate-800">
                            <th class="px-3 py-2 text-left">Kolom</th>
                            <th class="px-3 py-2 text-left">Nama</th>
                            <th class="px-3 py-2 text-left">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/50 text-slate-400">
                        <tr><td class="px-3 py-2 font-black text-white">A</td><td class="px-3 py-2">unit_name</td><td class="px-3 py-2">Nama unit yang dibeli (harus cocok)</td></tr>
                        <tr><td class="px-3 py-2 font-black text-white">B</td><td class="px-3 py-2">buyer_name</td><td class="px-3 py-2">Nama pembeli (wajib)</td></tr>
                        <tr><td class="px-3 py-2 font-black text-white">C</td><td class="px-3 py-2">buyer_phone</td><td class="px-3 py-2">No. Telepon</td></tr>
                        <tr><td class="px-3 py-2 font-black text-white">D</td><td class="px-3 py-2">buyer_email</td><td class="px-3 py-2">Email</td></tr>
                        <tr><td class="px-3 py-2 font-black text-white">E</td><td class="px-3 py-2">sale_date</td><td class="px-3 py-2">Tanggal (YYYY-MM-DD)</td></tr>
                        <tr><td class="px-3 py-2 font-black text-white">F</td><td class="px-3 py-2">sale_price</td><td class="px-3 py-2">Harga jual (angka)</td></tr>
                        <tr><td class="px-3 py-2 font-black text-white">G</td><td class="px-3 py-2">down_payment</td><td class="px-3 py-2">DP (angka)</td></tr>
                        <tr><td class="px-3 py-2 font-black text-white">H</td><td class="px-3 py-2">payment_status</td><td class="px-3 py-2">unpaid / partial / paid</td></tr>
                        <tr><td class="px-3 py-2 font-black text-white">I</td><td class="px-3 py-2">notes</td><td class="px-3 py-2">Catatan (opsional)</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <form method="POST" action="{{ route('sales.import') }}" enctype="multipart/form-data" class="space-y-8 relative">
            @csrf

            <div class="space-y-2">
                <label class="form-label-premium">Pilih File Excel</label>
                <input type="file" name="file" id="file" accept=".xlsx,.xls,.csv" required
                    class="form-input-premium file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-emerald-500/10 file:text-emerald-500 hover:file:bg-emerald-500/20 file:transition-all file:cursor-pointer file:uppercase file:tracking-widest cursor-pointer">
                @error('file') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4 pt-10">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-10 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all shadow-lg shadow-emerald-900/40">
                    <i data-lucide="upload-cloud" class="w-5 h-5"></i> Import Data
                </button>
                <a href="{{ route('sales.index') }}" class="bg-slate-800 border border-slate-700 text-slate-400 px-8 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all hover:bg-slate-700 hover:text-white">
                    <i data-lucide="x" class="w-4 h-4"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
