@extends('layouts.app')

@section('title', 'My Dashboard')

@section('content')
<h3 class="mb-4">Welcome, {{ auth()->user()->name }}</h3>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <h6 class="text-muted">Total Tasks</h6>
                <h4>{{ $totalTasks }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <h6 class="text-muted">Pending</h6>
                <h4 class="text-secondary">{{ $pendingCount }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <h6 class="text-muted">In Progress</h6>
                <h4 class="text-primary">{{ $inProgressCount }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <h6 class="text-muted">Completed / Overdue</h6>
                <h4><span class="text-success">{{ $completedCount }}</span> <span class="text-muted">/</span> <span class="text-danger">{{ $overdueCount }}</span></h4>
            </div>
        </div>
    </div>
</div>

<h5 class="mt-4">My Tasks</h5>
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Due Date</th>
                    <th>Attachment</th>
                    <th>Update Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                    <tr>
                        <td><a href="{{ route('tasks.show', $task) }}" class="text-decoration-none fw-semibold">{{ $task->title }}</a></td>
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
                        <td>
                            <form method="POST" action="{{ route('tasks.status', $task) }}" class="d-flex gap-1">
                                @csrf
                                <select name="status" class="form-select form-select-sm">
                                    <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                                <button class="btn btn-sm btn-outline-primary">Save</button>
                            </form>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No tasks assigned to you yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
