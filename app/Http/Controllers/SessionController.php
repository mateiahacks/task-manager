<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SessionController extends Controller
{
	public function create(): RedirectResponse|View
	{
		if (Auth::check()) {
			return redirect()->route('tasks.index');
		}
		return view('auth.login');
	}

	public function store(LoginRequest $request): RedirectResponse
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

		return redirect()->route('tasks.index');
	}

	public function edit(): View
	{
		return view('auth.edit', ['user' => Auth::user()]);
	}

	public function destroy(): RedirectResponse
	{
		Auth::logout();

		return redirect()->route('home');
	}
}
