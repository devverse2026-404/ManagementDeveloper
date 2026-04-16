@extends('layouts.premium')

@section('title', 'Edit Budget Item')
@section('page_title', 'Budget Revision')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="card-glass p-10 rounded-[2.5rem] border border-slate-700/50 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-blue-500/10 blur-[100px] rounded-full"></div>
        
        <div class="flex items-center gap-4 mb-10 relative">
            <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center border border-blue-500/20">
                <i data-lucide="edit-3" class="text-blue-500 w-7 h-7"></i>
            </div>
            <div>
                <h3 class="text-2xl font-black italic text-white uppercase tracking-tight">Edit Item Budget</h3>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Revisi Mata Anggaran: <span class="text-blue-500">{{ $budgetItem->item_name }}</span></p>
            </div>
        </div>

        <form action="{{ route('budget.update', [$project, $budgetItem]) }}" method="POST" class="space-y-10 relative">
            @csrf
            @method('PUT')

            <!-- Header Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-slate-900/40 p-6 rounded-2xl border border-slate-800/50">
                <div class="space-y-2">
                    <label class="form-label-premium">Kategori</label>
                    <select name="category" required class="form-input-premium appearance-none bg-slate-950 border-slate-700">
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ $budgetItem->category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                        @if(!in_array($budgetItem->category, $categories))
                            <option value="{{ $budgetItem->category }}" selected>{{ $budgetItem->category }}</option>
                        @endif
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="form-label-premium">Deskripsi Pekerjaan (Item Name)</label>
                    <input type="text" name="item_name" value="{{ $budgetItem->item_name }}" required class="form-input-premium bg-slate-950 border-slate-700">
                </div>
            </div>

            @php
                $isSubHeader = $budgetItem->isSubHeader();
            @endphp

            @if($isSubHeader)
                <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-2xl p-6 flex items-center gap-4 relative z-10">
                    <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center border border-emerald-500/20 text-emerald-500">
                        <i data-lucide="info" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-black text-white uppercase italic tracking-widest">Informasi Sub-Judul</h4>
                        <p class="text-[11px] text-slate-400 font-medium">Item ini adalah marker sub-judul / kategori, sehingga tidak memerlukan input nilai budget.</p>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 {{ $isSubHeader ? 'opacity-40 grayscale pointer-events-none select-none' : '' }}">
                <!-- Data PLAN -->
                <div class="space-y-6">
                    <div class="flex items-center gap-2 mb-2">
                        <i data-lucide="clipboard-list" class="w-4 h-4 text-blue-500"></i>
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest">📋 Data PLAN</h4>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="form-label-premium">Qty Plan</label>
                            <input type="number" name="plan_qty" value="{{ $budgetItem->plan_qty }}" step="0.01" {{ $isSubHeader ? 'disabled' : '' }} class="form-input-premium tabular-nums">
                        </div>
                        <div class="space-y-2">
                            <label class="form-label-premium">Satuan Plan</label>
                            <input type="text" name="plan_unit" value="{{ $budgetItem->plan_unit }}" {{ $isSubHeader ? 'disabled' : '' }} class="form-input-premium" placeholder="m3, m2, ls">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="form-label-premium">Unit Price Plan</label>
                        <input type="number" name="plan_unit_price" value="{{ $budgetItem->plan_unit_price }}" step="0.01" {{ $isSubHeader ? 'disabled' : '' }} class="form-input-premium tabular-nums">
                    </div>
                    <div class="space-y-2">
                        <label class="form-label-premium opacity-50 text-blue-500">Total Plan (Manual Override)</label>
                        <input type="number" name="plan_total" value="{{ $budgetItem->plan_total }}" step="0.01" id="plan_total_field" {{ $isSubHeader ? 'disabled' : '' }} class="form-input-premium bg-blue-500/5 border-blue-500/30 text-blue-400 font-black tabular-nums">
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
                            <input type="number" name="actual_qty" value="{{ $budgetItem->actual_qty }}" step="0.01" {{ $isSubHeader ? 'disabled' : '' }} class="form-input-premium tabular-nums">
                        </div>
                        <div class="space-y-2">
                            <label class="form-label-premium">Satuan Actual</label>
                            <input type="text" name="actual_unit" value="{{ $budgetItem->actual_unit }}" {{ $isSubHeader ? 'disabled' : '' }} class="form-input-premium" placeholder="m3, m2, ls">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="form-label-premium">Unit Price Actual</label>
                        <input type="number" name="actual_unit_price" value="{{ $budgetItem->actual_unit_price }}" step="0.01" {{ $isSubHeader ? 'disabled' : '' }} class="form-input-premium tabular-nums">
                    </div>
                    <div class="space-y-2">
                        <label class="form-label-premium opacity-50 text-emerald-500">Total Actual (Manual Override)</label>
                        <input type="number" name="actual_total" value="{{ $budgetItem->actual_total }}" step="0.01" id="actual_total_field" {{ $isSubHeader ? 'disabled' : '' }} class="form-input-premium bg-emerald-500/5 border-emerald-500/30 text-emerald-400 font-black tabular-nums">
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <label class="form-label-premium">Catatan / Notes</label>
                <textarea name="notes" rows="3" class="form-input-premium" placeholder="Tambahkan catatan jika diperlukan...">{{ $budgetItem->notes }}</textarea>
            </div>

            <div class="flex items-center gap-4 pt-10">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-2xl font-black italic text-sm uppercase tracking-widest flex items-center justify-center gap-3 transition-all shadow-lg shadow-blue-900/40">
                    <i data-lucide="refresh-cw" class="w-5 h-5"></i> Simpan Perubahan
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

        planQty.addEventListener('input', calcPlan);
        planPrice.addEventListener('input', calcPlan);
        actualQty.addEventListener('input', calcActual);
        actualPrice.addEventListener('input', calcActual);
    });
</script>
@endsection
