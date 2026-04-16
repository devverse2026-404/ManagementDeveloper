<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectSale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProjectSaleController extends Controller
{
    public function store(Request $request, Project $project)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->company_id === $project->company_id, 403);

        $user = auth()->user();

        $validated = $request->validate([
            'period' => ['required', 'date_format:Y-m'],
            'plan_amount' => ['nullable', 'integer', 'min:0'],
            'actual_amount' => ['nullable', 'integer', 'min:0'],
        ]);

        if (!$user->isSuperAdmin() && !$user->isAdminOperator() && !$user->isPegawai()) {
            abort(403);
        }

        if ($user->isPegawai() && $request->filled('plan_amount')) {
            return back()->withInput()->with('error', 'Pegawai tidak dapat memasukkan nilai target penjualan.');
        }

        if (!$request->filled('actual_amount') && !$request->filled('plan_amount')) {
            return back()->withInput()->with('error', 'Silakan isi nilai target atau realisasi minimal satu.');
        }

        $period = Carbon::createFromFormat('Y-m', $validated['period'])->startOfMonth();

        $projectSale = ProjectSale::firstOrNew([
            'project_id' => $project->id,
            'period' => $period->format('Y-m-d'),
        ]);

        if ($user->isSuperAdmin() || $user->isAdminOperator()) {
            if ($request->filled('plan_amount')) {
                $projectSale->plan_amount = $validated['plan_amount'];
            }
            if ($request->filled('actual_amount')) {
                $projectSale->actual_amount = $validated['actual_amount'];
            }
        } else {
            if ($request->filled('actual_amount')) {
                $projectSale->actual_amount = $validated['actual_amount'];
            }
        }

        $projectSale->project_id = $project->id;
        $projectSale->created_by = $user->id;
        $projectSale->save();

        return back()->with('success', 'Data sales berhasil disimpan.');
    }

    public function edit(Project $project, ProjectSale $projectSale)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->company_id === $project->company_id, 403);
        abort_if($projectSale->project_id !== $project->id, 404);

        return view('projects.sales.edit', compact('project', 'projectSale'));
    }

    public function update(Request $request, Project $project, ProjectSale $projectSale)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->company_id === $project->company_id, 403);
        abort_if($projectSale->project_id !== $project->id, 404);

        $user = auth()->user();

        $validated = $request->validate([
            'period' => ['required', 'date_format:Y-m'],
            'plan_amount' => ['nullable', 'integer', 'min:0'],
            'actual_amount' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($user->isPegawai() && $request->filled('plan_amount')) {
            return back()->withInput()->with('error', 'Pegawai tidak dapat mengubah target penjualan.');
        }

        if (!$request->filled('actual_amount') && !$request->filled('plan_amount')) {
            return back()->withInput()->with('error', 'Silakan isi nilai target atau realisasi minimal satu.');
        }

        $period = Carbon::createFromFormat('Y-m', $validated['period'])->startOfMonth();
        $projectSale->period = $period->format('Y-m-d');

        if ($user->isSuperAdmin() || $user->isAdminOperator()) {
            if ($request->filled('plan_amount')) {
                $projectSale->plan_amount = $validated['plan_amount'];
            }
            if ($request->filled('actual_amount')) {
                $projectSale->actual_amount = $validated['actual_amount'];
            }
        } else {
            if ($request->filled('actual_amount')) {
                $projectSale->actual_amount = $validated['actual_amount'];
            }
        }

        $projectSale->save();

        return redirect()->route('projects.show', ['project' => $project->id, 'year' => $period->format('Y')])->with('success', 'Data sales berhasil diperbarui.');
    }

    public function destroy(Project $project, ProjectSale $projectSale)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->company_id === $project->company_id, 403);
        abort_if($projectSale->project_id !== $project->id, 404);

        $projectSale->delete();

        return back()->with('success', 'Data sales berhasil dihapus.');
    }
}
