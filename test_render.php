<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

auth()->login(App\Models\User::first());
$project = App\Models\Project::find(1);

$html = app('view')->make('reports.sales', [
    'project' => $project,
    'company' => $project->company,
    'sales' => collect([]),
    'totalSales' => 0,
    'totalDownPayment' => 0,
    'projectSales' => App\Models\ProjectSale::where('project_id', $project->id)->orderBy('period')->get()
])->render();

$scripts = substr($html, strpos($html, '<script>'));
file_put_contents('test_sales_output.html', $scripts);
echo "HTML rendered. Inspect test_sales_output.html\n";
