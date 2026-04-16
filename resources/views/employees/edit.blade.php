@extends('layouts.premium')

@section('title', 'Edit Pegawai')
@section('page_title', 'Edit Data Pegawai')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card-glass p-10 rounded-[2.5rem] border border-slate-700/50 relative overflow-hidden">
        <div class="flex items-center gap-4 mb-10">
            <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center border border-blue-500/20">
                <i data-lucide="user-check" class="text-blue-500 w-7 h-7"></i>
            </div>
            <div>
                <h3 class="text-2xl font-black italic text-white uppercase tracking-tight">Edit Pegawai</h3>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Perbarui informasi pegawai</p>
            </div>
        </div>

        <form method="POST" action="{{ route('employees.update', $employee) }}" class="space-y-8 relative">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="name" class="form-label-premium">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $employee->name) }}" required class="form-input-premium" placeholder="Nama Pegawai">
                    @error('name') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="email" class="form-label-premium">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $employee->email) }}" required class="form-input-premium" placeholder="pegawai@perusahaan.com">
                    @error('email') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="company_id" class="form-label-premium">Perusahaan</label>
                    <select id="company_id" name="company_id" required class="form-input-premium appearance-none bg-slate-900 border-slate-700">
                        <option value="">Pilih Perusahaan</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}" {{ old('company_id', $employee->company_id) == $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('company_id') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="position" class="form-label-premium">Posisi / Jabatan</label>
                    <input type="text" id="position" name="position" value="{{ old('position', $employee->position) }}" class="form-input-premium" placeholder="Project Manager">
                    @error('position') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="project_id" class="form-label-premium">Proyek (Opsional)</label>
                    <select id="project_id" name="project_id" class="form-input-premium appearance-none bg-slate-900 border-slate-700">
                        <option value="">Pilih Proyek</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" {{ old('project_id', optional($employee->user)->project_id) == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('project_id') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="phone" class="form-label-premium">Telepon</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $employee->phone) }}" class="form-input-premium" placeholder="0812 3456 7890">
                    @error('phone') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label for="status" class="form-label-premium">Status</label>
                    <select id="status" name="status" class="form-input-premium appearance-none bg-slate-900 border-slate-700">
                        <option value="active" {{ old('status', $employee->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status', $employee->status) === 'inactive' ? 'selected' : '' }}>Non aktif</option>
                        <option value="on_leave" {{ old('status', $employee->status) === 'on_leave' ? 'selected' : '' }}>Cuti</option>
                    </select>
                    @error('status') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="password" class="form-label-premium">Ganti Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-input-premium" placeholder="Kosongkan jika tidak diganti">
                    @error('password') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="department" class="form-label-premium">Departemen</label>
                <input type="text" id="department" name="department" value="{{ old('department', $employee->department) }}" class="form-input-premium" placeholder="Departemen">
                @error('department') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="start_date" class="form-label-premium">Tanggal Mulai</label>
                <input type="date" id="start_date" name="start_date" value="{{ old('start_date', optional($employee->start_date)->format('Y-m-d')) }}" class="form-input-premium">
                @error('start_date') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="address" class="form-label-premium">Alamat</label>
                <textarea id="address" name="address" class="form-input-premium" rows="3" placeholder="Alamat lengkap">{{ old('address', $employee->address) }}</textarea>
                @error('address') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="identification_number" class="form-label-premium">No. Identitas</label>
                <input type="text" id="identification_number" name="identification_number" value="{{ old('identification_number', $employee->identification_number) }}" class="form-input-premium" placeholder="KTP / SIM">
                @error('identification_number') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4 pt-10">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all shadow-lg shadow-blue-900/40">
                    <i data-lucide="save" class="w-5 h-5"></i> Simpan Perubahan
                </button>
                <a href="{{ route('employees.index') }}" class="bg-slate-800 border border-slate-700 text-slate-400 px-8 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all hover:bg-slate-700 hover:text-white">
                    <i data-lucide="x" class="w-4 h-4"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
