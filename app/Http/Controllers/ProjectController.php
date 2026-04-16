<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->isSuperAdmin() || auth()->user()->isAdminOperator()) {
            if ($request->filled('company_id')) {
                $company = Company::findOrFail($request->company_id);

                if (auth()->user()->isAdminOperator() && auth()->user()->company_id !== $company->id) {
                    abort(403, 'Akses ditolak.');
                }

                $projects = Project::where('company_id', $company->id)->paginate(10);
                $companyName = $company->name;

                return view('projects.index', compact('projects', 'company', 'companyName'));
            }

            if (auth()->user()->isSuperAdmin()) {
                $companies = Company::paginate(15);
            } else {
                $companies = Company::where('id', auth()->user()->company_id)->paginate(15);
            }

            return view('projects.index', compact('companies'));
        }

        $projects = Project::where('company_id', auth()->user()->company_id)->paginate(10);

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isAdminOperator(), 403, 'Hanya Admin Operator yang dapat membuat proyek.');
        return view('projects.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isAdminOperator(), 403, 'Hanya Admin Operator yang dapat membuat proyek.');

        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'location' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'status' => 'in:planning,on_progress,completed',
            'land_price' => 'nullable|numeric',
            'construction_budget' => 'nullable|numeric',
            // plan fields
            'planned_units' => 'nullable|integer',
            'planned_sales' => 'nullable|integer',
            'planned_construction_budget' => 'nullable|numeric',
            'planned_marketing_budget' => 'nullable|numeric',
            'planned_revenue' => 'nullable|numeric',
            'planned_profit' => 'nullable|numeric',
        ]);

        $validated['company_id'] = auth()->user()->company_id;

        $project = Project::create($validated);
    

        return redirect('projects')->with('success', 'Project created successfully');
    }


    public function show(Request $request, Project $project)
    {
        if (!auth()->user()->isSuperAdmin() && auth()->user()->company_id !== $project->company_id) {
            abort(403, 'Akses ditolak.');
        }

        $availableYears = $project->projectSales()
            ->orderBy('period')
            ->pluck('period')
            ->map(fn ($date) => $date->format('Y'))
            ->unique()
            ->values();

        if ($availableYears->isEmpty()) {
            $availableYears = collect([now()->format('Y')]);
        }

        $selectedYear = $request->query('year', $availableYears->first());
        if (!$availableYears->contains($selectedYear)) {
            $selectedYear = $availableYears->first();
        }

        $projectSales = $project->projectSales()
            ->whereYear('period', $selectedYear)
            ->orderBy('period')
            ->get();

        if ($projectSales->isEmpty()) {
            $periods = [
                ['period' => $selectedYear . '-01-01', 'plan' => 4, 'actual' => 2],
                ['period' => $selectedYear . '-02-01', 'plan' => 5, 'actual' => 3],
                ['period' => $selectedYear . '-03-01', 'plan' => 6, 'actual' => 4],
                ['period' => $selectedYear . '-04-01', 'plan' => 6, 'actual' => 2],
                ['period' => $selectedYear . '-05-01', 'plan' => 4, 'actual' => 0],
                ['period' => $selectedYear . '-06-01', 'plan' => 4, 'actual' => 0],
                ['period' => $selectedYear . '-07-01', 'plan' => 3, 'actual' => 0],
                ['period' => $selectedYear . '-08-01', 'plan' => 1, 'actual' => 0],
                ['period' => $selectedYear . '-09-01', 'plan' => 2, 'actual' => 0],
                ['period' => $selectedYear . '-10-01', 'plan' => 3, 'actual' => 1],
                ['period' => $selectedYear . '-11-01', 'plan' => 3, 'actual' => 1],
                ['period' => $selectedYear . '-12-01', 'plan' => 3, 'actual' => 3],
            ];

            $projectSales = collect($periods)->map(function ($item) {
                return (object) [
                    'period' => \Carbon\Carbon::parse($item['period']),
                    'plan_amount' => $item['plan'],
                    'actual_amount' => $item['actual'],
                ];
            })->sortBy('period');
        }

        return view('projects.show', compact('project', 'projectSales', 'availableYears', 'selectedYear'));
    }

    public function edit(Project $project)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort_unless(auth()->user()->isAdminOperator(), 403, 'Hanya Admin Operator yang dapat mengedit proyek.');
            abort_if($project->company_id !== auth()->user()->company_id, 403);
        }
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort_unless(auth()->user()->isAdminOperator(), 403, 'Hanya Admin Operator yang dapat mengedit proyek.');
            abort_if($project->company_id !== auth()->user()->company_id, 403);
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'location' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'status' => 'in:planning,on_progress,completed',
            'land_price' => 'nullable|numeric',
            'construction_budget' => 'nullable|numeric',
            // plan fields
            'planned_units' => 'nullable|integer',
            'planned_sales' => 'nullable|integer',
            'planned_construction_budget' => 'nullable|numeric',
            'planned_marketing_budget' => 'nullable|numeric',
            'planned_revenue' => 'nullable|numeric',
            'planned_profit' => 'nullable|numeric',
        ]);

        $project->update($validated);
        return redirect('projects')->with('success', 'Project updated successfully');
    }

    public function destroy(Project $project)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort_unless(auth()->user()->isAdminOperator(), 403, 'Hanya Admin Operator yang dapat menghapus proyek.');
            abort_if($project->company_id !== auth()->user()->company_id, 403);
        }

        $project->delete();
        return redirect('projects')->with('success', 'Project deleted successfully');
    }
}
