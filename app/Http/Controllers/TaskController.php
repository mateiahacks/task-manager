<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskController extends Controller
{
	public function index(): View
	{
		$tasks = Task::where('user_id', Auth::user()->id)->with('user')->paginate(5);

		return view('tasks.index', ['tasks' => $tasks]);
	}
}
