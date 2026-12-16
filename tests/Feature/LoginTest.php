<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('login form submits to the login endpoint', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee(route('login'), false);
});

test('valid credentials submitted to login authenticate the user', function () {
    User::factory()->create([
        'email' => 'admin@task.com',
        'password' => Hash::make('secret-password'),
    ]);

    $this->post(route('loginMatch'), [
        'email' => 'admin@task.com',
        'password' => 'secret-password',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();
});

test('a password that is not bcrypt returns a reset error instead of a server error', function () {
    DB::table('users')->insert([
        'name' => 'Admin',
        'email' => 'admin@task.com',
        'password' => 'unhashed-password',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->post(route('loginMatch'), [
        'email' => 'admin@task.com',
        'password' => 'unhashed-password',
    ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');
});
