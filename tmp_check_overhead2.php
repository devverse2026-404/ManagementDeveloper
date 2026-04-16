<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Project;
use App\Models\ProjectBudgetItem;

$p = Project::first();
$items = ProjectBudgetItem::where('project_id', $p->id)
    ->where('category', 'C. Perencanaan')
    ->where('item_name', 'Overhead')
    ->get();

echo "items count: " . $items->count() . "\n";
foreach ($items as $i) {
    echo "id={$i->id} cat={$i->category} name={$i->item_name}\n";
}
