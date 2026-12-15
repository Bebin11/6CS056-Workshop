<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('searches within the current course permissions', function () {
    $this->getJson('/courses/search')->assertUnauthorized();
    $me = User::factory()->create();
    $other = User::factory()->create();
    $course = ['duration' => 2, 'difficulty' => 'Easy', 'fee' => 0];
    $me->courses()->create($course + ['name' => 'Intro to PHP']);
    $me->courses()->create($course + ['name' => 'Java']);
    $other->courses()->create($course + ['name' => 'Hidden PHP']);
    $this->actingAs($me)->getJson('/courses/search?search=PHP')->assertJsonCount(1)->assertJsonPath('0.name', 'Intro to PHP');
    $this->actingAs(User::factory()->create(['role' => 'admin']))->getJson('/courses/search?search=PHP')->assertJsonCount(2);
});
it('filters and clamps student pages', function () {
    $this->getJson('/students/data')->assertUnauthorized();
    $this->actingAs(User::factory()->create());
    foreach (range(1, 11) as $i) {
        Student::create(['name' => "Learner $i", 'email' => "s$i@example.org", 'phone' => "55500$i"]);
    }
    $this->getJson('/students/data')->assertJsonCount(10, 'students')->assertJsonPath('last_page', 2);
    $this->getJson('/students/data?page=99')->assertJsonPath('current_page', 2)->assertJsonPath('students.0.name', 'Learner 11');
    foreach (['Learner%2011', '5550011', 's11%40'] as $filter) {
        $this->getJson('/students/data?search='.$filter)->assertJsonCount(1, 'students')->assertJsonPath('last_page', 1);
    }
    $this->getJson('/students/data?search=nobody')->assertJsonCount(0, 'students')->assertJsonPath('current_page', 1);
    $this->get('/students?page=2')->assertSee('Learner 11');
});
