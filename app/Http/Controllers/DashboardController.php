<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Unit;
use App\Models\Sale;
use App\Models\Finance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get projects based on user role
        if ($user->isSuperAdmin()) {
            $projects = Project::with(['company', 'units'])->latest()->take(6)->get();
            $allProjects = Project::all();
        } else {
            $projects = Project::where('company_id', $user->company_id)
                ->with(['company', 'units'])
                ->latest()
                ->take(6)
                ->get();
            $allProjects = Project::where('company_id', $user->company_id)->get();
        }

        // Global statistics
        $totalProjects = $allProjects->count();
        $activeProjects = $allProjects->where('status', 'on_progress')->count();

        // Calculate total units across all projects
        $totalUnits = $allProjects->sum(function($project) {
            return $project->getTotalUnits();
        });

        $soldUnits = $allProjects->sum(function($project) {
            return $project->getSoldUnits();
        });

        // Calculate total revenue and profit
        $totalRevenue = $allProjects->sum(function($project) {
            return $project->finances()->where('type', 'cash_in')->sum('amount');
        });

        $totalProfit = $allProjects->sum(function($project) {
            $cashIn = $project->finances()->where('type', 'cash_in')->sum('amount');
            $cashOut = $project->finances()->where('type', 'cash_out')->sum('amount');
            return $cashIn - $cashOut;
        });

        // Recent activities (mock data for now - can be enhanced with real activity tracking)
        $recentActivities = [
            [
                'icon' => 'dollar-sign',
                'title' => 'Pembayaran Diterima',
                'description' => 'Pembayaran DP unit A-01 di ' . ($projects->first()->name ?? 'Proyek Utama'),
                'time' => '2 jam lalu'
            ],
            [
                'icon' => 'home',
                'title' => 'Unit Terjual',
                'description' => 'Unit B-05 berhasil terjual',
                'time' => '5 jam lalu'
            ],
            [
                'icon' => 'file-text',
                'title' => 'Laporan Dibuat',
                'description' => 'Laporan keuangan bulan ini telah dibuat',
                'time' => '1 hari lalu'
            ],
            [
                'icon' => 'wrench',
                'title' => 'Progress Konstruksi',
                'description' => 'Pembangunan fase 2 mencapai 75%',
                'time' => '2 hari lalu'
            ]
        ];

        return view('dashboard.index', compact(
            'projects',
            'totalProjects',
            'activeProjects',
            'totalUnits',
            'soldUnits',
            'totalRevenue',
            'totalProfit',
            'recentActivities'
        ));
    }
}
