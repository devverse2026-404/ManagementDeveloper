@extends('layouts.premium')

@section('title', 'Profil Perusahaan')
@section('page_title', 'Profil Perusahaan (' . $company->name . ')')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Header Card -->
    <div class="card-glass p-8 rounded-[2.5rem] border border-slate-700/50 relative overflow-hidden mb-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 bg-slate-800/40 rounded-2xl flex items-center justify-center border border-slate-700/50 shadow-inner shrink-0">
                    <i data-lucide="building" class="text-emerald-500 w-8 h-8"></i>
                </div>
                <div>
                    <h3 class="text-2xl md:text-3xl font-black italic text-white uppercase tracking-tight">{{ $company->name }}</h3>
                    <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">
                        {{ $company->company_code ?? 'Tanpa Kode' }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('companies.index') }}" class="bg-slate-800 border border-slate-700 text-slate-400 px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest flex items-center justify-center gap-2 transition-all hover:bg-slate-700 hover:text-white group">
                    <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="mb-6 border-b border-slate-700/50 overflow-x-auto">
        <ul class="flex whitespace-nowrap -mb-px text-sm font-medium text-center" id="companyTabs" role="tablist">
            <li class="mr-2" role="presentation">
                <button class="inline-block px-6 py-4 border-b-2 border-emerald-500 text-emerald-500 hover:text-emerald-400 font-black uppercase tracking-widest transition-all focus:outline-none" id="identitas-tab" data-tabs-target="#identitas" type="button" role="tab" aria-controls="identitas" aria-selected="true">
                    <i data-lucide="file-text" class="w-4 h-4 inline-block mr-2 -mt-1"></i>Detail Perusahaan
                </button>
            </li>
            <li class="mr-2" role="presentation">
                <button class="inline-block px-6 py-4 border-b-2 border-transparent text-slate-400 hover:text-slate-300 hover:border-slate-500 font-black uppercase tracking-widest transition-all focus:outline-none" id="projek-tab" data-tabs-target="#projek" type="button" role="tab" aria-controls="projek" aria-selected="false">
                    <i data-lucide="folder-kanban" class="w-4 h-4 inline-block mr-2 -mt-1"></i>Monitoring Proyek Perusahaan
                </button>
            </li>
        </ul>
    </div>

    <!-- Tab Contents -->
    <div id="companyTabContent">
        <!-- IDENTITAS TAB -->
        <div class="block transition-opacity duration-300" id="identitas" role="tabpanel" aria-labelledby="identitas-tab">
            <div class="card-glass p-6 md:p-10 rounded-[2.5rem] border border-slate-700/50">
                <div class="mb-8 border-b border-slate-700/50 pb-6">
                    <h4 class="text-lg font-black text-white uppercase tracking-wider">Detail Identitas Perusahaan</h4>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                    <div class="space-y-3">
                        <div class="text-xs text-slate-500 flex items-center gap-2 uppercase tracking-widest font-bold"><i data-lucide="mail" class="w-4 h-4"></i> Email Perusahaan</div>
                        <div class="text-lg font-black text-white truncate" title="{{ $company->email ?? '-' }}">{{ $company->email ?? '-' }}</div>
                    </div>
                    <div class="space-y-3">
                        <div class="text-xs text-slate-500 flex items-center gap-2 uppercase tracking-widest font-bold"><i data-lucide="phone" class="w-4 h-4"></i> Nomor Telepon</div>
                        <div class="text-lg font-black text-white">{{ $company->phone ?? '-' }}</div>
                    </div>
                    <div class="space-y-3">
                        <div class="text-xs text-slate-500 flex items-center gap-2 uppercase tracking-widest font-bold"><i data-lucide="globe" class="w-4 h-4"></i> Website</div>
                        <div class="text-lg font-black text-white truncate" title="{{ $company->website ?? '-' }}">
                            @if($company->website)
                                <a href="{{ $company->website }}" target="_blank" class="text-emerald-500 hover:underline">{{ $company->website }}</a>
                            @else
                                -
                            @endif
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="text-xs text-slate-500 flex items-center gap-2 uppercase tracking-widest font-bold"><i data-lucide="map-pin" class="w-4 h-4"></i> Alamat Lengkap</div>
                        <div class="text-white font-black">{{ $company->address ?? '-' }}</div>
                        <div class="text-sm text-slate-400 mt-1">{{ implode(', ', array_filter([$company->city, $company->province])) ?: '-' }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-10 border-t border-slate-700/50 pt-8">
                    <div>
                        <div class="text-xs text-slate-500 flex items-center gap-2 uppercase tracking-widest font-bold mb-3"><i data-lucide="info" class="w-4 h-4"></i> Deskripsi</div>
                        <div class="text-white font-medium leading-relaxed bg-slate-900/30 p-4 rounded-2xl border border-slate-800/50">{{ $company->description ?? 'Tidak ada deskripsi.' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500 flex items-center gap-2 uppercase tracking-widest font-bold mb-3"><i data-lucide="user-square-2" class="w-4 h-4"></i> Person in Charge (PIC)</div>
                        <div class="bg-slate-900/30 p-5 rounded-2xl border border-slate-800/50 space-y-3">
                            <div>
                                <div class="text-xs text-slate-500 uppercase tracking-wider mb-1">Nama PIC</div>
                                <div class="text-white font-black text-lg">{{ $company->pic_name ?? '-' }}</div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 pt-2 border-t border-slate-800/50 mt-2">
                                <div>
                                    <div class="text-xs text-slate-500 uppercase">Kontak</div>
                                    <div class="text-emerald-400 font-bold text-sm mt-1">{{ $company->pic_phone ?? '-' }}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-slate-500 uppercase">Email</div>
                                    <div class="text-slate-300 font-bold text-sm mt-1 truncate" title="{{ $company->pic_email ?? '-' }}">{{ $company->pic_email ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4 pt-6 border-t border-slate-700/50">
                    @if(auth()->user()->isSuperAdmin() || (auth()->user()->isAdminOperator() && auth()->user()->company_id === $company->id))
                        <a href="{{ route('companies.edit', $company) }}" class="bg-emerald-600 hover:bg-emerald-500 text-white px-8 py-3.5 rounded-xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-2 transition-all shadow-lg shadow-emerald-900/40 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                            <i data-lucide="edit-3" class="w-4 h-4"></i> Edit Identitas
                        </a>
                    @endif
                    @if(auth()->user()->isSuperAdmin())
                        <form action="{{ route('companies.destroy', $company) }}" method="POST" class="inline-block" onsubmit="return confirm('PERINGATAN KRITIS!\n\nApakah Anda yakin ingin menghapus perusahaan ini?\nSemua data terkait termasuk seluruh PROYEK dan PEGAWAI PERUSAHAAN ini akan ikut terhapus secara permanen.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-rose-900/30 border border-rose-500/50 hover:bg-rose-600 hover:border-rose-600 text-rose-500 hover:text-white px-8 py-3.5 rounded-xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-2 transition-all focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                                <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
                            </button>
                        </form>
                    @endif
                    
                    <div class="md:ml-auto text-left md:text-right mt-4 md:mt-0 w-full md:w-auto">
                        <div class="text-xs text-slate-500 uppercase tracking-widest font-bold">Terdaftar Pada</div>
                        <div class="text-white font-black text-sm">{{ $company->created_at?->format('d M Y') ?? '-' }}</div>
                    </div>
                </div>

                <!-- Pegawai Section inside Identitas -->
                <div class="mt-12 pt-10 border-t border-slate-700/50">
                    <div class="flex items-center justify-between mb-6">
                        <h4 class="text-lg font-black text-white uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="users" class="w-5 h-5 text-emerald-500"></i> Daftar Pegawai Terkait
                        </h4>
                    </div>
                    
                    @if($company->employees->isEmpty())
                        <div class="bg-slate-900/30 border border-slate-800 rounded-2xl p-6 text-center">
                            <i data-lucide="users" class="w-8 h-8 text-slate-600 mx-auto mb-3"></i>
                            <div class="text-sm text-slate-400 font-medium">Belum ada pegawai yang terdaftar pada perusahaan ini.</div>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($company->employees->take(6) as $employee)
                                <div class="p-4 rounded-2xl bg-slate-900/40 border border-slate-800 hover:border-slate-600 transition-colors group">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h5 class="font-black text-white group-hover:text-emerald-400 transition-colors">{{ $employee->name }}</h5>
                                            <div class="text-xs font-medium text-emerald-500/80 mt-1 uppercase tracking-wider">{{ $employee->position ?? 'Staff' }}</div>
                                        </div>
                                    </div>
                                    <div class="mt-4 pt-4 border-t border-slate-800 space-y-2">
                                        <div class="text-xs text-slate-400 flex items-center gap-2">
                                            <i data-lucide="mail" class="w-3 h-3 text-slate-500"></i> <span class="truncate" title="{{ $employee->email }}">{{ $employee->email }}</span>
                                        </div>
                                        <div class="text-xs text-slate-400 flex items-center gap-2">
                                            <i data-lucide="phone" class="w-3 h-3 text-slate-500"></i> {{ $employee->phone ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-6 flex justify-center">
                            <a href="{{ route('employees.index') }}?company_id={{ $company->id }}" class="text-xs font-bold text-emerald-500 bg-emerald-500/10 hover:bg-emerald-500/20 px-6 py-2.5 rounded-xl uppercase tracking-widest flex items-center gap-2 transition-colors">
                                Lihat Semua Pegawai <i data-lucide="arrow-right" class="w-3 h-3"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- PROJEK TAB -->
        <div class="hidden opacity-0 transition-opacity duration-300" id="projek" role="tabpanel" aria-labelledby="projek-tab">
            <div class="card-glass p-6 md:p-10 rounded-[2.5rem] border border-slate-700/50">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 border-b border-slate-700/50 pb-6">
                    <h4 class="text-lg font-black text-white uppercase tracking-wider flex items-center gap-2">
                        <i data-lucide="folder-kanban" class="w-5 h-5 text-emerald-500"></i> Monitoring Proyek Perusahaan
                    </h4>
                    @if(auth()->user()->isAdminOperator() && auth()->user()->company_id === $company->id)
                    <a href="{{ route('projects.create') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest flex items-center justify-center gap-2 transition-all shadow-lg shadow-emerald-900/40">
                        <i data-lucide="plus" class="w-4 h-4"></i> Buat Proyek Baru
                    </a>
                    @endif
                </div>
                
                @if($company->projects->isEmpty())
                    <div class="bg-slate-900/30 border border-slate-800 rounded-3xl p-10 text-center">
                        <div class="w-16 h-16 bg-slate-800/50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-700/50 shadow-inner">
                            <i data-lucide="folder-open" class="w-8 h-8 text-slate-400"></i>
                        </div>
                        <h5 class="text-white font-black text-lg mb-2">Belum Ada Proyek</h5>
                        <p class="text-sm text-slate-400 max-w-md mx-auto mb-6">Perusahaan ini belum memiliki proyek yang terdaftar di dalam sistem.</p>
                        @if(auth()->user()->isAdminOperator() && auth()->user()->company_id === $company->id)
                        <a href="{{ route('projects.create') }}" class="inline-flex items-center gap-2 text-emerald-500 font-black uppercase tracking-widest text-xs hover:text-emerald-400 transition-colors">
                            Mulai Buat Proyek Pertama <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                        @endif
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($company->projects as $project)
                            <div class="bg-slate-900/40 border border-slate-700/50 rounded-3xl p-6 hover:bg-slate-800/40 hover:border-emerald-500/30 transition-all group flex flex-col h-full relative overflow-hidden">
                                <!-- Status Indicator Line -->
                                <div class="absolute top-0 left-0 w-full h-1 {{ $project->status === 'completed' ? 'bg-emerald-500' : ($project->status === 'on_progress' ? 'bg-blue-500' : 'bg-amber-500') }}"></div>

                                <div class="flex justify-between items-start mb-4 gap-4">
                                    <div>
                                        <h5 class="font-black text-xl text-white group-hover:text-emerald-400 transition-colors leading-tight mb-2">{{ $project->name }}</h5>
                                        <div class="text-xs text-slate-400 flex items-center gap-1 font-medium bg-slate-800/50 inline-flex px-2 py-1 rounded-md">
                                            <i data-lucide="map-pin" class="w-3 h-3"></i> {{ $project->location }}
                                        </div>
                                    </div>
                                    <span class="shrink-0 text-[10px] px-3 py-1.5 rounded-lg font-black uppercase tracking-widest {{ $project->status === 'completed' ? 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20' : ($project->status === 'on_progress' ? 'bg-blue-500/10 text-blue-400 border border-blue-500/20' : 'bg-amber-500/10 text-amber-400 border border-amber-500/20') }}">
                                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                    </span>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4 mt-auto pt-6 border-t border-slate-700/50">
                                    <div>
                                        <div class="text-[10px] text-slate-300 uppercase font-black tracking-widest mb-1 flex items-center gap-1"><i data-lucide="clipboard-list" class="w-3 h-3 text-emerald-500"></i> Plan (Unit)</div>
                                        <div class="text-white font-black text-lg">{{ $project->planned_units ?? 0 }} <span class="text-xs text-slate-500 font-normal">Unit</span></div>
                                    </div>
                                    <div>
                                        <div class="text-[10px] text-slate-300 uppercase font-black tracking-widest mb-1 flex items-center gap-1"><i data-lucide="calendar" class="w-3 h-3 text-emerald-500"></i> Mulai Proyek</div>
                                        <div class="text-white font-bold text-sm mt-1">{{ optional($project->start_date)->format('d M Y') ?? '-' }}</div>
                                    </div>
                                </div>

                                <div class="mt-6 pt-2">
                                    <a href="{{ route('projects.show', $project) }}" class="w-full bg-slate-800 hover:bg-emerald-600 border border-slate-700 hover:border-emerald-500 text-slate-300 hover:text-white px-4 py-3.5 rounded-xl font-black text-xs uppercase tracking-widest flex items-center justify-center gap-2 transition-all group-hover:shadow-lg group-hover:shadow-emerald-900/30">
                                        Lihat Detail / Kelola Data <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabBtns = [document.getElementById('identitas-tab'), document.getElementById('projek-tab')];
        const tabPanes = [document.getElementById('identitas'), document.getElementById('projek')];

        tabBtns.forEach((btn, index) => {
            btn.addEventListener('click', () => {
                // Update buttons
                tabBtns.forEach(b => {
                    b.classList.remove('border-emerald-500', 'text-emerald-500');
                    b.classList.add('border-transparent', 'text-slate-400');
                    b.setAttribute('aria-selected', 'false');
                });
                btn.classList.add('border-emerald-500', 'text-emerald-500');
                btn.classList.remove('border-transparent', 'text-slate-400');
                btn.setAttribute('aria-selected', 'true');

                // Update panes
                tabPanes.forEach(p => {
                    p.classList.add('hidden', 'opacity-0');
                    p.classList.remove('block');
                });
                const targetPane = tabPanes[index];
                targetPane.classList.remove('hidden');
                
                // Small delay for smooth opacity transition
                setTimeout(() => {
                    targetPane.classList.remove('opacity-0');
                    targetPane.classList.add('block');
                }, 50);
            });
        });
        
        // Render lucide icons if they exist
        if(typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endsection
