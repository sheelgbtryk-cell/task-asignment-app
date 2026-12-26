@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Welcome, {{ auth()->user()->name }} (Admin)</h3>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">Create Task</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-2 col-sm-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <h6 class="text-muted">Total Users</h6>
                <h4>{{ $totalUsers }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <h6 class="text-muted">Total Tasks</h6>
                <h4>{{ $totalTasks }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <h6 class="text-muted">Pending</h6>
                <h4 class="text-secondary">{{ $pendingCount }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <h6 class="text-muted">In Progress</h6>
                <h4 class="text-primary">{{ $inProgressCount }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <h6 class="text-muted">Completed</h6>
                <h4 class="text-success">{{ $completedCount }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-sm-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <h6 class="text-muted">Overdue</h6>
                <h4 class="text-danger">{{ $overdueCount }}</h4>
            </div>
        </div>
    </div>
</div>

<h5 class="mt-4">All Tasks</h5>
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Assigned To</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Due Date</th>
                    <th>Attachment</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                    <tr>
                        <td><a href="{{ route('tasks.show', $task) }}" class="text-decoration-none fw-semibold">{{ $task->title }}</a></td>
                        <td>{{ $task->assignee->name ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $task->status === 'completed' ? 'bg-success' : ($task->status === 'in_progress' ? 'bg-primary' : 'bg-secondary') }}">
                                {{ str_replace('_', ' ', ucfirst($task->status)) }}
                            </span>
                            @if($task->isOverdue())
                                <span class="badge bg-danger">Overdue</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $task->priority === 'high' ? 'bg-danger' : ($task->priority === 'medium' ? 'bg-warning text-dark' : 'bg-light text-dark border') }}">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </td>
                        <td>{{ $task->due_date ? $task->due_date->format('d M Y') : '-' }}</td>
                        <td>
                            @if($task->attachment)
                                <a href="{{ asset('storage/'.$task->attachment) }}" target="_blank">View</a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="d-inline" onsubmit="return confirm('Delete this task?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No tasks found. <a href="{{ route('tasks.create') }}">Create one</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
