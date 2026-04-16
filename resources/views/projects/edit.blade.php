@extends('layouts.premium')

@section('title', 'Edit Proyek')
@section('page_title', 'Edit Proyek')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card-glass p-10 rounded-[2.5rem] border border-slate-700/50 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-emerald-500/10 blur-[100px] rounded-full pointer-events-none"></div>
        
        <div class="flex items-center gap-4 mb-10 relative">
            <div class="w-14 h-14 bg-emerald-500/10 rounded-2xl flex items-center justify-center border border-emerald-500/20">
                <i data-lucide="edit-3" class="text-emerald-500 w-7 h-7"></i>
            </div>
            <div>
                <h3 class="text-2xl font-black italic text-white uppercase tracking-tight">Form Edit Proyek</h3>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Perbarui Data Proyek</p>
            </div>
        </div>

        <form method="POST" action="{{ route('projects.update', $project->id) }}" class="space-y-8 relative">
            @csrf
            @method('PUT')

            <!-- IDENTITAS PROYEK -->
            <div class="space-y-6">
                <h4 class="text-sm font-black text-emerald-500 uppercase tracking-widest border-b border-emerald-500/20 pb-2">Informasi Umum</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label for="name" class="form-label-premium">Nama Proyek <span class="text-emerald-500">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $project->name) }}" required class="form-input-premium">
                        @error('name') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="location" class="form-label-premium">Lokasi Proyek <span class="text-emerald-500">*</span></label>
                        <input type="text" id="location" name="location" value="{{ old('location', $project->location) }}" required class="form-input-premium">
                        @error('location') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="description" class="form-label-premium">Deskripsi Singkat</label>
                    <textarea id="description" name="description" rows="3" class="form-input-premium">{{ old('description', $project->description) }}</textarea>
                    @error('description') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label for="start_date" class="form-label-premium">Tanggal Mulai <span class="text-emerald-500">*</span></label>
                        <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $project->start_date->format('Y-m-d')) }}" required class="form-input-premium bg-slate-900 invert-calendar-icon">
                        @error('start_date') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="end_date" class="form-label-premium">Estimasi Selesai</label>
                        <input type="date" id="end_date" name="end_date" value="{{ old('end_date', optional($project->end_date)->format('Y-m-d')) }}" class="form-input-premium bg-slate-900 invert-calendar-icon">
                        @error('end_date') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label for="status" class="form-label-premium">Status <span class="text-emerald-500">*</span></label>
                        <select id="status" name="status" required class="form-input-premium appearance-none bg-slate-900 border-slate-700">
                            <option value="">Pilih Status</option>
                            <option value="planning" {{ old('status', $project->status) === 'planning' ? 'selected' : '' }}>Planning</option>
                            <option value="on_progress" {{ old('status', $project->status) === 'on_progress' ? 'selected' : '' }}>On Progress</option>
                            <option value="completed" {{ old('status', $project->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        @error('status') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- RENCANA PROYEK -->
            <div class="space-y-6 pt-6">
                <h4 class="text-sm font-black text-blue-500 uppercase tracking-widest border-b border-blue-500/20 pb-2">Target & Anggaran Rencana (Kalkulasi Awal)</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label for="planned_units" class="form-label-premium text-blue-400">Target Total Unit</label>
                        <input type="number" id="planned_units" name="planned_units" value="{{ old('planned_units', $project->planned_units) }}" class="form-input-premium tabular-nums bg-slate-800/80">
                        @error('planned_units') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="planned_sales" class="form-label-premium text-blue-400">Target Penjualan Unit</label>
                        <input type="number" id="planned_sales" name="planned_sales" value="{{ old('planned_sales', $project->planned_sales) }}" class="form-input-premium tabular-nums bg-slate-800/80">
                        @error('planned_sales') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-2">
                    <div class="space-y-2 border-l-2 border-emerald-500/30 pl-4">
                        <label for="planned_revenue" class="form-label-premium flex justify-between">
                            Target Pemasukan 
                            <span class="text-[9px] text-emerald-500">(Rupiah)</span>
                        </label>
                        <input type="number" id="planned_revenue" name="planned_revenue" value="{{ old('planned_revenue', $project->planned_revenue) }}" step="0.01" class="form-input-premium tabular-nums font-black text-emerald-400">
                        @error('planned_revenue') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2 border-l-2 border-blue-500/30 pl-4">
                        <label for="planned_profit" class="form-label-premium flex justify-between">
                            Target Profit
                            <span class="text-[9px] text-blue-500">(Rupiah)</span>
                        </label>
                        <input type="number" id="planned_profit" name="planned_profit" value="{{ old('planned_profit', $project->planned_profit) }}" step="0.01" class="form-input-premium tabular-nums font-black text-blue-400">
                        @error('planned_profit') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-2">
                    <div class="space-y-2 border-l-2 border-amber-500/30 pl-4">
                        <label for="planned_construction_budget" class="form-label-premium flex justify-between">
                            Anggaran Konstruksi 
                            <span class="text-[9px] text-amber-500">(Rupiah)</span>
                        </label>
                        <input type="number" id="planned_construction_budget" name="planned_construction_budget" value="{{ old('planned_construction_budget', $project->planned_construction_budget) }}" step="0.01" class="form-input-premium tabular-nums text-amber-200">
                        @error('planned_construction_budget') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2 border-l-2 border-amber-500/30 pl-4">
                        <label for="planned_marketing_budget" class="form-label-premium flex justify-between">
                            Anggaran Marketing
                            <span class="text-[9px] text-amber-500">(Rupiah)</span>
                        </label>
                        <input type="number" id="planned_marketing_budget" name="planned_marketing_budget" value="{{ old('planned_marketing_budget', $project->planned_marketing_budget) }}" step="0.01" class="form-input-premium tabular-nums text-amber-200">
                        @error('planned_marketing_budget') <p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="flex items-center gap-4 pt-10 border-t border-slate-700/50">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-10 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all shadow-lg shadow-emerald-900/40">
                    <i data-lucide="save" class="w-5 h-5"></i> Update Proyek
                </button>
                <a href="{{ route('projects.index') }}" class="bg-slate-800 border border-slate-700 text-slate-400 px-8 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all hover:bg-slate-700 hover:text-white">
                    <i data-lucide="x" class="w-4 h-4"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<style>
/* Invert standard browser calendar icon to be visible on dark themes */
.invert-calendar-icon::-webkit-calendar-picker-indicator {
    filter: invert(1);
    opacity: 0.6;
    cursor: pointer;
}
.invert-calendar-icon::-webkit-calendar-picker-indicator:hover {
    opacity: 1;
}
</style>
@endsection