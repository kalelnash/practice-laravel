<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_requests_without_a_token_return_401(): void
    {
        $this->getJson(route('api.tasks.index'))
            ->assertUnauthorized();
    }

    public function test_task_list_only_includes_the_authenticated_users_tasks(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        Task::factory()->for($user)->create(['title' => 'My task']);
        Task::factory()->for($otherUser)->create(['title' => 'Someone else task']);

        $this->withHeader('Authorization', 'Bearer '.$this->tokenFor($user))
            ->getJson(route('api.tasks.index'))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'My task')
            ->assertJsonPath('data.0.is_done', false)
            ->assertJsonMissingPath('data.0.user_id')
            ->assertJsonPath('meta.total', 1);
    }

    public function test_valid_task_payload_returns_201_and_creates_a_task_for_the_token_owner(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'School']);

        $this->withHeader('Authorization', 'Bearer '.$this->tokenFor($user))
            ->postJson(route('api.tasks.store'), [
                'title' => 'Study math',
                'description' => 'Prepare for the test.',
                'category_id' => $category->id,
            ])
            ->assertCreated()
            ->assertJsonPath('data.title', 'Study math')
            ->assertJsonPath('data.description', 'Prepare for the test.')
            ->assertJsonPath('data.is_done', false)
            ->assertJsonPath('data.category', 'School');

        $this->assertDatabaseHas('tasks', [
            'user_id' => $user->id,
            'title' => 'Study math',
            'description' => 'Prepare for the test.',
            'category_id' => $category->id,
        ]);
    }

    public function test_owner_can_read_and_update_a_task(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create([
            'title' => 'Old title',
            'description' => 'Old description',
        ]);
        $token = $this->tokenFor($user);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson(route('api.tasks.show', $task))
            ->assertOk()
            ->assertJsonPath('data.title', 'Old title');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->putJson(route('api.tasks.update', $task), [
                'title' => 'New title',
                'description' => 'New description',
            ])
            ->assertOk()
            ->assertJsonPath('data.title', 'New title')
            ->assertJsonPath('data.description', 'New description');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'New title',
            'description' => 'New description',
        ]);
    }

    public function test_other_users_tasks_return_403_for_read_update_and_delete(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $task = Task::factory()->for($owner)->create(['title' => 'Private task']);
        $token = $this->tokenFor($otherUser);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson(route('api.tasks.show', $task))
            ->assertForbidden();

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->putJson(route('api.tasks.update', $task), ['title' => 'Changed'])
            ->assertForbidden();

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson(route('api.tasks.destroy', $task))
            ->assertForbidden();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Private task',
        ]);
    }

    public function test_invalid_task_payload_returns_422_without_creating_a_task(): void
    {
        $user = User::factory()->create();

        $this->withHeader('Authorization', 'Bearer '.$this->tokenFor($user))
            ->postJson(route('api.tasks.store'), ['title' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('title');

        $this->assertDatabaseMissing('tasks', ['user_id' => $user->id]);
    }

    public function test_deleting_a_task_returns_204_and_removes_it(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create();

        $this->withHeader('Authorization', 'Bearer '.$this->tokenFor($user))
            ->deleteJson(route('api.tasks.destroy', $task))
            ->assertNoContent();

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    private function tokenFor(User $user): string
    {
        return $user->createToken('day-12-test')->plainTextToken;
    }
}
