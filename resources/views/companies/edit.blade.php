@extends('layouts.premium')

@section('title', 'Edit Perusahaan')
@section('page_title', 'Edit Identitas Perusahaan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card-glass p-10 rounded-[2.5rem] border border-slate-700/50 relative overflow-hidden">
        <div class="flex items-center gap-4 mb-10 relative">
            <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center border border-blue-500/20">
                <i data-lucide="building" class="text-blue-500 w-7 h-7"></i>
            </div>
            <div>
                <h3 class="text-2xl font-black italic text-white uppercase tracking-tight">Edit Perusahaan</h3>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Perbarui informasi identitas perusahaan</p>
            </div>
        </div>

        <form method="POST" action="{{ route('companies.update', $company) }}" enctype="multipart/form-data" class="space-y-8 relative">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="name" class="form-label-premium">Nama Perusahaan</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $company->name) }}" required class="form-input-premium" placeholder="PT. Contoh Perusahaan">
                    @error('name') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="company_code" class="form-label-premium">Kode Perusahaan</label>
                    <input type="text" id="company_code" name="company_code" value="{{ old('company_code', $company->company_code) }}" class="form-input-premium" placeholder="CP-001">
                    @error('company_code') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="description" class="form-label-premium">Deskripsi Perusahaan</label>
                <textarea id="description" name="description" class="form-input-premium" rows="4" placeholder="Masukkan kata pengantar atau deskripsi perusahaan...">{{ old('description', $company->description) }}</textarea>
                @error('description') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="p-6 rounded-3xl border border-slate-700/50 bg-slate-900/30 space-y-6">
                <h4 class="text-sm font-black italic text-emerald-500 uppercase tracking-widest">Pengaturan Kop Surat (Laporan)</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <label class="form-label-premium">Logo Perusahaan</label>
                        <div class="flex items-center gap-6">
                            @if($company->logo)
                                <img src="{{ asset('storage/' . $company->logo) }}" class="w-20 h-20 rounded-2xl object-contain bg-white/5 border border-white/10 p-2">
                            @else
                                <div class="w-20 h-20 rounded-2xl bg-white/5 border border-dashed border-white/20 flex items-center justify-center">
                                    <i data-lucide="image" class="text-white/20 w-8 h-8"></i>
                                </div>
                            @endif
                            <div class="flex-1">
                                <input type="file" name="logo" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:uppercase file:bg-emerald-500/10 file:text-emerald-500 hover:file:bg-emerald-500/20 transition-all cursor-pointer">
                                <p class="text-[10px] text-slate-500 mt-2 italic">Format: JPG, PNG. Maks: 2MB</p>
                            </div>
                        </div>
                        @error('logo') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-4">
                        <div class="space-y-2">
                            <label for="header_title" class="form-label-premium">Judul Kop (Nama Utama)</label>
                            <input type="text" id="header_title" name="header_title" value="{{ old('header_title', $company->header_title) }}" class="form-input-premium" placeholder="Nama Perusahaan di Kop">
                            @error('header_title') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label for="header_subtitle" class="form-label-premium">Sub-judul Kop (Alamat/Kontak)</label>
                            <input type="text" id="header_subtitle" name="header_subtitle" value="{{ old('header_subtitle', $company->header_subtitle) }}" class="form-input-premium" placeholder="Alamat, Telp, Email di Kop">
                            @error('header_subtitle') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="email" class="form-label-premium">Email Perusahaan</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $company->email) }}" class="form-input-premium" placeholder="admin@perusahaan.com">
                    @error('email') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label for="phone" class="form-label-premium">Telepon</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $company->phone) }}" class="form-input-premium" placeholder="021 1234 5678">
                    @error('phone') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="city" class="form-label-premium">Kota</label>
                    <input type="text" id="city" name="city" value="{{ old('city', $company->city) }}" class="form-input-premium" placeholder="Jakarta">
                    @error('city') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label for="province" class="form-label-premium">Provinsi</label>
                    <input type="text" id="province" name="province" value="{{ old('province', $company->province) }}" class="form-input-premium" placeholder="DKI Jakarta">
                    @error('province') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="address" class="form-label-premium">Alamat Lengkap</label>
                <textarea id="address" name="address" class="form-input-premium" rows="3" placeholder="Jalan Contoh No. 123">{{ old('address', $company->address) }}</textarea>
                @error('address') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="pic_name" class="form-label-premium">PIC (Nama)</label>
                    <input type="text" id="pic_name" name="pic_name" value="{{ old('pic_name', $company->pic_name) }}" class="form-input-premium" placeholder="Nama PIC">
                    @error('pic_name') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label for="pic_phone" class="form-label-premium">PIC (Telepon)</label>
                    <input type="text" id="pic_phone" name="pic_phone" value="{{ old('pic_phone', $company->pic_phone) }}" class="form-input-premium" placeholder="0812 3456 7890">
                    @error('pic_phone') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="pic_email" class="form-label-premium">PIC (Email)</label>
                <input type="email" id="pic_email" name="pic_email" value="{{ old('pic_email', $company->pic_email) }}" class="form-input-premium" placeholder="pic@perusahaan.com">
                @error('pic_email') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4 pt-10">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all shadow-lg shadow-blue-900/40">
                    <i data-lucide="refresh-cw" class="w-5 h-5"></i> Simpan Perubahan
                </button>
                <a href="{{ route('companies.show', $company) }}" class="bg-slate-800 border border-slate-700 text-slate-400 px-8 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all hover:bg-slate-700 hover:text-white">
                    <i data-lucide="x" class="w-4 h-4"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
