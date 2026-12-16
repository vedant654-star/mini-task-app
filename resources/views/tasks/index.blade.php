@extends('layouts.adminlte')

@section('title', 'Tasks | MiniTask')
@section('page-heading', 'Tasks')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    <style>
        #tasks-table td {
            vertical-align: middle;
        }

        #tasks-table td:nth-child(2) {
            min-width: 16rem;
            white-space: normal;
        }
    </style>
@endpush

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div id="task-feedback" class="alert d-none" role="alert"></div>

    <div class="card">
        <div class="card-header d-flex align-items-center">
            <h3 class="card-title">All tasks</h3>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm ml-auto flex-shrink-0">
                    <i class="fas fa-plus mr-1"></i> Add task
                </a>
            @endif
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="tasks-table" class="table table-bordered table-striped table-hover w-100">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
    <script>
        $(function () {
            const table = $('#tasks-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth: false,
                ajax: @json(route('tasks.index')),
                columns: [
                    { data: 'title', name: 'title', render: $.fn.dataTable.render.text() },
                    { data: 'description', name: 'description', render: $.fn.dataTable.render.text() },
                    { data: 'status_control', name: 'status', orderable: false, searchable: false },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false }
                ],
                order: [[3, 'desc']],
                language: {
                    emptyTable: 'No tasks have been added yet.',
                    processing: 'Loading tasks...'
                },
                drawCallback: function () {
                    document.querySelectorAll('.task-status').forEach(function (select) {
                        select.dataset.previous = select.value;
                    });
                }
            });

            const feedback = document.getElementById('task-feedback');

            function showFeedback(message, success) {
                feedback.textContent = message;
                feedback.className = 'alert ' + (success ? 'alert-success' : 'alert-danger');
            }

            document.addEventListener('change', async function (event) {
                const select = event.target.closest('.task-status');

                if (!select) {
                    return;
                }

                const previous = select.dataset.previous;
                select.disabled = true;

                try {
                    const response = await fetch(select.dataset.url, {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ status: select.value })
                    });
                    const result = await response.json();

                    if (!response.ok) {
                        throw new Error(result.message || 'Could not update task status.');
                    }

                    select.value = result.status;
                    select.dataset.previous = result.status;
                    table.ajax.reload(null, false);
                    showFeedback(result.message, true);
                } catch (error) {
                    select.value = previous;
                    showFeedback(error.message || 'Could not update task status.', false);
                } finally {
                    select.disabled = false;
                }
            });
        });
    </script>
@endpush
