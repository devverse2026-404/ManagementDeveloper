<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectBudgetItem;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    /**
     * Returns a nested array of plan template items grouped by category.
     * These are the fixed descriptions that should exist in the application
     * so the admin only needs to fill in the numeric values.
     */
    public static function getPlanTemplateItems(): array
    {
        return [
            'A. Biaya Harga Dasar Lahan' => [
                'Pengukuran Lahan Tahap Awal',
                'Harga Dasar Pembelian Tanah',
                'Pekerjaan Land Clearing',
                'BPHTB',
                'Biaya Pelepasan Hak Jual Beli di Notaris',
                'Biaya Pendirian PT dan Pengurusan NIB',
                'Rekomendasi Dirjen Pengendalian',
            ],
            'B. Biaya Perijinan dan Legalitas' => [
                'Izin Peil Banjir',
                'UKL UPL + Ijin Lingkungan',
                'Andalalin Dishub',
                'Pengesahan Site Plan',
                'Izin Rekom Desa dan Camat',
                'Pengesahan IMB / PBG Induk',
                'Konsultan PBG',
                'Lahan Pemakaman',
                'IPPT / Pertek BPN',
                'Sertifikat Induk SHGB',
                'IPR',
                'Rekomendasi Damkar',
            ],
            'C. Perencanaan' => [
                'Jasa Perencana',
                'Operasional Proyek',
            ],
            'D. Biaya Prasarana' => [
                'Pintu Gerbang Utama',
                'Jembatan dan Taman',
                'Pembangunan Jalan Batu Obrog',
                'Pembangunan Jalan Sirtu',
                'Jalan Aspal',
                'Saluran Lingkungan',
                'Decker Jalan',
                'Lampu Jalan',
                'Sarana Ibadah',
                'Tempat Sampah',
                'Pagar Keliling',
            ],
            'E. Biaya Sarana' => [
                'Instalasi Listrik',
                'Sumur Bor dan Pompa',
                'Jalur PLN',
                'Pemecahan Sertifikat SHGB',
                'Pemecahan PBB Kavling',
            ],
            'F. Biaya Konstruksi Rumah' => [
                'Biaya konstruksi rumah Type 32/60',
            ],
            'G. Pajak Penjualan Rumah' => [
                'PPH Penjualan Unit',
                'PPN Penjualan Unit',
                'BPHTB Penjualan Unit',
                'Biaya Proses KPR',
                'Biaya AJB Notaris',
                'Biaya LPA',
                'Sertifikat Laik Fungsi',
            ],
            'H. Marketing' => [
                'Fee Marketing',
                'Brosur dan Ads',
                'Spanduk',
                'Banner',
                'Iklan',
                'Biaya Operasional Marketing',
            ],
            'I. Inventaris Kantor' => [
                'Meja dan Kursi',
                'Komputer dan Printer',
                'CCTV',
                'Kitchen',
            ],
            'J. Overhead Cost' => [
                // sub-judul / kelompok
                'Overhead',
                '1. OPERASIONAL KANTOR',
                'a. Alat Tulis Kantor',
                'b. Fotocopy Dokumen',
                'c. Ekspedisi',
                'd. Internet',
                'e. Listrik',
                'f. Sewa Kantor',
                'g. Rehab Kantor',
                'h. Rumah Tangga Kantor',
                'i. Iuran Pemeliharaan Lingkungan',
                'j. Website',

                '2. OPERASIONAL KENDARAAN',
                'a. Bahan Bakar',
                'b. Oli',
                'c. Service',

                '3. GAJI/HONORARIUM KARYAWAN/THR',
                'a. Direktur Utama',
                'b. Direktur Operasional',
                'c. Manager Operasional',
                'd. Administrasi & Keuangan',
                'e. Marketing Officer (3 orang)',
                'f. Office Boy',
            ],
        ];
    }

    /**
     * Helper that will insert template items into the project's budget table.
     * Can be called from other controllers without triggering a redirect.
     */
    public static function applyPlanTemplate(Project $project): void
    {
        $templates = self::getPlanTemplateItems();
        foreach ($templates as $category => $items) {
            foreach ($items as $itemName) {
                // If item already exists but under a different category, move it so it appears under the correct parent (e.g. "Overhead" should not be under "C. Perencanaan").
                $existing = ProjectBudgetItem::where('project_id', $project->id)
                    ->where('item_name', $itemName)
                    ->first();
                if ($existing && $existing->category !== $category) {
                    $existing->update(['category' => $category]);
                }

                ProjectBudgetItem::firstOrCreate(
                    [
                        'project_id' => $project->id,
                        'category' => $category,
                        'item_name' => $itemName,
                    ],
                    [
                        'plan_qty' => 0,
                        'plan_unit' => '',
                        'plan_unit_price' => 0,
                        'plan_total' => 0,
                    ]
                );
            }
        }
    }

    /**
     * Loads the template into an existing project and redirects back to the index.
     */
    public function loadPlanTemplate(Project $project)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->company_id === $project->company_id, 403, 'Akses ditolak.');
        abort_unless(auth()->user()->isPegawai() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin(), 403, 'Akses ditolak.');
        self::applyPlanTemplate($project);
        return redirect()->route('budget.index', $project)
            ->with('success', 'Template rencana anggaran berhasil dimuat.');
    }

    public function index(Project $project)
    {
        abort_unless(
            auth()->user()->isSuperAdmin() ||
            auth()->user()->isAdminOperator() ||
            auth()->user()->company_id === $project->company_id ||
            auth()->user()->isEmployee(),
            403,
            'Akses ditolak.'
        );
        $data = $this->prepareBudgetViewData($project);

        // pass optional tab flag (plan/actual)
        $tab = request('tab', 'plan');

        return view('budget.index', array_merge(['project' => $project, 'tab' => $tab], $data));
    }

    private function prepareBudgetViewData(Project $project): array
    {
        $budgetItems = $project->budgetItems()->get();

        // parent grouping: expenses starting with letters A-I belong to Harga Pokok Produksi,
        // everything else falls under Overhead Cost (e.g. any 'Overhead' written separately).
        $temp = ['Harga Pokok Produksi' => [], 'Overhead Cost' => []];
        foreach ($budgetItems as $item) {
            if (preg_match('/^[A-I]\./', $item->category)) {
                $temp['Harga Pokok Produksi'][] = $item;
            } else {
                $temp['Overhead Cost'][] = $item;
            }
        }

        $parentGroups = collect($temp)->map(function ($items) {
            return collect($items)->groupBy('category');
        });

        // Calculate per-parent totals (useful for summary rows)
        $parentTotals = $parentGroups->mapWithKeys(function ($cats, $parent) {
            $items = $cats->flatten(1);
            return [
                $parent => [
                    'plan_total' => $items->sum('plan_total'),
                    'actual_total' => $items->sum('actual_total'),
                ],
            ];
        });

        // Calculate totals
        $totalPlan = $budgetItems->sum('plan_total') ?? 0;
        $totalActual = $budgetItems->sum('actual_total') ?? 0;
        $progress = $totalPlan > 0 ? round(($totalActual / $totalPlan) * 100, 2) : 0;
        $totalCashIn = $project->getTotalCashIn();
        $totalCashOut = $project->getTotalCashOut();
        $profit = $project->getProfit();
        $balance = $project->getBalance();

        return compact(
            'budgetItems',
            'parentGroups',
            'parentTotals',
            'totalPlan',
            'totalActual',
            'progress',
            'totalCashIn',
            'totalCashOut',
            'profit',
            'balance'
        );
    }

    public function create(Project $project)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->company_id === $project->company_id, 403, 'Akses ditolak.');
        abort_unless(auth()->user()->isPegawai() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin(), 403, 'Akses ditolak.');
        // derive categories from template so they're always in sync
        $categories = array_keys(self::getPlanTemplateItems());

        return view('budget.create', compact('project', 'categories'));
    }

    public function store(Request $request, Project $project)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->company_id === $project->company_id, 403, 'Akses ditolak.');
        abort_unless(auth()->user()->isPegawai() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin(), 403, 'Akses ditolak.');
        $validated = $request->validate([
            'category' => 'required|string',
            'sub_category' => 'nullable|string',
            'item_name' => 'required|string',
            'plan_qty' => 'nullable|numeric',
            'plan_unit' => 'nullable|string',
            'plan_unit_price' => 'nullable|numeric',
            'plan_total' => 'nullable|numeric',
            'actual_qty' => 'nullable|numeric',
            'actual_unit' => 'nullable|string',
            'actual_unit_price' => 'nullable|numeric',
            'actual_total' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $validated['project_id'] = $project->id;

        // Zero out values if it's a sub-header marker
        if (preg_match('/^\d+\.\s/', $validated['item_name']) || $validated['item_name'] === 'Overhead') {
            $validated['plan_qty'] = 0;
            $validated['plan_unit_price'] = 0;
            $validated['plan_total'] = 0;
            $validated['actual_qty'] = 0;
            $validated['actual_unit_price'] = 0;
            $validated['actual_total'] = 0;
        }

        ProjectBudgetItem::create($validated);
        return redirect()->route('budget.index', $project)->with('success', 'Budget item added successfully');
    }

    /**
     * Export current project budget to PDF.
     */
    public function export(Project $project)
    {
        $data = $this->prepareBudgetViewData($project);
        $company = $project->company;
        $html = view('budget.pdf', array_merge(['project' => $project, 'company' => $company, 'pdf' => true], $data))->render();

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename = 'budget_project_'.$project->id.'.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }

    public function print(Project $project)
    {
        $data = $this->prepareBudgetViewData($project);
        $company = $project->company;
        return view('budget.print', array_merge(['project' => $project, 'company' => $company], $data));
    }

    public function edit(Project $project, ProjectBudgetItem $budgetItem)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->isAdminOperator() || auth()->user()->company_id === $project->company_id, 403, 'Akses ditolak.');
        abort_unless(auth()->user()->isPegawai() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin(), 403, 'Akses ditolak.');
        if ($budgetItem->project_id !== $project->id) abort(404);
        $categories = array_keys(self::getPlanTemplateItems());
        return view('budget.edit', compact('project', 'budgetItem', 'categories'));
    }

    /**
     * Shortcut entrypoint for the /plan route.  Automatically resolves the
     * project based on role and then shows the same index view.
     */
    public function plan()
    {
        $user = auth()->user();
        if ($user->isSuperAdmin()) {
            $project = Project::first();
        } else {
            $project = $user->project ?: Project::where('company_id', $user->company_id)->first();
        }
        
        if (! $project) {
            return redirect()->route('dashboard');
        }
        return $this->index($project);
    }

    /**
     * Shortcut entrypoint for the /actual route.  The view is identical to
     * index but we set a query parameter so the blade can focus on actual
     * columns (e.g. highlight them and show a header).  Financial records
     * remain accessible through the "Data Actual" button on the card row.
     */
    public function actual()
    {
        $user = auth()->user();
        if ($user->isSuperAdmin()) {
            $project = Project::first();
        } else {
            $project = $user->project ?: Project::where('company_id', $user->company_id)->first();
        }
        
        if (! $project) {
            return redirect()->route('dashboard');
        }
        // force the tab flag for the view
        request()->merge(['tab' => 'actual']);
        return $this->index($project);
    }

    public function update(Request $request, Project $project, ProjectBudgetItem $budgetItem)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->isAdminOperator() || auth()->user()->company_id === $project->company_id, 403, 'Akses ditolak.');
        abort_unless(auth()->user()->isPegawai() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin(), 403, 'Akses ditolak.');
        if ($budgetItem->project_id !== $project->id) abort(404);
        $validated = $request->validate([
            'category' => 'required|string',
            'item_name' => 'required|string',
            'plan_qty' => 'nullable|numeric',
            'plan_unit' => 'nullable|string',
            'plan_unit_price' => 'nullable|numeric',
            'plan_total' => 'nullable|numeric',
            'actual_qty' => 'nullable|numeric',
            'actual_unit' => 'nullable|string',
            'actual_unit_price' => 'nullable|numeric',
            'actual_total' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        // Zero out values if it's a sub-header marker
        if (preg_match('/^\d+\.\s/', $validated['item_name']) || $validated['item_name'] === 'Overhead') {
            $validated['plan_qty'] = 0;
            $validated['plan_unit_price'] = 0;
            $validated['plan_total'] = 0;
            $validated['actual_qty'] = 0;
            $validated['actual_unit_price'] = 0;
            $validated['actual_total'] = 0;
        }

        $budgetItem->update($validated);

        return redirect()->route('budget.index', $project)->with('success', 'Budget item updated successfully');
    }

    public function destroy(Project $project, ProjectBudgetItem $budgetItem)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->company_id === $project->company_id, 403, 'Akses ditolak.');
        abort_unless(auth()->user()->isPegawai() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin(), 403, 'Akses ditolak.');
        if ($budgetItem->project_id !== $project->id) abort(404);
        $budgetItem->delete();
        return redirect()->route('budget.index', $project)->with('success', 'Budget item deleted successfully');
    }

}
