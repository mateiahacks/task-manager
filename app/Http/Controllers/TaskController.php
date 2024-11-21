<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskController extends Controller
{
	public function index(Request $request): View
	{
		$query = Task::where('user_id', Auth::user()->id);

		// Filter for tasks with past due dates if requested
		if ($request->has('past_due')) {
			$query->where('due_date', '<', now());
		}

		// Apply sorting if specified
		if ($request->has('sort_by') && $request->has('sort_order')) {
			$query->orderBy($request->sort_by, $request->sort_order);
		}

		$tasks = $query->paginate(5);

		return view('tasks.index', compact('tasks'));
	}

	public function destroy(Task $task)
	{
		$task->delete();

		return redirect()->back();
	}

	public function deleteOldTasks()
	{
		error_log('delteee old');
		// Delete all tasks where due_date is in the past
		Task::where('due_date', '<', now())->delete();

		return redirect()->back();
	}
}
