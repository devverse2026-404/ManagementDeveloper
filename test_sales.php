<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$project = App\Models\Project::find(1);
$sales = $project->projectSales()->orderBy('period')->get();

if ($sales->isEmpty()) {
    $periods = [
        ['period' => '2025-08-01', 'plan' => 1, 'actual' => 0],
        ['period' => '2025-09-01', 'plan' => 2, 'actual' => 0]
    ];
    $sales = collect($periods)->map(function ($item) {
        return (object) [
            'period' => \Carbon\Carbon::parse($item['period']),
            'plan_amount' => $item['plan'],
            'actual_amount' => $item['actual']
        ];
    });
}

// simulate blade json output
$labels = $sales->pluck('period')->map(fn($v) => $v->format('M-y'))->toArray();
$plan = $sales->pluck('plan_amount')->map(fn($v) => $v ?? 0)->toArray();

echo "Labels: " . json_encode($labels) . "\n";
echo "Plan: " . json_encode($plan) . "\n";
