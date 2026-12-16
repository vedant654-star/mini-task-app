<?php

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['auth.admin_emails' => ['admin@task.com']]);
});

test('authenticated users can browse tasks through the Yajra endpoint', function () {
    Task::create([
        'title' => 'Prepare report',
        'description' => 'Draft the weekly report.',
        'status' => 'pending',
    ]);

    $this->actingAs(User::factory()->create())
        ->getJson(route('tasks.index'))
        ->assertOk()
        ->assertJsonPath('recordsTotal', 1)
        ->assertJsonPath('data.0.title', 'Prepare report')
        ->assertJsonPath('data.0.status_control', '<span class="badge badge-warning">Pending</span>');
});

test('admins can create tasks and update their status', function () {
    $admin = User::factory()->create(['email' => 'admin@task.com']);

    $this->actingAs($admin)
        ->get(route('tasks.create'))
        ->assertOk();

    $this->post(route('tasks.store'), [
        'title' => 'Prepare report',
        'description' => 'Draft the weekly report.',
        'status' => 'pending',
    ])->assertRedirect(route('tasks.index'));

    $task = Task::firstOrFail();

    $this->patchJson(route('tasks.update', $task), [
        'status' => 'completed',
    ])
        ->assertOk()
        ->assertJsonPath('status', 'completed');

    $this->assertDatabaseHas('tasks', [
        'id' => $task->id,
        'status' => 'completed',
    ]);
});

test('completed tasks cannot be changed back to pending', function () {
    $task = Task::create([
        'title' => 'Finished task',
        'description' => 'This task is complete.',
        'status' => 'completed',
    ]);

    $this->actingAs(User::factory()->create(['email' => 'admin@task.com']))
        ->patchJson(route('tasks.update', $task), [
            'status' => 'pending',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('status');

    $this->getJson(route('tasks.index'))
        ->assertOk()
        ->assertJsonPath('data.0.status_control', '<span class="badge badge-success">Completed</span>');

    $this->assertDatabaseHas('tasks', [
        'id' => $task->id,
        'status' => 'completed',
    ]);
});

test('task creation shows a custom required message for title', function () {
    $this->actingAs(User::factory()->create(['email' => 'admin@task.com']))
        ->from(route('tasks.create'))
        ->post(route('tasks.store'), [
            'title' => '',
            'description' => '',
            'status' => 'pending',
        ])
        ->assertRedirect(route('tasks.create'))
        ->assertSessionHasErrors([
            'title' => 'Title is required.',
        ]);
});
