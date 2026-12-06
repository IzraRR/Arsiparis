<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - {{ config('app.name', 'Arsiparis') }}</title>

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
            background-color: #f8fafc;
            background-image:
                radial-gradient(ellipse 75% 48% at 50% -10%, rgba(37, 99, 235, 0.13), transparent 70%),
                radial-gradient(ellipse 50% 35% at 85% 95%, rgba(14, 165, 233, 0.08), transparent 70%);
            color: #0f172a;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
            position: relative;
            overflow-x: hidden;
        }

        /* Subtle Architectural Grid */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(to right, rgba(15, 23, 42, 0.035) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(15, 23, 42, 0.035) 1px, transparent 1px);
            background-size: 40px 40px;
            -webkit-mask-image: radial-gradient(ellipse 70% 65% at 50% 45%, #000 20%, transparent 100%);
            mask-image: radial-gradient(ellipse 70% 65% at 50% 45%, #000 20%, transparent 100%);
            pointer-events: none;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .auth-shell {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 424px;
            animation: fadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* Brand Header above Card */
        .brand-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 1.6rem;
        }

        .brand-mark {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.45rem;
            box-shadow:
                0 10px 22px -6px rgba(37, 99, 235, 0.45),
                inset 0 1px 0 rgba(255, 255, 255, 0.25);
            margin-bottom: 0.85rem;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .brand-mark:hover {
            transform: translateY(-2px) scale(1.04);
        }

        .brand-name {
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: #0f172a;
            line-height: 1.2;
        }

        .brand-sub {
            font-size: 0.82rem;
            color: #64748b;
            margin-top: 2px;
        }

        /* Centered Minimalist Card */
        .auth-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 2.15rem 2rem;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.04),
                0 20px 45px -16px rgba(15, 23, 42, 0.1);
        }

        .card-heading {
            margin-bottom: 1.5rem;
        }

        .card-heading h1 {
            font-size: 1.32rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.3px;
            margin-bottom: 0.3rem;
        }

        .card-heading p {
            font-size: 0.855rem;
            color: #64748b;
            margin: 0;
            line-height: 1.5;
        }

        /* Alerts */
        .auth-alert {
            border-radius: 12px;
            padding: 0.8rem 0.95rem;
            margin-bottom: 1.25rem;
            font-size: 0.835rem;
            display: flex;
            align-items: flex-start;
            gap: 9px;
            line-height: 1.45;
        }

        .auth-alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .auth-alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        /* Form Fields */
        .field-group {
            margin-bottom: 1.15rem;
        }

        .field-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.42rem;
        }

        .field-label {
            font-size: 0.83rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }

        .forgot-link {
            font-size: 0.8rem;
            font-weight: 600;
            color: #2563eb;
            text-decoration: none;
            transition: color 0.18s ease;
        }

        .forgot-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrap .input-icon {
            position: absolute;
            left: 14px;
            color: #94a3b8;
            font-size: 1rem;
            pointer-events: none;
            transition: color 0.18s ease;
        }

        .input-wrap .form-control {
            height: 46px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 11px;
            padding: 0.6rem 2.75rem 0.6rem 2.6rem;
            font-size: 0.9rem;
            color: #0f172a;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .input-wrap .form-control::placeholder {
            color: #94a3b8;
        }

        .input-wrap .form-control:hover:not(:focus) {
            border-color: #94a3b8;
        }

        .input-wrap .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3.5px rgba(37, 99, 235, 0.13);
        }

        .input-wrap:focus-within .input-icon {
            color: #2563eb;
        }

        .input-wrap .form-control.is-invalid {
            border-color: #dc2626;
            background: #fef2f2;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            border-radius: 8px;
            color: #94a3b8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.18s ease, background-color 0.18s ease;
        }

        .password-toggle:hover {
            color: #334155;
            background: #f1f5f9;
        }

        .remember-row {
            margin: 0.9rem 0 1.4rem;
            display: flex;
            align-items: center;
        }

        .form-check-input {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            border-color: #cbd5e1;
            cursor: pointer;
            margin-top: 0;
        }

        .form-check-input:checked {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .form-check-label {
            font-size: 0.84rem;
            color: #475569;
            margin-left: 6px;
            cursor: pointer;
        }

        /* Primary Submit Button */
        .btn-submit {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            font-size: 0.92rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 18px -4px rgba(37, 99, 235, 0.38);
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1),
                        box-shadow 0.22s ease;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 65%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.24), transparent);
            transform: skewX(-20deg);
            transition: left 0.55s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }

        .btn-submit:hover::before {
            left: 140%;
        }

        .btn-submit:hover {
            color: #ffffff;
            transform: translateY(-1.5px);
            box-shadow: 0 12px 24px -4px rgba(37, 99, 235, 0.45);
        }

        .btn-submit:active {
            transform: scale(0.985);
        }

        .btn-submit .btn-arrow {
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .btn-submit:hover .btn-arrow {
            transform: translateX(3px);
        }

        .btn-submit.loading {
            pointer-events: none;
            opacity: 0.9;
        }

        .btn-submit.loading .btn-content {
            opacity: 0;
        }

        .btn-submit.loading::after {
            content: '';
            position: absolute;
            width: 19px;
            height: 19px;
            border: 2.5px solid rgba(255, 255, 255, 0.35);
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 0.75s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Card Bottom Meta */
        .card-meta {
            margin-top: 1.4rem;
            padding-top: 1.15rem;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            font-size: 0.775rem;
            color: #64748b;
            text-align: center;
        }

        .card-meta i {
            color: #2563eb;
            font-size: 0.9rem;
        }

        /* Footer below Card */
        .auth-footer {
            margin-top: 1.5rem;
            text-align: center;
            font-size: 0.775rem;
            color: #94a3b8;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 1.75rem 1.35rem;
                border-radius: 18px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .auth-shell {
                animation: none;
            }
            .brand-mark,
            .btn-submit,
            .btn-submit::before,
            .btn-submit .btn-arrow {
                transition: none;
            }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <div class="brand-header">
            <div class="brand-mark">
                <i class="bi bi-folder2-open"></i>
            </div>
            <div class="brand-name">{{ config('app.name', 'Arsiparis') }}</div>
            <div class="brand-sub">Sistem Manajemen Arsip &amp; Persuratan</div>
        </div>

        <div class="auth-card">
            <div class="card-heading">
                <h1>Masuk ke akun Anda</h1>
                <p>Masukkan email dan kata sandi untuk melanjutkan.</p>
            </div>

            @if(session('status'))
                <div class="auth-alert auth-alert-success">
                    <i class="bi bi-check-circle-fill mt-1"></i>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="auth-alert auth-alert-danger">
                    <i class="bi bi-exclamation-circle-fill mt-1"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <div class="field-group">
                    <div class="field-label-row">
                        <label for="email" class="field-label">Email</label>
                    </div>
                    <div class="input-wrap">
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

                <div class="field-group">
                    <div class="field-label-row">
                        <label for="password" class="field-label">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">Lupa kata sandi?</a>
                        @endif
                    </div>
                    <div class="input-wrap">
                        <i class="bi bi-lock input-icon"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi">
                        <button type="button" class="password-toggle" id="togglePassword" aria-label="Tampilkan atau sembunyikan kata sandi">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="remember-row">
                    <div class="form-check mb-0">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="remember_me"
                            name="remember"
                            {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember_me">
                            Ingat saya di perangkat ini
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-submit">
                    <span class="btn-content d-inline-flex align-items-center gap-2">
                        <span>Masuk</span>
                        <i class="bi bi-arrow-right btn-arrow"></i>
                    </span>
                </button>
            </form>

            <div class="card-meta">
                <i class="bi bi-shield-check"></i>
                <span>Akses terbatas &bull; Akun dikelola oleh Administrator</span>
            </div>
        </div>

        <div class="auth-footer">
            &copy; {{ date('Y') }} {{ config('app.name', 'Arsiparis') }} &bull; Developed by: Izra Rafif Rabbani | 231011401731
        </div>
    </div>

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
        const submitBtn = loginForm.querySelector('.btn-submit');

        loginForm.addEventListener('submit', function() {
            submitBtn.classList.add('loading');
        });
    </script>
</body>
</html>
