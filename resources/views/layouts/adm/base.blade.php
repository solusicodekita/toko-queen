<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | Toko Queen</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #f59e0b;
            --accent-color: #8b5cf6;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1f2937;
            --light-color: #f9fafb;
            --border-radius: 16px;
            --box-shadow: 0 8px 32px rgba(99,102,241,0.12);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            font-family: 'Nunito', sans-serif;
            color: var(--dark-color);
            line-height: 1.6;
        }
        
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: -280px;
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, #6366f1 0%, #8b5cf6 100%);
            z-index: 200;
            transition: var(--transition);
            box-shadow: var(--box-shadow);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        
        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.03)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.03)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.02)"/><circle cx="10" cy="60" r="0.5" fill="rgba(255,255,255,0.02)"/><circle cx="90" cy="40" r="0.5" fill="rgba(255,255,255,0.02)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }
        
        .sidebar.active {
            left: 0;
        }
        
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.6);
            z-index: 199;
            backdrop-filter: blur(8px);
            transition: var(--transition);
        }
        
        .sidebar.active ~ .sidebar-overlay {
            display: block;
        }
        
        @media (max-width: 1023px) {
            .sidebar-overlay {
                background: rgba(0,0,0,0.7);
                backdrop-filter: blur(12px);
            }
        }
        
        /* Desktop - Sidebar always visible */
        @media (min-width: 1024px) {
            .sidebar { 
                left: 0; 
                width: 280px; 
            }
            .sidebar-overlay { 
                display: none !important; 
            }
            .sidebar-toggle { 
                display: none !important; 
            }
            .sidebar-close {
                display: none !important;
            }
        }
        
        /* Tablet - Sidebar hidden by default, can be toggled */
        @media (max-width: 1023px) and (min-width: 768px) {
            .sidebar {
                left: -280px;
                width: 280px;
            }
            
            .sidebar.active {
                left: 0;
            }
            
            .sidebar-toggle {
                display: block !important;
                box-shadow: 0 4px 20px rgba(99,102,241,0.4), 0 0 0 1px rgba(255,255,255,0.1), 0 0 20px rgba(99,102,241,0.3);
            }
            
            .sidebar-close {
                display: block !important;
            }
        }
        
        /* Mobile - Sidebar hidden by default, can be toggled */
        @media (max-width: 767px) {
            .sidebar {
                left: -260px;
                width: 260px;
            }
            
            .sidebar.active {
                left: 0;
            }
            
            .sidebar-toggle {
                display: block !important;
                box-shadow: 0 4px 20px rgba(99,102,241,0.4), 0 0 0 1px rgba(255,255,255,0.1), 0 0 20px rgba(99,102,241,0.3);
            }
            
            .sidebar-close {
                display: block !important;
            }
        }
        
        /* Small Mobile - Sidebar hidden by default, can be toggled */
        @media (max-width: 480px) {
            .sidebar {
                left: -240px;
                width: 240px;
            }
            
            .sidebar.active {
                left: 0;
            }
            
            .sidebar-toggle {
                box-shadow: 0 4px 20px rgba(99,102,241,0.4), 0 0 0 1px rgba(255,255,255,0.1), 0 0 20px rgba(99,102,241,0.3);
            }
        }
        
        .sidebar-toggle {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 300;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 1.1rem;
            box-shadow: 0 4px 20px rgba(99,102,241,0.4), 0 0 0 1px rgba(255,255,255,0.1);
            display: none;
            transition: var(--transition);
            backdrop-filter: blur(10px);
            cursor: pointer;
        }
        
        .sidebar-toggle:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99,102,241,0.4);
            background: linear-gradient(135deg, #8b5cf6, #6366f1);
        }
        
        .sidebar-toggle:active {
            transform: translateY(0);
            box-shadow: 0 2px 10px rgba(99,102,241,0.3);
        }
        
        .sidebar-close {
            display: none;
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255,255,255,0.15);
            border: none;
            color: #fff;
            font-size: 1.2rem;
            z-index: 201;
            border-radius: 10px;
            padding: 10px;
            transition: var(--transition);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
            cursor: pointer;
        }
        
        .sidebar-close:hover {
            background: rgba(255,255,255,0.2);
            transform: rotate(90deg);
            box-shadow: 0 4px 16px rgba(0,0,0,0.2);
        }
        
        .sidebar-close:active {
            transform: rotate(90deg) scale(0.95);
        }
        
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
            border-radius: 3px;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 3px;
        }
        
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.5);
        }
        
        .sidebar .logo {
            text-align: center;
            padding: 2rem 1.5rem 1.5rem 1.5rem;
            position: relative;
            z-index: 1;
            background: rgba(255,255,255,0.05);
            margin: 1rem;
            border-radius: 16px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar .logo img {
            height: 60px;
            margin-bottom: 0.75rem;
            filter: drop-shadow(0 4px 16px rgba(245, 158, 11, 0.4));
            transition: var(--transition);
            border-radius: 8px;
            padding: 4px;
            background: rgba(245, 158, 11, 0.1);
        }
        
        .sidebar .logo img:hover {
            transform: scale(1.05) rotate(-2deg);
            filter: drop-shadow(0 6px 20px rgba(245, 158, 11, 0.6));
        }
        
        .sidebar .brand {
            color: var(--secondary-color);
            font-weight: 800;
            font-size: 1.4rem;
            letter-spacing: 2px;
            text-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
            margin-top: 0.25rem;
            font-family: 'Nunito', sans-serif;
            position: relative;
            z-index: 1;
        }
        
        .sidebar .sidebar-user-info {
            margin: 1rem 1.5rem 0 1.5rem;
            text-align: center;
            background: rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 1.25rem 1rem;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.15);
            position: relative;
            z-index: 1;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .sidebar .sidebar-user-info .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--secondary-color), #f97316);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.75rem auto;
            font-size: 1.5rem;
            color: #fff;
            box-shadow: 0 4px 16px rgba(245, 158, 11, 0.3);
            transition: var(--transition);
        }
        
        .sidebar .sidebar-user-info .user-avatar:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
        }
        
        .sidebar .sidebar-user-info span {
            display: block;
            font-weight: 700;
            font-size: 1rem;
            color: #fff;
            margin-bottom: 0.25rem;
        }
        
        .sidebar .sidebar-user-info span:last-child {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            color: var(--secondary-color);
            font-weight: 600;
            gap: 0.5rem;
        }
        
        .sidebar nav,
        .sidebar-nav {
            flex: 1 1 auto;
            margin-top: 2rem;
            overflow-y: auto;
            padding: 0 1rem;
            position: relative;
            z-index: 1;
        }
        
        .sidebar .nav-link {
            color: #fff;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            border-radius: 12px;
            margin-bottom: 0.5rem;
            transition: var(--transition);
            font-size: 1.05rem;
            font-weight: 600;
            position: relative;
            overflow: hidden;
            text-decoration: none;
        }
        
        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s;
        }
        
        .sidebar .nav-link:hover::before {
            left: 100%;
        }
        
        .sidebar .nav-link:hover {
            text-decoration: none;
            color: #fff;
        }
        
        .sidebar .nav-link i {
            margin-right: 15px;
            font-size: 1.3rem;
            width: 24px;
            text-align: center;
        }
        
        .sidebar .nav-link.active, 
        .sidebar .nav-link:hover {
            background: linear-gradient(135deg, rgba(245,158,11,0.2), rgba(249,115,22,0.2));
            color: var(--secondary-color);
            transform: translateX(8px);
            box-shadow: 0 4px 20px rgba(245,158,11,0.3);
        }
        
        .sidebar .logout-btn {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            font-weight: 700;
            margin: 2rem 1.5rem;
            width: calc(100% - 3rem);
            transition: var(--transition);
            position: relative;
            z-index: 1;
            font-size: 1.05rem;
        }
        
        .sidebar .logout-btn:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
        }
        
        .sidebar .copyright {
            color: rgba(255,255,255,0.7);
            text-align: center;
            font-size: 0.9rem;
            margin-top: auto;
            padding: 1.5rem;
            position: relative;
            z-index: 1;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 3rem 2rem 2rem 2rem;
            min-height: 100vh;
            transition: var(--transition);
        }
        
        /* Tablet and Mobile - Main content adjustments */
        @media (max-width: 1023px) {
            .main-content {
                margin-left: 0 !important;
                padding: 4rem 2rem 2rem 2rem;
            }
            
            .sidebar {
                top: 0;
                height: 100vh;
                padding-top: 0;
                overflow-y: auto;
            }
            
            .sidebar .logo {
                padding-top: 1.5rem;
            }
            
            .navbar .navbar-brand .logo-img {
                height: 30px;
            }
            
            .navbar .navbar-brand .brand-text {
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 767px) {
            .main-content {
                padding: 3.5rem 1.5rem 2rem 1.5rem;
            }
            
            .navbar {
                padding: 0.75rem 1rem;
                margin-bottom: 0.75rem;
            }
            
            .sidebar-toggle {
                top: 15px;
                left: 15px;
                padding: 10px 12px;
                font-size: 1rem;
            }
            
            .sidebar-close {
                top: 15px;
                right: 15px;
                padding: 8px 10px;
                font-size: 1.1rem;
            }
            
            .sidebar-nav {
                margin-top: 1.5rem;
                padding: 0 0.75rem;
            }
            
            .sidebar-nav .nav-link {
                padding: 0.75rem 1rem;
                font-size: 1rem;
                margin-bottom: 0.25rem;
            }
            
            .sidebar-nav .nav-link i {
                font-size: 1.1rem;
                margin-right: 12px;
            }
            
            .navbar .navbar-brand .logo-img {
                height: 28px;
            }
            
            .navbar .navbar-brand .brand-text {
                font-size: 1rem;
            }
            
            .sidebar .logo {
                padding: 1.5rem 1rem 1rem 1rem;
                margin: 0.5rem;
            }
            
            .sidebar .logo img {
                height: 50px;
            }
            
            .sidebar .brand {
                font-size: 1.2rem;
            }
            
            .sidebar .sidebar-user-info {
                margin: 0.75rem 1rem 0 1rem;
                padding: 1rem 0.75rem;
            }
            
            .sidebar .sidebar-user-info .user-avatar {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }
            
            .sidebar .sidebar-user-info span {
                font-size: 0.9rem;
            }
            
            .sidebar .sidebar-user-info span:last-child {
                font-size: 0.8rem;
            }
        }
        
        @media (max-width: 480px) {
            .main-content {
                padding: 3rem 1rem 2rem 1rem;
            }
            
            .navbar {
                margin-bottom: 0.5rem;
            }
            
            .sidebar-toggle {
                top: 10px;
                left: 10px;
                padding: 8px 10px;
                font-size: 0.9rem;
            }
            
            .sidebar-close {
                top: 10px;
                right: 10px;
                padding: 6px 8px;
                font-size: 1rem;
            }
            
            .sidebar-nav {
                margin-top: 1rem;
                padding: 0 0.5rem;
            }
            
            .sidebar-nav .nav-link {
                padding: 0.6rem 0.75rem;
                font-size: 0.9rem;
                margin-bottom: 0.2rem;
            }
            
            .sidebar-nav .nav-link i {
                font-size: 1rem;
                margin-right: 10px;
            }
        }
        
        /* Navbar */
        .navbar {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0,0,0,0.1);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
        }
        
        .navbar-brand {
            font-weight: 800;
            color: var(--primary-color);
            font-size: 1.5rem;
        }
        
        .navbar .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: var(--transition);
        }
        
        .navbar .navbar-brand:hover {
            transform: translateY(-1px);
        }
        
        .navbar .navbar-brand .logo-img {
            height: 35px;
            width: auto;
            filter: drop-shadow(0 2px 4px rgba(245, 158, 11, 0.3));
            transition: var(--transition);
            border-radius: 6px;
            padding: 2px;
            background: rgba(245, 158, 11, 0.1);
        }
        
        .navbar .navbar-brand:hover .logo-img {
            transform: scale(1.05);
            filter: drop-shadow(0 4px 8px rgba(245, 158, 11, 0.4));
        }
        
        .navbar .navbar-brand .brand-text {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
            font-size: 1.3rem;
            letter-spacing: 1px;
        }
        
        .navbar-nav .nav-link {
            color: var(--dark-color);
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: var(--transition);
        }
        
        .navbar-nav .nav-link:hover {
            background: rgba(99,102,241,0.1);
            color: var(--primary-color);
        }
        
        /* Cards and Components */
        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            transition: var(--transition);
        }
        
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(99,102,241,0.15);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: #fff;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            border: none;
            font-weight: 700;
        }
        
        .btn {
            border-radius: 12px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--accent-color), var(--primary-color));
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99,102,241,0.3);
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success-color), #059669);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, var(--warning-color), #f97316);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
        }
        
        .form-control {
            border-radius: 12px;
            border: 2px solid #e9ecef;
            transition: var(--transition);
        }
        
        .form-control:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.25);
        }
        
        /* Table Styles */
        .table {
            border-radius: var(--border-radius);
            overflow: hidden;
        }
        
        .table thead th {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: #fff;
            border: none;
            font-weight: 700;
        }
        
        /* Alert Styles */
        .alert {
            border-radius: var(--border-radius);
            border: none;
            font-weight: 600;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
        }
        
        .alert-warning {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            color: #856404;
        }
        
        .alert-info {
            background: linear-gradient(135deg, #d1ecf1, #bee5eb);
            color: #0c5460;
        }
        
        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .main-content {
                padding: 1rem;
            }
            
            .navbar {
                padding: 0.75rem 1rem;
            }
            
            .card {
                margin-bottom: 1rem;
            }
        }
    </style>
    @yield('css')
</head>
<body>
    <!-- Sidebar Toggle Button -->
    <button class="sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <button class="sidebar-close" onclick="toggleSidebar()">
            <i class="fas fa-times"></i>
        </button>
        
        <div class="logo">
                                    <img src="{{ asset('images/tokoqueen2.png') }}" alt="Toko Queen Logo">
            <div class="brand">TOKO QUEEN</div>
        </div>
        
        <div class="sidebar-user-info">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <span>{{ Auth::user()->name }}</span>
            <span>
                <i class="fas fa-user-circle"></i>
                {{ '@' . Auth::user()->username ?? 'admin' }}
            </span>
        </div>
        
        <!-- Navigation Menu -->
        <nav class="sidebar-nav">
            <a href="{{ route('home') }}" class="nav-link {{ Request::is('home*') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            
            @if (auth()->user()->hasRole('admin'))
            <a href="{{ route('admin.category.index') }}" class="nav-link {{ Request::is('admin/category*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i>
                <span>Kategori</span>
            </a>
            
            <a href="{{ route('admin.items.index') }}" class="nav-link {{ Request::is('admin/items*') ? 'active' : '' }}">
                <i class="fas fa-box"></i>
                <span>Produk</span>
            </a>
            
            <a href="{{ route('admin.warehouse.index') }}" class="nav-link {{ Request::is('admin/warehouse*') ? 'active' : '' }}">
                <i class="fas fa-warehouse"></i>
                <span>Gudang</span>
            </a>
            
            <a href="{{ route('admin.stock.index') }}" class="nav-link {{ Request::is('admin/stock*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i>
                <span>Stok Opname</span>
            </a>
            
            <a href="{{ route('admin.live_stock.index') }}" class="nav-link {{ Request::is('admin/live_stock*') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                <span>Live Stock</span>
            </a>
            
            <a href="{{ route('admin.in_stock.index') }}" class="nav-link {{ Request::is('admin/in_stock*') ? 'active' : '' }}">
                <i class="fas fa-arrow-right-to-bracket"></i>
                <span>Stok Masuk</span>
            </a>
            
            <a href="{{ route('admin.out_stock.index') }}" class="nav-link {{ Request::is('admin/out_stock*') ? 'active' : '' }}">
                <i class="fas fa-arrow-right-from-bracket"></i>
                <span>Stok Keluar</span>
            </a>
            
            <a href="{{ route('admin.adjustment_stock.index') }}" class="nav-link {{ Request::is('admin/adjustment_stock*') ? 'active' : '' }}">
                <i class="fas fa-sliders"></i>
                <span>Adjustment Stock</span>
            </a>
            
            <a href="{{ route('admin.laporan_transaksi.index') }}" class="nav-link {{ Request::is('admin/laporan_transaksi*') ? 'active' : '' }}">
                <i class="fas fa-file-lines"></i>
                <span>Laporan Transaksi</span>
            </a>
            
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ Request::is('admin/users*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>
            
            <a href="{{ route('admin.pengaturan.index') }}" class="nav-link {{ Request::is('admin/pengaturan*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i>
                <span>Pengaturan</span>
            </a>
            @endif
        </nav>
        
        <!-- Logout Button -->
        <form method="POST" action="{{ route('logout') }}" style="margin-top: auto;">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </button>
        </form>
        
        <div class="copyright">
            © {{ date('Y') }} Toko Queen<br>
            All rights reserved
        </div>
    </div>
    
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>
    
    <!-- Main Content -->
    <div class="main-content">
        @include('layouts.adm.navbar')
        
        @include('layouts.adm.alert')
        
        @yield('content')
        
        @include('layouts.adm.footer')
    </div>
    
    @include('layouts.adm.js')
    @yield('js')
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            
            console.log('Toggle sidebar clicked');
            console.log('Current sidebar state:', sidebar.classList.contains('active'));
            
            sidebar.classList.toggle('active');
            
            console.log('New sidebar state:', sidebar.classList.contains('active'));
            
            // Prevent body scroll when sidebar is open on mobile
            if (window.innerWidth < 1024) {
                if (sidebar.classList.contains('active')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                }
            }
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.querySelector('.sidebar-toggle');
            const overlay = document.querySelector('.sidebar-overlay');
            
            if (window.innerWidth < 1024) {
                if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
                    sidebar.classList.remove('active');
                    document.body.style.overflow = '';
                }
            }
        });
        
        // Close sidebar on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const sidebar = document.getElementById('sidebar');
                if (sidebar.classList.contains('active')) {
                    toggleSidebar();
                }
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth >= 1024) {
                sidebar.classList.add('active');
                document.body.style.overflow = '';
            } else {
                sidebar.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
        
        // Initialize sidebar state on page load
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.querySelector('.sidebar-toggle');
            
            console.log('Page loaded');
            console.log('Window width:', window.innerWidth);
            console.log('Sidebar toggle visible:', sidebarToggle.style.display !== 'none');
            
            if (window.innerWidth >= 1024) {
                sidebar.classList.add('active');
            } else {
                sidebar.classList.remove('active');
            }
        });
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                if (alert.classList.contains('alert-dismissible')) {
                    const closeButton = alert.querySelector('.btn-close');
                    if (closeButton) {
                        closeButton.click();
                    }
                }
            });
        }, 5000);
    </script>
</body>
</html>
