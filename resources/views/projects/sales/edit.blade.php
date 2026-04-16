@extends('layouts.premium')

@section('title', 'Edit Sales Proyek')
@section('page_title', 'Edit Sales: ' . $project->name)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="card-glass p-8 rounded-[2.5rem] border border-slate-700/50">
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-slate-500 mb-2">Ubah Data Sales</p>
                <h2 class="text-2xl font-black text-white">Periode {{ $projectSale->period->format('M Y') }}</h2>
            </div>
            <a href="{{ route('projects.show', ['project' => $project, 'year' => $projectSale->period->format('Y')]) }}" class="rounded-2xl border border-slate-600 bg-slate-800 px-5 py-3 text-xs font-black uppercase tracking-[0.2em] text-slate-200 hover:bg-slate-700 transition-all">Kembali ke Proyek</a>
        </div>

        <form action="{{ route('projects.sales.update', [$project, $projectSale]) }}" method="POST" class="grid gap-6">
            @csrf
            @method('PUT')

            <div class="grid gap-4">
                <div class="grid gap-2">
                    <label class="text-xs uppercase tracking-[0.2em] text-slate-500">Periode</label>
                    <input type="month" name="period" value="{{ old('period', $projectSale->period->format('Y-m')) }}" class="w-full rounded-2xl border border-slate-700 bg-slate-900/80 px-4 py-3 text-slate-100 outline-none focus:border-blue-500" required>
                </div>
                @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminOperator())
                    <div class="grid gap-2">
                        <label class="text-xs uppercase tracking-[0.2em] text-slate-500">Target Penjualan (Unit)</label>
                        <input type="number" step="1" min="0" name="plan_amount" value="{{ old('plan_amount', $projectSale->plan_amount) }}" class="w-full rounded-2xl border border-slate-700 bg-slate-900/80 px-4 py-3 text-slate-100 outline-none focus:border-blue-500">
                    </div>
                @endif
                <div class="grid gap-2">
                    <label class="text-xs uppercase tracking-[0.2em] text-slate-500">Realisasi Penjualan (Unit)</label>
                    <input type="number" step="1" min="0" name="actual_amount" value="{{ old('actual_amount', $projectSale->actual_amount) }}" class="w-full rounded-2xl border border-slate-700 bg-slate-900/80 px-4 py-3 text-slate-100 outline-none focus:border-blue-500">
                </div>

                @if($errors->any())
                    <div class="rounded-2xl border border-rose-500/30 bg-rose-500/10 p-4 text-rose-100">
                        <ul class="list-disc list-inside text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap gap-3 items-center">
                <button type="submit" class="rounded-2xl bg-blue-500 px-6 py-3 text-xs font-black uppercase tracking-[0.2em] text-white hover:bg-blue-400 transition-all">Simpan Perubahan</button>
                <form action="{{ route('projects.sales.destroy', [$project, $projectSale]) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus data sales periode {{ $projectSale->period->format('M Y') }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-2xl bg-rose-500 px-6 py-3 text-xs font-black uppercase tracking-[0.2em] text-white hover:bg-rose-400 transition-all">Hapus Data</button>
                </form>
            </div>
        </form>
    </div>
</div>
@endsection
