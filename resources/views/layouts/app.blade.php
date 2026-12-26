<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Task Management')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar-link.active { background-color: #0d6efd !important; }
        .table td, .table th { vertical-align: middle; }
    </style>
</head>
<body>
<div class="d-flex" style="min-height: 100vh;">

    <div class="bg-dark text-white p-3" style="width: 250px; flex-shrink: 0;">
        <h4 class="fw-bold mb-4">Task Manager</h4>

        <div class="mb-4 small text-white-50">
            <div class="fw-semibold text-white">{{ auth()->user()->name }}</div>
            <div>{{ ucfirst(auth()->user()->role) }}</div>
        </div>

        <ul class="nav nav-pills flex-column gap-2">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link sidebar-link text-white {{ request()->is('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            </li>

            @if(auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a href="{{ route('tasks.index') }}" class="nav-link sidebar-link text-white {{ request()->is('tasks*') ? 'active' : '' }}">
                        All Tasks
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('tasks.create') }}" class="nav-link sidebar-link text-white {{ request()->is('tasks/create') ? 'active' : '' }}">
                        Create Task
                    </a>
                </li>
            @else
                <li class="nav-item">
                    <a href="{{ route('tasks.index') }}" class="nav-link sidebar-link text-white {{ request()->is('tasks*') ? 'active' : '' }}">
                        My Tasks
                    </a>
                </li>
            @endif

            <li class="nav-item mt-2">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-danger w-100">Logout</button>
                </form>
            </li>
        </ul>
    </div>

    <div class="flex-grow-1 p-4 bg-light" style="min-width: 0;">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
