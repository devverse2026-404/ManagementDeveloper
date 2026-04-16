<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use App\Models\Project;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FinanceController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Employee tidak boleh lihat daftar histori transaksi
        if ($user->isEmployee()) {
            return redirect()->route('dashboard.index')->with('info', 'Sebagai pegawai, Anda dapat menginput transaksi melalui menu yang tersedia.');
        }

        // Check if project_id is provided in URL parameter
        $projectId = request('project_id');
        if ($projectId) {
            $project = Project::find($projectId);
            // Verify user has access to this project
            if (!$project || (!$user->isSuperAdmin() && $project->company_id !== $user->company_id)) {
                abort(403, 'Akses ditolak.');
            }
        } else {
            // Default project selection
            if ($user->isSuperAdmin()) {
                $project = Project::first();
            } else {
                $project = $user->project ?: Project::where('company_id', $user->company_id)->first();
            }
        }

        if (!$project) {
            return view('finances.index', ['finances' => collect(), 'project' => null]);
        }

        $finances = Finance::where('project_id', $project->id)
            ->whereHas('createdBy', function ($query) {
                $query->whereIn('role', ['super_admin', 'admin_operator']);
            })
            ->with('createdBy')
            ->paginate(20);

        return view('finances.index', compact('finances', 'project'));
    }

    public function create()
    {
        $user = auth()->user();
        
        // Check if project_id is provided in URL parameter
        $projectId = request('project_id');
        if ($projectId) {
            $project = Project::find($projectId);
            // Verify user has access to this project
            if (!$project || (!$user->isSuperAdmin() && $project->company_id !== $user->company_id)) {
                abort(403, 'Akses ditolak.');
            }
        } else {
            // Fallback to default project selection
            if ($user->isSuperAdmin()) {
                $project = Project::first();
            } else {
                $project = $user->project ?: Project::where('company_id', $user->company_id)->first();
            }
        }

        if (!$project) {
            return redirect()->route('projects.index')->with('error', 'Silakan buat proyek terlebih dahulu.');
        }
        
        $categories = [
            'cash_in' => Category::where('tipe', 'cash_in')->pluck('nama_kategori', 'nama_kategori'),
            'cash_out' => Category::where('tipe', 'cash_out')->pluck('nama_kategori', 'nama_kategori')
        ];
        
        $defaultType = request('type'); // Get type from URL parameter
        
        return view('finances.create', compact('project', 'categories', 'defaultType'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Check if project_id is provided in request
        $projectId = $request->input('project_id');
        if ($projectId) {
            $project = Project::find($projectId);
            // Verify user has access to this project
            if (!$project || (!$user->isSuperAdmin() && $project->company_id !== $user->company_id)) {
                abort(403, 'Akses ditolak.');
            }
        } else {
            // Fallback to default project selection
            if ($user->isSuperAdmin()) {
                $project = Project::first();
            } else {
                $project = $user->project ?: Project::where('company_id', $user->company_id)->first();
            }
        }

        if (!$project) {
            abort(404, 'Proyek tidak ditemukan.');
        }
        
        $validated = $request->validate([
            'type' => 'required|in:cash_in,cash_out',
            'invoice_code' => 'nullable|string|max:50',
            'category' => 'required|string',
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'payment_method' => 'nullable|string',
            'notes' => 'nullable|string',
            'receipt_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['project_id'] = $project->id;
        $validated['created_by'] = auth()->id();
        
        // Handle file upload
        if ($request->hasFile('receipt_image')) {
            $path = $request->file('receipt_image')->store('receipts', 'public');
            $validated['receipt_image'] = $path;
        }
        
        Finance::create($validated);

        // Redirect back to project page if project_id was provided, otherwise to finances index
        if ($request->input('project_id')) {
            return redirect()->route('projects.show', $project)->with('success', 'Transaksi berhasil ditambahkan');
        }
        
        return redirect('finances')->with('success', 'Finance record created successfully');
    }

    public function show(Finance $finance)
    {
        return view('finances.show', compact('finance'));
    }

    public function receipt(Finance $finance)
    {
        $user = auth()->user();
        if (! $user->isSuperAdmin() && $finance->project->company_id !== $user->company_id) {
            abort(403);
        }

        if (! $finance->receipt_image || ! Storage::disk('public')->exists($finance->receipt_image)) {
            abort(404);
        }

        return response()->file(Storage::disk('public')->path($finance->receipt_image));
    }

    public function edit(Finance $finance)
    {
        $categories = [
            'cash_in' => Category::where('tipe', 'cash_in')->pluck('nama_kategori', 'nama_kategori'),
            'cash_out' => Category::where('tipe', 'cash_out')->pluck('nama_kategori', 'nama_kategori')
        ];
        
        return view('finances.edit', compact('finance', 'categories'));
    }

    public function update(Request $request, Finance $finance)
    {
        $validated = $request->validate([
            'invoice_code' => 'nullable|string|max:50',
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'payment_method' => 'nullable|string',
            'notes' => 'nullable|string',
            'receipt_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('receipt_image')) {
            // Delete old image if exists
            if ($finance->receipt_image && file_exists(storage_path('app/public/' . $finance->receipt_image))) {
                unlink(storage_path('app/public/' . $finance->receipt_image));
            }

            $path = $request->file('receipt_image')->store('receipts', 'public');
            $validated['receipt_image'] = $path;
        }

        $finance->update($validated);
        return redirect('finances')->with('success', 'Finance record updated successfully');
    }

    public function destroy(Finance $finance)
    {
        $finance->delete();
        return redirect('finances')->with('success', 'Finance record deleted successfully');
    }

    public function byCategory($category)
    {
        $user = auth()->user();
        
        // Check if project_id is provided in URL parameter
        $projectId = request('project_id');
        if ($projectId) {
            $project = Project::find($projectId);
            // Verify user has access to this project
            if (!$project || (!$user->isSuperAdmin() && $project->company_id !== $user->company_id)) {
                abort(403, 'Akses ditolak.');
            }
        } else {
            // Default project selection
            if ($user->isSuperAdmin()) {
                $project = Project::first();
            } else {
                $project = $user->project ?: Project::where('company_id', $user->company_id)->first();
            }
        }

        if (!$project) {
            abort(404, 'Proyek tidak ditemukan.');
        }
        
        $finances = Finance::where('project_id', $project->id)
            ->where('category', $category)
            ->paginate(20);
        
        return view('finances.by-category', compact('finances', 'project', 'category'));
    }

    public function import(Request $request)
    {
        // TODO: Implement Excel import
        return redirect('finances')->with('info', 'Import feature coming soon');
    }
}
