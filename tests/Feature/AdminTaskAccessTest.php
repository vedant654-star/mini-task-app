<?php

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['auth.admin_emails' => ['admin@task.com']]);
});

test('guests must authenticate before accessing task management', function () {
    $this->get(route('tasks.create'))
        ->assertRedirect(route('login'));
});

test('non-admin users cannot create or edit tasks', function () {
    $task = Task::create([
        'title' => 'Prepare report',
        'description' => 'Draft the weekly report.',
        'status' => 'pending',
    ]);

    $this->actingAs(User::factory()->create(['email' => 'user@example.com']))
        ->get(route('tasks.create'))
        ->assertForbidden();

    $this->post(route('tasks.store'), [
        'title' => 'Unauthorized task',
        'description' => 'This should not be saved.',
    ])->assertForbidden();

    $this->get(route('tasks.edit', $task))
        ->assertForbidden();

    $this->patch(route('tasks.update', $task), ['status' => 'completed'])
        ->assertForbidden();
});

test('allowlisted admins can access task creation and editing', function () {
    $task = Task::create([
        'title' => 'Prepare report',
        'description' => 'Draft the weekly report.',
        'status' => 'pending',
    ]);

    $this->actingAs(User::factory()->create(['email' => 'admin@task.com']))
        ->get(route('tasks.create'))
        ->assertOk();

    $this->get(route('tasks.edit', $task))
        ->assertOk();
});

test('dashboard renders task totals in the AdminLTE layout', function () {
    Task::create([
        'title' => 'Pending task',
        'description' => 'A task still in progress.',
        'status' => 'pending',
    ]);

    Task::create([
        'title' => 'Completed task',
        'description' => 'A finished task.',
        'status' => 'completed',
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('sidebar-dark-primary')
        ->assertSee('Total tasks')
        ->assertSee('Pending tasks')
        ->assertSee('Completed tasks')
        ->assertSee('<h3>2</h3>', false);
});
