<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Arsip Surat Polres Pangandaran</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-width: 250px;
            --primary-color: #1a5490;
            --sidebar-bg: #000000ff;
            --sidebar-hover: #000000ff;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: white;
            overflow-y: auto;
            transition: all 0.3s;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 20px;
            background: #1a252f;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .sidebar-logo {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-logo img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .sidebar-title {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .sidebar-header h4 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.3;
        }

        .sidebar-header small {
            font-size: 11px;
            opacity: 0.8;
            display: block;
            margin-top: 2px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: #ecf0f1;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .sidebar-menu li a:hover {
            background: var(--sidebar-hover);
            border-left-color: #3498db;
        }

        .sidebar-menu li a.active {
            background: var(--sidebar-hover);
            border-left-color: #3498db;
            font-weight: 600;
        }

        .sidebar-menu li a i {
            margin-right: 12px;
            font-size: 18px;
            width: 25px;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            background: #f8f9fa;
        }

        .top-navbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .content-wrapper {
            padding: 30px;
        }

        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        .card-header {
            background: var(--primary-color);
            color: white;
            font-weight: 600;
            border-radius: 8px 8px 0 0 !important;
        }

        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background: #143d6e;
            border-color: #143d6e;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        /* Dropdown styling untuk user profile */
        .dropdown-menu {
            border: 1px solid rgba(0,0,0,0.1);
            border-radius: 10px;
            margin-top: 12px;
            padding: 8px 0;
        }

        .dropdown-item {
            transition: all 0.2s ease;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            padding-left: 24px;
            transform: translateX(2px);
        }

        .dropdown-header {
            font-weight: 600;
            color: #6c757d;
            padding: 8px 16px;
        }

        .user-profile.dropdown-toggle::after {
            display: none; /* hilangkan arrow default bootstrap */
        }

        .user-profile:hover {
            opacity: 0.85;
            background-color: rgba(0,0,0,0.03);
            border-radius: 8px;
            transition: all 0.2s;
        }

        /* Search Box Styles */
        .search-container {
            margin-bottom: 20px;
        }

        .search-box {
            position: relative;
            max-width: 500px;
        }

        .search-box input {
            padding-left: 45px;
            border-radius: 25px;
            border: 2px solid #e1e8ed;
            transition: all 0.3s;
        }

        .search-box input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(26, 84, 144, 0.15);
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 18px;
        }

        @media (max-width: 768px) {
            .sidebar {
                margin-left: calc(var(--sidebar-width) * -1);
            }

            .sidebar.active {
                margin-left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-toggle {
                display: block !important;
            }

            .search-box {
                max-width: 100%;
            }
        }

        .mobile-toggle {
            display: none;
        }

        .alert {
            border-radius: 8px;
            border: none;
        }

        .table {
            background: white;
        }

        .table thead {
            background: #f8f9fa;
        }



        /* Filter Badge */
        .filter-info {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            background: #e3f2fd;
            border-radius: 20px;
            font-size: 14px;
            color: #1976d2;
            margin-top: 10px;
        }

        .filter-info .btn-clear {
            background: none;
            border: none;
            color: #1976d2;
            cursor: pointer;
            padding: 0;
            font-size: 16px;
        }

        .filter-info .btn-clear:hover {
            color: #d32f2f;
        }

        @media print {
            .sidebar,
            .top-navbar,
            .btn,
            button,
            .alert,
            .pagination,
            .mobile-toggle,
            .filter-info,
            .action-buttons,
            .btn-group {
                display: none !important;
            }

            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }

            .content-wrapper {
                padding: 0 !important;
            }

            /* PENTING: Membuat gambar/surat menjadi hitam pekat */
            img {
                filter: contrast(300%) brightness(50%) grayscale(100%) !important;
                -webkit-filter: contrast(300%) brightness(50%) grayscale(100%) !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            .surat-image,
            .document-image,
            .card-body img,
            .preview-image img {
                filter: contrast(350%) brightness(40%) grayscale(100%) !important;
                -webkit-filter: contrast(350%) brightness(40%) grayscale(100%) !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            body, p, h1, h2, h3, h4, h5, h6, td, th, span, div {
                color: #000 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #000 !important;
                page-break-inside: avoid;
            }

            table, th, td {
                border: 1px solid #000 !important;
                color: #000 !important;
            }

            tr, img, table, .card {
                page-break-inside: avoid !important;
            }

            body {
                background: white !important;
            }
        }
    </style>

    @yield('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <!-- Logo Polres Pangandaran -->
               <img src="{{ asset('images/logo-polres.png') }}" alt="Logo Polres">
            </div>
            <div class="sidebar-title">
                <h4>BAG SDM Polres Pangandaran</h4>
                <small class="text-muted">Sistem Pengarsipan Surat SDM</small>
            </div>
        </div>

        <ul class="sidebar-menu mt-3">
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('surats.index') }}" class="{{ request()->routeIs('surats.*') ? 'active' : '' }}">
                    <i class="bi bi-folder2-open"></i>
                    <span>Arsip Surat</span>
                </a>
            </li>

            <li>
        <a href="{{ route('laporans.index') }}" class="{{ request()->routeIs('laporans.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span>Laporan</span>
        </a>
    </li>
    
    @if(Auth::user() && Auth::user()->role === 'admin')
    <li>
        <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>User Management</span>
        </a>
    </li>
    @endif
        </ul>

    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-navbar">
            <div>
                <button class="btn btn-outline-secondary mobile-toggle" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 d-inline-block ms-2">@yield('page-title', 'Dashboard')</h5>
            </div>

            <!-- User Profile dengan Dropdown -->
            <div class="dropdown">
                <div class="user-profile dropdown-toggle" role="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                    @if(Auth::user() && Auth::user()->profile_photo)
                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                             alt="Profile" 
                             class="user-avatar"
                             style="width: 40px; height: 40px; object-fit: cover;">
                    @else
                        <div class="user-avatar">
                            {{ optional(Auth::user())->name ? strtoupper(substr(optional(Auth::user())->name, 0, 1)) : '?' }}
                        </div>
                    @endif
                    <div>
                        <div class="fw-bold">{{ optional(Auth::user())->name ?? 'Guest' }}</div>
                        <small class="text-muted">
                            {{ optional(Auth::user())->role ? ucfirst(optional(Auth::user())->role) : 'Tidak Login' }}
                        </small>
                    </div>
                </div>
                
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown" style="min-width: 220px;">
                    <li>
                        <h6 class="dropdown-header text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">
                            <i class="bi bi-person-circle me-1"></i>Akun Saya
                        </h6>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    
                    <li>
                        <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('users.profile', Auth::user()) }}">
                            <i class="bi bi-person-circle me-2 text-primary" style="font-size: 18px;"></i>
                            <span>Profil Saya</span>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    
                    <li>
                        <a class="dropdown-item d-flex align-items-center py-2 text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-navbar').submit();">
                            <i class="bi bi-box-arrow-right me-2" style="font-size: 18px;"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <form id="logout-form-navbar" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>

        <div class="content-wrapper">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Terdapat kesalahan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        setTimeout(function() {
            let alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                let bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>

    @yield('scripts')
</body>
</html>