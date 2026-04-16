<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Plan vs Actual Proyek - {{ $project->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; margin: 1cm; }
        .header { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; text-transform: uppercase; font-size: 9px; }
        .plan { color: #059669; font-weight: bold; }
        .actual { color: #2563eb; font-weight: bold; }
        .progress { text-align: center; }
        .progress-bar { width: 100%; height: 8px; background: #e5e7eb; border-radius: 4px; margin: 2px 0; }
        .progress-fill { height: 8px; background: #10b981; border-radius: 4px; }
        .category { font-weight: bold; background-color: #f9fafb; }
    </style>
</head>
<body>
    @include('partials.kop_surat')

    <div class="header">
        <h2 style="text-transform: uppercase; margin-bottom: 5px;">Laporan Plan vs Actual Proyek</h2>
        <p style="font-size: 9px; color: #666;">Proyek: {{ $project->name }} | Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 15%;">Category</th>
                <th style="width: 15%;">Sub Category</th>
                <th style="width: 20%;">Item Name</th>
                <th style="width: 10%; text-align: right;">Plan Qty</th>
                <th style="width: 12%; text-align: right;">Plan Total</th>
                <th style="width: 10%; text-align: right;">Actual Qty</th>
                <th style="width: 12%; text-align: right;">Actual Total</th>
                <th style="width: 6%; text-align: center;">Progress</th>
            </tr>
        </thead>
        <tbody>
            @php
                $currentCategory = '';
            @endphp
            @foreach ($budgetItems as $item)
                @if ($currentCategory !== $item->category)
                    <tr class="category">
                        <td colspan="8" style="font-weight: bold; background-color: #f3f4f6; text-transform: uppercase; font-size: 11px;">{{ $item->category }}</td>
                    </tr>
                    @php $currentCategory = $item->category; @endphp
                @endif
                <tr>
                    <td></td>
                    <td>{{ $item->sub_category }}</td>
                    <td>{{ $item->item_name }}</td>
                    <td style="text-align: right;">{{ number_format($item->plan_qty, 2) }} {{ $item->plan_unit }}</td>
                    <td style="text-align: right;" class="plan">Rp {{ number_format($item->plan_total, 0, ',', '.') }}</td>
                    <td style="text-align: right;">{{ number_format($item->actual_qty, 2) }} {{ $item->actual_unit }}</td>
                    <td style="text-align: right;" class="actual">Rp {{ number_format($item->actual_total, 0, ',', '.') }}</td>
                    @php
                        if (method_exists($item, 'getProgressPercentage')) {
                            $progress = $item->getProgressPercentage();
                        } elseif (isset($item->getProgressPercentage) && is_callable($item->getProgressPercentage)) {
                            $progress = ($item->getProgressPercentage)();
                        } else {
                            $progress = $item->plan_total > 0 ? round(($item->actual_total / $item->plan_total) * 100, 2) : 0;
                        }
                    @endphp
                    <td class="progress">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ $progress }}%;"></div>
                        </div>
                        <div style="text-align: center; font-size: 8px; margin-top: 2px;">{{ $progress }}%</div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>