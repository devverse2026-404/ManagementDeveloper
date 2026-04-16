<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rules\Password;

class RegistrationController extends Controller
{
    /**
     * Show the registration form
     */
    public function showRegister()
    {
        $companies = Company::all();
        return view('auth.register', compact('companies'));
    }

    /**
     * Handle the registration
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'company_id' => ['required', 'exists:companies,id'],
        ]);

        // Create user as Admin Operator with is_active = false until email verification
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin_operator',
            'company_id' => $validated['company_id'],
            'is_active' => false,
            'email_verified_at' => null,
        ]);

        $verificationUrl = URL::temporarySignedRoute(
            'register.verify.link',
            now()->addHours(2),
            ['user' => $user->id]
        );

        try {
            $user->notify(new \App\Notifications\EmailVerificationCode($verificationUrl));
            $message = 'Email verifikasi sudah dikirim. Silakan buka email untuk klik tombol verifikasi.';
        } catch (\Throwable $e) {
            \Log::error('Verification email failed: ' . $e->getMessage());
            $message = 'Akun berhasil dibuat, tetapi email verifikasi gagal dikirim. Silakan gunakan tautan verifikasi fallback di bawah.';
            if (config('app.debug')) {
                $message .= ' Gunakan tautan ini: ' . $verificationUrl;
            }
        }

        return redirect()->route('register.verify')
            ->with('success', $message)
            ->with('verification_email', $user->email)
            ->with('manual_verification_url', $verificationUrl);
    }

    public function showVerification()
    {
        return view('auth.verify-email');
    }

    public function verify(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'exists:users,email'],
            'verification_code' => ['required', 'string', 'size:6'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !$user->email_verification_code) {
            return back()->withInput()->with('error', 'Email atau kode verifikasi tidak valid.');
        }

        if ($user->email_verified_at) {
            return redirect('login')->with('success', 'Email sudah diverifikasi. Silakan masuk.');
        }

        if ($user->email_verification_code !== $validated['verification_code']) {
            return back()->withInput()->with('error', 'Kode verifikasi tidak cocok.');
        }

        if ($user->email_verification_expires_at && now()->greaterThan($user->email_verification_expires_at)) {
            return back()->withInput()->with('error', 'Kode verifikasi sudah kedaluwarsa. Silakan kirim ulang kode verifikasi.');
        }

        $user->email_verified_at = now();
        $user->email_verification_code = null;
        $user->email_verification_expires_at = null;
        $user->is_active = true;
        $user->save();

        return redirect('login')->with('success', 'Email Anda berhasil diverifikasi dan akun diaktifkan. Silakan masuk.');
    }

    public function verifyLink(Request $request, User $user)
    {
        if (! $request->hasValidSignature()) {
            return redirect('register.verify')->with('error', 'Tautan verifikasi tidak valid atau sudah kedaluwarsa.');
        }

        if ($user->email_verified_at) {
            return redirect('login')->with('success', 'Email sudah diverifikasi. Silakan masuk.');
        }

        $user->email_verified_at = now();
        $user->email_verification_code = null;
        $user->email_verification_expires_at = null;
        $user->is_active = true;
        $user->save();

        return redirect('login')->with('success', 'Email Anda berhasil diverifikasi dan akun diaktifkan. Silakan masuk.');
    }

    public function resendVerificationCode(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'exists:users,email'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return back()->withInput()->with('error', 'Email tidak ditemukan.');
        }

        if ($user->email_verified_at) {
            return redirect('login')->with('success', 'Email sudah diverifikasi. Silakan masuk.');
        }

        $verificationUrl = URL::temporarySignedRoute(
            'register.verify.link',
            now()->addHours(2),
            ['user' => $user->id]
        );

        try {
            $user->notify(new \App\Notifications\EmailVerificationCode($verificationUrl));
            return back()->with('success', 'Email verifikasi baru telah dikirim ke email Anda.');
        } catch (\Throwable $e) {
            \Log::error('Verification email resend failed: ' . $e->getMessage());

            return back()
                ->with('error', 'Email verifikasi gagal dikirim. Silakan gunakan tautan fallback di bawah.')
                ->with('manual_verification_url', $verificationUrl);
        }
    }
}
