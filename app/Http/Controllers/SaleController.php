<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Unit;
use App\Models\Project;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SaleController extends Controller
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
            return view('sales.index', ['sales' => collect(), 'project' => null]);
        }
        
        $sales = Sale::where('project_id', $project->id)
            ->with('unit')
            ->paginate(15);
        
        return view('sales.index', compact('sales', 'project'));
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
        $units = Unit::where('project_id', $project->id)
            ->where('status', '!=', 'sold')
            ->get();
        
        return view('sales.create', compact('project', 'units'));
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
            'unit_id' => 'required|exists:units,id',
            'buyer_name' => 'required|string',
            'buyer_phone' => 'nullable|string',
            'buyer_email' => 'nullable|email',
            'sale_date' => 'required|date',
            'sale_price' => 'required|numeric',
            'down_payment' => 'nullable|numeric',
            'payment_status' => 'in:not_paid,partial,paid',
            'notes' => 'nullable|string',
        ]);

        $validated['project_id'] = $project->id;
        
        $sale = Sale::create($validated);
        
        // Update unit status to sold
        $sale->unit->update(['status' => 'sold']);

        return redirect('sales')->with('success', 'Sale recorded successfully');
    }

    public function show(Sale $sale)
    {
        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $project = $sale->project;
        $units = Unit::where('project_id', $project->id)->get();
        
        return view('sales.edit', compact('sale', 'project', 'units'));
    }

    public function update(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'buyer_name' => 'required|string',
            'buyer_phone' => 'nullable|string',
            'buyer_email' => 'nullable|email',
            'sale_date' => 'required|date',
            'sale_price' => 'required|numeric',
            'down_payment' => 'nullable|numeric',
            'payment_status' => 'in:not_paid,partial,paid',
            'notes' => 'nullable|string',
        ]);

        $sale->update($validated);
        return redirect('sales')->with('success', 'Sale updated successfully');
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();
        return redirect('sales')->with('success', 'Sale deleted successfully');
    }

    public function importForm()
    {
        return view('sales.import');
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
                if ($index === 0) continue;

                $unitName = trim($row[0] ?? '');
                $buyerName = trim($row[1] ?? '');

                if (empty($unitName) && empty($buyerName)) continue;

                if (empty($buyerName)) {
                    $skipped++;
                    continue;
                }

                // Find unit by name
                $unit = Unit::where('project_id', $project->id)
                    ->where('unit_name', 'like', '%' . $unitName . '%')
                    ->first();

                if (!$unit) {
                    $skipped++;
                    continue;
                }

                $saleDate = trim($row[4] ?? now()->format('Y-m-d'));
                $salePrice = is_numeric($row[5] ?? null) ? (float) $row[5] : 0;
                $downPayment = is_numeric($row[6] ?? null) ? (float) $row[6] : 0;
                $paymentStatus = trim($row[7] ?? 'unpaid');
                $notes = trim($row[8] ?? '');

                if (!in_array($paymentStatus, ['unpaid', 'partial', 'paid'])) {
                    $paymentStatus = 'unpaid';
                }

                Sale::create([
                    'project_id' => $project->id,
                    'unit_id' => $unit->id,
                    'buyer_name' => $buyerName,
                    'buyer_phone' => trim($row[2] ?? '') ?: null,
                    'buyer_email' => trim($row[3] ?? '') ?: null,
                    'sale_date' => $saleDate,
                    'sale_price' => $salePrice,
                    'down_payment' => $downPayment,
                    'payment_status' => $paymentStatus,
                    'notes' => $notes ?: null,
                ]);

                // Mark unit as sold
                $unit->update(['status' => 'sold']);

                $imported++;
            }

            return redirect('sales')->with('success', "Berhasil import $imported penjualan" . ($skipped > 0 ? " ($skipped baris dilewati)" : ''));
        } catch (\Exception $e) {
            return back()->with('error', 'Error importing file: ' . $e->getMessage());
        }
    }
}

