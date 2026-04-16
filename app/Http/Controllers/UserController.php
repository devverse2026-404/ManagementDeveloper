<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        if (auth()->user()->isSuperAdmin()) {
            $query = User::with(['company', 'project']);
        } else {
            $query = User::where('company_id', auth()->user()->company_id)
                ->with(['company', 'project']);
        }

        if ($search) {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($companyQuery) use ($search) {
                        $companyQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('project', function ($projectQuery) use ($search) {
                        $projectQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $users = $query->paginate(15)->withQueryString();

        return view('users.index', compact('users', 'search'));
    }

    public function create()
    {
        if (auth()->user()->isSuperAdmin()) {
            $projects = Project::all();
            $companies = Company::all();
        } else {
            $projects = Project::where('company_id', auth()->user()->company_id)->get();
            $companies = Company::where('id', auth()->user()->company_id)->get();
        }

        return view('users.create', compact('projects', 'companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|in:super_admin,admin_operator,pegawai',
            'company' => 'nullable|string',
            'project' => 'nullable|string',
            'is_active' => 'nullable',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = false;
        $validated['email_verified_at'] = null;
        $validated['email_verification_code'] = null;
        $validated['email_verification_expires_at'] = null;

        // Handle company - find or create if not exists
        $validated['company_id'] = null;
        if (!empty($validated['company'])) {
            $company = Company::where('name', trim($validated['company']))->first();
            if (!$company) {
                // Create new company if not found
                $company = Company::create([
                    'name' => trim($validated['company']),
                    'created_by' => auth()->id(),
                ]);
            }
            $validated['company_id'] = $company->id;
        }

        // Handle project - find if exists
        $validated['project_id'] = null;
        if (!empty($validated['project'])) {
            $project = Project::where('name', trim($validated['project']))->first();
            if ($project) {
                $validated['project_id'] = $project->id;
            }
        }

        // Remove the temporary fields before saving
        unset($validated['company'], $validated['project']);

        $user = User::create($validated);

        $verificationUrl = URL::temporarySignedRoute(
            'register.verify.link',
            now()->addHours(2),
            ['user' => $user->id]
        );

        try {
            $user->notify(new \App\Notifications\EmailVerificationCode($verificationUrl));
            $message = 'User created successfully. Email verifikasi telah dikirim ke email pengguna.';
        } catch (\Throwable $e) {
            \Log::error('Verification email failed: ' . $e->getMessage());
            $message = 'User created successfully, tetapi verifikasi email gagal dikirim. Gunakan tautan verifikasi fallback di bawah atau periksa storage/logs/laravel.log.';
            if (config('app.debug')) {
                $message .= ' Gunakan tautan ini: ' . $verificationUrl;
            }
        }

        return redirect('users')
            ->with('success', $message)
            ->with('manual_verification_url', $verificationUrl);
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        if (!auth()->user()->isSuperAdmin() && $user->company_id !== auth()->user()->company_id) {
            abort(403);
        }

        if (auth()->user()->isSuperAdmin()) {
            $projects = Project::all();
            $companies = Company::all();
        } else {
            $projects = Project::where('company_id', auth()->user()->company_id)->get();
            $companies = Company::where('id', auth()->user()->company_id)->get();
        }

        return view('users.edit', compact('user', 'projects', 'companies'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],
            'role' => 'required|in:super_admin,admin_operator,pegawai',
            'company' => 'nullable|string',
            'project' => 'nullable|string',
            'is_active' => 'nullable',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $validated['is_active'] = $request->boolean('is_active');
        $emailChanged = $validated['email'] !== $user->email;

        if ($emailChanged) {
            $validated['email_verified_at'] = null;
            $validated['email_verification_code'] = null;
            $validated['email_verification_expires_at'] = null;
        }

        // Handle company - find or create if not exists
        $validated['company_id'] = null;
        if (!empty($validated['company'])) {
            $company = Company::where('name', trim($validated['company']))->first();
            if (!$company) {
                // Create new company if not found
                $company = Company::create([
                    'name' => trim($validated['company']),
                    'created_by' => auth()->id(),
                ]);
            }
            $validated['company_id'] = $company->id;
        }

        // Handle project - find if exists
        $validated['project_id'] = null;
        if (!empty($validated['project'])) {
            $project = Project::where('name', trim($validated['project']))->first();
            if ($project) {
                $validated['project_id'] = $project->id;
            }
        }

        unset($validated['company'], $validated['project']);

        $user->update($validated);

        if ($emailChanged) {
            $verificationUrl = URL::temporarySignedRoute(
                'register.verify.link',
                now()->addHours(2),
                ['user' => $user->id]
            );

            try {
                $user->notify(new \App\Notifications\EmailVerificationCode($verificationUrl));
                return redirect('users')->with('success', 'Email pengguna berhasil diperbarui dan verifikasi email dikirim ke alamat baru.');
            } catch (\Throwable $e) {
                \Log::error('Verification email resend failed: ' . $e->getMessage());
                $message = 'Email pengguna berhasil diperbarui, tetapi verifikasi email gagal dikirim. Gunakan tautan verifikasi fallback di bawah.';
                if (config('app.debug')) {
                    $message .= ' Gunakan tautan ini: ' . $verificationUrl;
                }

                return redirect('users')
                    ->with('success', $message)
                    ->with('manual_verification_url', $verificationUrl);
            }
        }

        return redirect('users')->with('success', 'User updated successfully');
    }

    public function approve(User $user)
    {
        $user->update(['is_active' => true]);
        return back()->with('success', 'User berhasil diaktifkan.');
    }

    public function destroy(User $user)
    {
        // Prevent deleting current user
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot delete your own account');
        }

        $user->delete();
        return redirect('users')->with('success', 'User deleted successfully');
    }
}

