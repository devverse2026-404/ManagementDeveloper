@extends('layouts.premium')

@section('title', 'Tambah Unit')
@section('page_title', 'Unit Registration')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card-glass p-10 rounded-[2.5rem] border border-slate-700/50 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-emerald-500/10 blur-[100px] rounded-full"></div>
        
        <div class="flex items-center gap-4 mb-10 relative">
            <div class="w-14 h-14 bg-emerald-500/10 rounded-2xl flex items-center justify-center border border-emerald-500/20">
                <i data-lucide="home" class="text-emerald-500 w-7 h-7"></i>
            </div>
            <div>
                <h3 class="text-2xl font-black italic text-white uppercase tracking-tight">Tambah Unit Proyek</h3>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Registrasi Inventori Unit Rumah Baru</p>
            </div>
        </div>

        <form method="POST" action="{{ route('units.store') }}" class="space-y-8 relative">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="unit_name" class="form-label-premium">Nama Unit</label>
                    <input type="text" id="unit_name" name="unit_name" value="{{ old('unit_name') }}" required class="form-input-premium" placeholder="Rumah Tipe A - 001">
                    @error('unit_name') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="unit_type" class="form-label-premium">Tipe Unit</label>
                    <input type="text" id="unit_type" name="unit_type" value="{{ old('unit_type') }}" required class="form-input-premium" placeholder="Tipe 36/72">
                    @error('unit_type') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="area" class="form-label-premium">Luas (m²)</label>
                    <input type="number" id="area" name="area" value="{{ old('area') }}" step="0.01" required class="form-input-premium tabular-nums" placeholder="72">
                    @error('area') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="price" class="form-label-premium">Harga Jual (Rp)</label>
                    <input type="number" id="price" name="price" value="{{ old('price') }}" step="0.01" required class="form-input-premium tabular-nums" placeholder="450000000">
                    @error('price') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="status" class="form-label-premium">Status Ketersediaan</label>
                <select id="status" name="status" required class="form-input-premium appearance-none bg-slate-900 border-slate-700">
                    <option value="" disabled {{ old('status') ? '' : 'selected' }}>Pilih Status</option>
                    <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="reserved" {{ old('status') === 'reserved' ? 'selected' : '' }}>Reserved</option>
                    <option value="sold" {{ old('status') === 'sold' ? 'selected' : '' }}>Sold</option>
                    <option value="on_progress" {{ old('status') === 'on_progress' ? 'selected' : '' }}>On Progress</option>
                </select>
                @error('status') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="description" class="form-label-premium">Deskripsi / Spesifikasi</label>
                <textarea id="description" name="description" rows="3" class="form-input-premium" placeholder="Detail spesifikasi bangunan atau catatan unit...">{{ old('description') }}</textarea>
                @error('description') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4 pt-10">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-10 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all shadow-lg shadow-emerald-900/40">
                    <i data-lucide="save" class="w-5 h-5"></i> Simpan Unit
                </button>
                <a href="{{ route('units.index') }}" class="bg-slate-800 border border-slate-700 text-slate-400 px-8 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all hover:bg-slate-700 hover:text-white">
                    <i data-lucide="x" class="w-4 h-4"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
