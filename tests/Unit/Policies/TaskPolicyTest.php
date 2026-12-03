<?php

namespace Tests\Unit\Policies;

use App\Models\Task;
use App\Models\User;
use App\Policies\TaskPolicy;
use PHPUnit\Framework\TestCase;

class TaskPolicyTest extends TestCase
{
    public function test_task_owner_can_view_the_task(): void
    {
        $user = new User;
        $user->id = 12;

        $task = new Task;
        $task->user_id = 12;

        $this->assertTrue((new TaskPolicy)->view($user, $task));
    }

    public function test_user_cannot_view_another_users_task(): void
    {
        $user = new User;
        $user->id = 12;

        $task = new Task;
        $task->user_id = 34;

        $this->assertFalse((new TaskPolicy)->view($user, $task));
    }
}
