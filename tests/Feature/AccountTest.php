<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);
it('protects the register and never accepts a role at signup', function () {
    $this->get('/students')->assertRedirect('/login');
    $this->get('/register')->assertOk();
    $login = ['email' => 'user@example.org', 'password' => 'example-password'];
    $this->post('/register', $login + ['name' => 'Test', 'role' => 'admin', 'password_confirmation' => $login['password']])->assertRedirect('/dashboard');
    $this->assertAuthenticated();
    expect(User::first()->role)->toBe('user');
    $this->post('/logout')->assertRedirect('/login');
    $this->assertGuest();
    $this->get('/login')->assertOk();
    $this->post('/login', ['password' => 'wrong'] + $login)->assertSessionHasErrors('email');
    $this->post('/login', $login)->assertRedirect('/dashboard');
    $this->assertAuthenticated();
});
it('limits courses to the creator and admins', function () {
    $this->actingAs(User::factory()->create())->post('/courses', ['name' => 'Private lesson', 'fee' => 15, 'duration' => 3, 'difficulty' => 'Easy'])->assertRedirect('/courses/1');
    $this->actingAs(User::factory()->create());
    $this->get('/courses')->assertDontSee('Private lesson');
    $this->get('/courses/1')->assertForbidden();
    $this->get('/courses/1/edit')->assertForbidden();
    $this->put('/courses/1', [])->assertForbidden();
    $this->delete('/courses/1')->assertForbidden();
    $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/courses/1')->assertOk();
});

it('restricts the admin dashboard', function () {
    $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk()->assertDontSee('Admin dashboard');
    $this->get('/admin')->assertForbidden();
    $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/admin')->assertOk();
});
it('issues and revokes a token and rejects role injection', function () {
    $this->getJson('/api/user')->assertUnauthorized();
    $data = ['name' => 'Nima', 'email' => 'nima@example.org', 'password' => 'pass-test-12', 'password_confirmation' => 'pass-test-12', 'role' => 'admin'];
    $token = $this->postJson('/api/register', $data)->assertCreated()->assertJsonPath('user.role', 'user')->assertJsonMissingPath('user.password')->json('token');
    $this->withToken($token)->getJson('/api/user')->assertOk()->assertJsonPath('name', 'Nima');
    $this->getJson('/api/admin/reports')->assertForbidden();
    $this->postJson('/api/logout')->assertOk();
    $this->assertDatabaseCount('personal_access_tokens', 0);
    app('auth')->forgetGuards();
    $this->getJson('/api/user')->assertUnauthorized();
});
it('allows admin reports with a valid administrator token', function () {
    $user = User::factory()->create(['role' => 'admin', 'password' => 'pass-test-12']);
    $this->postJson('/api/login', ['email' => $user->email, 'password' => 'bad'])->assertUnauthorized();
    $token = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'pass-test-12'])->assertOk()->json('token');
    $this->withToken($token)->getJson('/api/admin/reports')->assertOk();
});
