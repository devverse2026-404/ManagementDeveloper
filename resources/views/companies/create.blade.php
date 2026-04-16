@extends('layouts.premium')

@section('title', 'Tambah Perusahaan')
@section('page_title', 'Tambah Perusahaan Baru')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card-glass p-10 rounded-[2.5rem] border border-slate-700/50 relative overflow-hidden">
        <div class="flex items-center gap-4 mb-10 relative">
            <div class="w-14 h-14 bg-emerald-500/10 rounded-2xl flex items-center justify-center border border-emerald-500/20">
                <i data-lucide="building" class="text-emerald-500 w-7 h-7"></i>
            </div>
            <div>
                <h3 class="text-2xl font-black italic text-white uppercase tracking-tight">Tambah Perusahaan</h3>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Isikan identitas perusahaan yang akan dikelola</p>
            </div>
        </div>

        <form method="POST" action="{{ route('companies.store') }}" class="space-y-8 relative">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="name" class="form-label-premium">Nama Perusahaan</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required class="form-input-premium" placeholder="PT. Contoh Perusahaan">
                    @error('name') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="company_code" class="form-label-premium">Kode Perusahaan</label>
                    <input type="text" id="company_code" name="company_code" value="{{ old('company_code') }}" class="form-input-premium" placeholder="CP-001">
                    @error('company_code') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="description" class="form-label-premium">Deskripsi Perusahaan</label>
                <textarea id="description" name="description" class="form-input-premium" rows="4" placeholder="Masukkan kata pengantar atau deskripsi perusahaan...">{{ old('description') }}</textarea>
                @error('description') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="email" class="form-label-premium">Email Perusahaan</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-input-premium" placeholder="admin@perusahaan.com">
                    @error('email') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label for="phone" class="form-label-premium">Telepon</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-input-premium" placeholder="021 1234 5678">
                    @error('phone') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="city" class="form-label-premium">Kota</label>
                    <input type="text" id="city" name="city" value="{{ old('city') }}" class="form-input-premium" placeholder="Jakarta">
                    @error('city') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label for="province" class="form-label-premium">Provinsi</label>
                    <input type="text" id="province" name="province" value="{{ old('province') }}" class="form-input-premium" placeholder="DKI Jakarta">
                    @error('province') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="address" class="form-label-premium">Alamat Lengkap</label>
                <textarea id="address" name="address" class="form-input-premium" rows="3" placeholder="Jalan Contoh No. 123">{{ old('address') }}</textarea>
                @error('address') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="pic_name" class="form-label-premium">PIC (Nama)</label>
                    <input type="text" id="pic_name" name="pic_name" value="{{ old('pic_name') }}" class="form-input-premium" placeholder="Nama PIC">
                    @error('pic_name') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label for="pic_phone" class="form-label-premium">PIC (Telepon)</label>
                    <input type="text" id="pic_phone" name="pic_phone" value="{{ old('pic_phone') }}" class="form-input-premium" placeholder="0812 3456 7890">
                    @error('pic_phone') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="pic_email" class="form-label-premium">PIC (Email)</label>
                <input type="email" id="pic_email" name="pic_email" value="{{ old('pic_email') }}" class="form-input-premium" placeholder="pic@perusahaan.com">
                @error('pic_email') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4 pt-10">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-10 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all shadow-lg shadow-emerald-900/40">
                    <i data-lucide="save" class="w-5 h-5"></i> Simpan Perusahaan
                </button>
                <a href="{{ route('companies.index') }}" class="bg-slate-800 border border-slate-700 text-slate-400 px-8 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all hover:bg-slate-700 hover:text-white">
                    <i data-lucide="x" class="w-4 h-4"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
