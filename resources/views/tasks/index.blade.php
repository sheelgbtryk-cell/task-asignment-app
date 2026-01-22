@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>My Tasks</h3>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">Create Task</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>Title</th>
            <th>Description</th>
            @if(Auth::user()->role === 'admin')
                <th>Assigned To</th>
            @endif
            <th>Attachment</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tasks as $task)
            <tr>
                <td>{{ $task->title }}</td>
                <td>{{ $task->description }}</td>
                @if(Auth::user()->role === 'admin')
                    <td>{{ $task->assignee->name }}</td>
                @endif
                <td>
                    @if($task->attachment)
                        <a href="{{ asset('storage/'.$task->attachment) }}" target="_blank">View</a>
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if(Auth::user()->role === 'admin' || $task->assigned_to === Auth::id())
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">No tasks found</td></tr>
        @endforelse
    </tbody>
</table>

@endsection
