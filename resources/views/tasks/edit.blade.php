@extends('layouts.adminlte')

@section('title', 'Edit task | MiniTask')
@section('page-heading', 'Edit task')

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Task details</h3>
        </div>
        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group">
                    <label for="title">Title</label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $task->title) }}"
                        maxlength="255"
                        required
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="5"
                        required
                    >{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    @if ($task->status === 'completed')
                        <input type="hidden" name="status" value="completed">
                        <input id="status" class="form-control" value="Completed" disabled>
                        <small class="form-text text-muted">Completed tasks cannot be moved back to pending.</small>
                    @else
                        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                            <option value="pending" @selected(old('status', $task->status) === 'pending')>Pending</option>
                            <option value="completed" @selected(old('status', $task->status) === 'completed')>Completed</option>
                        </select>
                    @endif
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Save changes
                </button>
                <a href="{{ route('tasks.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </div>
@endsection
