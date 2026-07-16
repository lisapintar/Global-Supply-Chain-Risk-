<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RiskChain') – Supply Chain Intelligence</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 240px;
            --accent: #0d6efd;
            --accent2: #6f42c1;
        }
        body { background: #0f1117; color: #e2e8f0; }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: #161b22;
            border-right: 1px solid #21262d;
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: transform 0.3s;
        }
        #sidebar .brand {
            padding: 1.2rem 1.5rem;
            font-size: 1.2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            border-bottom: 1px solid #21262d;
        }
        #sidebar .nav-link {
            color: #8b949e;
            padding: .55rem 1.5rem;
            font-size: .875rem;
            transition: all .2s;
            border-radius: 0;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            color: #e6edf3;
            background: rgba(13,110,253,.15);
            border-left: 3px solid var(--accent);
        }
        #sidebar .nav-label {
            padding: .8rem 1.5rem .3rem;
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: #484f58;
        }

        /* Main content */
        #main { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar {
            background: #161b22;
            border-bottom: 1px solid #21262d;
            padding: .75rem 1.5rem;
            position: sticky; top: 0; z-index: 999;
        }
        .page-content { padding: 1.5rem; }

        /* Cards */
        .card { background: #161b22; border: 1px solid #21262d; border-radius: 10px; }
        .card-header { background: #1c2128; border-bottom: 1px solid #21262d; }

        /* Stat cards */
        .stat-card { border-radius: 12px; padding: 1.2rem 1.5rem; }
        .stat-card .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }

        /* Risk badges */
        .risk-low      { background: #0d6efd22; color: #58a6ff; border: 1px solid #0d6efd44; }
        .risk-medium   { background: #ffa50022; color: #e3b341; border: 1px solid #ffa50044; }
        .risk-high     { background: #f8514922; color: #ff7b72; border: 1px solid #f8514944; }
        .risk-critical { background: #6f42c122; color: #d2a8ff; border: 1px solid #6f42c144; }
        .risk-unknown  { background: #30363d;   color: #8b949e; border: 1px solid #444; }

        /* Tables */
        .table { color: #e2e8f0; }
        .table thead th { background: #1c2128; border-color: #21262d; color: #8b949e; font-size:.8rem; text-transform: uppercase; letter-spacing:.05em; }
        .table tbody tr { border-color: #21262d; }
        .table tbody tr:hover { background: #1c2128; }

        /* Leaflet override */
        .leaflet-container { background: #0f1117; border-radius: 10px; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #161b22; }
        ::-webkit-scrollbar-thumb { background: #30363d; border-radius: 3px; }

        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<nav id="sidebar">
    <div class="brand">⛓ RiskChain</div>
    <div class="mt-2">
        <div class="nav-label">Main</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-line me-2"></i> Dashboard
        </a>
        <a href="{{ route('countries.index') }}" class="nav-link {{ request()->routeIs('countries*') ? 'active' : '' }}">
            <i class="fas fa-globe me-2"></i> Countries
        </a>
        <a href="{{ route('risk.index') }}" class="nav-link {{ request()->routeIs('risk*') ? 'active' : '' }}">
            <i class="fas fa-exclamation-triangle me-2"></i> Risk Scores
        </a>

        <div class="nav-label">Monitoring</div>
        <a href="{{ route('weather.index') }}" class="nav-link {{ request()->routeIs('weather*') ? 'active' : '' }}">
            <i class="fas fa-cloud-bolt me-2"></i> Weather
        </a>
        <a href="{{ route('currency.index') }}" class="nav-link {{ request()->routeIs('currency*') ? 'active' : '' }}">
            <i class="fas fa-dollar-sign me-2"></i> Currency
        </a>
        <a href="{{ route('news.index') }}" class="nav-link {{ request()->routeIs('news*') ? 'active' : '' }}">
            <i class="fas fa-newspaper me-2"></i> News Intel
        </a>
        <a href="{{ route('ports.index') }}" class="nav-link {{ request()->routeIs('ports*') ? 'active' : '' }}">
            <i class="fas fa-anchor me-2"></i> Ports
        </a>

        <div class="nav-label">Tools</div>
        <a href="{{ route('compare.index') }}" class="nav-link {{ request()->routeIs('compare*') ? 'active' : '' }}">
            <i class="fas fa-code-compare me-2"></i> Compare
        </a>
        <a href="{{ route('watchlist.index') }}" class="nav-link {{ request()->routeIs('watchlist*') ? 'active' : '' }}">
            <i class="fas fa-star me-2"></i> Watchlist
        </a>
        <a href="{{ route('visualization.index') }}" class="nav-link {{ request()->routeIs('visualization*') ? 'active' : '' }}">
            <i class="fas fa-chart-bar me-2"></i> Data Visualization
        </a>
        <a href="{{ route('articles.index') }}" class="nav-link {{ request()->routeIs('articles*') ? 'active' : '' }}">
            <i class="fas fa-file-alt me-2"></i> Articles
        </a>

        @if(auth()->user()->isAdmin())
        <div class="nav-label">Admin</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin*') ? 'active' : '' }}">
            <i class="fas fa-cog me-2"></i> Admin Panel
        </a>
        @endif
    </div>
</nav>

<!-- Main -->
<div id="main">
    <!-- Topbar -->
    <div class="topbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="fas fa-bars"></i>
            </button>
            <span class="text-muted small">@yield('breadcrumb', 'Dashboard')</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-success">
                <i class="fas fa-circle me-1" style="font-size:.5rem"></i> Live
            </span>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-user me-1"></i> {{ auth()->user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text text-muted small">{{ auth()->user()->email }}</span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Page Content -->
    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@stack('scripts')
</body>
</html>
