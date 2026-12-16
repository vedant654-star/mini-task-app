@extends('layouts.adminlte')

@section('title', 'Dashboard | MiniTask')
@section('page-heading', 'Dashboard')

@section('content')
    <div class="row">
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalTasks }}</h3>
                    <p>Total tasks</p>
                </div>
                <div class="icon">
                    <i class="fas fa-tasks"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $pendingTasks }}</h3>
                    <p>Pending tasks</p>
                </div>
                <div class="icon">
                    <i class="far fa-clock"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $completedTasks }}</h3>
                    <p>Completed tasks</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Welcome to MiniTask</h3>
        </div>
        <div class="card-body">
            <p>You are signed in as {{ auth()->user()->name }}.</p>
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-tasks mr-1"></i> View tasks
            </a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('tasks.create') }}" class="btn btn-primary ml-2">
                    <i class="fas fa-plus mr-1"></i> Create task
                </a>
            @else
                <p class="text-muted mt-3 mb-0">Contact an administrator if you need to create or edit tasks.</p>
            @endif
        </div>
    </div>
@endsection
