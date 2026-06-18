<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Abuelita SuperMarket')</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { padding-top: 60px; }
        .sidebar { position: fixed; top: 60px; bottom: 0; left: 0; width: 250px; background: #2c3e50; padding-top: 20px; }
        .sidebar a { color: white; padding: 12px 20px; display: block; text-decoration: none; }
        .sidebar a:hover { background: #34495e; }
        .sidebar a.active { background: #3498db; }
        .content { margin-left: 250px; padding: 20px; }
        .navbar-brand { font-weight: bold; color: white !important; }
        .card { border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stats-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; }
        .stats-card h3 { margin: 0; font-size: 2rem; }
        .stats-card p { margin: 0; opacity: 0.9; }
        .table th { background: #f8f9fa; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="/dashboard">
            <i class="fas fa-store me-2"></i>Abuelita SuperMarket
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                @if(session('user'))
                    <li class="nav-item">
                        <span class="nav-link">
                            <i class="fas fa-user me-1"></i>
                            {{ session('user')['name'] }}
                            <small class="text-muted">({{ session('user')['role'] }})</small>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/logout">
                            <i class="fas fa-sign-out-alt"></i> Salir
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<!-- Sidebar -->
<div class="sidebar">
    <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
        <i class="fas fa-chart-pie me-2"></i>Dashboard
    </a>
    <a href="/companies" class="{{ request()->is('companies*') ? 'active' : '' }}">
        <i class="fas fa-building me-2"></i>Compañías
    </a>
    <a href="/branches" class="{{ request()->is('branches*') ? 'active' : '' }}">
        <i class="fas fa-store-alt me-2"></i>Sucursales
    </a>
    <a href="/products" class="{{ request()->is('products*') ? 'active' : '' }}">
        <i class="fas fa-box me-2"></i>Productos
    </a>
    <a href="/inventory" class="{{ request()->is('inventory*') ? 'active' : '' }}">
        <i class="fas fa-warehouse me-2"></i>Inventario
    </a>
    <a href="/sales" class="{{ request()->is('sales*') ? 'active' : '' }}">
        <i class="fas fa-shopping-cart me-2"></i>Ventas
    </a>
    <a href="/customers" class="{{ request()->is('customers*') ? 'active' : '' }}">
        <i class="fas fa-users me-2"></i>Clientes
    </a>
    <a href="/notifications" class="{{ request()->is('notifications*') ? 'active' : '' }}">
        <i class="fas fa-bell me-2"></i>Notificaciones
    </a>
</div>

<!-- Content -->
<div class="content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>