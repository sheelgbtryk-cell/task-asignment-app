<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager — Assign & Track Tasks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); }
        .feature-icon { width: 52px; height: 52px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">Task Manager</a>
        <div class="d-flex gap-2">
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
            <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
        </div>
    </div>
</nav>

<header class="hero text-white py-5">
    <div class="container py-4 text-center">
        <h1 class="fw-bold mb-3">Assign tasks. Track progress. Get things done.</h1>
        <p class="lead mb-4">A simple Laravel task assignment system where admins create and assign tasks, and users track their work by status, priority and due dates.</p>
        <a href="{{ route('register') }}" class="btn btn-light btn-lg me-2">Get Started</a>
        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Login</a>
    </div>
</header>

<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="feature-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 fs-4">1</div>
                        <h5 class="fw-bold">Admin assigns</h5>
                        <p class="text-muted mb-0">Admins create tasks, set priority and due dates, attach files, and assign them to any registered user.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="feature-icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 fs-4">2</div>
                        <h5 class="fw-bold">Users track progress</h5>
                        <p class="text-muted mb-0">Users see only their tasks and update the status — pending, in progress or completed — in one click.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="feature-icon bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 fs-4">3</div>
                        <h5 class="fw-bold">Nothing slips</h5>
                        <p class="text-muted mb-0">Search, filter by status or priority, and spot overdue tasks instantly from the dashboard counters.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="bg-dark text-white-50 py-3">
    <div class="container text-center small">
        Task Manager — built with Laravel & Bootstrap
    </div>
</footer>

</body>
</html>
