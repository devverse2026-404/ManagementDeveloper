<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Management Dashboard</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; margin: 0; background: #0f172a; color: #f8fafc; }
        .page { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; background: radial-gradient(circle at top left, rgba(16,185,129,0.2), transparent 35%), radial-gradient(circle at bottom right, rgba(59,130,246,0.15), transparent 28%), #020617; }
        .card { width: 100%; max-width: 520px; background: rgba(15,23,42,0.85); border: 1px solid rgba(148,163,184,0.12); border-radius: 2rem; box-shadow: 0 40px 90px rgba(0,0,0,0.45); padding: 32px; }
        .input { width: 100%; padding: 1rem 1.2rem; border-radius: 1rem; border: 1px solid rgba(148,163,184,0.16); background: rgba(15,23,42,0.75); color: #e2e8f0; }
        .input:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 4px rgba(16,185,129,0.1); }
        .button { width: 100%; padding: 1rem; border-radius: 1rem; border: none; color: white; font-weight: 700; background: linear-gradient(135deg, #10b981, #3b82f6); cursor: pointer; }
        .button:hover { opacity: 0.95; }
        .alert { border-radius: 1rem; padding: 1rem 1.2rem; margin-bottom: 1rem; }
        .alert-success { background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.25); }
        .alert-error { background: rgba(244,63,94,0.12); border: 1px solid rgba(244,63,94,0.25); }
        .link { color: #60a5fa; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="page">
        <div class="card">
            <div class="mb-8">
                <h1 class="text-3xl font-black mb-3">Verifikasi Email</h1>
                <p class="text-slate-400">Kami telah mengirimkan email verifikasi. Silakan buka email Anda dan klik tombol verifikasi untuk mengaktifkan akun.</p>
                @if(session('verification_email'))
                    <p class="text-sm text-slate-500 mt-2">Verifikasi dikirim ke <strong>{{ session('verification_email') }}</strong>.</p>
                @endif
            </div>

            @if(session('success'))
                <div class="alert alert-success mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error mb-4">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-6 rounded-2xl border border-slate-700/30 bg-slate-900/40 p-6">
                <p class="text-sm text-slate-300 leading-relaxed">
                    Kami telah mengirimkan email verifikasi ke alamat yang Anda daftarkan. Silakan buka email tersebut dan klik tombol verifikasi untuk mengaktifkan akun.
                </p>
                <p class="text-sm text-slate-400 mt-4">
                    Jika Anda tidak menerima email, periksa folder spam atau klik tombol di bawah untuk mengirim ulang email verifikasi.
                </p>
            </div>

            @if(session('manual_verification_url'))
                <div class="mb-6 rounded-2xl border border-slate-700/30 bg-slate-900/40 p-6">
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Jika email belum tiba, Anda dapat menggunakan tautan fallback berikut untuk memverifikasi akun:
                    </p>
                    <p class="text-sm text-sky-400 break-all mt-4">
                        <a href="{{ session('manual_verification_url') }}" class="link">{{ session('manual_verification_url') }}</a>
                    </p>
                </div>
            @endif

            <form method="POST" action="{{ route('register.resend-code') }}" class="mt-6 text-center">
                @csrf
                <input type="hidden" name="email" value="{{ old('email', session('verification_email')) }}">
                <button type="submit" class="text-sm text-sky-400 hover:text-sky-200 link">Kirim ulang email verifikasi</button>
            </form>

            <div class="mt-8 text-sm text-slate-400">
                Sudah menerima email? <a href="{{ route('login') }}" class="link">Masuk</a>
            </div>
        </div>
    </div>
</body>
</html>
