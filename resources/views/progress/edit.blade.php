@extends('layouts.premium')

@section('title', 'Edit Progress')
@section('page_title', 'Milestone Modification')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card-glass p-10 rounded-[2.5rem] border border-slate-700/50 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-blue-500/10 blur-[100px] rounded-full"></div>
        
        <div class="flex items-center gap-4 mb-10 relative">
            <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center border border-blue-500/20">
                <i data-lucide="edit-3" class="text-blue-500 w-7 h-7"></i>
            </div>
            <div>
                <h3 class="text-2xl font-black italic text-white uppercase tracking-tight">Edit Milestone Progress</h3>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Perbarui Status Tahapan: <span class="text-blue-500">{{ $progress->phase }}</span></p>
            </div>
        </div>

        <form method="POST" action="{{ route('progress.update', [$project, $progress]) }}" class="space-y-8 relative">
            @csrf
            @method('PUT')

            <div class="space-y-2">
                <label for="phase" class="form-label-premium">Nama Fase / Tahapan</label>
                <input type="text" id="phase" name="phase" value="{{ old('phase', $progress->phase) }}" required class="form-input-premium">
                @error('phase') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="percentage" class="form-label-premium">Progress (%)</label>
                    <input type="number" id="percentage" name="percentage" value="{{ old('percentage', $progress->percentage) }}" min="0" max="100" required class="form-input-premium tabular-nums">
                    @error('percentage') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="status" class="form-label-premium">Status Tahapan</label>
                    <select id="status" name="status" required class="form-input-premium appearance-none bg-slate-900 border-slate-700">
                        <option value="planning" {{ old('status', $progress->status) === 'planning' ? 'selected' : '' }}>Planning</option>
                        <option value="in_progress" {{ old('status', $progress->status) === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ old('status', $progress->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label for="target_date" class="form-label-premium">Target Selesai</label>
                    <input type="date" id="target_date" name="target_date" value="{{ old('target_date', $progress->target_date?->format('Y-m-d')) }}" class="form-input-premium bg-slate-900">
                    @error('target_date') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="actual_date" class="form-label-premium">Tanggal Aktual Selesai</label>
                    <input type="date" id="actual_date" name="actual_date" value="{{ old('actual_date', $progress->actual_date?->format('Y-m-d')) }}" class="form-input-premium bg-slate-900">
                    @error('actual_date') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="description" class="form-label-premium">Detail Keterangan</label>
                <textarea id="description" name="description" rows="3" class="form-input-premium" placeholder="Penjelasan mengenai progress atau hambatan...">{{ old('description', $progress->description) }}</textarea>
                @error('description') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4 pt-10">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all shadow-lg shadow-blue-900/40">
                    <i data-lucide="refresh-cw" class="w-5 h-5"></i> Perbarui Milestone
                </button>
                <a href="{{ route('progress.index', $project) }}" class="bg-slate-800 border border-slate-700 text-slate-400 px-8 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all hover:bg-slate-700 hover:text-white">
                    <i data-lucide="x" class="w-4 h-4"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
