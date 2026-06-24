<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mini Issue Tracker')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="app-shell">
        <aside class="app-sidebar d-flex flex-column">
            <div class="d-flex align-items-center gap-3">
                <a class="brand-mark text-decoration-none" href="{{ route('projects.index') }}">PT</a>
                <div>
                    <div class="brand-title">PRITECH Tracker</div>
                    <div class="brand-subtitle">Projects, issues, delivery</div>
                </div>
            </div>

            <nav class="sidebar-nav mt-4">
                <a class="sidebar-link {{ request()->routeIs('projects.*') ? 'active' : '' }}" href="{{ route('projects.index') }}">
                    <i class="bi bi-kanban"></i>
                    <span>Projects</span>
                </a>
                <a class="sidebar-link {{ request()->routeIs('issues.*') ? 'active' : '' }}" href="{{ route('issues.index') }}">
                    <i class="bi bi-list-check"></i>
                    <span>Issues</span>
                </a>
                <a class="sidebar-link {{ request()->routeIs('tags.*') ? 'active' : '' }}" href="{{ route('tags.index') }}">
                    <i class="bi bi-tags"></i>
                    <span>Tags</span>
                </a>
                @can('manage-users')
                    <a class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                        <i class="bi bi-people"></i>
                        <span>Users</span>
                    </a>
                @endcan
            </nav>

            <div class="sidebar-user">
                @auth
                    <div class="small text-white-50">Signed in as</div>
                    <div class="fw-bold mb-3">{{ auth()->user()->name }}</div>
                    <div class="chip mb-3">{{ ucfirst(auth()->user()->role) }}</div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm btn-icon w-100 justify-content-center">
                            <i class="bi bi-box-arrow-right"></i>
                            Logout
                        </button>
                    </form>
                @else
                    <div class="small text-white-50 mb-2">Project owner access</div>
                    <div class="d-grid gap-2">
                        <a class="btn btn-light btn-sm btn-icon justify-content-center" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Login
                        </a>
                        <a class="btn btn-outline-light btn-sm btn-icon justify-content-center" href="{{ route('register') }}">
                            <i class="bi bi-person-plus"></i>
                            Register
                        </a>
                    </div>
                @endauth
            </div>
        </aside>

        <div class="app-main">
            <header class="topbar">
                <div>
                    <div class="page-kicker">@yield('kicker', 'Issue operations')</div>
                    <h1 class="page-title">@yield('page-title', trim($__env->yieldContent('title', 'Mini Issue Tracker')))</h1>
                    <p class="page-copy">@yield('page-subtitle', 'Track delivery work, priorities, owners, comments, and tags in one focused workspace.')</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    @yield('page-actions')
                </div>
            </header>

            <main class="content-wrap">
                @if (session('success'))
                    <div class="alert alert-success border-0 shadow-sm">
                        <i class="bi bi-check-circle me-1"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @yield('scripts')
</body>
</html>
