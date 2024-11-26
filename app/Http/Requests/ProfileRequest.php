<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileRequest extends FormRequest
{
	/**
	 * Determine if the user is authorized to make this request.
	 */
	public function authorize(): bool
	{
		return true;
	}

	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		return [
			'current_password' => [
				'required_with:new_password', // Only required if new password is being set
				function ($attribute, $value, $fail) {
					if ($this->filled('new_password') && !Hash::check($value, Auth::user()->password)) {
						$fail('The current password is incorrect.');
					}
				},
			],
			'new_password'         => 'nullable|string|min:4|different:current_password',
			'new_password_confirm' => 'nullable|same:new_password',
			'avatar'               => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
			'cover'                => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
			'delete_avatar'        => 'nullable|boolean',
			'delete_cover'         => 'nullable|boolean',
		];
	}

	public function messages()
	{
		return [
			'current_password.required_with' => 'The current password is required when changing the password.',
			'current_password.required'      => 'The current password is required.',
			'current_password.incorrect'     => 'The current password is incorrect.',
			'new_password.min'               => 'The new password must be at least 4 characters long.',
			'new_password.different'         => 'The new password must be different from the current password.',
			'new_password_confirm.same'      => 'The new password confirmation does not match.',
			'cover.image'                    => 'The cover must be an image.',
			'avatar.image'                   => 'The avatar must be an image.',
			'cover.mimes'                    => 'The cover must be a file of type: jpeg, png, jpg.',
			'avatar.mimes'                   => 'The avatar must be a file of type: jpeg, png, jpg.',
			'cover.max'                      => 'The cover size may not be greater than 2MB.',
			'avatar.max'                     => 'The avatar size may not be greater than 2MB.',
		];
	}
}
