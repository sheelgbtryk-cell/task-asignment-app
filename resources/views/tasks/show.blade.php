@extends('layouts.app')

@section('title', 'Task Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Task Details</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">Edit</a>
        @if(auth()->user()->role === 'admin')
            <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Delete</button>
            </form>
        @endif
        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <h4 class="mb-3">{{ $task->title }}</h4>

        <div class="mb-3">
            <span class="badge {{ $task->status === 'completed' ? 'bg-success' : ($task->status === 'in_progress' ? 'bg-primary' : 'bg-secondary') }} fs-6">
                {{ str_replace('_', ' ', ucfirst($task->status)) }}
            </span>
            <span class="badge {{ $task->priority === 'high' ? 'bg-danger' : ($task->priority === 'medium' ? 'bg-warning text-dark' : 'bg-light text-dark border') }} fs-6">
                {{ ucfirst($task->priority) }} Priority
            </span>
            @if($task->isOverdue())
                <span class="badge bg-danger fs-6">Overdue</span>
            @endif
        </div>

        <dl class="row mb-0">
            <dt class="col-sm-3">Description</dt>
            <dd class="col-sm-9">{{ $task->description ?: 'No description provided.' }}</dd>

            <dt class="col-sm-3">Assigned To</dt>
            <dd class="col-sm-9">{{ $task->assignee->name ?? '-' }} ({{ $task->assignee->email ?? '' }})</dd>

            <dt class="col-sm-3">Due Date</dt>
            <dd class="col-sm-9">{{ $task->due_date ? $task->due_date->format('d M Y') : 'No due date' }}</dd>

            <dt class="col-sm-3">Attachment</dt>
            <dd class="col-sm-9">
                @if($task->attachment)
                    <a href="{{ asset('storage/'.$task->attachment) }}" target="_blank">View Attachment</a>
                @else
                    No attachment
                @endif
            </dd>

            <dt class="col-sm-3">Created</dt>
            <dd class="col-sm-9">{{ $task->created_at->format('d M Y, h:i A') }}</dd>

            <dt class="col-sm-3">Last Updated</dt>
            <dd class="col-sm-9">{{ $task->updated_at->format('d M Y, h:i A') }}</dd>
        </dl>
    </div>
</div>

<div class="card shadow-sm border-0 mt-3">
    <div class="card-body">
        <h5 class="mb-3">Update Status</h5>
        <form method="POST" action="{{ route('tasks.status', $task) }}" class="d-flex gap-2" style="max-width: 420px;">
            @csrf
            <select name="status" class="form-select">
                <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
            <button class="btn btn-primary">Save</button>
        </form>
    </div>
</div>

@endsection
