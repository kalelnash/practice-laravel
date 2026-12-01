<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_task_can_be_created_with_a_selected_category(): void
    {
        $this->signIn();
        $category = Category::create(['name' => 'School']);

        $this->post(route('tasks.store'), [
            'title' => 'Study math',
            'description' => 'Prepare for the test.',
            'category_id' => $category->id,
        ])->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'title' => 'Study math',
            'category_id' => $category->id,
        ]);
    }

    public function test_task_category_can_be_changed(): void
    {
        $this->signIn();
        $oldCategory = Category::create(['name' => 'Home']);
        $newCategory = Category::create(['name' => 'School']);
        $task = Task::factory()->create(['category_id' => $oldCategory->id]);

        $this->put(route('tasks.update', $task), [
            'title' => $task->title,
            'description' => $task->description,
            'category_id' => $newCategory->id,
        ])->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'category_id' => $newCategory->id,
        ]);
    }

    public function test_task_cannot_be_assigned_to_a_category_that_does_not_exist(): void
    {
        $this->signIn();
        $this->from(route('tasks.index'))
            ->post(route('tasks.store'), [
                'title' => 'Invalid category task',
                'category_id' => 999,
            ])
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHasErrors('category_id');

        $this->assertDatabaseMissing('tasks', ['title' => 'Invalid category task']);
    }

    public function test_task_list_displays_category_or_fallback_without_per_task_queries(): void
    {
        $this->signIn();
        $category = Category::create(['name' => 'School']);
        Task::factory()->count(4)->create(['category_id' => $category->id]);
        Task::factory()->create(['title' => 'Uncategorized task']);
        $categoryQueries = [];

        DB::listen(function (QueryExecuted $query) use (&$categoryQueries): void {
            if (str_contains($query->sql, 'categories')) {
                $categoryQueries[] = $query->sql;
            }
        });

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText('School')
            ->assertSeeText('No category')
            ->assertSee('<select id="new-task-category" name="category_id"', false)
            ->assertSee('<option value="'.$category->id.'"', false);

        $this->assertCount(2, $categoryQueries);
    }

    public function test_category_relationships_work_and_deleting_category_clears_task_pointer(): void
    {
        $category = Category::create(['name' => 'Home']);
        $task = Task::factory()->create(['category_id' => $category->id]);

        $this->assertSame($category->id, $task->category->id);
        $this->assertCount(1, $category->tasks);

        $category->delete();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'category_id' => null,
        ]);
    }

    public function test_existing_task_detail_page_displays_the_task(): void
    {
        $this->signIn();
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
        $this->signIn();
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
        $this->signIn();
        $task = Task::factory()->create([
            'title' => 'Prepare presentation',
            'is_done' => false,
        ]);

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSee('data-edit-task', false)
            ->assertSee('data-delete-task', false)
            ->assertSee('<dialog id="edit-task-dialog"', false)
            ->assertSee('<dialog id="confirmation-dialog"', false)
            ->assertSee(route('tasks.update', $task), false)
            ->assertSee(route('tasks.toggle-completion', $task), false)
            ->assertSee('aria-label="Mark task as done"', false)
            ->assertDontSee('>View</a>', false);
    }

    public function test_task_can_be_marked_done_and_returned_to_pending(): void
    {
        $this->signIn();
        $task = Task::factory()->create(['is_done' => false]);

        $this->patch(route('tasks.toggle-completion', $task))
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'is_done' => true,
        ]);

        $this->patch(route('tasks.toggle-completion', $task))
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'is_done' => false,
        ]);
    }

    public function test_task_changes_can_be_saved_from_the_edit_modal(): void
    {
        $this->signIn();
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
        $this->signIn();
        $task = Task::factory()->create();

        $this->get(route('tasks.edit', $task))
            ->assertOk()
            ->assertSee('<dialog id="standalone-confirmation-dialog"', false)
            ->assertSeeText('Save these changes?')
            ->assertDontSee('onclick="return confirm', false);
    }

    public function test_invalid_edit_submission_reopens_modal_with_validation_error(): void
    {
        $this->signIn();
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

    private function signIn(): void
    {
        $this->actingAs(User::factory()->create());
    }
}
