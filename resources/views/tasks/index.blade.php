@extends('layouts.app')

@section('title', auth()->user()->role === 'admin' ? 'All Tasks' : 'My Tasks')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">{{ auth()->user()->role === 'admin' ? 'All Tasks' : 'My Tasks' }}</h3>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">Create Task</a>
    @endif
</div>

{{-- Search & filters --}}
<form method="GET" action="{{ route('tasks.index') }}" class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-md-3">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search title or description...">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="priority" class="form-select">
                    <option value="">All Priority</option>
                    <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                </select>
            </div>
            @if(auth()->user()->role === 'admin')
                <div class="col-md-2">
                    <select name="assigned_to" class="form-select">
                        <option value="">All Users</option>
                        @foreach($users as $assignee)
                            <option value="{{ $assignee->id }}" {{ request('assigned_to') == $assignee->id ? 'selected' : '' }}>{{ $assignee->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0 bg-white">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    @if(auth()->user()->role === 'admin')
                        <th>Assigned To</th>
                    @endif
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
                        @if(auth()->user()->role === 'admin')
                            <td>{{ $task->assignee->name ?? '-' }}</td>
                        @endif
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
                            <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-outline-info">View</a>
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning">Edit</a>
                            @if(auth()->user()->role === 'admin')
                                <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="d-inline" onsubmit="return confirm('Delete this task?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No tasks found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $tasks->links() }}
</div>

@endsection
