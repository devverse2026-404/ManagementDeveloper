<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Budget - {{ $project->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; margin: 1.5rem; }
        h1, h2, h3, h4 { margin: 0; }
        .header { margin-bottom: 1.5rem; }
        .header h1 { font-size: 18px; margin-bottom: 0.25rem; }
        .header .meta { font-size: 11px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 1.5rem; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; }
        th { background: #f3f3f3; font-weight: bold; text-align: left; }
        .section-title { margin-top: 1.2rem; margin-bottom: 0.4rem; font-size: 14px; font-weight: bold; }
        .category-title { margin-top: 1rem; margin-bottom: 0.25rem; font-size: 12px; font-weight: bold; }
        .summary { margin-top: 2rem; width: 100%; }
        .summary td { padding: 8px; }
        .summary .label { font-weight: bold; width: 35%; }
    </style>
</head>
<body>
    @include('partials.kop_surat')

    <div class="header">
        <h2 style="font-size: 14pt; text-align: center; text-transform: uppercase;">Laporan Anggaran Proyek</h2>
        <table style="width: 100%; border: none; margin-top: 10px;">
            <tr>
                <td style="border: none; padding: 2px; width: 15%;">Proyek</td>
                <td style="border: none; padding: 2px;">: {{ $project->name }}</td>
                <td style="border: none; padding: 2px; text-align: right; width: 30%;">Dicetak: {{ now()->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td style="border: none; padding: 2px;">Lokasi</td>
                <td style="border: none; padding: 2px;">: {{ $project->location }}</td>
                <td style="border: none; padding: 2px;"></td>
            </tr>
        </table>
    </div>

    @foreach ($parentGroups as $parent => $cats)
        <div class="section">
            <div class="section-title">{{ $parent }}</div>
            @foreach ($cats as $category => $items)
                <div>
                    <div class="category-title">{{ $category }}</div>
                    <table>
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th style="width:10%; text-align:right;">Plan Qty</th>
                                <th style="width:10%;">Unit</th>
                                <th style="width:15%; text-align:right;">Price</th>
                                <th style="width:15%; text-align:right;">Total Plan</th>
                                <th style="width:15%; text-align:right;">Total Actual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    @if($item->isSubHeader())
                                        <td colspan="6" style="background: #f9fafb; font-weight: bold; font-style: italic; color: #059669;">{{ $item->item_name }}</td>
                                    @else
                                        <td>{{ $item->item_name }}</td>
                                        <td style="text-align:right;">{{ number_format($item->plan_qty ?? 0, 2) }}</td>
                                        <td>{{ $item->plan_unit ?? '-' }}</td>
                                        <td style="text-align:right;">{{ number_format($item->plan_unit_price ?? 0, 0, ',', '.') }}</td>
                                        <td style="text-align:right;">{{ number_format($item->plan_total ?? 0, 0, ',', '.') }}</td>
                                        <td style="text-align:right;">{{ number_format($item->actual_total ?? 0, 0, ',', '.') }}</td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        </div>
    @endforeach

    <table class="summary">
        <tr>
            <td class="label">Total Plan</td>
            <td>Rp {{ number_format($totalPlan, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="label">Total Actual</td>
            <td>Rp {{ number_format($totalActual, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="label">Progress</td>
            <td>{{ $progress }}%</td>
        </tr>
    </table>
</body>
</html>
