<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskAccessTest extends TestCase
{
    use RefreshDatabase;   // a clean database for every test

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/tasks')->assertRedirect(route('login'));
    }

    public function test_user_can_add_a_task(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/tasks', ['title' => 'Test task'])
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', ['title' => 'Test task', 'user_id' => $user->id]);
    }

    public function test_user_cannot_edit_someone_elses_task(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)->get("/tasks/{$task->id}/edit")->assertForbidden();
    }

    public function test_owner_can_open_the_edit_page(): void
    {
        $owner = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)->get("/tasks/{$task->id}/edit")->assertOk();
    }
}