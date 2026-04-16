@extends('layouts.premium')

@section('title', 'Edit User')
@section('page_title', 'User Profile Update')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card-glass p-10 rounded-[2.5rem] border border-slate-700/50 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-blue-500/10 blur-[100px] rounded-full"></div>
        
        <div class="flex items-center gap-4 mb-10 relative">
            <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center border border-blue-500/20">
                <i data-lucide="user-cog" class="text-blue-500 w-7 h-7"></i>
            </div>
            <div>
                <h3 class="text-2xl font-black italic text-white uppercase tracking-tight">Edit Detail User</h3>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Perbarui informasi akun: <span class="text-blue-500">{{ $user->name }}</span></p>
            </div>
        </div>

        <form method="POST" action="{{ route('users.update', $user->id) }}" class="space-y-8 relative">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="name" class="form-label-premium">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="form-input-premium">
                    @error('name') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="email" class="form-label-premium">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="form-input-premium">
                    @error('email') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="password" class="form-label-premium">Password Baru</label>
                    <input type="password" id="password" name="password" class="form-input-premium" placeholder="Kosongkan jika tidak diganti">
                    @error('password') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="role" class="form-label-premium">Role Pengguna</label>
                    <select id="role" name="role" required class="form-input-premium appearance-none bg-slate-900 border-slate-700">
                        <option value="super_admin" {{ old('role', $user->role) === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="admin_operator" {{ old('role', $user->role) === 'admin_operator' ? 'selected' : '' }}>Admin Operator</option>
                        <option value="pegawai" {{ old('role', $user->role) === 'pegawai' ? 'selected' : '' }}>Pegawai</option>
                    </select>
                    @error('role') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="company" class="form-label-premium">Perusahaan</label>
                <input type="text" id="company" name="company" value="{{ old('company', $user->company?->name ?? '') }}" class="form-input-premium" placeholder="Ketik nama perusahaan" autocomplete="off">
                <datalist id="company-list">
                    @foreach ($companies as $company)
                        <option value="{{ $company->name }}">
                    @endforeach
                </datalist>
                <small class="text-slate-500 text-xs mt-1 block">Mulai ketik nama perusahaan atau pilih dari saran</small>
                @error('company') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="project" class="form-label-premium">Penugasan Proyek</label>
                <input type="text" id="project" name="project" value="{{ old('project', $user->project?->name ?? '') }}" class="form-input-premium" placeholder="Ketik nama proyek" autocomplete="off">
                <datalist id="project-list">
                    @foreach ($projects as $project)
                        <option value="{{ $project->name }}">
                    @endforeach
                </datalist>
                <small class="text-slate-500 text-xs mt-1 block">Mulai ketik nama proyek atau pilih dari saran</small>
                @error('project') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="form-label-premium">Status Akun</label>
                <div class="flex items-center gap-3">
                    <label class="check-wrapper">
                        <input type="checkbox" name="is_active" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                        <span class="check-box">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3">
                                <path d="M20 6L9 17l-5-5" />
                            </svg>
                        </span>
                    </label>
                    <span class="text-slate-400 text-sm">Aktifkan akun</span>
                </div>
                @error('is_active') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4 pt-10">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all shadow-lg shadow-blue-900/40">
                    <i data-lucide="refresh-cw" class="w-5 h-5"></i> Update Profil
                </button>
                <a href="{{ route('users.index') }}" class="bg-slate-800 border border-slate-700 text-slate-400 px-8 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all hover:bg-slate-700 hover:text-white">
                    <i data-lucide="x" class="w-4 h-4"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
