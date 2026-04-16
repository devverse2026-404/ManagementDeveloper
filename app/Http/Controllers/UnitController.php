<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\Project;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class UnitController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->isSuperAdmin()) {
            $project = Project::first();
        } else {
            $project = $user->project ?: Project::where('company_id', $user->company_id)->first();
        }

        if (!$project) {
            return view('units.index', ['units' => collect(), 'project' => null]);
        }
        
        $units = Unit::where('project_id', $project->id)
            ->paginate(15);
        
        return view('units.index', compact('units', 'project'));
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->isSuperAdmin()) {
            $project = Project::first();
        } else {
            $project = $user->project ?: Project::where('company_id', $user->company_id)->first();
        }

        if (!$project) {
            return redirect()->route('projects.index')->with('error', 'Silakan buat proyek terlebih dahulu.');
        }

        return view('units.create', compact('project'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user->isSuperAdmin()) {
            $project = Project::first();
        } else {
            $project = $user->project ?: Project::where('company_id', $user->company_id)->first();
        }

        if (!$project) {
            abort(404, 'Proyek tidak ditemukan.');
        }
        
        $validated = $request->validate([
            'unit_name' => 'required|string',
            'unit_type' => 'required|string',
            'area' => 'required|numeric',
            'price' => 'required|numeric',
            'status' => 'in:available,reserved,sold,on_progress',
            'description' => 'nullable|string',
        ]);

        $validated['project_id'] = $project->id;
        Unit::create($validated);

        return redirect('units')->with('success', 'Unit created successfully');
    }

    public function show(Unit $unit)
    {
        return view('units.show', compact('unit'));
    }

    public function edit(Unit $unit)
    {
        $project = $unit->project;
        return view('units.edit', compact('unit', 'project'));
    }

    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'unit_name' => 'required|string',
            'unit_type' => 'required|string',
            'area' => 'required|numeric',
            'price' => 'required|numeric',
            'status' => 'in:available,reserved,sold,on_progress',
            'description' => 'nullable|string',
        ]);

        $unit->update($validated);
        return redirect('units')->with('success', 'Unit updated successfully');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();
        return redirect('units')->with('success', 'Unit deleted successfully');
    }

    public function importForm()
    {
        return view('units.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        $user = auth()->user();
        if ($user->isSuperAdmin()) {
            $project = Project::first();
        } else {
            $project = $user->project ?: Project::where('company_id', $user->company_id)->first();
        }

        if (!$project) {
            return back()->with('error', 'Proyek tidak ditemukan.');
        }

        try {
            $file = $request->file('file');
            $spreadsheet = IOFactory::load($file->getPathname());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            $imported = 0;
            $skipped = 0;

            foreach ($rows as $index => $row) {
                // Skip header row
                if ($index === 0) continue;

                $unitName = trim($row[0] ?? '');
                $unitType = trim($row[1] ?? '');

                // Skip empty rows
                if (empty($unitName) && empty($unitType)) continue;

                if (empty($unitName) || empty($unitType)) {
                    $skipped++;
                    continue;
                }

                $area = is_numeric($row[2] ?? null) ? (float) $row[2] : 0;
                $price = is_numeric($row[3] ?? null) ? (float) $row[3] : 0;
                $status = trim($row[4] ?? 'available');
                $description = trim($row[5] ?? '');

                // Validate status
                if (!in_array($status, ['available', 'reserved', 'sold', 'on_progress'])) {
                    $status = 'available';
                }

                Unit::create([
                    'project_id' => $project->id,
                    'unit_name' => $unitName,
                    'unit_type' => $unitType,
                    'area' => $area,
                    'price' => $price,
                    'status' => $status,
                    'description' => $description ?: null,
                ]);

                $imported++;
            }

            return redirect('units')->with('success', "Berhasil import $imported unit" . ($skipped > 0 ? " ($skipped baris dilewati)" : ''));
        } catch (\Exception $e) {
            return back()->with('error', 'Error importing file: ' . $e->getMessage());
        }
    }
}
