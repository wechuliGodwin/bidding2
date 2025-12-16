<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>
        @hasSection('title')
            @yield('title') | Asset Disposal 2025
        @else
            Asset Disposal 2025
        @endif
    </title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f5f7fb;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .app-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .app-main {
            flex: 1;
            padding-top: 1.5rem;
            padding-bottom: 3rem;
        }

        .navbar-brand {
            font-weight: 600;
            letter-spacing: 0.03em;
            color: #111827 !important;
        }

        .navbar-light {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
        }

        .navbar-nav .nav-link {
            font-size: 0.9rem;
            font-weight: 500;
            color: #4b5563;
        }

        .navbar-nav .nav-link.active {
            color: #111827;
        }

        .navbar-nav .nav-link:hover {
            color: #111827;
        }

        .card-elevated {
            border-radius: 0.75rem;
            border: 1px solid #e1e5ee;
            box-shadow:
                0 10px 15px rgba(15, 23, 42, 0.05),
                0 4px 6px rgba(15, 23, 42, 0.05);
            background-color: #ffffff;
        }

        .table thead th {
            background-color: #f3f4f6;
            border-bottom-width: 1px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #6b7280;
        }

        .page-header {
            margin-bottom: 1rem;
        }

        .page-header-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: #111827;
        }

        .page-header-subtitle {
            font-size: 0.9rem;
            color: #6b7280;
        }

        .badge-category {
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.06em;
        }

        footer.app-footer {
            border-top: 1px solid #e5e7eb;
            font-size: 0.8rem;
            color: #9ca3af;
            background: #f9fafb;
        }

        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }

        .btn-outline-secondary {
            color: #4b5563;
            border-color: #d1d5db;
        }

        .btn-outline-secondary:hover {
            background-color: #e5e7eb;
            border-color: #9ca3af;
            color: #111827;
        }
    </style>
</head>
<body>
<div class="app-shell">
    {{-- Top navigation (light, non-black) --}}
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="{{ route('assets.index') }}">
                Asset Disposal 2025
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar" aria-controls="mainNavbar"
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('assets.*') ? 'active' : '' }}"
                           href="{{ route('assets.index') }}">
                            Public Bidding
                        </a>
                    </li>

                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle
                                    {{ str_starts_with(request()->route()->getName(), 'admin.') ? 'active' : '' }}"
                               href="#" id="adminMenu" role="button" data-bs-toggle="dropdown"
                               aria-expanded="false">
                                Admin
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="adminMenu">
                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('admin.assets.index') }}">
                                        Assets Overview
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('admin.bids.index') }}">
                                        Bids Overview
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('admin.reports.index') }}">
                                        Reports & Insights
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>

                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#"
                               id="userMenu" role="button" data-bs-toggle="dropdown"
                               aria-expanded="false">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end"
                                aria-labelledby="userMenu">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="px-3">
                                        @csrf
                                        <button type="submit" class="btn btn-link p-0 text-danger">
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Log in</a>
                        </li>
                        @if(Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Register</a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    {{-- Main content --}}
    <main class="app-main">
        <div class="container">

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>There were some problems with your submission:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    <footer class="app-footer py-3">
        <div class="container d-flex justify-content-between flex-wrap">
            <div>Asset Disposal 2025 • Internal bidding portal</div>
            <div>Powered by Laravel</div>
        </div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>