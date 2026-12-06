<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Arsiparis') }} - @yield('title')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-width: 250px;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            z-index: 1000;
            transition: all 0.3s;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h4 {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 600;
        }
        
        .sidebar-menu {
            padding: 1rem 0;
        }
        
        .sidebar-menu .menu-item {
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-menu .menu-item:hover,
        .sidebar-menu .menu-item.active {
            background-color: rgba(255,255,255,0.1);
            color: white;
        }
        
        .sidebar-menu .menu-item i {
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        
        /* Top Navbar */
        .top-navbar {
            background: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        
        /* Content Area */
        .content-area {
            padding: 2rem;
        }
        
        /* Cards */
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.08);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.11);
        }
        
        .stat-card .icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }

        /* Unified Gradient Stat Cards & Panels (gaya Penyusutan & JRA) */
        @keyframes jraFadeUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .jra-card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            position: relative;
            opacity: 0;
            animation: jraFadeUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            animation-delay: var(--delay, 0ms);
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.32s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .jra-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 70%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.22), transparent);
            transform: skewX(-20deg);
            transition: left 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }

        .jra-card:hover::before {
            left: 140%;
        }

        .jra-card:hover {
            transform: translateY(-6px) scale(1.01);
        }

        .jra-card-primary {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.24);
        }
        .jra-card-primary:hover {
            box-shadow: 0 14px 28px rgba(37, 99, 235, 0.38);
        }

        .jra-card-danger {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            box-shadow: 0 8px 20px rgba(220, 38, 38, 0.24);
        }
        .jra-card-danger:hover {
            box-shadow: 0 14px 28px rgba(220, 38, 38, 0.38);
        }

        .jra-card-success {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.24);
        }
        .jra-card-success:hover {
            box-shadow: 0 14px 28px rgba(22, 163, 74, 0.38);
        }

        .jra-card-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            box-shadow: 0 8px 20px rgba(217, 119, 6, 0.24);
        }
        .jra-card-warning:hover {
            box-shadow: 0 14px 28px rgba(217, 119, 6, 0.38);
        }

        .jra-card-info {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            box-shadow: 0 8px 20px rgba(2, 132, 199, 0.24);
        }
        .jra-card-info:hover {
            box-shadow: 0 14px 28px rgba(2, 132, 199, 0.38);
        }

        .jra-card-purple {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.24);
        }
        .jra-card-purple:hover {
            box-shadow: 0 14px 28px rgba(99, 102, 241, 0.38);
        }

        .jra-icon-badge {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.3s ease;
        }

        .jra-card:hover .jra-icon-badge {
            transform: scale(1.12) rotate(-6deg);
            background: rgba(255, 255, 255, 0.3);
        }

        .jra-label {
            font-weight: 600;
            letter-spacing: 0.2px;
            opacity: 0.92;
        }

        .jra-count {
            font-size: 2.1rem;
            line-height: 1.15;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .jra-card:hover .jra-count {
            transform: translateX(3px);
        }

        .jra-bg-icon {
            position: absolute;
            right: -10px;
            bottom: -18px;
            font-size: 5.5rem;
            opacity: 0.12;
            pointer-events: none;
            transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.4s ease;
        }

        .jra-card:hover .jra-bg-icon {
            transform: scale(1.12) rotate(-8deg);
            opacity: 0.2;
        }

        .jra-panel {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .jra-panel:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.1) !important;
        }

        @media (prefers-reduced-motion: reduce) {
            .jra-card {
                animation: none;
                opacity: 1;
            }
            .jra-card,
            .jra-card::before,
            .jra-icon-badge,
            .jra-count,
            .jra-bg-icon,
            .jra-panel,
            .stat-card {
                transition: none;
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                left: calc(var(--sidebar-width) * -1);
            }
            
            .sidebar.show {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <i class="bi bi-folder2-open" style="font-size: 2rem;"></i>
            <h4>ARSIPARIS</h4>
            <small>Tata Usaha</small>
        </div>
        
        <div class="sidebar-menu">
            <x-sidebar />
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="top-navbar d-flex justify-content-between align-items-center">
            <div>
                <button class="btn btn-sm btn-outline-primary d-md-none" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 d-inline-block ms-2">@yield('page-title')</h5>
            </div>

            <div class="dropdown me-3">
                <a href="#" class="position-relative text-decoration-none" 
                id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell fs-4 text-dark"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                        id="notif-badge" style="display: none;">
                        0
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow" style="width: 350px; max-height: 400px; overflow-y: auto;">
                    <div class="dropdown-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Notifikasi</h6>
                        <a href="{{ route('notifikasi.index') }}" class="small">Lihat Semua</a>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div id="notif-preview-list">
                        <div class="text-center py-3">
                            <div class="spinner-border spinner-border-sm" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" 
                   data-bs-toggle="dropdown">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random" 
                         alt="Avatar" class="rounded-circle me-2" width="35" height="35">
                    <div class="text-start">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small class="d-block text-muted">{{ ucfirst(auth()->user()->role) }}</small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person"></i> Profil
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Content Area -->
        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="bg-white border-top mt-5 py-3">
            <div class="container-fluid px-4">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <small class="text-muted">
                            &copy; {{ date('Y') }} Arsiparis. All rights reserved.
                        </small>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <small class="text-muted">
                            <strong>Developed by:</strong> 
                            Izra Rafif Rabbani | 231011401731
                        </small>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Sidebar Toggle for Mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });

        // Auto hide alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
    
    @stack('scripts')

    <!-- Notifikasi Real-time Script -->
    <script>
    const jsonHeaders = {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
    };

    let notifInterval = null;

    // Load notifikasi preview
    function loadNotifikasiPreview() {
        fetch('{{ route("notifikasi.unread-count") }}', {
            headers: jsonHeaders,
            credentials: 'same-origin'
        })
            .then(response => {
                if (response.status === 401 || response.status === 419) {
                    if (notifInterval) {
                        clearInterval(notifInterval);
                        notifInterval = null;
                    }
                    return null;
                }
                if (!response.ok) return null;
                return response.json();
            })
            .then(data => {
                if (!data) return;
                const badge = document.getElementById('notif-badge');
                if (!badge) return;
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'block';
                } else {
                    badge.style.display = 'none';
                }
            })
            .catch(() => {});
    }

    // Load preview list saat dropdown dibuka
    document.getElementById('notifDropdown')?.addEventListener('click', function() {
        fetch('{{ route("notifikasi.latest") }}', {
            headers: jsonHeaders,
            credentials: 'same-origin'
        })
            .then(response => response.ok ? response.json() : null)
            .then(data => {
                if (data && data.html) {
                    document.getElementById('notif-preview-list').innerHTML = data.html;
                }
            })
            .catch(() => {});
    });

    // Hentikan polling sebelum form logout dikirim
    document.querySelectorAll('form[action*="logout"]').forEach(form => {
        form.addEventListener('submit', function() {
            if (notifInterval) {
                clearInterval(notifInterval);
                notifInterval = null;
            }
        });
    });

    // Update badge setiap 30 detik
    notifInterval = setInterval(loadNotifikasiPreview, 30000);

    // Load pertama kali
    loadNotifikasiPreview();
    </script>
</body>
</html>