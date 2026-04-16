@extends('layouts.premium')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Sales Analytics')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    {{-- Print Only Kop Surat --}}
    <div class="print-only">
        @include('partials.kop_surat')
        <div class="text-center mb-8">
            <h2 class="text-xl font-bold uppercase">Laporan Penjualan Proyek</h2>
            <p class="text-sm">Proyek: {{ $project->name }} | Tanggal: {{ now()->format('d/m/Y') }}</p>
        </div>
    </div>

    {{-- Screen Header --}}
    <div class="flex justify-between items-center no-print">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-500/10 rounded-2xl flex items-center justify-center border border-blue-500/20">
                <i data-lucide="shopping-cart" class="text-blue-500 w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-xl font-black italic text-white uppercase tracking-tight">Ringkasan Penjualan</h3>
                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-0.5">Project: {{ $project->name }}</p>
            </div>
        </div>
        <div class="flex gap-3">
            <button onclick="window.print()" class="bg-slate-800 border border-slate-700 text-slate-300 px-6 py-2.5 rounded-2xl font-bold text-xs uppercase tracking-widest flex items-center gap-2 hover:bg-slate-700 transition-all">
                <i data-lucide="printer" class="w-4 h-4"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="card-glass p-6 rounded-3xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i data-lucide="box" class="w-12 h-12 text-emerald-500"></i>
            </div>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Total Unit Terjual</p>
            <h4 class="text-2xl font-black text-emerald-500 italic tabular-nums">{{ $sales->count() }} <span class="text-sm uppercase not-italic ml-1">Unit</span></h4>
        </div>

        <div class="card-glass p-6 rounded-3xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i data-lucide="credit-card" class="w-12 h-12 text-blue-500"></i>
            </div>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Nilai Penjualan</p>
            <h4 class="text-2xl font-black text-blue-500 italic tabular-nums">Rp {{ number_format($totalSales, 0, ',', '.') }}</h4>
        </div>

        <div class="card-glass p-6 rounded-3xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i data-lucide="wallet" class="w-12 h-12 text-amber-500"></i>
            </div>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Total DP Terkumpul</p>
            <h4 class="text-2xl font-black text-amber-500 italic tabular-nums">Rp {{ number_format($totalDownPayment, 0, ',', '.') }}</h4>
        </div>
    </div>

    <div class="card-glass p-10 rounded-[2.5rem] border border-slate-700/50 mb-8">
        <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 mb-6">
            <div>
                <p class="text-[10px] uppercase tracking-[0.3em] text-slate-500 mb-3">Sales Plan vs Actual</p>
                <h3 class="text-lg font-black text-white">Perbandingan Penjualan Bulanan</h3>
            </div>
            <div class="text-sm text-slate-400">Grafik perbandingan nilai target (plan) dan realisasi (actual) sales untuk proyek ini.</div>
        </div>
        <div class="rounded-[2rem] border border-slate-700/50 bg-slate-900/80 p-6" id="chartErrorWrapper">
            <div class="relative h-72 w-full">
                <canvas id="reportSalesChart"></canvas>
            </div>
        </div>
    </div>

    <div class="card-glass p-10 rounded-[2.5rem] border border-slate-700/50">
        <div class="flex items-center gap-3 mb-8">
            <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
            <h3 class="font-black tracking-tight text-lg italic text-white uppercase">Daftar Transaksi Sales</h3>
        </div>

        @if ($sales->isEmpty())
            <div class="py-20 text-center text-slate-500">
                <i data-lucide="shopping-bag" class="w-12 h-12 mx-auto mb-4 opacity-20"></i>
                <p class="font-bold">Belum ada data penjualan.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-y-3">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">
                            <th class="px-6 py-4">Pembeli</th>
                            <th class="px-6 py-4">Unit</th>
                            <th class="px-6 py-4 px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4 text-right">Harga Jual</th>
                            <th class="px-6 py-4 text-right">DP</th>
                            <th class="px-6 py-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @foreach ($sales as $sale)
                            <tr class="group hover:bg-slate-800/30 transition-colors">
                                <td class="px-6 py-4 bg-slate-900/30 rounded-l-2xl border-y border-l border-slate-800/50">
                                    <span class="font-black text-white italic">{{ $sale->buyer_name }}</span>
                                </td>
                                <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400 font-medium">
                                    {{ $sale->unit->unit_name }} ({{ $sale->unit->unit_type }})
                                </td>
                                <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-slate-400 font-medium">
                                    {{ $sale->sale_date->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-right tabular-nums font-black text-white">
                                    Rp {{ number_format($sale->sale_price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 bg-slate-900/30 border-y border-slate-800/50 text-right tabular-nums text-slate-400">
                                    Rp {{ number_format($sale->down_payment ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 bg-slate-900/30 rounded-r-2xl border-y border-r border-slate-800/50 text-center">
                                    @php
                                        $s = $sale->payment_status;
                                        $c = $s === 'paid' ? 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20' : ($s === 'partial' ? 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20' : 'bg-rose-500/10 text-rose-500 border-rose-500/20');
                                    @endphp
                                    <span class="px-3 py-1 rounded-full border text-[9px] font-black uppercase tracking-widest italic {{ $c }}">
                                        {{ ucfirst($s) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Chart === 'undefined') {
            document.getElementById('chartErrorWrapper').innerHTML = '<div class="p-4 text-rose-500 font-bold text-center">Library Chart.js gagal dimuat. Periksa koneksi internet atau matikan ekstensi AdBlock Anda.</div>';
            return;
        }

        try {
            if (typeof ChartDataLabels !== 'undefined') {
                Chart.register(ChartDataLabels);
            }
        } catch (e) {
            console.warn('Failed to register ChartDataLabels:', e);
        }

        try {
            const reportSalesLabels = @json($projectSales->pluck('period')->map(fn($value) => $value->format('M-y'))->values());
            const reportPlanData = @json($projectSales->pluck('plan_amount')->map(fn($value) => $value ?? 0)->values());
            const reportActualData = @json($projectSales->pluck('actual_amount')->map(fn($value) => $value ?? 0)->values());

            const ctx = document.getElementById('reportSalesChart');
            if (!ctx) return;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: reportSalesLabels,
                    datasets: [
                        {
                            label: 'Plan',
                            data: reportPlanData,
                            backgroundColor: 'rgba(59, 130, 246, 0.85)',
                            borderColor: 'rgba(59, 130, 246, 1)',
                            borderWidth: 1,
                            borderRadius: 6,
                            datalabels: {
                                align: 'end',
                                anchor: 'end',
                                color: '#3b82f6',
                                font: { weight: 'bold', size: 10 }
                            }
                        },
                        {
                            label: 'Reality',
                            data: reportActualData,
                            backgroundColor: 'rgba(148, 163, 184, 0.85)',
                            borderColor: 'rgba(148, 163, 184, 1)',
                            borderWidth: 1,
                            borderRadius: 6,
                            datalabels: {
                                align: 'end',
                                anchor: 'end',
                                color: '#94a3b8',
                                font: { weight: 'bold', size: 10 }
                            }
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            top: 25,
                            bottom: 15
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                    scales: {
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: { color: '#94a3b8', font: { size: 10, weight: '600' } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(51, 65, 85, 0.2)', drawBorder: false },
                            ticks: {
                                color: '#94a3b8',
                                stepSize: 1,
                                callback: function (value) { return value.toLocaleString('id-ID'); }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#cbd5e1',
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 20,
                                font: { size: 11, weight: 'bold' }
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleColor: '#fff',
                            bodyColor: '#cbd5e1',
                            borderColor: 'rgba(51, 65, 85, 0.5)',
                            borderWidth: 1,
                            padding: 12,
                            boxPadding: 8,
                            usePointStyle: true,
                            callbacks: {
                                label: function (context) {
                                    return ' ' + context.dataset.label + ': ' + Number(context.parsed.y).toLocaleString('id-ID') + ' unit';
                                }
                            }
                        }
                    }
                }
            });
        } catch (e) {
            document.getElementById('chartErrorWrapper').innerHTML = '<div class="p-4 text-rose-500 font-bold text-center">Gagal merender grafik: ' + e.message + '</div>';
            console.error('Chart Exception:', e);
        }
    });
</script>
@endsection
