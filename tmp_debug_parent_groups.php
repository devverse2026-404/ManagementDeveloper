<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use App\Models\Project;

$p = Project::first();
$items = $p->budgetItems()->get();
$temp = ['Harga Pokok Produksi' => [], 'Overhead Cost' => []];
foreach ($items as $item) {
    if (preg_match('/^[A-I]\./', $item->category)) {
        $temp['Harga Pokok Produksi'][] = $item;
    } else {
        $temp['Overhead Cost'][] = $item;
    }
}

foreach ($temp as $parent => $list) {
    echo "PARENT: $parent (" . count($list) . ")\n";
    $cats = collect($list)->groupBy('category');
    foreach ($cats as $cat => $items) {
        echo "  CATEGORY: $cat (" . count($items) . ")\n";
    }
}
