<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Larashop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #3b82f6;
        }
        
        body { 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        .navbar { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .navbar-brand { 
            font-weight: 700; 
            font-size: 1.8rem; 
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .card { 
            transition: all 0.3s ease; 
            border: none; 
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .card:hover { 
            transform: translateY(-4px) scale(1.02); 
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .btn { 
            border-radius: 12px; 
            font-weight: 600; 
            transition: all 0.3s ease;
            border: none;
            padding: 0.6rem 1.2rem;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success-color), #059669);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
        }
        
        .form-control { 
            border-radius: 12px; 
            border: 2px solid #e5e7eb; 
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus { 
            border-color: var(--primary-color); 
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            transform: translateY(-1px);
        }
        
        .table { 
            border-radius: 16px; 
            overflow: hidden; 
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .table thead th { 
            background: linear-gradient(135deg, #f8fafc, #e2e8f0); 
            border-bottom: 3px solid #cbd5e1; 
            font-weight: 700;
            color: #374151;
            padding: 1rem;
        }
        
        .alert { 
            border-radius: 16px; 
            border: none; 
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }
        
        .navbar-nav .nav-link { 
            border-radius: 12px; 
            margin: 0 4px; 
            transition: all 0.3s ease;
            padding: 0.75rem 1rem;
            font-weight: 500;
        }
        
        .navbar-nav .nav-link:hover { 
            background: rgba(255,255,255,0.2); 
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        
        .card-img-top { 
            height: 220px; 
            object-fit: cover;
            border-radius: 16px 16px 0 0;
        }
        
        .price { 
            font-size: 1.4rem; 
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stock-badge { 
            font-size: 0.85rem;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
        }
        
        .pagination { 
            justify-content: center; 
            margin-top: 2rem;
        }
        
        .pagination .page-link { 
            border-radius: 12px; 
            margin: 0 4px;
            border: none;
            padding: 0.75rem 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .pagination .page-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .form-select { 
            border-radius: 12px; 
            border: 2px solid #e5e7eb;
            padding: 0.75rem 1rem;
        }
        
        .input-group .form-control { 
            border-radius: 12px 0 0 12px; 
        }
        
        .input-group .btn { 
            border-radius: 0 12px 12px 0; 
        }
        
        .card-header { 
            font-weight: 700;
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            border-bottom: 2px solid #e2e8f0;
            border-radius: 16px 16px 0 0 !important;
        }
        
        .badge {
            border-radius: 20px;
            font-weight: 600;
            padding: 0.5rem 1rem;
        }
        
        .badge.bg-secondary {
            background: linear-gradient(135deg, #6b7280, #4b5563) !important;
        }
        
        .badge.bg-success {
            background: linear-gradient(135deg, var(--success-color), #059669) !important;
        }
        
        .badge.bg-info {
            background: linear-gradient(135deg, var(--info-color), #2563eb) !important;
        }
        
        .text-primary { color: var(--primary-color) !important; }
        .text-success { color: var(--success-color) !important; }
        .text-danger { color: var(--danger-color) !important; }
        .text-muted { color: #6b7280 !important; }
        
        .shadow-sm { box-shadow: 0 4px 12px rgba(0,0,0,0.08) !important; }
        .shadow { box-shadow: 0 8px 32px rgba(0,0,0,0.12) !important; }
        .shadow-lg { box-shadow: 0 16px 48px rgba(0,0,0,0.15) !important; }
        
        .table-primary {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.1), rgba(67, 56, 202, 0.1)) !important;
        }
        
        .table-light {
            background: linear-gradient(135deg, rgba(248, 250, 252, 0.8), rgba(241, 245, 249, 0.8)) !important;
        }
        
        h1 {
            background: linear-gradient(135deg, #374151, #1f2937);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .container {
            max-width: 1200px;
        }
        
        main {
            padding: 2rem 0;
        }
        
        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        
        .navbar-text {
            font-weight: 600;
        }
        
        .btn-outline-light {
            border: 2px solid rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
        }
        
        .btn-outline-light:hover {
            background: rgba(255,255,255,0.2);
            border-color: rgba(255,255,255,0.5);
        }
        
        /* Enhanced animations and effects */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
        
        /* Enhanced table styling */
        .table tbody tr {
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.05), rgba(67, 56, 202, 0.05)) !important;
            transform: scale(1.01);
        }
        
        /* Enhanced form styling */
        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }
        
        /* Enhanced alert styling */
        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.1));
            border-left: 4px solid var(--success-color);
        }
        
        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.1));
            border-left: 4px solid var(--danger-color);
        }
        
        /* Enhanced card content */
        .card-title {
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.75rem;
        }
        
        .card-text {
            color: #6b7280;
            line-height: 1.6;
        }
        
        /* Enhanced navbar toggler */
        .navbar-toggler {
            border: none;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .navbar-toggler:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(255,255,255,0.2);
        }
        
        /* Enhanced input group */
        .input-group {
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border-radius: 12px;
            overflow: hidden;
        }
        
        /* Enhanced pagination active state */
        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
            border: none;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }
        
        /* Enhanced responsive design */
        @media (max-width: 768px) {
            .card-img-top {
                height: 180px;
            }
            
            .price {
                font-size: 1.2rem;
            }
            
            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }
            
            .table-responsive {
                border-radius: 12px;
            }
        }
        
        /* Enhanced focus states */
        .btn:focus,
        .form-control:focus,
        .form-select:focus {
            outline: none;
        }
        
        /* Enhanced loading states */
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }
        
        /* Enhanced text selection */
        ::selection {
            background: rgba(79, 70, 229, 0.2);
            color: #1f2937;
        }
        
        /* Enhanced scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--primary-hover), #3730a3);
        }
        
        /* Enhanced product cards */
        .product-card {
            position: relative;
            overflow: hidden;
        }
        
        .card-img-wrapper {
            position: relative;
            overflow: hidden;
        }
        
        .card-img-overlay {
            background: linear-gradient(135deg, rgba(0,0,0,0.1), rgba(0,0,0,0.3));
            padding: 1rem;
        }
        
        .placeholder-img {
            height: 220px;
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
            border-radius: 16px 16px 0 0;
        }
        
        .price-wrapper {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.05), rgba(67, 56, 202, 0.05));
            padding: 0.75rem;
            border-radius: 12px;
            text-align: center;
        }
        
        /* Enhanced search bar */
        .search-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        /* Enhanced page headers */
        .page-header {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(248, 250, 252, 0.95));
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }
        
        .page-header h1 {
            margin-bottom: 0.5rem;
        }
        
        .page-header .subtitle {
            color: #6b7280;
            font-size: 1.1rem;
        }
        
        /* Enhanced empty states */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #6b7280;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        /* Enhanced loading states */
        .loading-skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        /* Enhanced tooltips */
        .tooltip-inner {
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 8px;
            font-size: 0.875rem;
        }
        
        /* Enhanced focus rings */
        .btn:focus-visible,
        .form-control:focus-visible,
        .form-select:focus-visible {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }
        
        /* Enhanced print styles */
        @media print {
            .navbar, .btn, .pagination {
                display: none !important;
            }
            
            .card {
                box-shadow: none !important;
                border: 1px solid #e5e7eb !important;
            }
            
            body {
                background: white !important;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Larashop</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarsExample">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}"><i class="bi bi-box-seam me-1"></i>Produk</a></li>
                @auth
                    @if(auth()->user()->role === 'User')
                        <li class="nav-item"><a class="nav-link" href="{{ route('cart.index') }}"><i class="bi bi-cart3 me-1"></i>Keranjang</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}"><i class="bi bi-clock-history me-1"></i>Riwayat</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear me-1"></i>Profil</a></li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button class="btn nav-link" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
                            </form>
                        </li>
                    @endif
                    @if(auth()->user()->role === 'Admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.products.index') }}"><i class="bi bi-plus-circle me-1"></i>Tambah Produk</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.transactions.index') }}"><i class="bi bi-people me-1"></i>User Transaksi</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.profile.edit') }}"><i class="bi bi-person-gear me-1"></i>Profil</a></li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button class="btn nav-link" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
                            </form>
                        </li>
                    @endif
                @endauth
            </ul>
            <ul class="navbar-nav ms-auto">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login.form') }}"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register.form') }}"><i class="bi bi-person-plus me-1"></i>Register</a></li>
                @else
                    <li class="nav-item"><span class="navbar-text me-2"><i class="bi bi-person-circle me-1"></i>Hi, {{ auth()->user()->name }}</span></li>
                @endguest
            </ul>
        </div>
    </div>
    </nav>

<main class="container py-4">
    <div class="fade-in-up">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


