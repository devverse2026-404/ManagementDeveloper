<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Project;
use App\Models\ProjectBudgetItem;

$p = Project::first();
echo "project={$p->id}\n";
$cnt = ProjectBudgetItem::where('project_id', $p->id)
    ->where('category', 'like', '%Overhead%')
    ->count();
echo "count_overhead={$cnt}\n";
$cats = ProjectBudgetItem::where('project_id', $p->id)
    ->select('category')
    ->distinct()
    ->get()
    ->pluck('category');
echo "categories:\n";
foreach ($cats as $c) {
    echo " - $c\n";
}
