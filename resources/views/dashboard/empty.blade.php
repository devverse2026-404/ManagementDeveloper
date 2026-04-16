@extends('layouts.premium')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[60vh] px-4">
    <div class="card-glass p-8 sm:p-12 rounded-[2.5rem] border border-slate-700/50 max-w-2xl w-full text-center relative overflow-hidden group">
        <!-- Decoration Glow -->
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-blue-500/10 blur-[80px] rounded-full group-hover:bg-blue-500/20 transition-all duration-700"></div>
        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-emerald-500/10 blur-[80px] rounded-full group-hover:bg-emerald-500/20 transition-all duration-700"></div>

        <div class="relative z-10">
            <div class="w-20 h-20 sm:w-24 sm:h-24 bg-slate-900/50 rounded-3xl flex items-center justify-center mx-auto mb-8 border border-slate-800 shadow-[0_0_30px_rgba(0,0,0,0.3)] group-hover:scale-110 transition-transform duration-500">
                <i data-lucide="clipboard-list" class="w-10 h-10 sm:w-12 sm:h-12 text-blue-500 drop-shadow-[0_0_10px_rgba(59,130,246,0.5)]"></i>
            </div>

            <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-wider text-slate-100 mb-4">
                Belum Ada Proyek Terassign
            </h2>
            
            <p class="text-sm sm:text-base text-slate-400 font-medium mb-10 max-w-md mx-auto leading-relaxed">
                Silakan hubungi <span class="text-blue-400 font-bold">Super Admin</span> untuk mendapatkan akses ke proyek yang tersedia.
            </p>

            <div class="bg-slate-900/40 p-6 rounded-2xl border border-slate-800/50 backdrop-blur-sm">
                <p class="text-[10px] sm:text-xs font-black text-slate-500 uppercase tracking-[0.2em] mb-3">
                    Pesan untuk Super Admin
                </p>
                <div class="flex items-center justify-center gap-2 text-slate-300 text-xs sm:text-sm font-bold">
                    <i data-lucide="users-2" class="w-4 h-4 text-emerald-500"></i>
                    Gunakan menu <span class="text-emerald-500 italic">User Management</span> untuk assign proyek kepada admin.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
