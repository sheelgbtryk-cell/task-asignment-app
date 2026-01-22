@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')

<h3>Edit Task</h3>

<form method="POST" action="{{ route('tasks.update', $task) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" value="{{ $task->title }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ $task->description }}</textarea>
    </div>

    <div class="mb-3">
        <label>Assign To</label>
        <select name="assigned_to" class="form-select" required>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ $task->assigned_to == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Attachment</label>
        @if($task->attachment)
            <p>
                Current: <a href="{{ asset('storage/'.$task->attachment) }}" target="_blank">View</a>
            </p>
        @endif
        <input type="file" name="attachment" class="form-control">
    </div>

    <button class="btn btn-warning">Update Task</button>
</form>

@endsection
