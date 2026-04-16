<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - {{ $project->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; margin: 1cm; }
        .header { text-align: center; margin-bottom: 20px; }
        .summary-grid { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .summary-grid td { width: 25%; padding: 15px; border: 1px solid #eee; text-align: center; background: #fafafa; }
        .summary-label { font-size: 9px; font-weight: bold; color: #666; text-transform: uppercase; margin-bottom: 5px; }
        .summary-value { font-size: 14px; font-weight: bold; color: #000; }
        table.details { width: 100%; border-collapse: collapse; }
        table.details th { background: #f3f3f3; border: 1px solid #ccc; padding: 8px; font-weight: bold; text-align: left; text-transform: uppercase; font-size: 9px; }
        table.details td { border: 1px solid #eee; padding: 8px; vertical-align: top; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .status { padding: 3px 6px; border-radius: 4px; font-size: 8px; font-weight: bold; }
    </style>
</head>
<body>
    @include('partials.kop_surat')

    <div class="header">
        <h2 style="text-transform: uppercase; margin-bottom: 5px;">Laporan Keuangan Proyek</h2>
        <p style="font-size: 10px; color: #666;">Proyek: {{ $project->name }} | Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="summary-label">Total Pemasukan</div>
                <div class="summary-value" style="color: #10b981;">Rp {{ number_format($totalCashIn, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Total Pengeluaran</div>
                <div class="summary-value" style="color: #ef4444;">Rp {{ number_format($totalCashOut, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Saldo</div>
                <div class="summary-value" style="color: #3b82f6;">Rp {{ number_format($balance, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Profit</div>
                <div class="summary-value" style="color: #f59e0b;">Rp {{ number_format($profit, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="details">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Tipe</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($finances as $finance)
                <tr>
                    <td>{{ $finance->transaction_date->format('d/m/Y') }}</td>
                    <td class="text-center">
                        {{ $finance->type === 'cash_in' ? 'Masuk' : 'Keluar' }}
                    </td>
                    <td>{{ ucfirst(str_replace('_', ' ', $finance->category)) }}</td>
                    <td>{{ $finance->description }}</td>
                    <td class="text-right" style="font-weight: bold; color: {{ $finance->type === 'cash_in' ? '#10b981' : '#ef4444' }};">
                        {{ $finance->type === 'cash_in' ? '+' : '-' }} {{ number_format($finance->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
