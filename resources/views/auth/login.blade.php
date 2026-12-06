<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name', 'Arsiparis') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at 12% 18%, rgba(37, 99, 235, 0.32), transparent 42%),
                radial-gradient(circle at 88% 82%, rgba(14, 165, 233, 0.24), transparent 45%),
                linear-gradient(145deg, #09132b 0%, #142850 50%, #0b1530 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            overflow-x: hidden;
        }

        /* Subtle Dot Grid */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 28px 28px;
            pointer-events: none;
        }

        /* Soft Ambient Orbs */
        .bg-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(70px);
            opacity: 0.35;
            pointer-events: none;
            animation: orbFloat 10s ease-in-out infinite alternate;
        }

        .bg-orb-1 {
            width: 340px;
            height: 340px;
            background: #2563eb;
            top: -80px;
            left: -80px;
        }

        .bg-orb-2 {
            width: 300px;
            height: 300px;
            background: #0ea5e9;
            bottom: -90px;
            right: -60px;
            animation-delay: 2s;
        }

        @keyframes orbFloat {
            from { transform: translate(0, 0) scale(1); }
            to { transform: translate(24px, -20px) scale(1.08); }
        }

        @keyframes shellEnter {
            from {
                opacity: 0;
                transform: translateY(22px) scale(0.985);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1060px;
            animation: shellEnter 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .login-wrapper {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 30px 75px rgba(2, 6, 23, 0.52);
            border: 1px solid rgba(255, 255, 255, 0.14);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.08fr 0.92fr;
            min-height: 620px;
        }

        /* Left Branding Panel */
        .login-branding {
            background:
                radial-gradient(circle at 100% 0%, rgba(56, 189, 248, 0.25), transparent 50%),
                linear-gradient(155deg, #1e3c72 0%, #1d4ed8 58%, #1e40af 100%);
            padding: 3.25rem 3rem;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-branding::after {
            content: '';
            position: absolute;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.1);
            bottom: -140px;
            right: -120px;
            pointer-events: none;
        }

        .brand-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.45rem;
        }

        .brand-title {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: 0.6px;
            margin: 0;
            line-height: 1.1;
        }

        .brand-tagline {
            font-size: 0.72rem;
            opacity: 0.8;
            letter-spacing: 0.3px;
        }

        .brand-pill {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            white-space: nowrap;
        }

        .brand-hero {
            position: relative;
            z-index: 1;
            margin: 2rem 0 1.75rem;
        }

        .brand-hero h2 {
            font-size: 1.85rem;
            font-weight: 800;
            line-height: 1.28;
            letter-spacing: -0.4px;
            margin-bottom: 0.75rem;
        }

        .brand-hero p {
            font-size: 0.92rem;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.84);
            margin: 0;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            position: relative;
            z-index: 1;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 14px;
            padding: 0.95rem 1rem;
            backdrop-filter: blur(8px);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease;
        }

        .feature-card:hover {
            transform: translateY(-3px);
            background: rgba(255, 255, 255, 0.16);
        }

        .feature-card i {
            font-size: 1.15rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.18);
            margin-bottom: 0.55rem;
        }

        .feature-card h6 {
            font-size: 0.84rem;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .feature-card small {
            font-size: 0.74rem;
            color: rgba(255, 255, 255, 0.78);
            line-height: 1.4;
            display: block;
        }

        .brand-footer {
            margin-top: 1.75rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            font-size: 0.76rem;
            color: rgba(255, 255, 255, 0.76);
            position: relative;
            z-index: 1;
        }

        /* Right Login Form Panel */
        .login-form-section {
            padding: 3.25rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .mobile-brand {
            display: none;
            align-items: center;
            gap: 10px;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .mobile-brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .portal-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #1d4ed8;
            background: rgba(37, 99, 235, 0.1);
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 0.85rem;
        }

        .form-header {
            margin-bottom: 1.75rem;
        }

        .form-header h2 {
            font-size: 1.75rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.4px;
            margin-bottom: 0.4rem;
        }

        .form-header p {
            color: #64748b;
            font-size: 0.9rem;
            margin: 0;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.45rem;
            font-size: 0.85rem;
            display: block;
        }

        .input-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-box .input-icon {
            position: absolute;
            left: 15px;
            color: #94a3b8;
            font-size: 1.05rem;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .input-box .form-control {
            height: 48px;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            padding: 0.65rem 2.85rem 0.65rem 2.75rem;
            font-size: 0.92rem;
            color: #0f172a;
            background: #f8fafc;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .input-box .form-control:focus {
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .input-box:focus-within .input-icon {
            color: #2563eb;
        }

        .input-box .form-control.is-invalid {
            border-color: #dc2626;
            background: #fef2f2;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            background: transparent;
            border: none;
            color: #94a3b8;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .password-toggle:hover {
            color: #2563eb;
            background: rgba(37, 99, 235, 0.08);
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
        }

        .form-check-input {
            width: 17px;
            height: 17px;
            border-radius: 5px;
            border-color: #cbd5e1;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .form-check-label {
            color: #475569;
            cursor: pointer;
            margin-left: 4px;
        }

        .forgot-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .forgot-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        /* Primary Login Button (matching JRA shimmer style) */
        .btn-login {
            width: 100%;
            height: 50px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            border-radius: 12px;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 22px rgba(37, 99, 235, 0.28);
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1),
                        box-shadow 0.25s ease;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 65%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            transform: skewX(-20deg);
            transition: left 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }

        .btn-login:hover::before {
            left: 140%;
        }

        .btn-login:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(37, 99, 235, 0.38);
        }

        .btn-login:active {
            transform: scale(0.985);
        }

        .btn-login .btn-arrow {
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .btn-login:hover .btn-arrow {
            transform: translateX(4px);
        }

        .btn-login.loading {
            pointer-events: none;
            opacity: 0.9;
        }

        .btn-login.loading .btn-content {
            opacity: 0;
        }

        .btn-login.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2.5px solid rgba(255, 255, 255, 0.35);
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 0.75s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .login-alert {
            border-radius: 12px;
            border: 1px solid transparent;
            padding: 0.85rem 1rem;
            margin-bottom: 1.25rem;
            font-size: 0.86rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .login-alert-danger {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .login-alert-success {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }

        .security-note {
            margin-top: 1.75rem;
            padding: 0.85rem 1rem;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.78rem;
            color: #64748b;
        }

        .security-note i {
            color: #2563eb;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        @media (max-width: 960px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 480px;
                margin: 0 auto;
                min-height: auto;
            }

            .login-branding {
                display: none;
            }

            .mobile-brand {
                display: flex;
            }

            .login-form-section {
                padding: 2.25rem 1.75rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .bg-orb,
            .login-container {
                animation: none;
            }
            .feature-card,
            .btn-login,
            .btn-login::before,
            .btn-login .btn-arrow {
                transition: none;
            }
        }
    </style>
</head>
<body>
    <div class="bg-orb bg-orb-1" aria-hidden="true"></div>
    <div class="bg-orb bg-orb-2" aria-hidden="true"></div>

    <div class="login-container">
        <div class="login-wrapper">
            <!-- Left Branding Panel -->
            <div class="login-branding">
                <div>
                    <div class="brand-top">
                        <div class="brand-logo">
                            <div class="brand-logo-icon">
                                <i class="bi bi-folder2-open"></i>
                            </div>
                            <div>
                                <h1 class="brand-title">ARSIPARIS</h1>
                                <span class="brand-tagline">Sistem Arsip & Persuratan</span>
                            </div>
                        </div>
                        <span class="brand-pill"><i class="bi bi-patch-check me-1"></i>ANRI / SRIKANDI</span>
                    </div>

                    <div class="brand-hero">
                        <h2>Kelola Arsip & Persuratan Lebih Cepat, Aman, dan Terstruktur.</h2>
                        <p>Platform manajemen naskah dinas elektronik dengan verifikasi berjenjang, Jadwal Retensi Arsip (JRA), dan penyimpanan berkas privat.</p>
                    </div>

                    <div class="feature-grid">
                        <div class="feature-card">
                            <i class="bi bi-envelope-paper"></i>
                            <h6>Surat Masuk & Keluar</h6>
                            <small>Penomoran otomatis & verifikasi berjenjang</small>
                        </div>
                        <div class="feature-card">
                            <i class="bi bi-diagram-3"></i>
                            <h6>Disposisi Digital</h6>
                            <small>Instruksi pimpinan & tracking status real-time</small>
                        </div>
                        <div class="feature-card">
                            <i class="bi bi-hourglass-split"></i>
                            <h6>Klasifikasi & JRA</h6>
                            <small>Monitoring retensi & Berita Acara penyusutan</small>
                        </div>
                        <div class="feature-card">
                            <i class="bi bi-shield-lock"></i>
                            <h6>Keamanan Berlapis</h6>
                            <small>Storage privat, RBAC & log audit immutable</small>
                        </div>
                    </div>
                </div>

                <div class="brand-footer">
                    &copy; {{ date('Y') }} Arsiparis &bull; Developed by: Izra Rafif Rabbani | 231011401731
                </div>
            </div>

            <!-- Right Login Form Panel -->
            <div class="login-form-section">
                <div class="mobile-brand">
                    <div class="mobile-brand-icon">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark">ARSIPARIS</div>
                        <small class="text-muted">Sistem Arsip & Persuratan</small>
                    </div>
                </div>

                <div>
                    <span class="portal-badge">
                        <i class="bi bi-key-fill"></i> Portal Masuk
                    </span>
                </div>

                <div class="form-header">
                    <h2>Selamat Datang</h2>
                    <p>Masuk menggunakan akun instansi Anda untuk melanjutkan.</p>
                </div>

                @if(session('status'))
                    <div class="login-alert login-alert-success">
                        <i class="bi bi-check-circle-fill mt-1"></i>
                        <div>{{ session('status') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="login-alert login-alert-danger">
                        <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                        <div>
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf

                    <div class="form-group">
                        <label for="email" class="form-label">Alamat Email</label>
                        <div class="input-box">
                            <i class="bi bi-envelope input-icon"></i>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="nama@instansi.go.id">
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <div class="input-box">
                            <i class="bi bi-lock input-icon"></i>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi Anda">
                            <button type="button" class="password-toggle" id="togglePassword" aria-label="Tampilkan atau sembunyikan kata sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="remember-forgot">
                        <div class="form-check">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="remember_me"
                                name="remember"
                                {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember_me">
                                Ingat saya
                            </label>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-login">
                        <span class="btn-content d-inline-flex align-items-center gap-2">
                            <span>Masuk ke Sistem</span>
                            <i class="bi bi-arrow-right btn-arrow"></i>
                        </span>
                    </button>
                </form>

                <div class="security-note">
                    <i class="bi bi-shield-check"></i>
                    <span>Akses terbatas — pembuatan & pengelolaan akun dilakukan oleh Administrator melalui Manajemen User.</span>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const toggleIcon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function() {
            const isPassword = password.getAttribute('type') === 'password';
            password.setAttribute('type', isPassword ? 'text' : 'password');
            toggleIcon.classList.toggle('bi-eye', !isPassword);
            toggleIcon.classList.toggle('bi-eye-slash', isPassword);
        });

        const loginForm = document.getElementById('loginForm');
        const submitBtn = loginForm.querySelector('.btn-login');

        loginForm.addEventListener('submit', function() {
            submitBtn.classList.add('loading');
        });
    </script>
</body>
</html>
