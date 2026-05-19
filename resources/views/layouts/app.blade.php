<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TaskPro | Master Your Workflow</title>
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
<div class="d-flex h-100">
    <!-- Sidebar -->
    <aside class="sidebar py-4 d-flex flex-column">
        <h4 class="mb-5 px-4 fw-bold">
            <i class="bi bi-hexagon-fill me-2 text-info"></i>TaskPro
        </h4>
        <ul class="nav flex-column mb-auto">
            <li>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                    <i class="bi bi-check-square-fill"></i> Tasks
                </a>
            </li>
            <li>
                <a href="{{ route('board') }}" class="nav-link {{ request()->routeIs('board') ? 'active' : '' }}">
                    <i class="bi bi-kanban-fill"></i> Board
                </a>
            </li>
            <li>
                <a href="{{ route('analytics') }}" class="nav-link {{ request()->routeIs('analytics') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-fill"></i> Analytics
                </a>
            </li>
            <li class="mt-4 mb-2 px-4 text-uppercase text-muted" style="font-size: 0.75rem; letter-spacing: 1px;">Account</li>
            <li>
                <a href="{{ route('notifications') }}" class="nav-link {{ request()->routeIs('notifications') ? 'active' : '' }}">
                    <i class="bi bi-bell-fill"></i> Notifications
                </a>
            </li>
            <li>
                <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i> Profile
                </a>
            </li>
            <li>
                <a href="{{ route('settings') }}" class="nav-link {{ request()->routeIs('settings') ? 'active' : '' }}">
                    <i class="bi bi-gear-fill"></i> Settings
                </a>
            </li>
        </ul>
        <div class="px-4 mt-5">
            <div class="d-flex align-items-center gap-3">
                <img src="https://ui-avatars.com/api/?name=Admin+User&background=0D8ABC&color=fff" class="rounded-circle" width="40" height="40" alt="User">
                <div class="text-white">
                    <h6 class="mb-0 fs-14">Admin User</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">Premium Plan</small>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow-1 overflow-auto bg-light" style="height: 100vh;">
        <nav class="navbar navbar-expand-lg px-4 py-3 bg-white sticky-top border-bottom">
            <div class="container-fluid">
                <form class="d-flex" role="search" style="width: 300px;">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                        <input class="form-control bg-light border-0 shadow-none form-control-sm py-2" type="search" placeholder="Search tasks..." aria-label="Search">
                    </div>
                </form>
                
                <div class="ms-auto d-flex align-items-center gap-3">
                    <button class="btn btn-light rounded-circle position-relative p-2 border-0">
                        <i class="bi bi-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                            <span class="visually-hidden">New alerts</span>
                        </span>
                    </button>
                    <button id="themeToggle" class="btn btn-light rounded-circle p-2 border-0">
                        <i class="bi bi-moon-stars"></i>
                    </button>
                </div>
            </div>
        </nav>
        
        <div class="container-fluid p-4 p-md-5">
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>