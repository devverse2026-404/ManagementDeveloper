<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Management Dashboard</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; margin: 0; }

        /* ===== ANIMATED BACKGROUND ===== */
        .bg-scene { position: fixed; inset: 0; background: #050a18; overflow: hidden; z-index: 0; }

        /* Floating Gradient Orbs */
        .orb {
            position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0;
            animation: orbFadeIn 2s ease forwards, orbFloat 20s ease-in-out infinite;
        }
        .orb-1 { width: 500px; height: 500px; background: radial-gradient(circle, rgba(16,185,129,0.25) 0%, transparent 70%); top: -10%; left: -10%; animation-delay: 0s, 0s; }
        .orb-2 { width: 600px; height: 600px; background: radial-gradient(circle, rgba(59,130,246,0.2) 0%, transparent 70%); bottom: -15%; right: -10%; animation-delay: 0.5s, 0.5s; }
        .orb-3 { width: 350px; height: 350px; background: radial-gradient(circle, rgba(139,92,246,0.15) 0%, transparent 70%); top: 50%; left: 60%; animation-delay: 1s, 1s; }

        @keyframes orbFadeIn { to { opacity: 1; } }
        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(30px, -40px) scale(1.05); }
            50% { transform: translate(-20px, 20px) scale(0.95); }
            75% { transform: translate(40px, 30px) scale(1.08); }
        }

        /* Floating Particles */
        .particles { position: absolute; inset: 0; overflow: hidden; }
        .particle {
            position: absolute; width: 3px; height: 3px; border-radius: 50%;
            background: rgba(255,255,255,0.15);
            animation: particleRise linear infinite;
        }
        @keyframes particleRise {
            0% { transform: translateY(100vh) scale(0); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-10vh) scale(1); opacity: 0; }
        }

        /* Grid Pattern */
        .grid-bg {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(148,163,184,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148,163,184,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            animation: gridPulse 8s ease-in-out infinite;
        }
        @keyframes gridPulse { 0%, 100% { opacity: 0.5; } 50% { opacity: 1; } }

        /* ===== REGISTER CARD ===== */
        .register-card {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(24px) saturate(150%);
            border: 1px solid rgba(51, 65, 85, 0.4);
            border-radius: 2.5rem;
            box-shadow: 0 25px 80px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.05);
            opacity: 0; transform: translateY(40px) scale(0.95);
            animation: cardSlideIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.3s forwards;
        }
        @keyframes cardSlideIn { to { opacity: 1; transform: translateY(0) scale(1); } }

        .register-card::before {
            content: ''; position: absolute; inset: -1px; border-radius: 2.5rem; padding: 1px;
            background: linear-gradient(135deg, rgba(16,185,129,0.3), transparent 40%, transparent 60%, rgba(59,130,246,0.3));
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: exclude; -webkit-mask-composite: xor;
            animation: shimmerRotate 6s linear infinite;
        }
        @keyframes shimmerRotate {
            0% { background: linear-gradient(0deg, rgba(16,185,129,0.4), transparent 40%, transparent 60%, rgba(59,130,246,0.4)); }
            25% { background: linear-gradient(90deg, rgba(59,130,246,0.4), transparent 40%, transparent 60%, rgba(139,92,246,0.4)); }
            50% { background: linear-gradient(180deg, rgba(139,92,246,0.4), transparent 40%, transparent 60%, rgba(16,185,129,0.4)); }
            75% { background: linear-gradient(270deg, rgba(16,185,129,0.4), transparent 40%, transparent 60%, rgba(59,130,246,0.4)); }
            100% { background: linear-gradient(360deg, rgba(16,185,129,0.4), transparent 40%, transparent 60%, rgba(59,130,246,0.4)); }
        }

        /* ===== STAGGERED ANIMATIONS ===== */
        .anim-item { opacity: 0; transform: translateY(20px); animation: fadeUp 0.6s ease forwards; }
        .anim-delay-1 { animation-delay: 0.6s; }
        .anim-delay-2 { animation-delay: 0.8s; }
        .anim-delay-3 { animation-delay: 1.0s; }
        .anim-delay-4 { animation-delay: 1.2s; }
        .anim-delay-5 { animation-delay: 1.4s; }
        .anim-delay-6 { animation-delay: 1.6s; }
        .anim-delay-7 { animation-delay: 1.8s; }
        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }

        /* ===== LOGO ANIMATION ===== */
        .logo-icon {
            animation: logoPulse 3s ease-in-out infinite, logoEntry 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) 0.5s both;
        }
        @keyframes logoPulse {
            0%, 100% { box-shadow: 0 0 30px rgba(16,185,129,0.3); }
            50% { box-shadow: 0 0 60px rgba(16,185,129,0.5), 0 0 100px rgba(16,185,129,0.15); }
        }
        @keyframes logoEntry {
            from { transform: scale(0) rotate(-180deg); opacity: 0; }
            to { transform: scale(1) rotate(0deg); opacity: 1; }
        }

        /* ===== FORM INPUTS ===== */
        .register-input {
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(51, 65, 85, 0.6);
            border-radius: 1rem;
            padding: 1rem 3rem 1rem 1.2rem;
            color: #f8fafc;
            width: 100%;
            font-size: 14px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .register-input:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.15), inset 0 0 20px rgba(16, 185, 129, 0.03);
            background: rgba(15, 23, 42, 0.7);
            transform: scale(1.02);
        }
        .register-input::placeholder { color: #475569; }

        .input-icon { transition: all 0.4s; }
        .register-input:focus ~ .input-icon { color: #10b981 !important; transform: translate(0,-50%) scale(1.15); }

        /* ===== SELECT ===== */
        .register-select {
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(51, 65, 85, 0.6);
            border-radius: 1rem;
            padding: 1rem 1.2rem;
            color: #f8fafc;
            width: 100%;
            font-size: 14px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .register-select:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.15), inset 0 0 20px rgba(16, 185, 129, 0.03);
            background: rgba(15, 23, 42, 0.7);
        }
        .register-select option {
            background: #1e293b;
            color: #f8fafc;
        }

        /* ===== BUTTON ===== */
        .register-btn {
            position: relative; overflow: hidden;
            background: linear-gradient(135deg, #059669, #10b981, #34d399);
            background-size: 200% 200%;
            animation: gradientShift 4s ease infinite;
            transition: all 0.4s;
        }
        .register-btn:hover { transform: translateY(-2px); box-shadow: 0 15px 40px rgba(16,185,129,0.35); }
        .register-btn:active { transform: scale(0.98); }
        .register-btn::after {
            content: ''; position: absolute; top: 50%; left: 50%;
            width: 0; height: 0; border-radius: 50%;
            background: rgba(255,255,255,0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        .register-btn:hover::after { width: 400px; height: 400px; }
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ===== LINK ===== */
        .register-link {
            color: #10b981;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        .register-link:hover { color: #34d399; }

        /* ===== SCANNING LINE ===== */
        .scan-line {
            position: absolute; top: 0; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(16,185,129,0.4), transparent);
            animation: scanDown 4s ease-in-out infinite;
        }
        @keyframes scanDown { 0% { top: 0; opacity: 0; } 10% { opacity: 1; } 90% { opacity: 1; } 100% { top: 100%; opacity: 0; } }

        /* ===== FOOTER ===== */
        .footer-text { opacity: 0; animation: fadeUp 0.6s ease 2.2s forwards; }

        /* ===== SCROLLABLE ===== */
        .max-h-96 { max-height: 24rem; overflow-y: auto; }
    </style>
</head>
<body class="text-slate-200 min-h-screen flex items-center justify-center p-4 sm:p-6 relative overflow-hidden">

    <!-- Animated Background Scene -->
    <div class="bg-scene">
        <div class="grid-bg"></div>
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
        <div class="particles" id="particles"></div>
    </div>

    <!-- Register Container -->
    <div class="w-full max-w-md relative z-10">
        <div class="register-card relative p-8 sm:p-10">
            <!-- Scanning Line -->
            <div class="scan-line"></div>

            <!-- Logo -->
            <div class="anim-item anim-delay-1 flex flex-col items-center gap-4 mb-8">
                <div class="logo-icon w-16 h-16 bg-emerald-500 rounded-2xl flex items-center justify-center">
                    <i data-lucide="user-plus" class="text-white w-8 h-8" style="color:#fff!important;"></i>
                </div>
                <div class="text-center">
                    <h1 class="text-2xl font-black tracking-tighter uppercase leading-tight text-white italic">Daftar Akun</h1>
                    <p class="text-[10px] text-slate-500 font-bold tracking-[0.4em] uppercase mt-1">
                        Operator Management System
                    </p>
                </div>
            </div>

            <!-- Error -->
            @if ($errors->any())
                <div class="anim-item anim-delay-2 bg-rose-500/10 border border-rose-500/20 p-4 rounded-2xl mb-6 max-h-32 overflow-y-auto">
                    @foreach ($errors->all() as $error)
                        <p class="text-[10px] font-black text-rose-500 uppercase italic tracking-wider flex items-center gap-2 mb-1">
                            <i data-lucide="alert-triangle" class="w-3 h-3 flex-shrink-0"></i> {{ $error }}
                        </p>
                    @endforeach
                </div>
            @endif

            <!-- Success -->
            @if (session('success'))
                <div class="anim-item anim-delay-2 bg-emerald-500/10 border border-emerald-500/20 p-4 rounded-2xl mb-6">
                    <p class="text-[10px] font-black text-emerald-500 uppercase italic tracking-wider flex items-center gap-2">
                        <i data-lucide="check-circle" class="w-3 h-3"></i> {{ session('success') }}
                    </p>
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}" class="space-y-3 max-h-96 overflow-y-auto">
                @csrf

                <div class="anim-item anim-delay-2 space-y-2">
                    <label for="name" class="text-[10px] font-black text-slate-500 uppercase tracking-widest px-2 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="register-input" placeholder="John Doe">
                        <i data-lucide="user" class="input-icon absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-600"></i>
                    </div>
                </div>

                <div class="anim-item anim-delay-3 space-y-2">
                    <label for="email" class="text-[10px] font-black text-slate-500 uppercase tracking-widest px-2 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span>
                        Email Pengguna
                    </label>
                    <div class="relative">
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required class="register-input" placeholder="user@company.com">
                        <i data-lucide="mail" class="input-icon absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-600"></i>
                    </div>
                </div>

                <div class="anim-item anim-delay-4 space-y-2">
                    <label for="company_id" class="text-[10px] font-black text-slate-500 uppercase tracking-widest px-2 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-purple-500 rounded-full animate-pulse"></span>
                        Perusahaan
                    </label>
                    <select id="company_id" name="company_id" required class="register-select">
                        <option value="">-- Pilih Perusahaan --</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <input type="hidden" name="role" value="admin_operator">
                <div class="anim-item anim-delay-5 space-y-2">
                    <div class="text-[10px] font-black text-slate-500 uppercase tracking-widest px-2 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                        Role Pengguna
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-800/40 border border-slate-700/50 text-slate-200 text-sm">
                        <strong>Admin Operator</strong> (Akun akan disetujui oleh Super Admin)
                    </div>
                </div>

                <div class="anim-item anim-delay-6 space-y-2">
                    <label for="phone" class="text-[10px] font-black text-slate-500 uppercase tracking-widest px-2 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-cyan-500 rounded-full animate-pulse"></span>
                        Nomor Telepon
                    </label>
                    <div class="relative">
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="register-input" placeholder="+62 812 3456 7890">
                        <i data-lucide="phone" class="input-icon absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-600"></i>
                    </div>
                </div>

                <div class="anim-item anim-delay-7 space-y-2">
                    <label for="position" class="text-[10px] font-black text-slate-500 uppercase tracking-widest px-2 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-pink-500 rounded-full animate-pulse"></span>
                        Posisi/Jabatan
                    </label>
                    <div class="relative">
                        <input type="text" id="position" name="position" value="{{ old('position') }}" class="register-input" placeholder="Project Manager">
                        <i data-lucide="briefcase" class="input-icon absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-600"></i>
                    </div>
                </div>

                <div class="anim-item anim-delay-2 space-y-2 pt-2">
                    <label for="password" class="text-[10px] font-black text-slate-500 uppercase tracking-widest px-2 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
                        Password
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required class="register-input" placeholder="••••••••">
                        <i data-lucide="lock" class="input-icon absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-600"></i>
                    </div>
                </div>

                <div class="anim-item anim-delay-3 space-y-2">
                    <label for="password_confirmation" class="text-[10px] font-black text-slate-500 uppercase tracking-widest px-2 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full animate-pulse"></span>
                        Konfirmasi Password
                    </label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" required class="register-input" placeholder="••••••••">
                        <i data-lucide="shield-check" class="input-icon absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-600"></i>
                    </div>
                </div>

                <div class="anim-item anim-delay-4 pt-6">
                    <button type="submit" class="register-btn w-full text-white py-4 rounded-2xl font-black italic text-sm uppercase tracking-[0.2em] flex items-center justify-center gap-3 z-10 relative" style="color:#fff!important;">
                        <i data-lucide="user-plus" class="w-5 h-5"></i>
                        Daftar Akun
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </form>

            <!-- Link ke Login -->
            <div class="anim-item anim-delay-5 mt-6 pt-6 border-t border-slate-800/50 text-center">
                <p class="text-[10px] text-slate-500 font-bold tracking-widest uppercase italic">
                    Sudah punya akun? <a href="{{ route('login') }}" class="register-link">Masuk di sini</a>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <p class="footer-text text-center text-[9px] text-slate-600 font-bold mt-8 tracking-widest uppercase italic">
            © 2026 Management System — High Fidelity Terminal
        </p>
    </div>

    <script>
        // Generate floating particles
        (function() {
            var container = document.getElementById('particles');
            var count = 35;
            for (var i = 0; i < count; i++) {
                var p = document.createElement('div');
                p.className = 'particle';
                p.style.left = Math.random() * 100 + '%';
                p.style.animationDuration = (8 + Math.random() * 15) + 's';
                p.style.animationDelay = (Math.random() * 10) + 's';
                p.style.width = p.style.height = (2 + Math.random() * 3) + 'px';
                var colors = ['rgba(16,185,129,0.3)', 'rgba(59,130,246,0.3)', 'rgba(139,92,246,0.25)', 'rgba(255,255,255,0.12)'];
                p.style.background = colors[Math.floor(Math.random() * colors.length)];
                container.appendChild(p);
            }
        })();

        lucide.createIcons();
    </script>
</body>
</html>
