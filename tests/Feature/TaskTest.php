<?php

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the homepage loads', function () {
    $this->get('/')->assertStatus(200)->assertSee('Llista de tasques');
});

test('we can create a task', function () {
    $this->post('/tasks', ['title' => 'Provar CI'])->assertRedirect('/');

    $this->assertDatabaseHas('tasks', ['title' => 'Provar CI', 'done' => false]);
});

test('a task needs a title', function () {
    $this->post('/tasks', ['title' => ''])->assertSessionHasErrors('title');

    $this->assertDatabaseCount('tasks', 0);
});

test('we can toggle a task', function () {
    $task = Task::create(['title' => 'Tasca', 'done' => false]);

    $this->patch("/tasks/{$task->id}/toggle")->assertRedirect('/');

    expect($task->fresh()->done)->toBeTrue();
});
