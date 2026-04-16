<?php

namespace App\Http\Controllers;

use App\Models\ProjectProgress;
use App\Models\Project;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function index(Project $project)
    {
        // Check access
        if (!auth()->user()->isSuperAdmin() && auth()->user()->company_id !== $project->company_id) {
            abort(403, 'Akses ditolak.');
        }

        // derived progress from budget items
        $budgetItems = $project->budgetItems()->get();

        // manual progress entries (still available but shown below)
        $manualProgress = ProjectProgress::where('project_id', $project->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('progress.index', compact('project', 'budgetItems', 'manualProgress'));
    }

    public function create(Project $project)
    {
        abort_unless(auth()->user()->isPegawai() && auth()->user()->company_id === $project->company_id, 403, 'Akses ditolak.');
        
        return view('progress.create', compact('project'));
    }

    public function store(Request $request, Project $project)
    {
        abort_unless(auth()->user()->isPegawai() && auth()->user()->company_id === $project->company_id, 403, 'Akses ditolak.');
        
        $validated = $request->validate([
            'phase' => 'required|string',
            'percentage' => 'required|integer|min:0|max:100',
            'description' => 'nullable|string',
            'target_date' => 'nullable|date',
            'status' => 'in:planning,in_progress,completed',
        ]);

        $validated['project_id'] = $project->id;
        $validated['updated_by'] = auth()->id();
        
        ProjectProgress::create($validated);

        return redirect()->route('progress.index', $project)->with('success', 'Progress created successfully');
    }

    public function show(ProjectProgress $progress)
    {
        return view('progress.show', compact('progress'));
    }

    public function edit(Project $project, ProjectProgress $progress)
    {
        abort_unless(auth()->user()->isPegawai() && auth()->user()->company_id === $project->company_id, 403, 'Akses ditolak.');
        return view('progress.edit', compact('project', 'progress'));
    }

    public function update(Request $request, Project $project, ProjectProgress $progress)
    {
        abort_unless(auth()->user()->isPegawai() && auth()->user()->company_id === $project->company_id, 403, 'Akses ditolak.');
        $validated = $request->validate([
            'phase' => 'required|string',
            'percentage' => 'required|integer|min:0|max:100',
            'description' => 'nullable|string',
            'target_date' => 'nullable|date',
            'actual_date' => 'nullable|date',
            'status' => 'in:planning,in_progress,completed',
        ]);

        $validated['updated_by'] = auth()->id();
        
        $progress->update($validated);
        return redirect()->route('progress.index', $project)->with('success', 'Progress updated successfully');
    }

    public function destroy(Project $project, ProjectProgress $progress)
    {
        abort_unless(auth()->user()->isPegawai() && auth()->user()->company_id === $project->company_id, 403, 'Akses ditolak.');
        $progress->delete();
        return redirect()->route('progress.index', $project)->with('success', 'Progress deleted successfully');
    }
}
