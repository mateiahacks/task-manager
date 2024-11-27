<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\ProfileRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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

	public function update(ProfileRequest $request): RedirectResponse
	{
		$user = User::find(Auth::user()->id);

		// delete cover if delete_cover field is true
		if ($request->delete_cover) {
			Storage::disk('public')->delete('covers/cover.png');
		}

		// delete avatar if delete_avatar field is true
		if ($request->delete_avatar) {
			Storage::disk('public')->delete($user->avatar);
			$user->avatar = null;
		}

		// Change password if provided
		if ($request->filled('new_password')) {
			$user->password = $request->new_password;
		}

		// Handle cover image if uploaded
		if ($request->hasFile('cover')) {
			$request->file('cover')->storeAs('covers', 'cover.png', 'public');
		}

		// Handle avatar if uploaded
		if ($request->hasFile('avatar')) {
			$avatarName = $user->email . '.png';
			$user->avatar = $request->file('avatar')->storeAs('avatars', $avatarName, 'public');
		}

		$user->save();

		return redirect()->route('tasks.index');
	}

	public function destroy(): RedirectResponse
	{
		Auth::logout();

		return redirect()->route('home');
	}
}
