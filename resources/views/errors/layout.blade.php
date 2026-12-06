<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') - @yield('title') | {{ config('app.name', 'Arsiparis') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --err-accent: @yield('accent', '#2563eb');
            --err-accent-dark: @yield('accent-dark', '#1d4ed8');
            --err-accent-soft: @yield('accent-soft', 'rgba(37, 99, 235, 0.12)');
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(circle at 15% 15%, rgba(37, 99, 235, 0.22), transparent 40%),
                radial-gradient(circle at 85% 85%, rgba(30, 60, 114, 0.28), transparent 45%),
                linear-gradient(145deg, #0b1530 0%, #15294f 50%, #0f172a 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            color: #0f172a;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 28px 28px;
            pointer-events: none;
        }

        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .error-shell {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 560px;
            animation: cardEnter 0.5s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #e2e8f0;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.4px;
            backdrop-filter: blur(8px);
            margin-bottom: 1.25rem;
        }

        .error-card {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(2, 6, 23, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .error-top-bar {
            height: 6px;
            background: linear-gradient(90deg, var(--err-accent) 0%, var(--err-accent-dark) 100%);
        }

        .error-body {
            padding: 2.5rem 2.25rem 2rem;
            text-align: center;
        }

        .error-icon-wrap {
            width: 82px;
            height: 82px;
            margin: 0 auto 1.25rem;
            border-radius: 22px;
            background: var(--err-accent-soft);
            color: var(--err-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.35rem;
            animation: floatSlow 3.4s ease-in-out infinite;
            box-shadow: 0 10px 24px var(--err-accent-soft);
        }

        .error-code {
            display: inline-block;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--err-accent);
            background: var(--err-accent-soft);
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 0.75rem;
        }

        .error-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 0.6rem;
            letter-spacing: -0.3px;
        }

        .error-subtitle {
            font-size: 0.92rem;
            color: #64748b;
            margin-bottom: 1.4rem;
            line-height: 1.6;
        }

        .error-detail-box {
            text-align: left;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid var(--err-accent);
            border-radius: 12px;
            padding: 1rem 1.15rem;
            margin-bottom: 1.6rem;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .error-detail-box i {
            color: var(--err-accent);
            font-size: 1.15rem;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .error-detail-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            margin-bottom: 2px;
        }

        .error-detail-text {
            font-size: 0.93rem;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.5;
            margin: 0;
        }

        .error-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }

        .btn-err-primary {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.65rem 1.35rem;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.28);
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
        }

        .btn-err-primary:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.38);
        }

        .btn-err-secondary {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #334155;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.65rem 1.25rem;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: transform 0.25s ease, background-color 0.2s ease;
        }

        .btn-err-secondary:hover {
            background: #e2e8f0;
            color: #0f172a;
            transform: translateY(-2px);
        }

        .error-meta {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 0.85rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 0.78rem;
            color: #64748b;
        }

        .error-footer {
            margin-top: 1.25rem;
            text-align: center;
            font-size: 0.8rem;
            color: rgba(226, 232, 240, 0.75);
        }

        @media (max-width: 576px) {
            .error-body {
                padding: 2rem 1.35rem 1.6rem;
            }
            .error-title {
                font-size: 1.38rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .error-shell,
            .error-icon-wrap {
                animation: none;
            }
            .btn-err-primary,
            .btn-err-secondary {
                transition: none;
            }
        }
    </style>
</head>
<body>
    <div class="error-shell">
        <div class="text-center">
            <span class="brand-pill">
                <i class="bi bi-folder2-open"></i>
                {{ strtoupper(config('app.name', 'ARSIPARIS')) }}
            </span>
        </div>

        <div class="error-card">
            <div class="error-top-bar"></div>
            <div class="error-body">
                <div class="error-icon-wrap">
                    <i class="bi @yield('icon', 'bi-exclamation-triangle')"></i>
                </div>

                <div class="error-code">Error @yield('code')</div>
                <h1 class="error-title">@yield('title')</h1>
                <p class="error-subtitle">@yield('subtitle')</p>

                @hasSection('message')
                    <div class="error-detail-box">
                        <i class="bi bi-info-circle-fill"></i>
                        <div>
                            <div class="error-detail-label">Keterangan Sistem</div>
                            <p class="error-detail-text">@yield('message')</p>
                        </div>
                    </div>
                @endif

                <div class="error-actions">
                    <button type="button" onclick="window.history.back()" class="btn-err-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </button>

                    @yield('extra-actions')

                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-err-primary">
                            <i class="bi bi-house-door"></i> Ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-err-primary">
                            <i class="bi bi-box-arrow-in-right"></i> Halaman Login
                        </a>
                    @endauth
                </div>
            </div>

            <div class="error-meta">
                <span>
                    <i class="bi bi-link-45deg"></i>
                    <code>/{{ request()->path() }}</code>
                </span>
                @auth
                    <span>
                        <i class="bi bi-person-badge"></i>
                        {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                    </span>
                @endauth
            </div>
        </div>

        <div class="error-footer">
            &copy; {{ date('Y') }} {{ config('app.name', 'Arsiparis') }} &bull; Developed by: Izra Rafif Rabbani | 231011401731
        </div>
    </div>
</body>
</html>
