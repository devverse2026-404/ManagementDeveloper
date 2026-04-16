<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - {{ $project->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; margin: 1cm; }
        .header { text-align: center; margin-bottom: 20px; }
        .summary-grid { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .summary-grid td { width: 33.33%; padding: 15px; border: 1px solid #eee; text-align: center; background: #fafafa; }
        .summary-label { font-size: 9px; font-weight: bold; color: #666; text-transform: uppercase; margin-bottom: 5px; }
        .summary-value { font-size: 14px; font-weight: bold; color: #000; }
        table.details { width: 100%; border-collapse: collapse; }
        table.details th { background: #f3f3f3; border: 1px solid #ccc; padding: 8px; font-weight: bold; text-align: left; text-transform: uppercase; font-size: 9px; }
        table.details td { border: 1px solid #eee; padding: 8px; vertical-align: top; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    @include('partials.kop_surat')

    <div class="header">
        <h2 style="text-transform: uppercase; margin-bottom: 5px;">Laporan Penjualan Proyek</h2>
        <p style="font-size: 10px; color: #666;">Proyek: {{ $project->name }} | Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="summary-label">Total Unit Terjual</div>
                <div class="summary-value">{{ $sales->count() }} Unit</div>
            </td>
            <td>
                <div class="summary-label">Nilai Penjualan</div>
                <div class="summary-value">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Down Payment</div>
                <div class="summary-value" style="color: #10b981;">Rp {{ number_format($totalDownPayment, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="details">
        <thead>
            <tr>
                <th>Pembeli</th>
                <th>Unit</th>
                <th>Tanggal</th>
                <th class="text-right">Harga Jual</th>
                <th class="text-right">DP</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sales as $sale)
                <tr>
                    <td style="font-weight: bold;">{{ $sale->buyer_name }}</td>
                    <td>{{ $sale->unit->unit_name }} ({{ $sale->unit->unit_type }})</td>
                    <td>{{ $sale->sale_date->format('d/m/Y') }}</td>
                    <td class="text-right">Rp {{ number_format($sale->sale_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($sale->down_payment ?? 0, 0, ',', '.') }}</td>
                    <td class="text-center" style="font-weight: bold; color: {{ $sale->payment_status === 'paid' ? '#10b981' : ($sale->payment_status === 'partial' ? '#f59e0b' : '#ef4444') }};">
                        {{ ucfirst($sale->payment_status) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
