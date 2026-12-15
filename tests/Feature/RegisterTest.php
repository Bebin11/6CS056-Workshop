<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('supports a complete record lifecycle', function ($list, $fields) {
    $url = '/'.$list;
    $this->get($url)->assertOk();
    $this->get($url.'/create')->assertOk();
    $this->post($url, [])->assertSessionHasErrors('name');
    $this->post($url, $fields)->assertRedirect($url.'/1');
    $this->get($url.'/1')->assertOk()->assertSee($fields['name']);
    $this->get($url.'/1/edit')->assertOk()->assertSee($fields['name']);
    $this->put($url.'/1', ['name' => 'Revised'] + $fields)->assertSessionHasNoErrors();
    $this->get($url)->assertSee('Revised');
    $this->delete($url.'/1')->assertRedirect($url);
    $this->get($url.'/1')->assertNotFound();
})->with([
    ['students', ['name' => 'Riya', 'email' => 'riya@example.org', 'phone' => '123456', 'date_of_birth' => '2001-01-02']],
    ['courses', ['name' => 'Networks', 'fee' => '200.50', 'duration' => 4, 'difficulty' => 'Medium', 'is_active' => 1]],
]);

it('rejects duplicate email addresses', function () {
    $data = ['name' => 'Sam', 'email' => 'sam@example.org', 'phone' => '123'];
    $this->post('/students', $data)->assertSessionHasNoErrors();
    $this->post('/students', $data)->assertSessionHasErrors('email');
});

it('displays the student form without persisting it', function () {
    $this->get('/student-form')->assertOk();
    $this->post('/student-form', ['name' => 'Asha', 'age' => 21, 'email' => 'asha@example.org'])->assertSee('Age: 21');
    $this->assertDatabaseCount('students', 0);
});
