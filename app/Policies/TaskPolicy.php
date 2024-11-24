<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
	/**
	 * Determine whether the user can delete the model.
	 */
	public function delete(User $user, Task $task): bool
	{
		return $task->user()->is($user);
	}

	public function update(User $user, Task $task): bool
	{
		return $task->user()->is($user);
	}
}
