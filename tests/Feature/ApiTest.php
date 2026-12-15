<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);
it('exposes JSON resources with validation and HTTP status codes', function ($path, $fields) {
    $this->postJson($path, [])->assertUnprocessable()->assertJsonValidationErrors('name');
    $this->postJson($path, $fields)->assertCreated()->assertJsonPath('name', 'First');
    $this->getJson($path)->assertJsonCount(1);
    $this->getJson($path.'/1')->assertJsonPath('id', 1);
    $this->putJson($path.'/1', ['name' => 'Next'] + $fields)->assertOk()->assertJsonPath('name', 'Next');
    $this->patchJson($path.'/1', ['name' => 'Patched'])->assertOk()->assertJsonPath('name', 'Patched');
    $this->patchJson($path.'/1', ['name' => ''])->assertUnprocessable();
    $this->deleteJson($path.'/1')->assertOk()->assertJsonStructure(['message']);
    $this->getJson($path.'/1')->assertNotFound();
})->with([
    ['/api/courses', ['name' => 'First', 'difficulty' => 'Hard', 'duration' => 2, 'fee' => 0]],
    ['/api/students', ['name' => 'First', 'email' => 'test@example.org', 'phone' => '123']],
]);
