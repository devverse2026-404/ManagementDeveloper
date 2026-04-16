@extends('layouts.premium')

@section('title', 'Manajemen User')
@section('page_title', 'Manajemen User & Admin')

@section('content')
<div class="card-glass p-8 rounded-[2rem] border border-slate-700/50">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div class="flex items-center gap-3">
            <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
            <h3 class="font-black tracking-tight text-lg italic">Daftar User</h3>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full sm:w-auto">
            <form method="GET" action="{{ route('users.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                <input
                    type="text"
                    name="search"
                    value="{{ old('search', $search ?? '') }}"
                    placeholder="Cari nama, email, perusahaan, proyek"
                    class="w-full sm:w-72 rounded-2xl border border-slate-700 bg-slate-900/80 text-slate-100 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                />
                <button type="submit" class="bg-slate-800 border border-slate-700 text-slate-100 px-5 py-3 rounded-2xl font-semibold hover:bg-slate-700 transition-all">
                    Cari
                </button>
            </form>
            <a href="{{ route('users.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-2xl font-bold text-sm flex items-center gap-2 transition-all shadow-lg shadow-emerald-900/20">
                <i data-lucide="plus-circle" class="w-5 h-5"></i> Tambah User
            </a>
        </div>
    </div>

    @if ($users->isEmpty())
        <div class="py-20 text-center text-slate-500">
            <i data-lucide="users" class="w-12 h-12 mx-auto mb-4 opacity-20"></i>
            <p class="font-bold">Belum ada user.</p>
            <a href="{{ route('users.create') }}" class="text-emerald-500 hover:underline">Buat user baru</a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-3">
                <thead>
                    <tr class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Perusahaan</th>
                        <th class="px-6 py-4 text-center">Role</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4">Proyek</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($users as $user)
                        <tr class="group hover:bg-slate-800/30 transition-colors">
                            <td class="px-6 py-4 bg-slate-900/30 rounded-l-2xl border-y border-l border-slate-800/50">
                                <span class="font-black text-white italic tracking-tight">{{ $user->name }}</span>
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400 font-medium">
                                {{ $user->email }}
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400 font-medium">
                                {{ $user->company?->name ?? '' }}
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-center">
                                @if($user->role === 'super_admin')
                                    <span class="px-3 py-1 bg-emerald-500/10 text-emerald-500 text-[9px] font-black rounded-full border border-emerald-500/20 uppercase tracking-widest">Super Admin</span>
                                @elseif($user->role === 'admin_operator')
                                    <span class="px-3 py-1 bg-blue-500/10 text-blue-500 text-[9px] font-black rounded-full border border-blue-500/20 uppercase tracking-widest">Admin Operator</span>
                                @else
                                    <span class="px-3 py-1 bg-indigo-500/10 text-indigo-500 text-[9px] font-black rounded-full border border-indigo-500/20 uppercase tracking-widest">Pegawai</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-center">
                                @if($user->is_active)
                                    <span class="px-3 py-1 bg-emerald-500/10 text-emerald-500 text-[9px] font-black rounded-full border border-emerald-500/20 uppercase tracking-widest">Aktif</span>
                                @else
                                    <span class="px-3 py-1 bg-amber-500/10 text-amber-500 text-[9px] font-black rounded-full border border-amber-500/20 uppercase tracking-widest">Menunggu</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400 font-medium">
                                {{ $user->project?->name ?? '' }}
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 rounded-r-2xl border-y border-r border-slate-800/50 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('users.edit', $user) }}" class="w-9 h-9 flex items-center justify-center bg-blue-500/10 text-blue-500 rounded-xl border border-blue-500/20 hover:bg-blue-500 hover:text-white transition-all">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>

                                    @if (!$user->is_active)
                                        <form method="POST" action="{{ route('users.approve', $user) }}" class="inline" onsubmit="return confirm('Aktifkan akun ini?')">
                                            @csrf
                                            <button type="submit" class="w-9 h-9 flex items-center justify-center bg-emerald-500/10 text-emerald-500 rounded-xl border border-emerald-500/20 hover:bg-emerald-500 hover:text-white transition-all">
                                                <i data-lucide="check" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline" onsubmit="return confirm('Yakin ingin hapus user ini?')">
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
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
