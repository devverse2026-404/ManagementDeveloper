<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Finance;
use App\Models\Account;
use App\Models\Unit;
use Illuminate\Http\Request;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportFinanceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->isSuperAdmin()) {
            $projects = Project::all();
        } else {
            $projects = Project::where('company_id', $user->company_id)->get();
        }

        return view('reports.finance.index', compact('projects'));
    }

    public function summary(Project $project)
    {
        // Hitung Cash In
        $cashInData = Finance::where('project_id', $project->id)
            ->where('type', 'cash_in')
            ->selectRaw('category, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('category')
            ->get();

        $totalCashIn = Finance::where('project_id', $project->id)
            ->where('type', 'cash_in')
            ->sum('amount');

        // Hitung Cash Out
        $cashOutData = Finance::where('project_id', $project->id)
            ->where('type', 'cash_out')
            ->selectRaw('category, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('category')
            ->get();

        $totalCashOut = Finance::where('project_id', $project->id)
            ->where('type', 'cash_out')
            ->sum('amount');

        // Hitung Saldo
        $accounts = Account::where('project_id', $project->id)->get();
        $totalSaldo = $accounts->sum('saldo');

        // Hitung Unit
        $totalUnits = $project->getTotalUnits();
        $soldUnits = $project->getSoldUnits();
        $readyUnits = $project->getReadyStockUnits();
        $onProgressUnits = $project->getProgressUnits();

        // Hitung Profit
        $profit = $totalCashIn - $totalCashOut;
        $profitPerUnit = $totalUnits > 0 ? $profit / $totalUnits : 0;

        return view('reports.finance.summary', compact(
            'project',
            'cashInData',
            'totalCashIn',
            'cashOutData',
            'totalCashOut',
            'accounts',
            'totalSaldo',
            'totalUnits',
            'soldUnits',
            'readyUnits',
            'onProgressUnits',
            'profit',
            'profitPerUnit'
        ));
    }

    public function detailCashIn(Project $project)
    {
        $finances = Finance::where('project_id', $project->id)
            ->where('type', 'cash_in')
            ->whereHas('createdBy', function ($query) {
                $query->whereIn('role', ['super_admin', 'admin_operator']);
            })
            ->with('createdBy')
            ->get()
            ->groupBy('category');

        $totalCashIn = Finance::where('project_id', $project->id)
            ->where('type', 'cash_in')
            ->whereHas('createdBy', function ($query) {
                $query->whereIn('role', ['super_admin', 'admin_operator']);
            })
            ->sum('amount');

        return view('reports.finance.cash-in', compact('project', 'finances', 'totalCashIn'));
    }

    public function detailCashOut(Project $project)
    {
        $finances = Finance::where('project_id', $project->id)
            ->where('type', 'cash_out')
            ->whereHas('createdBy', function ($query) {
                $query->whereIn('role', ['super_admin', 'admin_operator']);
            })
            ->with('createdBy')
            ->get()
            ->groupBy('category');

        $totalCashOut = Finance::where('project_id', $project->id)
            ->where('type', 'cash_out')
            ->whereHas('createdBy', function ($query) {
                $query->whereIn('role', ['super_admin', 'admin_operator']);
            })
            ->sum('amount');

        return view('reports.finance.cash-out', compact('project', 'finances', 'totalCashOut'));
    }

    public function exportPdf(Project $project)
    {
        // Summary data untuk PDF
        $cashInTotal = Finance::where('project_id', $project->id)->where('type', 'cash_in')->sum('amount');
        $cashOutTotal = Finance::where('project_id', $project->id)->where('type', 'cash_out')->sum('amount');
        $accounts = Account::where('project_id', $project->id)->get();
        $saldoTotal = $accounts->sum('saldo');
        
        $profit = $cashInTotal - $cashOutTotal;

        // Render HTML dari blade view
        $html = view('reports.finance.pdf-export', compact('project', 'cashInTotal', 'cashOutTotal', 'saldoTotal', 'profit'))->render();

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Return PDF
        return $dompdf->stream('laporan-keuangan-' . $project->name . '.pdf');
    }
}
