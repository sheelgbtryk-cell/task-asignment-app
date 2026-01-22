<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Task Management')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="d-flex" style="min-height: 100vh;">


    <div class="bg-dark text-white p-3" style="width: 250px;">
        <h4 class="fw-bold mb-4">Task Manager</h4>
        <ul class="nav nav-pills flex-column gap-2">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link text-white {{ request()->is('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            </li>
            @if(Auth::user()->role === 'admin')
                <li class="nav-item">
                    <a href="{{ route('tasks.index') }}" class="nav-link text-white {{ request()->is('tasks*') ? 'active' : '' }}">
                        All Tasks
                    </a>
                </li>
            @else
                <li class="nav-item">
                    <a href="{{ route('tasks.index') }}" class="nav-link text-white {{ request()->is('tasks*') ? 'active' : '' }}">
                        My Tasks
                    </a>
                </li>
            @endif
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-danger w-100 mt-3">Logout</button>
                </form>
            </li>
        </ul>
    </div>

    <div class="flex-grow-1 p-4 bg-light">
        @yield('content')
    </div>

</div>
</body>
</html>
