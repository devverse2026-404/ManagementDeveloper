<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if (!$user->email_verified_at && !$user->isSuperAdmin()) {
                Auth::logout();
                return redirect('login')->with('error', 'Email Anda belum terverifikasi. Silakan periksa email untuk kode verifikasi dan masukkan kode tersebut.');
            }
            
            // Check if user is active/approved
            if (!$user->is_active && !$user->isSuperAdmin()) {
                Auth::logout();
                return redirect('login')->with('error', 'Akun Anda belum disetujui oleh Super Admin. Silakan coba beberapa saat lagi atau hubungi administrator.');
            }

            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('login');
    }
}
