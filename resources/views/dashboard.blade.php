@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h3 class="mb-4">Dashboard</h3>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Role</h6>
                <h4>{{ ucfirst(auth()->user()->role) }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Total Tasks</h6>
                <h4>0</h4>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Status</h6>
                <h4>Active</h4>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4 shadow-sm border-0">
    <div class="card-body text-center text-muted py-5">
        No tasks yet.<br>
        <small>Create a task to get started.</small>
    </div>
</div>

@endsection
