<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class AppController extends Controller
{
	public function index(): RedirectResponse
	{
		if (!Auth::check()) {
			return redirect()->route('login');
		}
		return redirect()->route('tasks.index');
	}
}
