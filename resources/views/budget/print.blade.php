@extends('layouts.premium')

@section('title', 'Cetak Budget - ' . $project->name)
@section('page_title', 'Cetak Budget dan Progres')

@section('styles')
<style>
    @media print {
        aside, header, .mobile-bottom-nav, .desktop-header-items, .mobile-hamburger, .sidebar-overlay { display: none !important; }
        body { background: #fff !important; color: #000 !important; }
        .card-glass { background: transparent !important; box-shadow: none !important; border: none !important; }
        table { page-break-inside: avoid; }
        .no-print { display: none !important; }
        .print-only { display: block !important; }
    }
    .print-only { display: none; }
</style>
@endsection

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="print-only">
        @include('partials.kop_surat')
        <div style="text-align: center; margin-bottom: 20px;">
            <h2 style="font-size: 16pt; text-transform: uppercase; font-weight: bold; margin: 0;">Laporan Anggaran Proyek</h2>
            <p style="margin: 5px 0 0 0;">Proyek: {{ $project->name }} | Lokasi: {{ $project->location }}</p>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row justify-between items-start gap-4 mb-8 no-print">
        <div>
            <h2 class="text-2xl font-black uppercase tracking-tight">Budget Proyek: {{ $project->name }}</h2>
            <p class="text-slate-400 text-sm">Tanggal cetak: {{ now()->format('d M Y H:i') }}</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="button" onclick="window.print()" class="no-print bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-2xl font-bold text-sm flex items-center gap-2">
                <i data-lucide="printer" class="w-4 h-4"></i> Cetak
            </button>
            <a href="{{ route('budget.index', $project) }}" class="no-print bg-slate-800 border border-slate-700 text-slate-300 px-6 py-2 rounded-2xl font-bold text-sm flex items-center gap-2">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
            </a>
        </div>
    </div>

    @foreach ($parentGroups as $parent => $cats)
        <div class="mb-8">
            <h3 class="text-xl font-black uppercase tracking-wider mb-4">{{ $parent }}</h3>

            @foreach ($cats as $category => $items)
                <div class="mb-6">
                    <h4 class="font-bold text-slate-700 uppercase mb-3">{{ $category }}</h4>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm border-collapse" style="border:1px solid #ccc;">
                            <thead>
                                <tr style="background:#f3f4f6;">
                                    <th style="padding:8px;border:1px solid #ccc;text-align:left;">Item</th>
                                    <th style="padding:8px;border:1px solid #ccc;text-align:right;">Plan Qty</th>
                                    <th style="padding:8px;border:1px solid #ccc;text-align:left;">Unit</th>
                                    <th style="padding:8px;border:1px solid #ccc;text-align:right;">Price</th>
                                    <th style="padding:8px;border:1px solid #ccc;text-align:right;">Total Plan</th>
                                    <th style="padding:8px;border:1px solid #ccc;text-align:right;">Total Actual</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td style="padding:8px;border:1px solid #ccc;">{{ $item->item_name }}</td>
                                        <td style="padding:8px;border:1px solid #ccc;text-align:right;">{{ number_format($item->plan_qty ?? 0, 2) }}</td>
                                        <td style="padding:8px;border:1px solid #ccc;text-align:left;">{{ $item->plan_unit ?? '-' }}</td>
                                        <td style="padding:8px;border:1px solid #ccc;text-align:right;">{{ number_format($item->plan_unit_price ?? 0, 0, ',', '.') }}</td>
                                        <td style="padding:8px;border:1px solid #ccc;text-align:right;">{{ number_format($item->plan_total ?? 0, 0, ',', '.') }}</td>
                                        <td style="padding:8px;border:1px solid #ccc;text-align:right;">{{ number_format($item->actual_total ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach

    <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-4 border rounded-2xl">
            <div class="text-xs font-bold uppercase text-slate-500">Total Plan</div>
            <div class="text-xl font-black">Rp {{ number_format($totalPlan, 0, ',', '.') }}</div>
        </div>
        <div class="p-4 border rounded-2xl">
            <div class="text-xs font-bold uppercase text-slate-500">Total Actual</div>
            <div class="text-xl font-black">Rp {{ number_format($totalActual, 0, ',', '.') }}</div>
        </div>
        <div class="p-4 border rounded-2xl">
            <div class="text-xs font-bold uppercase text-slate-500">Progress</div>
            <div class="text-xl font-black">{{ $progress }}%</div>
        </div>
    </div>
</div>
@endsection
