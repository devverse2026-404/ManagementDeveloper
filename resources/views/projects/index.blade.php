@extends('layouts.premium')

@section('title', 'Data Proyek')
@section('page_title', isset($companies) ? 'Pilih Perusahaan' : 'Daftar Proyek')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-black italic text-white uppercase tracking-tight">Manajemen Proyek</h1>
            <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">
                {{ isset($companies) ? 'Pilih PT yang ingin dilihat proyeknya dulu' : 'Kelola Seluruh Proyek Perusahaan' }}
            </p>
        </div>
        
        @if(!isset($companies) && (auth()->user()->isAdminOperator() || auth()->user()->isSuperAdmin()))
            <a href="{{ route('projects.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-black text-xs uppercase tracking-widest shadow-lg shadow-emerald-900/20 flex items-center gap-2 transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Proyek Baru
            </a>
        @endif
    </div>

    @if(isset($companies))
        @if ($companies->isEmpty())
            <div class="card-glass p-20 rounded-[2.5rem] border border-slate-700/50 flex flex-col items-center justify-center text-center">
                <div class="w-24 h-24 bg-slate-800/50 rounded-full flex items-center justify-center mb-6 border border-slate-700">
                    <i data-lucide="building" class="text-slate-500 w-12 h-12"></i>
                </div>
                <h3 class="text-xl font-black text-white uppercase tracking-wider mb-2">Belum Ada Perusahaan</h3>
                <p class="text-slate-400 font-medium max-w-md mx-auto mb-8">Tidak ada perusahaan terdaftar untuk ditampilkan. Silakan lengkapi data perusahaan terlebih dahulu.</p>
                @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('companies.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-900/20 flex items-center gap-2 transition-all">
                        <i data-lucide="plus" class="w-4 h-4"></i> Tambah Perusahaan
                    </a>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($companies as $company)
                    <div class="card-glass rounded-3xl border border-slate-700/50 p-6 flex flex-col group relative overflow-hidden transition-all hover:border-blue-500/30 hover:shadow-2xl hover:shadow-blue-900/10">
                        <div class="absolute -top-16 -right-16 w-32 h-32 bg-blue-500/10 blur-[50px] rounded-full group-hover:bg-blue-500/20 transition-all pointer-events-none"></div>
                        <div class="relative z-10 mb-4">
                            <h4 class="text-xl font-black italic text-white tracking-tight uppercase mb-2 line-clamp-1">{{ $company->name }}</h4>
                            <p class="text-slate-400 text-sm leading-relaxed line-clamp-3">{{ $company->description ?: 'Tidak ada deskripsi perusahaan.' }}</p>
                        </div>
                        <div class="bg-slate-900/50 rounded-2xl p-4 border border-slate-800/50 mb-6 relative z-10">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-[10px] font-black tracking-widest uppercase text-slate-500">Kota</span>
                                <span class="text-xs font-bold text-white">{{ $company->city ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-black tracking-widest uppercase text-slate-500">Email</span>
                                <span class="text-xs font-bold text-emerald-400">{{ $company->email ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 relative z-10 mt-auto pt-4 border-t border-slate-800">
                            <a href="{{ route('projects.index', ['company_id' => $company->id]) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-xl font-black text-[10px] uppercase tracking-widest flex items-center justify-center gap-2 transition-all">
                                <i data-lucide="layers" class="w-3.5 h-3.5"></i> Lihat Proyek PT
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $companies->links() }}
            </div>
        @endif
    @else
        <!-- Empty State -->
        @if ($projects->isEmpty())
            @if(isset($company))
                <div class="mb-6">
                    <a href="{{ route('projects.index') }}" class="text-xs text-slate-400 hover:text-white transition-all">← Kembali ke daftar perusahaan</a>
                </div>
            @endif
            <div class="card-glass p-20 rounded-[2.5rem] border border-slate-700/50 flex flex-col items-center justify-center text-center">
                <div class="w-24 h-24 bg-slate-800/50 rounded-full flex items-center justify-center mb-6 border border-slate-700">
                    <i data-lucide="folder-open" class="text-slate-500 w-12 h-12"></i>
                </div>
                <h3 class="text-xl font-black text-white uppercase tracking-wider mb-2">Belum Ada Proyek</h3>
                <p class="text-slate-400 font-medium max-w-md mx-auto mb-8">Saat ini tidak ada data proyek yang tersedia. Silakan tambahkan proyek baru untuk mulai memantau operasional perusahaan.</p>
                @if(auth()->user()->isAdminOperator() || auth()->user()->isSuperAdmin())
                    <a href="{{ route('projects.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-900/20 flex items-center gap-2 transition-all">
                        <i data-lucide="plus" class="w-4 h-4"></i> Buat Proyek Pertama
                    </a>
                @endif
            </div>
        @else
            <!-- Breadcrumb -->
            @if(isset($company))
                <div class="mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <a href="{{ route('projects.index') }}" class="text-xs text-slate-400 hover:text-white transition-all">← Kembali ke daftar perusahaan</a>
                        <h2 class="text-xl font-black text-white mt-2">Proyek PT {{ $companyName }}</h2>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($projects as $project)
                    <div class="card-glass rounded-3xl border border-slate-700/50 p-6 flex flex-col group relative overflow-hidden transition-all hover:border-blue-500/30 hover:shadow-2xl hover:shadow-blue-900/10">
                        <div class="absolute -top-16 -right-16 w-32 h-32 bg-blue-500/10 blur-[50px] rounded-full group-hover:bg-blue-500/20 transition-all pointer-events-none"></div>
                        
                        <!-- Header Card -->
                        <div class="flex items-start justify-between mb-4 relative z-10">
                            <div class="w-12 h-12 bg-slate-800 rounded-2xl flex items-center justify-center border border-slate-700 group-hover:border-blue-500/30 transition-all">
                                <i data-lucide="building-2" class="text-blue-500 w-6 h-6"></i>
                            </div>
                            
                            <!-- Status Badge -->
                            @php
                                $statusColors = [
                                    'completed' => 'text-emerald-500 bg-emerald-500/10 border-emerald-500/20',
                                    'on_progress' => 'text-blue-500 bg-blue-500/10 border-blue-500/20',
                                    'planning' => 'text-yellow-500 bg-yellow-500/10 border-yellow-500/20'
                                ];
                                $c = $statusColors[$project->status] ?? $statusColors['planning'];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase border {{ $c }}">
                                {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                            </span>
                        </div>

                        <!-- Content -->
                        <div class="mb-6 relative z-10 flex-1">
                            <h4 class="text-xl font-black italic text-white tracking-tight uppercase mb-1 line-clamp-1" title="{{ $project->name }}">{{ $project->name }}</h4>
                            <div class="flex items-start gap-1.5 text-slate-400 mt-2">
                                <i data-lucide="map-pin" class="w-4 h-4 shrink-0 text-slate-500 mt-0.5"></i>
                                <span class="text-sm font-medium leading-tight line-clamp-2">{{ $project->location }}</span>
                            </div>
                        </div>

                        <!-- Footer Info Table-like -->
                        <div class="bg-slate-900/50 rounded-2xl p-4 border border-slate-800/50 mb-6 relative z-10">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-[10px] font-black tracking-widest uppercase text-slate-500">Mulai</span>
                                <span class="text-xs font-bold text-white">{{ $project->start_date->format('d M Y') }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-black tracking-widest uppercase text-slate-500">Target Rencana</span>
                                @if(auth()->user()->isPegawai() || auth()->user()->isAdminOperator() || auth()->user()->isSuperAdmin())
                                    <span class="text-xs font-bold text-emerald-400">{{ $project->planned_units ?? 0 }} Unit</span>
                                @else
                                    <span class="text-xs font-bold text-slate-400">---</span>
                                @endif
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2 relative z-10 mt-auto pt-4 border-t border-slate-800">
                            <a href="{{ route('projects.show', $project) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-xl font-black text-[10px] uppercase tracking-widest flex items-center justify-center gap-2 transition-all">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i> Lihat Detail
                            </a>
                            
                            @if(auth()->user()->isSuperAdmin() || (auth()->user()->isAdminOperator() && auth()->user()->company_id === $project->company_id))
                                <a href="{{ route('projects.edit', $project) }}" class="p-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl transition-all border border-slate-700" title="Edit Proyek">
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </a>
                                <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus proyek ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2.5 bg-rose-500/10 hover:bg-rose-500/20 text-rose-500 rounded-xl transition-all border border-rose-500/20" title="Hapus Proyek">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $projects->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
