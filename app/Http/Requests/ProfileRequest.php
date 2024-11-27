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
						$fail(__('profile-page.current_password.incorrect'));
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
			'current_password.required_with' => __('profile-page.current_password.required_with'),
			'current_password.required'      => __('profile-page.current_password.required'),
			'current_password.incorrect'     => __('profile-page.current_password.incorrect'),
			'new_password.min'               => __('profile-page.new_password.min'),
			'new_password.different'         => __('profile-page.new_password.different'),
			'new_password_confirm.same'      => __('profile-page.new_password_confirm.same'),
			'cover.image'                    => __('profile-page.cover.image'),
			'avatar.image'                   => __('profile-page.avatar.image'),
			'cover.mimes'                    => __('profile-page.cover.mimes'),
			'avatar.mimes'                   => __('profile-page.avatar.image'),
			'cover.max'                      => __('profile-page.cover.max'),
			'avatar.max'                     => __('profile-page.avatar.max'),
		];
	}
}
