<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Task;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_existing_task_detail_page_displays_the_task(): void
    {
        $task = Task::factory()->create([
            'title' => 'Finish project',
            'description' => 'Review the task detail page.',
            'is_done' => false,
        ]);

        $this->get(route('tasks.show', $task))
            ->assertOk()
            ->assertSeeText('Finish project')
            ->assertSeeText('Review the task detail page.')
            ->assertSeeText('Pending');
    }

    public function test_opening_deleted_task_redirects_to_list_with_notice(): void
    {
        $task = Task::factory()->create(['id' => 10]);

        $this->delete(route('tasks.destroy', $task))
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseMissing('tasks', ['id' => 10]);

        $this->get('/tasks/10')
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas('error', 'This task was not found. It may have been deleted.');

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText('This task was not found. It may have been deleted.');
    }

    public function test_task_list_offers_edit_and_delete_modals_without_view_action(): void
    {
        $task = Task::factory()->create(['title' => 'Prepare presentation']);

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSee('data-edit-task', false)
            ->assertSee('data-delete-task', false)
            ->assertSee('<dialog id="edit-task-dialog"', false)
            ->assertSee('<dialog id="confirmation-dialog"', false)
            ->assertSee(route('tasks.update', $task), false)
            ->assertDontSee('>View</a>', false);
    }

    public function test_task_changes_can_be_saved_from_the_edit_modal(): void
    {
        $task = Task::factory()->create([
            'title' => 'Old title',
            'description' => 'Old description',
        ]);

        $this->put(route('tasks.update', $task), [
            'title' => 'Updated title',
            'description' => 'Updated description',
            '_form' => 'edit',
            '_task_id' => $task->id,
        ])->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated title',
            'description' => 'Updated description',
        ]);
    }

    public function test_standalone_edit_page_uses_a_modal_save_confirmation(): void
    {
        $task = Task::factory()->create();

        $this->get(route('tasks.edit', $task))
            ->assertOk()
            ->assertSee('<dialog id="standalone-confirmation-dialog"', false)
            ->assertSeeText('Save these changes?')
            ->assertDontSee('onclick="return confirm', false);
    }

    public function test_invalid_edit_submission_reopens_modal_with_validation_error(): void
    {
        $task = Task::factory()->create();

        $this->from(route('tasks.index'))
            ->followingRedirects()
            ->put(route('tasks.update', $task), [
                'title' => '',
                'description' => '',
                '_form' => 'edit',
                '_task_id' => $task->id,
            ])
            ->assertOk()
            ->assertSee('data-reopen-task-id="'.$task->id.'"', false)
            ->assertSeeText('The title field is required.');
    }
}
