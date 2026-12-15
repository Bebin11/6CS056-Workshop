<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);
it('protects the register and never accepts a role at signup', function () {
    $this->get('/students')->assertRedirect('/login');
    $this->get('/register')->assertOk();
    $login = ['email' => 'user@example.org', 'password' => 'example-password'];
    $this->post('/register', $login + ['name' => 'Test', 'role' => 'admin', 'password_confirmation' => $login['password']])->assertRedirect('/courses');
    $this->assertAuthenticated();
    expect(User::first()->role)->toBe('user');
    $this->post('/logout')->assertRedirect('/login');
    $this->assertGuest();
    $this->get('/login')->assertOk();
    $this->post('/login', ['password' => 'wrong'] + $login)->assertSessionHasErrors('email');
    $this->post('/login', $login)->assertRedirect('/courses');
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
