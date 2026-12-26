<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Determine whether the user can view any tasks.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the task.
     * Admin can view all tasks, assignee can view their own task.
     */
    public function view(User $user, Task $task): bool
    {
        return $user->role === 'admin' || $task->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can create tasks.
     * Only admin can create and assign tasks.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can update the task.
     * Admin can edit any task, assignee can edit their own task.
     */
    public function update(User $user, Task $task): bool
    {
        return $user->role === 'admin' || $task->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can update the task status.
     */
    public function updateStatus(User $user, Task $task): bool
    {
        return $user->role === 'admin' || $task->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can delete the task.
     * Only admin can delete tasks.
     */
    public function delete(User $user, Task $task): bool
    {
        return $user->role === 'admin';
    }
}
