<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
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
			'title_en'       => 'required|string|regex:/^[a-zA-Z\s]+$/', // English text only
			'title_ka'       => 'required|string|regex:/^[\p{Georgian}\s]+$/u', // Georgian text only
			'description_en' => 'required|string|regex:/^[a-zA-Z\s]+$/', // English text only
			'description_ka' => 'required|string|regex:/^[\p{Georgian}\s]+$/u', // Georgian text only
			'due_date'       => 'required|date|after_or_equal:today',
		];
	}

	public function messages()
	{
		return [
			'title_en.regex'          => 'The English title can only contain English letters.',
			'title_ka.regex'          => 'The Georgian title can only contain Georgian letters.',
			'description_en.regex'    => 'The English description can only contain English letters.',
			'description_ka.regex'    => 'The Georgian description can only contain Georgian letters.',
			'due_date_required'       => 'The due date is required.',
			'due_date.date'           => 'The due date must be a valid date.',
			'due_date.after_or_equal' => 'The due date cannot be in the past.',
		];
	}
}
