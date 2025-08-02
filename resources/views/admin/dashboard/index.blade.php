@extends('layouts.adm.base')
@section('title','Dashboard')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
<style>
    .dashboard-header {
        background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        color: #fff;
        padding: 2rem;
        border-radius: var(--border-radius);
        margin-top: 1rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    
    .dashboard-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="10" cy="60" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="90" cy="40" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        pointer-events: none;
    }
    
    .dashboard-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 1;
    }
    
    .dashboard-header p {
        font-size: 1.1rem;
        opacity: 0.9;
        position: relative;
        z-index: 1;
    }
    
    .dashboard-card {
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(20px);
        padding: 2rem;
        margin-bottom: 2rem;
        transition: var(--transition);
        min-height: 180px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.2);
    }
    
    .dashboard-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--secondary-color), var(--warning-color), var(--secondary-color));
        background-size: 200% 100%;
        animation: shimmer 3s ease-in-out infinite;
    }
    
    @keyframes shimmer {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    
    .dashboard-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 60px rgba(99,102,241,0.2);
    }
    
    .dashboard-card .icon-bg {
        position: absolute;
        top: -30px;
        right: -30px;
        font-size: 8rem;
        opacity: 0.08;
        z-index: 0;
        pointer-events: none;
        transition: var(--transition);
    }
    
    .dashboard-card:hover .icon-bg {
        transform: scale(1.1) rotate(5deg);
        opacity: 0.12;
    }
    
    .dashboard-card .icon-main {
        font-size: 3rem;
        margin-right: 1.5rem;
        color: #fff;
        z-index: 2;
        position: relative;
        filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
    }
    
    .dashboard-card .card-title {
        color: #fff;
        font-weight: 700;
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
        z-index: 2;
        position: relative;
    }
    
    .dashboard-card .card-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: #fff;
        z-index: 2;
        position: relative;
        text-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    
    .dashboard-card .card-desc {
        color: rgba(255,255,255,0.9);
        font-size: 1rem;
        margin-top: 1.5rem;
        z-index: 2;
        position: relative;
        font-weight: 500;
    }
    
    .dashboard-card .card-trend {
        position: absolute;
        top: 1rem;
        right: 1rem;
        z-index: 2;
        font-size: 0.9rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
    }
    
    .trend-up { color: #4caf50; }
    .trend-down { color: #f44336; }
    
    /* Gradient backgrounds for each card */
    .card-user { 
                    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
    }
    
    .card-transaction { 
                    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 50%, #0e7490 100%);
    }
    
    .card-income { 
                    background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
    }
    
    .card-product { 
                    background: linear-gradient(135deg, #f59e0b 0%, #f97316 50%, #ea580c 100%);
    }
    
    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }
    
    /* Recent Activity Card */
    .activity-card {
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(20px);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 2rem;
        border: 1px solid rgba(255,255,255,0.2);
    }
    
    .activity-card h3 {
        color: var(--primary-color);
        font-weight: 700;
        margin-bottom: 1.5rem;
        font-size: 1.4rem;
    }
    
    .activity-item {
        display: flex;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid rgba(0,0,0,0.1);
        transition: var(--transition);
    }
    
    .activity-item:last-child {
        border-bottom: none;
    }
    
    .activity-item:hover {
        background: rgba(26,35,126,0.05);
        border-radius: 8px;
        padding-left: 1rem;
        margin-left: -1rem;
        margin-right: -1rem;
    }
    
    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        font-size: 1.1rem;
        color: #fff;
    }
    
    .activity-icon.user { background: linear-gradient(135deg, #6366f1, #8b5cf6); }
    .activity-icon.transaction { background: linear-gradient(135deg, #06b6d4, #0891b2); }
    .activity-icon.income { background: linear-gradient(135deg, #10b981, #059669); }
    .activity-icon.product { background: linear-gradient(135deg, #f59e0b, #f97316); }
    
    .activity-content h4 {
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.25rem;
        font-size: 1rem;
    }
    
    .activity-content p {
        color: #6c757d;
        font-size: 0.9rem;
        margin: 0;
    }
    
    .activity-time {
        margin-left: auto;
        color: #adb5bd;
        font-size: 0.85rem;
        font-weight: 500;
    }
    
    /* Quick Actions */
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }
    
    .quick-action-btn {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff;
        border: none;
        border-radius: var(--border-radius);
        padding: 1.5rem;
        text-align: center;
        text-decoration: none;
        transition: var(--transition);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 120px;
    }
    
    .quick-action-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 40px rgba(99,102,241,0.3);
        color: #fff;
        text-decoration: none;
    }
    
    .quick-action-btn i {
        font-size: 2rem;
        margin-bottom: 0.75rem;
        color: var(--secondary-color);
    }
    
    .quick-action-btn span {
        font-weight: 600;
        font-size: 1rem;
    }
    
    /* Responsive Design */
    @media (max-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        
        .dashboard-header h1 {
            font-size: 2rem;
        }
        
        .dashboard-card {
            padding: 1.5rem;
            min-height: 150px;
        }
        
        .dashboard-card .card-value {
            font-size: 2rem;
        }
        
        .dashboard-card .icon-main {
            font-size: 2.5rem;
            margin-right: 1rem;
        }
    }
    
    @media (max-width: 768px) {
        .dashboard-header {
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .dashboard-header h1 {
            font-size: 1.75rem;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .dashboard-card {
            padding: 1.25rem;
            min-height: 120px;
        }
        
        .dashboard-card .card-value {
            font-size: 1.75rem;
        }
        
        .dashboard-card .card-title {
            font-size: 1.1rem;
        }
        
        .dashboard-card .icon-main {
            font-size: 2rem;
            margin-right: 0.75rem;
        }
        
        .quick-actions {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }
        
        .dashboard-header {
            margin-top: 0.5rem;
            padding: 1.5rem;
        }
        
        .dashboard-header h1 {
            font-size: 1.75rem;
        }
        
        .quick-action-btn {
            padding: 1rem;
            min-height: 100px;
        }
        
        .quick-action-btn i {
            font-size: 1.5rem;
        }
        
        .quick-action-btn span {
            font-size: 0.9rem;
        }
    }
    
    @media (max-width: 576px) {
        .dashboard-header {
            margin-top: 0.25rem;
            padding: 1.25rem;
        }
        
        .dashboard-header h1 {
            font-size: 1.5rem;
        }
    }
    
    @media (max-width: 480px) {
        .dashboard-card .icon-bg {
            display: none;
        }
        
        .activity-item {
            flex-direction: column;
            align-items: flex-start;
            text-align: center;
        }
        
        .activity-icon {
            margin-right: 0;
            margin-bottom: 0.5rem;
        }
        
        .activity-time {
            margin-left: 0;
            margin-top: 0.5rem;
        }
    }
</style>

<div class="dashboard-header">
    <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
    <p>Berikut adalah ringkasan aktivitas Toko Queen hari ini</p>
</div>

<div class="stats-grid">
    <div class="dashboard-card card-user">
        <div class="card-trend trend-up">
            <i class="fas fa-arrow-up"></i> +12%
        </div>
        <div class="icon-bg">
            <i class="fas fa-users"></i>
        </div>
        <div class="d-flex align-items-center">
            <div class="icon-main">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <div class="card-title">Total Users</div>
                <div class="card-value">{{ $totalUsers ?? 0 }}</div>
                <div class="card-desc">Pengguna terdaftar</div>
            </div>
        </div>
    </div>

    <div class="dashboard-card card-transaction">
        <div class="card-trend trend-up">
            <i class="fas fa-arrow-up"></i> +8%
        </div>
        <div class="icon-bg">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="d-flex align-items-center">
            <div class="icon-main">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div>
                <div class="card-title">Total Transaksi</div>
                <div class="card-value">{{ $totalTransactions ?? 0 }}</div>
                <div class="card-desc">Transaksi hari ini</div>
            </div>
        </div>
    </div>

    <div class="dashboard-card card-income">
        <div class="card-trend trend-up">
            <i class="fas fa-arrow-up"></i> +15%
        </div>
        <div class="icon-bg">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="d-flex align-items-center">
            <div class="icon-main">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div>
                <div class="card-title">Pendapatan</div>
                <div class="card-value">Rp {{ number_format($totalIncome ?? 0, 0, ',', '.') }}</div>
                <div class="card-desc">Pendapatan bulan ini</div>
            </div>
        </div>
    </div>

    <div class="dashboard-card card-product">
        <div class="card-trend trend-down">
            <i class="fas fa-arrow-down"></i> -3%
        </div>
        <div class="icon-bg">
            <i class="fas fa-box"></i>
        </div>
        <div class="d-flex align-items-center">
            <div class="icon-main">
                <i class="fas fa-box"></i>
            </div>
            <div>
                <div class="card-title">Total Produk</div>
                <div class="card-value">{{ $totalProducts ?? 0 }}</div>
                <div class="card-desc">Produk tersedia</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="activity-card">
            <h3><i class="fas fa-chart-line me-2"></i>Aktivitas Terbaru</h3>
            
            <div class="activity-item">
                <div class="activity-icon transaction">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="activity-content">
                    <h4>Transaksi Baru</h4>
                    <p>Pesanan #TKQ-2024-001 telah dibuat</p>
                </div>
                <div class="activity-time">2 menit yang lalu</div>
            </div>
            
            <div class="activity-item">
                <div class="activity-icon user">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="activity-content">
                    <h4>User Baru</h4>
                    <p>John Doe telah mendaftar sebagai customer</p>
                </div>
                <div class="activity-time">15 menit yang lalu</div>
            </div>
            
            <div class="activity-item">
                <div class="activity-icon product">
                    <i class="fas fa-box"></i>
                </div>
                <div class="activity-content">
                    <h4>Stok Update</h4>
                    <p>Produk "Nasi Goreng Special" telah diperbarui</p>
                </div>
                <div class="activity-time">1 jam yang lalu</div>
            </div>
            
            <div class="activity-item">
                <div class="activity-icon income">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="activity-content">
                    <h4>Pembayaran Berhasil</h4>
                    <p>Pembayaran Rp 150.000 telah diterima</p>
                </div>
                <div class="activity-time">2 jam yang lalu</div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="activity-card">
            <h3><i class="fas fa-bolt me-2"></i>Aksi Cepat</h3>
            
            <div class="quick-actions">
                <a href="{{ route('admin.items.create') }}" class="quick-action-btn">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Produk</span>
                </a>
                
                <a href="{{ route('admin.laporan_transaksi.index') }}" class="quick-action-btn">
                    <i class="fas fa-chart-bar"></i>
                    <span>Lihat Laporan</span>
                </a>
                
                <a href="{{ route('admin.users.create') }}" class="quick-action-btn">
                    <i class="fas fa-user-plus"></i>
                    <span>Tambah User</span>
                </a>
                
                <a href="{{ route('admin.pengaturan.index') }}" class="quick-action-btn">
                    <i class="fas fa-cog"></i>
                    <span>Pengaturan</span>
                </a>
            </div>
        </div>
        </div>
    </div>
</div>
@endsection