<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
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

		$tasks = $query->paginate(8);

		return view('tasks.index', compact('tasks'));
	}

	public function show(Task $task): View
	{
		return view('tasks.show', compact('task'));
	}

	public function edit(Task $task): View
	{
		return view('tasks.edit', compact('task'));
	}

	public function create(): View
	{
		return view('tasks.create');
	}

	public function update(TaskRequest $request, Task $task): RedirectResponse
	{
		$validated = $request->validated();

		$task->title = ['en' => $validated['title_en'], 'ka' => $validated['title_ka']];
		$task->description = ['en' => $validated['description_en'], 'ka' => $validated['description_ka']];
		$task->due_date = $validated['due_date'];

		$task->save();

		return redirect()->route('tasks.show', $task->id);
	}

	public function store(TaskRequest $request): RedirectResponse
	{
		$validated = $request->validated();

		$task = new Task();
		$task->title = ['en' => $validated['title_en'], 'ka' => $validated['title_ka']];
		$task->description = ['en' => $validated['description_en'], 'ka' => $validated['description_ka']];
		$task->due_date = $validated['due_date'];
		$task->user_id = Auth::user()->id;

		$task->save();

		return redirect()->route('tasks.index');
	}

	public function destroy(Task $task): RedirectResponse
	{
		$task->delete();

		return redirect()->back();
	}

	public function deleteOldTasks(): RedirectResponse
	{
		// Delete all tasks where due_date is in the past
		Task::where('due_date', '<', now())->delete();

		return redirect()->back();
	}
}
