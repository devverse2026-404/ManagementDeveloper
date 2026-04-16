<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Project;
use App\Http\Controllers\BudgetController;

$p = Project::first();
BudgetController::applyPlanTemplate($p);
echo "Template applied.\n";

$over = $p->budgetItems()->where('category', 'C. Perencanaan')->where('item_name', 'Overhead')->first();
if ($over) {
    echo "Still overhead under C: id={$over->id}, cat={$over->category}, name={$over->item_name}\n";
} else {
    echo "No item 'Overhead' under C. Perencanaan\n";
}

$over2 = $p->budgetItems()->where('category', 'J. Overhead Cost')->where('item_name', 'Overhead')->first();
if ($over2) {
    echo "Found overhead under J: id={$over2->id}, cat={$over2->category}, name={$over2->item_name}\n";
}
