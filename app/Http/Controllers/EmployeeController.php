<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Company;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        if (auth()->user()->isSuperAdmin()) {
            $query = Employee::with('company');
        } else {
            $query = Employee::where('company_id', auth()->user()->company_id)
                ->with('company');
        }

        if ($search) {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($companyQuery) use ($search) {
                        $companyQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $employees = $query->paginate(15)->withQueryString();

        return view('employees.index', compact('employees', 'search'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isAdminOperator() || auth()->user()->isSuperAdmin(), 403, 'Akses ditolak.');
        
        if (auth()->user()->isSuperAdmin()) {
            $companies = Company::all();
            $projects = Project::all();
        } else {
            $companies = Company::where('id', auth()->user()->company_id)->get();
            $projects = Project::where('company_id', auth()->user()->company_id)->get();
        }

        return view('employees.create', compact('companies', 'projects'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isAdminOperator() || auth()->user()->isSuperAdmin(), 403, 'Akses ditolak.');
        
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'project_id' => 'nullable|exists:projects,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees|unique:users',
            'phone' => 'nullable|string|max:20',
            'position' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'start_date' => 'nullable|date',
            'identification_number' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'status' => 'in:active,inactive,on_leave',
            'password' => 'required|string|min:8',
        ]);

        if (!auth()->user()->isSuperAdmin() && $validated['company_id'] != auth()->user()->company_id) {
            abort(403);
        }

        if (!empty($validated['project_id'])) {
            $project = Project::find($validated['project_id']);
            if ($project && $project->company_id != $validated['company_id']) {
                return back()->with('error', 'Proyek tidak sesuai dengan perusahaan.');
            }
        }

        // Create User account
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'pegawai',
            'company_id' => $validated['company_id'],
            'project_id' => $validated['project_id'] ?? null,
            'is_active' => true, // Auto-active when created by admin
        ]);

        $validated['user_id'] = $user->id;
        $validated['created_by'] = auth()->id();

        unset($validated['password']);

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function show(Employee $employee)
    {
        if (!auth()->user()->isSuperAdmin() && $employee->company_id !== auth()->user()->company_id) {
            abort(403);
        }

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        abort_unless(auth()->user()->isAdminOperator() || auth()->user()->isSuperAdmin(), 403, 'Akses ditolak.');
        
        if (!auth()->user()->isSuperAdmin() && $employee->company_id !== auth()->user()->company_id) {
            abort(403);
        }

        if (auth()->user()->isSuperAdmin()) {
            $companies = Company::all();
            $projects = Project::all();
        } else {
            $companies = Company::where('id', auth()->user()->company_id)->get();
            $projects = Project::where('company_id', auth()->user()->company_id)->get();
        }

        return view('employees.edit', compact('employee', 'companies', 'projects'));
    }

    public function update(Request $request, Employee $employee)
    {
        abort_unless(auth()->user()->isAdminOperator() || auth()->user()->isSuperAdmin(), 403, 'Akses ditolak.');
        
        if (!auth()->user()->isSuperAdmin() && $employee->company_id !== auth()->user()->company_id) {
            abort(403);
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'project_id' => 'nullable|exists:projects,id',
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'unique:employees,email,' . $employee->id,
                'unique:users,email,' . $employee->user_id,
            ],
            'phone' => 'nullable|string|max:20',
            'position' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'start_date' => 'nullable|date',
            'identification_number' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'status' => 'in:active,inactive,on_leave',
            'password' => 'nullable|string|min:8',
        ]);

        if (!auth()->user()->isSuperAdmin() && $validated['company_id'] != auth()->user()->company_id) {
            abort(403);
        }

        if (!empty($validated['project_id'])) {
            $project = Project::find($validated['project_id']);
            if ($project && $project->company_id != $validated['company_id']) {
                return back()->with('error', 'Proyek tidak sesuai dengan perusahaan.');
            }
        }

        // Update linked user if exists
        if ($employee->user_id) {
            $user = User::find($employee->user_id);
            if ($user) {
                $userUpdate = [
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'company_id' => $validated['company_id'],
                    'project_id' => $validated['project_id'] ?? null,
                ];
                if (!empty($validated['password'])) {
                    $userUpdate['password'] = Hash::make($validated['password']);
                }
                $user->update($userUpdate);
            }
        } else {
            // Create user if it didn't exist before but password is provided
            if (!empty($validated['password'])) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'pegawai',
                    'company_id' => $validated['company_id'],
                    'project_id' => $validated['project_id'] ?? null,
                    'is_active' => true,
                ]);
                $validated['user_id'] = $user->id;
            }
        }

        unset($validated['password']);
        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        abort_unless(auth()->user()->isAdminOperator() || auth()->user()->isSuperAdmin(), 403, 'Akses ditolak.');
        
        if (!auth()->user()->isSuperAdmin() && $employee->company_id !== auth()->user()->company_id) {
            abort(403);
        }

        // Delete linked user if exists
        if ($employee->user_id) {
            $user = User::find($employee->user_id);
            if ($user) {
                $user->delete();
            }
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Pegawai berhasil dihapus.');
    }
}
