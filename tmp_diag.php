<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ProjectBudgetItem;

$totals = ProjectBudgetItem::select('category', 'plan_total', 'actual_total')
    ->get()
    ->groupBy('category')
    ->map(fn($items) => [
        'plan' => $items->sum('plan_total'),
        'actual' => $items->sum('actual_total'),
        'progress' => $items->sum('plan_total') > 0 ? ($items->sum('actual_total') / $items->sum('plan_total')) * 100 : 'N/A'
    ])->toArray();

file_put_contents('tmp_out.json', json_encode($totals, JSON_PRETTY_PRINT));
