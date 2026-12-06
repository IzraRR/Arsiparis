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
            height: 100%;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            color: #0f172a;
            background: #ffffff;
            overflow-x: hidden;
        }

        .split-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
            width: 100%;
        }

        /* =========================================================
           LEFT PANEL — FUTURISTIC MIDNIGHT NAVY SHOWCASE
           ========================================================= */
        .hero-panel {
            position: relative;
            background:
                radial-gradient(circle at 75% 22%, rgba(37, 99, 235, 0.42), transparent 48%),
                radial-gradient(circle at 20% 82%, rgba(14, 165, 233, 0.28), transparent 46%),
                linear-gradient(155deg, #030712 0%, #09183c 48%, #0c2668 100%);
            color: #ffffff;
            padding: 2.75rem 3.75rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            isolation: isolate;
        }

        /* Moving Perspective Tech Grid */
        .cyber-grid {
            position: absolute;
            inset: -40px;
            background-image:
                linear-gradient(to right, rgba(56, 189, 248, 0.08) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(56, 189, 248, 0.08) 1px, transparent 1px);
            background-size: 46px 46px;
            animation: gridDrift 18s linear infinite;
            -webkit-mask-image: radial-gradient(ellipse 80% 75% at 50% 50%, #000 30%, transparent 100%);
            mask-image: radial-gradient(ellipse 80% 75% at 50% 50%, #000 30%, transparent 100%);
            pointer-events: none;
            z-index: 0;
        }

        @keyframes gridDrift {
            0%   { transform: translate(0, 0); }
            100% { transform: translate(46px, 46px); }
        }

        /* Drifting Aurora Orbs */
        .aurora-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(75px);
            pointer-events: none;
            z-index: 0;
            animation: orbDrift 11s ease-in-out infinite alternate;
        }

        .aurora-orb-1 {
            width: 360px;
            height: 360px;
            background: rgba(37, 99, 235, 0.45);
            top: -110px;
            right: -90px;
        }

        .aurora-orb-2 {
            width: 300px;
            height: 300px;
            background: rgba(56, 189, 248, 0.34);
            bottom: -100px;
            left: -80px;
            animation-delay: -4s;
            animation-duration: 14s;
        }

        @keyframes orbDrift {
            0%   { transform: translate(0, 0) scale(1); }
            50%  { transform: translate(28px, -24px) scale(1.12); }
            100% { transform: translate(-18px, 20px) scale(0.95); }
        }

        /* Particle Constellation Canvas */
        #heroParticles {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        /* Top Brand Bar */
        .hero-header {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .hero-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .hero-brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(56, 189, 248, 0.14);
            border: 1px solid rgba(56, 189, 248, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            color: #e0f2fe;
            box-shadow: 0 0 22px rgba(56, 189, 248, 0.28);
        }

        .hero-brand-name {
            font-size: 1.32rem;
            font-weight: 800;
            letter-spacing: 1.2px;
            line-height: 1;
        }

        .live-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 0.74rem;
            font-weight: 600;
            color: #bae6fd;
            background: rgba(15, 23, 42, 0.48);
            border: 1px solid rgba(56, 189, 248, 0.3);
            padding: 6px 12px;
            border-radius: 999px;
            backdrop-filter: blur(8px);
        }

        .live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #38bdf8;
            box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.8);
            animation: dotPulse 2s infinite;
        }

        @keyframes dotPulse {
            0%   { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.75); }
            70%  { box-shadow: 0 0 0 9px rgba(56, 189, 248, 0); }
            100% { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0); }
        }

        /* Center Isometric Futuristic Stage */
        .hero-center {
            position: relative;
            z-index: 2;
            margin: auto 0;
            padding: 1.5rem 0;
        }

        .iso-stage {
            position: relative;
            width: 310px;
            height: 240px;
            margin: 0 auto 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 900px;
        }

        /* Rotating Holographic Orbit Rings */
        .holo-ring {
            position: absolute;
            border-radius: 50%;
            border: 1px dashed rgba(56, 189, 248, 0.32);
            pointer-events: none;
        }

        .holo-ring-outer {
            width: 268px;
            height: 268px;
            transform: rotateX(72deg);
            animation: spinRing 20s linear infinite;
            bottom: -82px;
        }

        .holo-ring-inner {
            width: 190px;
            height: 190px;
            border-style: solid;
            border-color: rgba(56, 189, 248, 0.25) transparent rgba(96, 165, 250, 0.45) transparent;
            transform: rotateX(72deg);
            animation: spinRingReverse 12s linear infinite;
            bottom: -44px;
        }

        @keyframes spinRing {
            from { transform: rotateX(72deg) rotateZ(0deg); }
            to   { transform: rotateX(72deg) rotateZ(360deg); }
        }

        @keyframes spinRingReverse {
            from { transform: rotateX(72deg) rotateZ(360deg); }
            to   { transform: rotateX(72deg) rotateZ(0deg); }
        }

        /* Holographic Base Glow */
        .holo-glow {
            position: absolute;
            width: 210px;
            height: 55px;
            bottom: 8px;
            border-radius: 50%;
            background: radial-gradient(ellipse at center, rgba(56, 189, 248, 0.45) 0%, transparent 72%);
            filter: blur(12px);
            animation: glowBreathe 3.8s ease-in-out infinite;
        }

        @keyframes glowBreathe {
            0%, 100% { opacity: 0.65; transform: scale(0.95); }
            50%      { opacity: 1; transform: scale(1.1); }
        }

        /* Levitating Isometric SVG */
        .iso-svg-wrap {
            position: relative;
            z-index: 2;
            width: 245px;
            height: 205px;
            animation: levitate 4.4s ease-in-out infinite;
            transition: transform 0.25s ease-out;
            filter: drop-shadow(0 0 18px rgba(56, 189, 248, 0.35));
        }

        @keyframes levitate {
            0%, 100% { transform: translateY(0px); }
            50%      { transform: translateY(-13px); }
        }

        /* Animated Neon Flow Strokes */
        .neon-flow {
            stroke-dasharray: 280;
            stroke-dashoffset: 0;
            animation: energyTrace 6s linear infinite;
        }

        @keyframes energyTrace {
            0%   { stroke-dashoffset: 560; }
            100% { stroke-dashoffset: 0; }
        }

        /* Document Stack Staggered Breathing */
        .doc-sheet-1 { animation: sheetFloat 3.6s ease-in-out infinite; }
        .doc-sheet-2 { animation: sheetFloat 3.6s ease-in-out 0.35s infinite; }
        .doc-sheet-3 { animation: sheetFloat 3.6s ease-in-out 0.7s infinite; }

        @keyframes sheetFloat {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-4px); }
        }

        /* Laser Scan Beam Sweeping Across Isometric Stage */
        .scan-beam {
            position: absolute;
            left: 12%;
            right: 12%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #38bdf8, #ffffff, #38bdf8, transparent);
            box-shadow: 0 0 16px 3px rgba(56, 189, 248, 0.7);
            z-index: 3;
            opacity: 0;
            animation: scanSweep 4.2s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes scanSweep {
            0%   { top: 18%; opacity: 0; }
            12%  { opacity: 0.9; }
            85%  { opacity: 0.9; }
            100% { top: 82%; opacity: 0; }
        }

        /* Orbiting Micro Data Badges */
        .data-chip {
            position: absolute;
            padding: 4px 9px;
            border-radius: 8px;
            background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(56, 189, 248, 0.4);
            color: #7dd3fc;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            backdrop-filter: blur(8px);
            box-shadow: 0 6px 16px rgba(2, 6, 23, 0.45);
            z-index: 4;
        }

        .data-chip-1 {
            top: 12px;
            right: 4px;
            animation: chipBob 4.2s ease-in-out infinite;
        }

        .data-chip-2 {
            bottom: 36px;
            left: 0;
            animation: chipBob 4.8s ease-in-out -1.6s infinite;
        }

        @keyframes chipBob {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-8px); }
        }

        /* Headline & Status Pills */
        .hero-headline {
            font-size: clamp(1.85rem, 2.7vw, 2.45rem);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.6px;
            margin-bottom: 0.9rem;
        }

        .hero-headline .accent-gradient {
            background: linear-gradient(90deg, #ffffff 0%, #7dd3fc 50%, #38bdf8 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: textShimmer 5s linear infinite;
        }

        @keyframes textShimmer {
            0%   { background-position: 0% center; }
            100% { background-position: 200% center; }
        }

        .hero-desc {
            font-size: 0.92rem;
            color: rgba(226, 232, 240, 0.78);
            line-height: 1.6;
            max-width: 470px;
            margin-bottom: 1.5rem;
        }

        .status-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 15px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #e0f2fe;
            background: rgba(56, 189, 248, 0.1);
            border: 1px solid rgba(56, 189, 248, 0.28);
            backdrop-filter: blur(8px);
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1),
                        background-color 0.25s ease,
                        border-color 0.25s ease,
                        box-shadow 0.25s ease;
        }

        .status-pill:hover {
            transform: translateY(-3px);
            background: rgba(56, 189, 248, 0.2);
            border-color: rgba(125, 211, 252, 0.65);
            box-shadow: 0 8px 20px rgba(56, 189, 248, 0.22);
        }

        .status-pill i {
            color: #38bdf8;
            font-size: 0.85rem;
        }

        .hero-footer {
            position: relative;
            z-index: 2;
            font-size: 0.78rem;
            color: rgba(148, 163, 184, 0.85);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 1rem;
        }

        /* =========================================================
           RIGHT PANEL — SPACIOUS CLEAN WHITE LOGIN FORM
           ========================================================= */
        .form-panel {
            background: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 2.5rem;
            position: relative;
        }

        .form-box {
            width: 100%;
            max-width: 400px;
            animation: formEnter 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes formEnter {
            from {
                opacity: 0;
                transform: translateX(18px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .mobile-hero {
            display: none;
            width: 100%;
            background: linear-gradient(135deg, #07122e 0%, #0e2a70 100%);
            color: #ffffff;
            padding: 1.35rem 1.5rem;
            align-items: center;
            justify-content: space-between;
        }

        .form-title {
            font-size: 1.85rem;
            font-weight: 800;
            color: #0b1530;
            letter-spacing: -0.5px;
            margin-bottom: 0.4rem;
        }

        .form-subtitle {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 2rem;
        }

        .auth-alert {
            border-radius: 12px;
            padding: 0.85rem 1rem;
            margin-bottom: 1.35rem;
            font-size: 0.85rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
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

        .field-group {
            margin-bottom: 1.25rem;
        }

        .field-label {
            display: block;
            font-size: 0.84rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.45rem;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrap .form-control {
            height: 48px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.65rem 1rem;
            font-size: 0.92rem;
            color: #0f172a;
            background: #f8fafc;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, transform 0.2s ease;
        }

        .input-wrap .form-control.has-toggle {
            padding-right: 2.9rem;
        }

        .input-wrap .form-control::placeholder {
            color: #94a3b8;
        }

        .input-wrap .form-control:hover:not(:focus) {
            border-color: #cbd5e1;
            background: #ffffff;
        }

        .input-wrap .form-control:focus {
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.14);
        }

        .input-wrap .form-control.is-invalid {
            border-color: #dc2626;
            background: #fef2f2;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            width: 34px;
            height: 34px;
            border: none;
            background: transparent;
            border-radius: 8px;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .password-toggle:hover {
            color: #2563eb;
            background: rgba(37, 99, 235, 0.08);
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 1rem 0 1.65rem;
            font-size: 0.86rem;
        }

        .form-check-input {
            width: 17px;
            height: 17px;
            border-radius: 5px;
            border-color: #cbd5e1;
            cursor: pointer;
            margin-top: 0;
        }

        .form-check-input:checked {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .form-check-label {
            color: #334155;
            margin-left: 6px;
            cursor: pointer;
        }

        .forgot-link {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .forgot-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        /* Futuristic Pill Submit Button (matching Option 1) */
        .btn-masuk {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 999px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 60%, #0284c7 100%);
            background-size: 180% 100%;
            color: #ffffff;
            font-size: 0.96rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 26px -4px rgba(37, 99, 235, 0.45);
            transition: transform 0.26s cubic-bezier(0.34, 1.56, 0.64, 1),
                        box-shadow 0.26s ease,
                        background-position 0.4s ease;
        }

        .btn-masuk::before {
            content: '';
            position: absolute;
            top: 0;
            left: -130%;
            width: 60%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.34), transparent);
            transform: skewX(-22deg);
            animation: btnAutoSheen 4.5s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes btnAutoSheen {
            0%, 65% { left: -130%; }
            100%    { left: 150%; }
        }

        .btn-masuk:hover {
            color: #ffffff;
            background-position: 100% 0;
            transform: translateY(-2.5px) scale(1.01);
            box-shadow: 0 16px 32px -4px rgba(37, 99, 235, 0.55);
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

        .form-note {
            margin-top: 1.75rem;
            text-align: center;
            font-size: 0.78rem;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .form-note i {
            color: #2563eb;
        }

        .mobile-footer {
            display: none;
            margin-top: 2rem;
            text-align: center;
            font-size: 0.76rem;
            color: #94a3b8;
        }

        /* Responsive */
        @media (max-width: 960px) {
            .split-layout {
                grid-template-columns: 1fr;
                grid-template-rows: auto 1fr;
            }

            .hero-panel {
                display: none;
            }

            .mobile-hero {
                display: flex;
            }

            .form-panel {
                padding: 2.25rem 1.5rem;
            }

            .mobile-footer {
                display: block;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .cyber-grid,
            .aurora-orb,
            .live-dot,
            .holo-ring-outer,
            .holo-ring-inner,
            .holo-glow,
            .iso-svg-wrap,
            .neon-flow,
            .doc-sheet-1,
            .doc-sheet-2,
            .doc-sheet-3,
            .scan-beam,
            .data-chip-1,
            .data-chip-2,
            .hero-headline .accent-gradient,
            .form-box,
            .btn-masuk::before {
                animation: none !important;
            }
            .status-pill,
            .btn-masuk,
            .btn-masuk .btn-arrow {
                transition: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="split-layout">
        <!-- Mobile Top Banner -->
        <div class="mobile-hero">
            <div class="hero-brand">
                <div class="hero-brand-icon" style="width:36px;height:36px;font-size:1.1rem;">
                    <i class="bi bi-folder2-open"></i>
                </div>
                <span class="hero-brand-name" style="font-size:1.1rem;">ARSIPARIS</span>
            </div>
            <span class="live-status"><span class="live-dot"></span> Online</span>
        </div>

        <!-- LEFT 50% — FUTURISTIC NAVY EDITORIAL PANEL -->
        <section class="hero-panel" id="heroPanel">
            <div class="cyber-grid" aria-hidden="true"></div>
            <div class="aurora-orb aurora-orb-1" aria-hidden="true"></div>
            <div class="aurora-orb aurora-orb-2" aria-hidden="true"></div>
            <canvas id="heroParticles" aria-hidden="true"></canvas>

            <div class="hero-header">
                <div class="hero-brand">
                    <div class="hero-brand-icon">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                    <span class="hero-brand-name">{{ strtoupper(config('app.name', 'ARSIPARIS')) }}</span>
                </div>
                <span class="live-status">
                    <span class="live-dot"></span>
                    Sistem Arsip Digital
                </span>
            </div>

            <div class="hero-center">
                <!-- Futuristic Animated Isometric Archive SVG -->
                <div class="iso-stage" id="isoStage">
                    <div class="holo-ring holo-ring-outer" aria-hidden="true"></div>
                    <div class="holo-ring holo-ring-inner" aria-hidden="true"></div>
                    <div class="holo-glow" aria-hidden="true"></div>
                    <div class="scan-beam" aria-hidden="true"></div>

                    <span class="data-chip data-chip-1"><i class="bi bi-shield-lock-fill me-1"></i>AES-256</span>
                    <span class="data-chip data-chip-2"><i class="bi bi-check2-circle me-1"></i>JRA SYNC</span>

                    <div class="iso-svg-wrap" id="isoSvgWrap">
                        <svg viewBox="0 0 280 230" fill="none" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" role="img" aria-label="Ilustrasi Arsip Digital Futuristis">
                            <defs>
                                <linearGradient id="cyanGlow" x1="0" y1="0" x2="280" y2="230" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#7dd3fc"/>
                                    <stop offset="50%" stop-color="#38bdf8"/>
                                    <stop offset="100%" stop-color="#2563eb"/>
                                </linearGradient>
                                <linearGradient id="folderFill" x1="40" y1="25" x2="175" y2="175" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.22"/>
                                    <stop offset="100%" stop-color="#0f172a" stop-opacity="0.55"/>
                                </linearGradient>
                                <linearGradient id="paperFill" x1="120" y1="100" x2="245" y2="195" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#ffffff" stop-opacity="0.16"/>
                                    <stop offset="100%" stop-color="#38bdf8" stop-opacity="0.06"/>
                                </linearGradient>
                            </defs>

                            <!-- Back Folder Plate -->
                            <path d="M52 68 L84 48 L112 52 L176 15 C180 13 185 15 185 20 L185 112 L52 184 Z"
                                  fill="url(#folderFill)" stroke="url(#cyanGlow)" stroke-width="2" stroke-linejoin="round"/>

                            <!-- Inner Glowing File Divider -->
                            <path d="M64 82 L174 20 L174 108 L64 172 Z"
                                  fill="rgba(56,189,248,0.08)" stroke="#7dd3fc" stroke-opacity="0.55" stroke-width="1.4" stroke-linejoin="round"/>

                            <!-- Front Open Isometric Folder Flap -->
                            <path class="neon-flow" d="M52 88 L90 66 L108 69 L196 20 C201 18 205 22 203 28 L178 122 L62 188 C56 191 52 187 52 181 Z"
                                  fill="rgba(14, 42, 112, 0.55)" stroke="url(#cyanGlow)" stroke-width="2.2" stroke-linejoin="round"/>

                            <!-- Stacked Isometric Document Sheets (Breathing Animation) -->
                            <g class="doc-sheet-3">
                                <path d="M120 156 L186 118 L242 148 L176 186 Z"
                                      fill="url(#paperFill)" stroke="#38bdf8" stroke-opacity="0.55" stroke-width="1.6" stroke-linejoin="round"/>
                            </g>
                            <g class="doc-sheet-2">
                                <path d="M120 144 L186 106 L242 136 L176 174 Z"
                                      fill="url(#paperFill)" stroke="#7dd3fc" stroke-opacity="0.75" stroke-width="1.7" stroke-linejoin="round"/>
                            </g>
                            <g class="doc-sheet-1">
                                <path d="M120 132 L186 94 L242 124 L176 162 Z"
                                      fill="rgba(15, 23, 42, 0.72)" stroke="#e0f2fe" stroke-width="2" stroke-linejoin="round"/>
                                <!-- Corner Fold -->
                                <path d="M222 113 L222 127 L242 124" stroke="#7dd3fc" stroke-width="1.5" stroke-linejoin="round"/>
                                <!-- Neon Text Lines on Top Document -->
                                <line x1="146" y1="132" x2="188" y2="108" stroke="#38bdf8" stroke-width="2" stroke-linecap="round"/>
                                <line x1="156" y1="139" x2="206" y2="111" stroke="#e0f2fe" stroke-opacity="0.85" stroke-width="1.8" stroke-linecap="round"/>
                                <line x1="166" y1="146" x2="212" y2="120" stroke="#7dd3fc" stroke-opacity="0.7" stroke-width="1.8" stroke-linecap="round"/>
                                <line x1="175" y1="152" x2="203" y2="136" stroke="#38bdf8" stroke-opacity="0.55" stroke-width="1.8" stroke-linecap="round"/>
                            </g>

                            <!-- Glowing Cyber Nodes -->
                            <circle cx="185" cy="20" r="3.5" fill="#e0f2fe"/>
                            <circle cx="52" cy="184" r="3.5" fill="#38bdf8"/>
                            <circle cx="242" cy="124" r="3.5" fill="#7dd3fc"/>
                        </svg>
                    </div>
                </div>

                <h1 class="hero-headline">
                    Kelola Arsip &amp; Persuratan<br>
                    <span class="accent-gradient">Lebih Terstruktur</span>
                </h1>

                <p class="hero-desc">
                    Sistem informasi kearsipan modern dengan klasifikasi berjenjang, Jadwal Retensi Arsip (JRA), verifikasi surat keluar, dan penyimpanan berkas privat.
                </p>

                <div class="status-pills">
                    <span class="status-pill"><i class="bi bi-diagram-2-fill"></i> Terstruktur</span>
                    <span class="status-pill"><i class="bi bi-shield-lock-fill"></i> Terenkripsi</span>
                    <span class="status-pill"><i class="bi bi-lightning-charge-fill"></i> Real-time</span>
                    <span class="status-pill"><i class="bi bi-patch-check-fill"></i> ANRI / SRIKANDI</span>
                </div>
            </div>

            <div class="hero-footer">
                <span>&copy; {{ date('Y') }} {{ config('app.name', 'Arsiparis') }}</span>
                <span>Developed by: Izra Rafif Rabbani | 231011401731</span>
            </div>
        </section>

        <!-- RIGHT 50% — CLEAN WHITE LOGIN FORM -->
        <section class="form-panel">
            <div class="form-box">
                <h2 class="form-title">Masuk ke {{ config('app.name', 'Arsiparis') }}</h2>
                <p class="form-subtitle">Silakan masukkan kredensial akun Anda untuk melanjutkan.</p>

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
                        <label for="email" class="field-label">Email</label>
                        <div class="input-wrap">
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
                        <label for="password" class="field-label">Kata Sandi</label>
                        <div class="input-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control has-toggle @error('password') is-invalid @enderror"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••••">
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
                                Ingat saya
                            </label>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-masuk">
                        <span class="btn-content d-inline-flex align-items-center gap-2">
                            <span>Masuk</span>
                            <i class="bi bi-arrow-right btn-arrow"></i>
                        </span>
                    </button>
                </form>

                <div class="form-note">
                    <i class="bi bi-shield-check"></i>
                    <span>Akses terbatas &bull; Akun dikelola oleh Administrator</span>
                </div>

                <div class="mobile-footer">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Arsiparis') }} &bull; Developed by: Izra Rafif Rabbani | 231011401731
                </div>
            </div>
        </section>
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

        // Submit loading spinner
        const loginForm = document.getElementById('loginForm');
        const submitBtn = loginForm.querySelector('.btn-masuk');
        loginForm.addEventListener('submit', function() {
            submitBtn.classList.add('loading');
        });

        // Futuristic Constellation Particles + Subtle 3D Tilt on Left Panel
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const heroPanel = document.getElementById('heroPanel');
        const canvas = document.getElementById('heroParticles');
        const isoSvgWrap = document.getElementById('isoSvgWrap');

        if (!prefersReducedMotion && heroPanel && canvas) {
            const ctx = canvas.getContext('2d');
            let width = 0;
            let height = 0;
            let particles = [];
            const pointer = { x: -999, y: -999 };

            function resizeCanvas() {
                width = heroPanel.clientWidth;
                height = heroPanel.clientHeight;
                if (!width || !height) return;
                canvas.width = width;
                canvas.height = height;
                const count = Math.min(44, Math.max(20, Math.floor((width * height) / 14000)));
                particles = Array.from({ length: count }, () => ({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: (Math.random() - 0.5) * 0.55,
                    vy: (Math.random() - 0.5) * 0.55,
                    r: Math.random() * 1.8 + 1.1
                }));
            }

            heroPanel.addEventListener('mousemove', (e) => {
                const rect = heroPanel.getBoundingClientRect();
                pointer.x = e.clientX - rect.left;
                pointer.y = e.clientY - rect.top;

                if (isoSvgWrap) {
                    const rx = ((pointer.y / rect.height) - 0.5) * -12;
                    const ry = ((pointer.x / rect.width) - 0.5) * 14;
                    isoSvgWrap.style.transform = `rotateX(${rx}deg) rotateY(${ry}deg)`;
                }
            });

            heroPanel.addEventListener('mouseleave', () => {
                pointer.x = -999;
                pointer.y = -999;
                if (isoSvgWrap) {
                    isoSvgWrap.style.transform = '';
                }
            });

            function drawParticles() {
                if (width && height) {
                    ctx.clearRect(0, 0, width, height);

                    for (let i = 0; i < particles.length; i++) {
                        const p = particles[i];
                        p.x += p.vx;
                        p.y += p.vy;

                        if (p.x < 0 || p.x > width) p.vx *= -1;
                        if (p.y < 0 || p.y > height) p.vy *= -1;

                        // Connect nearby particles
                        for (let j = i + 1; j < particles.length; j++) {
                            const q = particles[j];
                            const dx = p.x - q.x;
                            const dy = p.y - q.y;
                            const dist = Math.hypot(dx, dy);
                            if (dist < 120) {
                                ctx.strokeStyle = `rgba(56, 189, 248, ${(1 - dist / 120) * 0.22})`;
                                ctx.lineWidth = 1;
                                ctx.beginPath();
                                ctx.moveTo(p.x, p.y);
                                ctx.lineTo(q.x, q.y);
                                ctx.stroke();
                            }
                        }

                        // Connect to cursor
                        const md = Math.hypot(p.x - pointer.x, p.y - pointer.y);
                        if (md < 145) {
                            ctx.strokeStyle = `rgba(125, 211, 252, ${(1 - md / 145) * 0.45})`;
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
                }
                requestAnimationFrame(drawParticles);
            }

            resizeCanvas();
            window.addEventListener('resize', resizeCanvas);
            requestAnimationFrame(drawParticles);
        }
    </script>
</body>
</html>
