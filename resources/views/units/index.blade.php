@extends('layouts.premium')

@section('title', 'Data Unit Rumah')
@section('page_title', 'Unit Management')

@section('content')
<div class="card-glass p-8 rounded-[2rem] border border-slate-700/50">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 sm:mb-8">
        <div class="flex items-center gap-3">
            <div class="w-1.5 h-6 bg-blue-500 rounded-full"></div>
            <h3 class="font-black tracking-tight text-base sm:text-lg italic">Daftar Unit Rumah</h3>
        </div>
        <div class="flex gap-3 sm:gap-4 w-full sm:w-auto">
            <a href="{{ route('units.create') }}" class="flex-1 sm:flex-none bg-emerald-600 hover:bg-emerald-700 text-white px-4 sm:px-6 py-2.5 rounded-2xl font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all shadow-lg shadow-emerald-900/20" style="color:#fff!important;">
                <i data-lucide="plus-circle" class="w-4 h-4 sm:w-5 sm:h-5"></i> Tambah Unit
            </a>
            <a href="{{ route('units.importForm') }}" class="flex-1 sm:flex-none bg-slate-800 border border-slate-700 text-slate-300 px-4 sm:px-6 py-2.5 rounded-2xl font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all hover:bg-slate-700">
                <i data-lucide="upload-cloud" class="w-4 h-4 sm:w-5 sm:h-5"></i> Import Excel
            </a>
        </div>
    </div>

    @if ($units->isEmpty())
        <div class="py-20 text-center text-slate-500">
            <i data-lucide="home" class="w-12 h-12 mx-auto mb-4 opacity-20"></i>
            <p class="font-bold">Belum ada unit.</p>
            <a href="{{ route('units.create') }}" class="text-emerald-500 hover:underline">Buat unit baru</a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-3">
                <thead>
                    <tr class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">
                        <th class="px-6 py-4">Nama Unit</th>
                        <th class="px-6 py-4">Tipe</th>
                        <th class="px-6 py-4">Luas</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($units as $unit)
                        <tr class="group hover:bg-slate-800/30 transition-colors">
                            <td class="px-6 py-4 bg-slate-900/30 rounded-l-2xl border-y border-l border-slate-800/50">
                                <span class="font-black text-white italic tracking-tight">{{ $unit->unit_name }}</span>
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400 font-medium">
                                {{ $unit->unit_type }}
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400 font-medium">
                                {{ $unit->area }} m²
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-300 font-black tabular-nums">
                                Rp {{ number_format($unit->price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-center">
                                @php
                                    $statusClasses = [
                                        'sold' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
                                        'available' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                                        'progress' => 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20'
                                    ];
                                    $c = $statusClasses[$unit->status] ?? 'bg-slate-500/10 text-slate-500 border-slate-500/20';
                                @endphp
                                <span class="px-3 py-1 {{ $c }} text-[9px] font-black rounded-full border uppercase tracking-widest italic">
                                    {{ ucfirst(str_replace('_', ' ', $unit->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 bg-slate-900/30 rounded-r-2xl border-y border-r border-slate-800/50 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('units.edit', $unit) }}" class="w-9 h-9 flex items-center justify-center bg-blue-500/10 text-blue-500 rounded-xl border border-blue-500/20 hover:bg-blue-500 hover:text-white transition-all">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <form method="POST" action="{{ route('units.destroy', $unit) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-9 h-9 flex items-center justify-center bg-rose-500/10 text-rose-500 rounded-xl border border-rose-500/20 hover:bg-rose-500 hover:text-white transition-all">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-8">
            {{ $units->links() }}
        </div>
    @endif
</div>
@endsection
