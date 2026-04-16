<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - {{ $project->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 0; color: #333; }
        .header p { margin: 5px 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 10px; text-align: left; border: 1px solid #ddd; }
        th { background-color: #f5f5f5; font-weight: bold; }
        .summary { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin: 30px 0; }
        .summary-box { padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .summary-box .label { font-size: 12px; color: #666; margin-bottom: 5px; }
        .summary-box .value { font-size: 20px; font-weight: bold; }
        .page-break { page-break-after: always; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN KEUANGAN PROYEK</h1>
        <p><strong>{{ $project->name }}</strong></p>
        <p>{{ $project->location }} | {{ now()->format('d M Y') }}</p>
    </div>

    <table>
        <tr>
            <th>Metrik</th>
            <th style="text-align: right;">Nilai</th>
        </tr>
        <tr>
            <td>Total Pendapatan (Cash In)</td>
            <td style="text-align: right;"><strong>Rp {{ number_format($cashInTotal, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Total Pengeluaran (Cash Out)</td>
            <td style="text-align: right;"><strong>Rp {{ number_format($cashOutTotal, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Total Saldo (Balance)</td>
            <td style="text-align: right;"><strong>Rp {{ number_format($saldoTotal, 0, ',', '.') }}</strong></td>
        </tr>
        <tr style="background-color: #f9f9f9;">
            <td><strong>PROFIT</strong></td>
            <td style="text-align: right;"><strong style="color: {{ $profit >= 0 ? 'green' : 'red' }};">Rp {{ number_format($profit, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    <p style="text-align: center; color: #999; margin-top: 50px; border-top: 1px solid #ddd; padding-top: 20px;">
        Laporan ini dibuat secara otomatis oleh Sistem Management Keuangan Proyek
    </p>
</body>
</html>
