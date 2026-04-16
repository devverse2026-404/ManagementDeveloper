@extends('layouts.premium')

@section('title', 'Tambah Item Budget')
@section('page_title', 'Budget Formulation')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="card-glass p-10 rounded-[2.5rem] border border-slate-700/50 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-blue-500/10 blur-[100px] rounded-full"></div>
        
        <div class="flex items-center gap-4 mb-10 relative">
            <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center border border-blue-500/20">
                <i data-lucide="plus-circle" class="text-blue-500 w-7 h-7"></i>
            </div>
            <div>
                <h3 class="text-2xl font-black italic text-white uppercase tracking-tight">Tambah Item Budget</h3>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Formulir Perencanaan Anggaran Proyek</p>
            </div>
        </div>

        <form action="{{ route('budget.store', $project) }}" method="POST" class="space-y-10 relative">
            @csrf

            <!-- Header Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-slate-900/40 p-6 rounded-2xl border border-slate-800/50">
                <div class="space-y-2">
                    <label class="form-label-premium">Kategori</label>
                    <select name="category" required class="form-input-premium appearance-none bg-slate-950 border-slate-700">
                        <option value="">-- pilih kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category')<p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2 space-y-2">
                    <label class="form-label-premium">Deskripsi Pekerjaan</label>
                    <input type="text" name="item_name" value="{{ old('item_name') }}" required class="form-input-premium" placeholder="Detail deskripsi pekerjaan...">
                    @error('item_name')<p class="text-[10px] text-rose-500 font-black uppercase mt-1 px-2 italic">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                <!-- Data PLAN -->
                <div class="space-y-6">
                    <div class="flex items-center gap-2 mb-2">
                        <i data-lucide="clipboard-list" class="w-4 h-4 text-blue-500"></i>
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest">📋 Data PLAN</h4>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="form-label-premium">Qty Plan</label>
                            <input type="number" name="plan_qty" value="{{ old('plan_qty') }}" step="0.01" class="form-input-premium tabular-nums">
                        </div>
                        <div class="space-y-2">
                            <label class="form-label-premium">Satuan Plan</label>
                            <input type="text" name="plan_unit" value="{{ old('plan_unit') }}" class="form-input-premium" placeholder="m3, m2, ls">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="form-label-premium">Unit Price Plan</label>
                        <input type="number" name="plan_unit_price" value="{{ old('plan_unit_price') }}" step="0.01" class="form-input-premium tabular-nums">
                    </div>
                    <div class="space-y-2">
                        <label class="form-label-premium opacity-50 text-blue-500">Total Plan (Auto)</label>
                        <input type="number" name="plan_total" value="{{ old('plan_total') }}" step="0.01" readonly id="plan_total_field" class="form-input-premium bg-blue-500/5 border-blue-500/30 text-blue-400 font-black tabular-nums">
                    </div>
                </div>

                <!-- Data ACTUAL -->
                <div class="space-y-6">
                    <div class="flex items-center gap-2 mb-2">
                        <i data-lucide="bar-chart-3" class="w-4 h-4 text-emerald-500"></i>
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest">📊 Data ACTUAL</h4>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="form-label-premium">Qty Actual</label>
                            <input type="number" name="actual_qty" value="{{ old('actual_qty') }}" step="0.01" class="form-input-premium tabular-nums">
                        </div>
                        <div class="space-y-2">
                            <label class="form-label-premium">Satuan Actual</label>
                            <input type="text" name="actual_unit" value="{{ old('actual_unit') }}" class="form-input-premium" placeholder="m3, m2, ls">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="form-label-premium">Unit Price Actual</label>
                        <input type="number" name="actual_unit_price" value="{{ old('actual_unit_price') }}" step="0.01" class="form-input-premium tabular-nums">
                    </div>
                    <div class="space-y-2">
                        <label class="form-label-premium opacity-50 text-emerald-500">Total Actual (Auto)</label>
                        <input type="number" name="actual_total" value="{{ old('actual_total') }}" step="0.01" readonly id="actual_total_field" class="form-input-premium bg-emerald-500/5 border-emerald-500/30 text-emerald-400 font-black tabular-nums">
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <label class="form-label-premium">Catatan / Notes</label>
                <textarea name="notes" rows="3" class="form-input-premium" placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes') }}</textarea>
            </div>

            <div class="flex items-center gap-4 pt-10">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all shadow-lg shadow-blue-900/40">
                    <i data-lucide="save" class="w-5 h-5"></i> Simpan Budget
                </button>
                <a href="{{ route('budget.index', $project) }}" class="bg-slate-800 border border-slate-700 text-slate-400 px-8 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all hover:bg-slate-700 hover:text-white">
                    <i data-lucide="x" class="w-4 h-4"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const planQty = document.querySelector('input[name="plan_qty"]');
        const planPrice = document.querySelector('input[name="plan_unit_price"]');
        const planTotal = document.getElementById('plan_total_field');
        const actualQty = document.querySelector('input[name="actual_qty"]');
        const actualPrice = document.querySelector('input[name="actual_unit_price"]');
        const actualTotal = document.getElementById('actual_total_field');

        function calcPlan() {
            let qty = parseFloat(planQty.value) || 0;
            let price = parseFloat(planPrice.value) || 0;
            planTotal.value = (qty * price).toFixed(2);
        }
        function calcActual() {
            let qty = parseFloat(actualQty.value) || 0;
            let price = parseFloat(actualPrice.value) || 0;
            actualTotal.value = (qty * price).toFixed(2);
        }

        const itemNameInput = document.querySelector('input[name="item_name"]');
        const allNumericInputs = document.querySelectorAll('input[name="plan_qty"], input[name="plan_unit"], input[name="plan_unit_price"], input[name="actual_qty"], input[name="actual_unit"], input[name="actual_unit_price"]');
        const totalFields = [planTotal, actualTotal];
        const gridContainer = document.querySelector('.grid-cols-1.lg\\:grid-cols-2');

        function checkSubHeader() {
            const val = itemNameInput.value.trim();
            // Match "1. ", "2. ", etc or exactly "Overhead"
            const isSub = /^\d+\.\s/.test(val) || val === 'Overhead';
            
            allNumericInputs.forEach(f => {
                f.disabled = isSub;
                if(isSub) f.value = '';
            });
            
            totalFields.forEach(f => {
                if(isSub) f.value = '0.00';
            });

            if(isSub) {
                gridContainer.classList.add('opacity-40', 'pointer-events-none', 'select-none');
            } else {
                gridContainer.classList.remove('opacity-40', 'pointer-events-none', 'select-none');
            }
        }

        itemNameInput.addEventListener('input', checkSubHeader);
        
        planQty.addEventListener('input', calcPlan);
        planPrice.addEventListener('input', calcPlan);
        actualQty.addEventListener('input', calcActual);
        actualPrice.addEventListener('input', calcActual);
    });
</script>
@endsection