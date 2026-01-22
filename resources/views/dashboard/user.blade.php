@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<h3>Welcome, {{ auth()->user()->name }}</h3>

<div class="row g-4 mt-3">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Total Tasks</h6>
                <h4>{{ $totalTasks }}</h4>
            </div>
        </div>
    </div>
</div>

<h5 class="mt-4">My Tasks</h5>
<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Attachment</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tasks as $task)
            <tr>
                <td>{{ $task->title }}</td>
                <td>{{ $task->description }}</td>
                <td>
                    @if($task->attachment)
                        <a href="{{ asset('storage/'.$task->attachment) }}" target="_blank">View</a>
                    @else
                        -
                    @endif
                </td>
                <td>
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center">No tasks assigned</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
