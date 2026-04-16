@extends('layouts.premium')

@section('title', 'Manajemen Perusahaan')
@section('page_title', 'Daftar Perusahaan')

@section('content')
<div class="card-glass p-8 rounded-[2rem] border border-slate-700/50">
    <div class="flex justify-between items-center mb-8">
        <div class="flex items-center gap-3">
            <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
            <h3 class="font-black tracking-tight text-lg italic">Perusahaan</h3>
        </div>
        @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('companies.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-2xl font-bold text-sm flex items-center gap-2 transition-all shadow-lg shadow-emerald-900/20">
                <i data-lucide="plus-circle" class="w-5 h-5"></i> Tambah Perusahaan
            </a>
        @endif
    </div>

    @if ($companies->isEmpty())
        <div class="py-20 text-center text-slate-500">
            <i data-lucide="building" class="w-12 h-12 mx-auto mb-4 opacity-20"></i>
            <p class="font-bold">Belum ada data perusahaan.</p>
            @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('companies.create') }}" class="text-emerald-500 hover:underline">Buat perusahaan baru</a>
            @endif
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-3">
                <thead>
                    <tr class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Telepon</th>
                        <th class="px-6 py-4">Kota</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($companies as $company)
                        <tr class="group hover:bg-slate-800/30 transition-colors">
                            <td class="px-6 py-4 bg-slate-900/30 rounded-l-2xl border-y border-l border-slate-800/50">
                                <span class="font-black text-white italic tracking-tight">{{ $company->name }}</span>
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400 font-medium">
                                {{ \Illuminate\Support\Str::limit($company->description, 80, '...') ?: '-' }}
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400 font-medium">
                                {{ $company->email ?? '-' }}
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400 font-medium">
                                {{ $company->phone ?? '-' }}
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400 font-medium">
                                {{ $company->city ?? '-' }}
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 rounded-r-2xl border-y border-r border-slate-800/50 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('companies.show', $company) }}" class="w-9 h-9 flex items-center justify-center bg-blue-500/10 text-blue-500 rounded-xl border border-blue-500/20 hover:bg-blue-500 hover:text-white transition-all">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    @if(auth()->user()->isSuperAdmin() || auth()->user()->company_id === $company->id)
                                        <a href="{{ route('companies.edit', $company) }}" class="w-9 h-9 flex items-center justify-center bg-green-500/10 text-green-500 rounded-xl border border-green-500/20 hover:bg-green-500 hover:text-white transition-all">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </a>
                                    @endif
                                    @if(auth()->user()->isSuperAdmin())
                                        <form method="POST" action="{{ route('companies.destroy', $company) }}" class="inline" onsubmit="return confirm('Yakin ingin hapus perusahaan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-9 h-9 flex items-center justify-center bg-rose-500/10 text-rose-500 rounded-xl border border-rose-500/20 hover:bg-rose-500 hover:text-white transition-all">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-8">
            {{ $companies->links() }}
        </div>
    @endif
</div>
@endsection
