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

        html, body {
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            color: #f8fafc;
            background: #030712;
            overflow-x: hidden;
        }

        body {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
            background:
                radial-gradient(ellipse 70% 55% at 50% 10%, rgba(37, 99, 235, 0.34), transparent 65%),
                radial-gradient(ellipse 55% 45% at 15% 85%, rgba(14, 165, 233, 0.24), transparent 60%),
                radial-gradient(ellipse 50% 40% at 88% 80%, rgba(20, 184, 166, 0.16), transparent 60%),
                linear-gradient(160deg, #020617 0%, #071433 50%, #0a1f52 100%);
            isolation: isolate;
        }

        /* Moving Perspective Tech Grid */
        .cyber-grid {
            position: fixed;
            inset: -48px;
            background-image:
                linear-gradient(to right, rgba(56, 189, 248, 0.065) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(56, 189, 248, 0.065) 1px, transparent 1px);
            background-size: 48px 48px;
            animation: gridDrift 20s linear infinite;
            -webkit-mask-image: radial-gradient(ellipse 80% 75% at 50% 50%, #000 22%, transparent 100%);
            mask-image: radial-gradient(ellipse 80% 75% at 50% 50%, #000 22%, transparent 100%);
            pointer-events: none;
            z-index: 0;
        }

        @keyframes gridDrift {
            0%   { transform: translate(0, 0); }
            100% { transform: translate(48px, 48px); }
        }

        /* Ambient Aurora Orbs shining through the glass */
        .aurora-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(85px);
            pointer-events: none;
            z-index: 0;
            animation: orbDrift 13s ease-in-out infinite alternate;
        }

        .aurora-orb-1 {
            width: 420px;
            height: 420px;
            background: rgba(37, 99, 235, 0.38);
            top: -120px;
            left: 12%;
        }

        .aurora-orb-2 {
            width: 360px;
            height: 360px;
            background: rgba(56, 189, 248, 0.28);
            bottom: -110px;
            right: 10%;
            animation-delay: -5s;
            animation-duration: 16s;
        }

        .aurora-orb-3 {
            width: 260px;
            height: 260px;
            background: rgba(20, 184, 166, 0.2);
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-duration: 10s;
        }

        @keyframes orbDrift {
            0%   { transform: translate(0, 0) scale(1); }
            50%  { transform: translate(30px, -24px) scale(1.1); }
            100% { transform: translate(-22px, 20px) scale(0.94); }
        }

        /* Full-Screen Constellation Canvas */
        #bgParticles {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        /* Subtle Ambient Isometric Hologram Watermarks in Background */
        .bg-hologram {
            position: fixed;
            pointer-events: none;
            z-index: 1;
            opacity: 0.14;
            filter: drop-shadow(0 0 18px rgba(56, 189, 248, 0.35));
            animation: holoFloat 6s ease-in-out infinite;
        }

        .bg-hologram-left {
            width: 280px;
            left: 4%;
            top: 50%;
            transform: translateY(-50%);
        }

        .bg-hologram-right {
            width: 240px;
            right: 4%;
            bottom: 10%;
            opacity: 0.1;
            animation-delay: -3s;
        }

        @keyframes holoFloat {
            0%, 100% { transform: translateY(-50%) translateY(0px); }
            50%      { transform: translateY(-50%) translateY(-14px); }
        }

        .bg-hologram-right {
            animation-name: holoFloatAlt;
        }

        @keyframes holoFloatAlt {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50%      { transform: translateY(-12px) rotate(2deg); }
        }

        /* Main Auth Shell */
        @keyframes shellReveal {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .auth-shell {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 432px;
            animation: shellReveal 0.6s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* Brand Header Floating Above Glass */
        .brand-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .brand-emblem {
            position: relative;
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: linear-gradient(145deg, rgba(56, 189, 248, 0.2), rgba(37, 99, 235, 0.14));
            border: 1px solid rgba(125, 211, 252, 0.35);
            backdrop-filter: blur(14px);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: #e0f2fe;
            margin-bottom: 0.85rem;
            overflow: hidden;
            box-shadow:
                0 0 28px rgba(56, 189, 248, 0.22),
                inset 0 1px 0 rgba(255, 255, 255, 0.25);
            animation: emblemLevitate 4.2s ease-in-out infinite;
        }

        .brand-emblem::after {
            content: '';
            position: absolute;
            left: 12%;
            right: 12%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #38bdf8, #ffffff, #38bdf8, transparent);
            box-shadow: 0 0 10px 2px rgba(56, 189, 248, 0.7);
            animation: miniScan 3.6s ease-in-out infinite;
        }

        @keyframes emblemLevitate {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-6px); }
        }

        @keyframes miniScan {
            0%   { top: 14%; opacity: 0; }
            20%  { opacity: 0.9; }
            80%  { opacity: 0.9; }
            100% { top: 86%; opacity: 0; }
        }

        .brand-title-row {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .brand-name {
            font-size: 1.45rem;
            font-weight: 800;
            letter-spacing: 1.6px;
            background: linear-gradient(90deg, #ffffff 0%, #bae6fd 50%, #38bdf8 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: textFlow 6s linear infinite;
        }

        @keyframes textFlow {
            0%   { background-position: 0% center; }
            100% { background-position: 200% center; }
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.7rem;
            font-weight: 600;
            color: #bae6fd;
            background: rgba(56, 189, 248, 0.12);
            border: 1px solid rgba(56, 189, 248, 0.3);
            padding: 4px 10px;
            border-radius: 999px;
            backdrop-filter: blur(8px);
        }

        .live-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #38bdf8;
            animation: dotPulse 2s infinite;
        }

        @keyframes dotPulse {
            0%   { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.8); }
            70%  { box-shadow: 0 0 0 8px rgba(56, 189, 248, 0); }
            100% { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0); }
        }

        .brand-sub {
            font-size: 0.82rem;
            color: rgba(203, 213, 225, 0.78);
            margin-top: 4px;
        }

        /* =========================================================
           SEAMLESS BLENDED GLASS CARD
           ========================================================= */
        .glass-card {
            position: relative;
            border-radius: 24px;
            padding: 2.15rem 2rem 1.85rem;
            background: linear-gradient(155deg, rgba(15, 29, 68, 0.44) 0%, rgba(7, 15, 38, 0.3) 100%);
            backdrop-filter: blur(22px) saturate(145%);
            -webkit-backdrop-filter: blur(22px) saturate(145%);
            border: 1px solid rgba(125, 211, 252, 0.18);
            box-shadow:
                0 28px 65px rgba(2, 6, 23, 0.55),
                inset 0 1px 0 rgba(255, 255, 255, 0.16),
                inset 0 0 40px rgba(56, 189, 248, 0.05);
            overflow: hidden;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .glass-card:hover {
            border-color: rgba(125, 211, 252, 0.3);
            box-shadow:
                0 30px 70px rgba(2, 6, 23, 0.6),
                0 0 35px rgba(56, 189, 248, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        /* Subtle Gliding Neon Filament on Top Rim */
        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -40%;
            width: 55%;
            height: 1.5px;
            background: linear-gradient(90deg, transparent, #38bdf8, #e0f2fe, #38bdf8, transparent);
            animation: rimGlide 6s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes rimGlide {
            0%   { left: -55%; opacity: 0.2; }
            50%  { opacity: 1; }
            100% { left: 115%; opacity: 0.2; }
        }

        /* Interactive Cursor Glass Spotlight */
        .glass-spotlight {
            position: absolute;
            inset: 0;
            background: radial-gradient(320px circle at var(--mx, 50%) var(--my, 0%), rgba(56, 189, 248, 0.12), transparent 65%);
            opacity: 0;
            transition: opacity 0.35s ease;
            pointer-events: none;
        }

        .glass-card:hover .glass-spotlight {
            opacity: 1;
        }

        .glass-content {
            position: relative;
            z-index: 1;
        }

        .card-heading {
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .card-heading h1 {
            font-size: 1.38rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.3px;
            margin-bottom: 0.3rem;
        }

        .card-heading p {
            font-size: 0.84rem;
            color: rgba(203, 213, 225, 0.78);
            margin: 0;
        }

        /* Glass Alerts */
        .auth-alert {
            border-radius: 12px;
            padding: 0.8rem 0.95rem;
            margin-bottom: 1.25rem;
            font-size: 0.835rem;
            display: flex;
            align-items: flex-start;
            gap: 9px;
            line-height: 1.45;
            backdrop-filter: blur(8px);
        }

        .auth-alert-danger {
            background: rgba(220, 38, 38, 0.16);
            border: 1px solid rgba(248, 113, 113, 0.35);
            color: #fecaca;
        }

        .auth-alert-success {
            background: rgba(22, 163, 74, 0.16);
            border: 1px solid rgba(74, 222, 128, 0.35);
            color: #bbf7d0;
        }

        /* Recessed Translucent Inputs */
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
            font-size: 0.82rem;
            font-weight: 600;
            color: #e2e8f0;
            margin: 0;
        }

        .forgot-link {
            font-size: 0.79rem;
            font-weight: 600;
            color: #7dd3fc;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .forgot-link:hover {
            color: #e0f2fe;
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
            color: rgba(148, 163, 184, 0.75);
            font-size: 1rem;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .input-wrap .form-control {
            height: 46px;
            background: rgba(3, 10, 28, 0.42);
            border: 1px solid rgba(148, 163, 184, 0.22);
            border-radius: 12px;
            padding: 0.6rem 2.8rem 0.6rem 2.65rem;
            font-size: 0.9rem;
            color: #f8fafc;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .input-wrap .form-control::placeholder {
            color: rgba(148, 163, 184, 0.6);
        }

        .input-wrap .form-control:hover:not(:focus) {
            border-color: rgba(125, 211, 252, 0.35);
            background: rgba(5, 14, 38, 0.52);
        }

        .input-wrap .form-control:focus {
            background: rgba(5, 15, 42, 0.62);
            border-color: #38bdf8;
            color: #ffffff;
            box-shadow: 0 0 0 3.5px rgba(56, 189, 248, 0.18), 0 0 18px rgba(56, 189, 248, 0.12);
        }

        .input-wrap:focus-within .input-icon {
            color: #38bdf8;
        }

        .input-wrap .form-control.is-invalid {
            border-color: rgba(248, 113, 113, 0.7);
            background: rgba(127, 29, 29, 0.25);
        }

        /* Keep dark glass look when browser autofills credentials */
        .input-wrap .form-control:-webkit-autofill,
        .input-wrap .form-control:-webkit-autofill:hover,
        .input-wrap .form-control:-webkit-autofill:focus {
            -webkit-text-fill-color: #f8fafc;
            -webkit-box-shadow: 0 0 0 1000px #071433 inset;
            transition: background-color 5000s ease-in-out 0s;
        }

        .invalid-feedback {
            color: #fca5a5;
            font-size: 0.79rem;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            border-radius: 8px;
            color: rgba(148, 163, 184, 0.8);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .password-toggle:hover {
            color: #7dd3fc;
            background: rgba(56, 189, 248, 0.12);
        }

        .remember-row {
            margin: 0.95rem 0 1.45rem;
            display: flex;
            align-items: center;
        }

        .form-check-input {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            background-color: rgba(3, 10, 28, 0.5);
            border-color: rgba(148, 163, 184, 0.4);
            cursor: pointer;
            margin-top: 0;
        }

        .form-check-input:checked {
            background-color: #2563eb;
            border-color: #38bdf8;
        }

        .form-check-label {
            font-size: 0.83rem;
            color: rgba(203, 213, 225, 0.85);
            margin-left: 6px;
            cursor: pointer;
        }

        /* Futuristic Glowing Submit Button */
        .btn-masuk {
            width: 100%;
            height: 48px;
            border: 1px solid rgba(125, 211, 252, 0.35);
            border-radius: 999px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 55%, #0284c7 100%);
            background-size: 180% 100%;
            color: #ffffff;
            font-size: 0.94rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
            box-shadow:
                0 10px 26px -4px rgba(37, 99, 235, 0.52),
                0 0 20px rgba(56, 189, 248, 0.2);
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1),
                        box-shadow 0.25s ease,
                        background-position 0.4s ease;
        }

        .btn-masuk::before {
            content: '';
            position: absolute;
            top: 0;
            left: -130%;
            width: 60%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.36), transparent);
            transform: skewX(-22deg);
            animation: btnAutoSheen 4.5s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes btnAutoSheen {
            0%, 62% { left: -130%; }
            100%    { left: 150%; }
        }

        .btn-masuk:hover {
            color: #ffffff;
            background-position: 100% 0;
            transform: translateY(-2px) scale(1.01);
            box-shadow:
                0 14px 32px -4px rgba(37, 99, 235, 0.62),
                0 0 28px rgba(56, 189, 248, 0.35);
        }

        .btn-masuk:active {
            transform: scale(0.98);
        }

        .btn-masuk .btn-arrow {
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .btn-masuk:hover .btn-arrow {
            transform: translateX(4px);
        }

        .btn-masuk.loading {
            pointer-events: none;
            opacity: 0.92;
        }

        .btn-masuk.loading .btn-content {
            opacity: 0;
        }

        .btn-masuk.loading::after {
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

        /* Integrated Status Strip Inside Glass */
        .glass-meta {
            margin-top: 1.4rem;
            padding-top: 1.1rem;
            border-top: 1px solid rgba(148, 163, 184, 0.14);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 0.75rem;
            color: rgba(186, 230, 253, 0.78);
        }

        .glass-meta span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .glass-meta i {
            color: #38bdf8;
        }

        .auth-footer {
            margin-top: 1.45rem;
            text-align: center;
            font-size: 0.77rem;
            color: rgba(148, 163, 184, 0.75);
        }

        @media (max-width: 992px) {
            .bg-hologram {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .glass-card {
                padding: 1.75rem 1.35rem 1.5rem;
                border-radius: 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .cyber-grid,
            .aurora-orb,
            .bg-hologram,
            .auth-shell,
            .brand-emblem,
            .brand-emblem::after,
            .brand-name,
            .live-dot,
            .glass-card::before,
            .btn-masuk::before {
                animation: none !important;
            }
            .glass-card,
            .btn-masuk,
            .btn-masuk .btn-arrow {
                transition: none !important;
            }
        }
    </style>
</head>
<body>
    <!-- Futuristic Unified Background -->
    <div class="cyber-grid" aria-hidden="true"></div>
    <div class="aurora-orb aurora-orb-1" aria-hidden="true"></div>
    <div class="aurora-orb aurora-orb-2" aria-hidden="true"></div>
    <div class="aurora-orb aurora-orb-3" aria-hidden="true"></div>
    <canvas id="bgParticles" aria-hidden="true"></canvas>

    <!-- Subtle Ambient Hologram Archive Wireframes -->
    <svg class="bg-hologram bg-hologram-left" viewBox="0 0 280 230" fill="none" aria-hidden="true">
        <path d="M52 68 L84 48 L112 52 L176 15 C180 13 185 15 185 20 L185 112 L52 184 Z" stroke="#38bdf8" stroke-width="1.8" stroke-linejoin="round"/>
        <path d="M52 88 L90 66 L108 69 L196 20 C201 18 205 22 203 28 L178 122 L62 188 Z" stroke="#7dd3fc" stroke-width="2" stroke-linejoin="round"/>
        <path d="M120 156 L186 118 L242 148 L176 186 Z" stroke="#38bdf8" stroke-opacity="0.6" stroke-width="1.4"/>
        <path d="M120 144 L186 106 L242 136 L176 174 Z" stroke="#7dd3fc" stroke-opacity="0.8" stroke-width="1.5"/>
        <path d="M120 132 L186 94 L242 124 L176 162 Z" stroke="#e0f2fe" stroke-width="1.8"/>
    </svg>

    <svg class="bg-hologram bg-hologram-right" viewBox="0 0 220 220" fill="none" aria-hidden="true">
        <circle cx="110" cy="110" r="88" stroke="#38bdf8" stroke-dasharray="6 8" stroke-width="1.4"/>
        <circle cx="110" cy="110" r="60" stroke="#7dd3fc" stroke-opacity="0.6" stroke-width="1.2"/>
        <path d="M84 90 H136 M84 110 H128 M84 130 H118" stroke="#e0f2fe" stroke-width="2" stroke-linecap="round"/>
    </svg>

    <!-- Centered Seamless Glass Login -->
    <div class="auth-shell">
        <div class="brand-header">
            <div class="brand-emblem">
                <i class="bi bi-folder2-open"></i>
            </div>
            <div class="brand-title-row">
                <span class="brand-name">{{ strtoupper(config('app.name', 'ARSIPARIS')) }}</span>
                <span class="brand-pill">
                    <span class="live-dot"></span>
                    ANRI / SRIKANDI
                </span>
            </div>
            <div class="brand-sub">Portal Kearsipan &amp; Persuratan Digital</div>
        </div>

        <div class="glass-card" id="glassCard">
            <div class="glass-spotlight" aria-hidden="true"></div>

            <div class="glass-content">
                <div class="card-heading">
                    <h1>Masuk ke {{ config('app.name', 'Arsiparis') }}</h1>
                    <p>Kelola arsip &amp; persuratan lebih cepat, aman, dan terstruktur.</p>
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

                    <button type="submit" class="btn btn-masuk">
                        <span class="btn-content d-inline-flex align-items-center gap-2">
                            <span>Masuk ke Sistem</span>
                            <i class="bi bi-arrow-right btn-arrow"></i>
                        </span>
                    </button>
                </form>

                <div class="glass-meta">
                    <span><i class="bi bi-diagram-2-fill"></i> Terstruktur</span>
                    <span><i class="bi bi-shield-lock-fill"></i> Terenkripsi</span>
                    <span><i class="bi bi-lightning-charge-fill"></i> Real-time</span>
                </div>
            </div>
        </div>

        <div class="auth-footer">
            &copy; {{ date('Y') }} {{ config('app.name', 'Arsiparis') }} &bull; Developed by: Izra Rafif Rabbani | 231011401731
        </div>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function() {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            toggleIcon.classList.toggle('bi-eye', !isPassword);
            toggleIcon.classList.toggle('bi-eye-slash', isPassword);
        });

        // Submit loading state
        const loginForm = document.getElementById('loginForm');
        const submitBtn = loginForm.querySelector('.btn-masuk');
        loginForm.addEventListener('submit', function() {
            submitBtn.classList.add('loading');
        });

        // Interactive cursor spotlight on glass surface
        const glassCard = document.getElementById('glassCard');
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (!prefersReducedMotion && glassCard) {
            glassCard.addEventListener('mousemove', (e) => {
                const rect = glassCard.getBoundingClientRect();
                glassCard.style.setProperty('--mx', `${e.clientX - rect.left}px`);
                glassCard.style.setProperty('--my', `${e.clientY - rect.top}px`);
            });
        }

        // Full-screen interactive futuristic constellation particles
        const canvas = document.getElementById('bgParticles');
        if (!prefersReducedMotion && canvas) {
            const ctx = canvas.getContext('2d');
            let width = 0;
            let height = 0;
            let particles = [];
            const pointer = { x: -999, y: -999 };

            function resizeCanvas() {
                width = window.innerWidth;
                height = window.innerHeight;
                canvas.width = width;
                canvas.height = height;
                const count = Math.min(60, Math.max(24, Math.floor((width * height) / 22000)));
                particles = Array.from({ length: count }, () => ({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: (Math.random() - 0.5) * 0.45,
                    vy: (Math.random() - 0.5) * 0.45,
                    r: Math.random() * 1.7 + 1
                }));
            }

            window.addEventListener('mousemove', (e) => {
                pointer.x = e.clientX;
                pointer.y = e.clientY;
            });

            window.addEventListener('mouseleave', () => {
                pointer.x = -999;
                pointer.y = -999;
            });

            function animate() {
                ctx.clearRect(0, 0, width, height);

                for (let i = 0; i < particles.length; i++) {
                    const p = particles[i];
                    p.x += p.vx;
                    p.y += p.vy;

                    if (p.x < 0 || p.x > width) p.vx *= -1;
                    if (p.y < 0 || p.y > height) p.vy *= -1;

                    for (let j = i + 1; j < particles.length; j++) {
                        const q = particles[j];
                        const dist = Math.hypot(p.x - q.x, p.y - q.y);
                        if (dist < 130) {
                            ctx.strokeStyle = `rgba(56, 189, 248, ${(1 - dist / 130) * 0.18})`;
                            ctx.lineWidth = 1;
                            ctx.beginPath();
                            ctx.moveTo(p.x, p.y);
                            ctx.lineTo(q.x, q.y);
                            ctx.stroke();
                        }
                    }

                    const md = Math.hypot(p.x - pointer.x, p.y - pointer.y);
                    if (md < 160) {
                        ctx.strokeStyle = `rgba(125, 211, 252, ${(1 - md / 160) * 0.42})`;
                        ctx.lineWidth = 1.1;
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(pointer.x, pointer.y);
                        ctx.stroke();
                    }

                    ctx.fillStyle = 'rgba(125, 211, 252, 0.72)';
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.fill();
                }

                requestAnimationFrame(animate);
            }

            resizeCanvas();
            window.addEventListener('resize', resizeCanvas);
            requestAnimationFrame(animate);
        }
    </script>
</body>
</html>
