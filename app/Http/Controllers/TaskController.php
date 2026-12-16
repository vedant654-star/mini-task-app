<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax() || $request->wantsJson()) {
            $isAdmin = $request->user()->isAdmin();

            return DataTables::eloquent(
                Task::query()->select(['id', 'title', 'description', 'status', 'created_at'])
            )
                ->editColumn('created_at', fn (Task $task) => $task->created_at?->format('M j, Y'))
                ->addColumn('status_control', function (Task $task) use ($isAdmin) {
                    $badge = $task->status === 'completed' ? 'success' : 'warning';

                    if (! $isAdmin || $task->status === 'completed') {
                        return '<span class="badge badge-'.$badge.'">'.e(ucfirst($task->status)).'</span>';
                    }

                    $pendingSelected = $task->status === 'pending' ? ' selected' : '';
                    $completedSelected = $task->status === 'completed' ? ' selected' : '';

                    return '<select class="custom-select custom-select-sm task-status" data-url="'.e(route('tasks.update', $task)).'">'
                        .'<option value="pending"'.$pendingSelected.'>Pending</option>'
                        .'<option value="completed"'.$completedSelected.'>Completed</option>'
                        .'</select>';
                })
                ->addColumn('actions', function (Task $task) use ($isAdmin) {
                    if (! $isAdmin) {
                        return '<span class="text-muted">Read only</span>';
                    }

                    return '<a class="btn btn-sm btn-outline-primary" href="'.e(route('tasks.edit', $task)).'">'
                        .'<i class="fas fa-edit mr-1"></i>Edit</a>';
                })
                ->rawColumns(['status_control', 'actions'])
                ->toJson();
        }

        return view('tasks.index');
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:pending,completed'],
        ], [
            'title.required' => 'Title is required.',
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'status' => ['sometimes', 'required', 'in:pending,completed'],
        ]);

        if ($task->status === 'completed' && ($validated['status'] ?? null) === 'pending') {
            throw ValidationException::withMessages([
                'status' => 'Completed tasks cannot be moved back to pending.',
            ]);
        }

        abort_if($validated === [], 422, 'At least one task field must be provided.');

        $task->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Task updated successfully.',
                'status' => $task->status,
            ]);
        }

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }
}
