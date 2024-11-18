<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
	public function create()
	{
		if (Auth::check()) {
			return redirect('tasks');
		}
		return view('auth.login');
	}

	public function store(LoginRequest $request)
	{
		$validated = $request->validated();

		// attempt to login the user
		if (!Auth::attempt($validated)) {
			throw ValidationException::withMessages(
				['password' => __('auth.failed')]
			);
		}

		// regenerate the ssion token
		$request->session()->regenerate();

		return redirect('/tasks');
	}

	public function destroy()
	{
		Auth::logout();

		return redirect('/');
	}
}
