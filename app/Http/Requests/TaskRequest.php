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
			'title.en'              => "required|string|min:3|regex:/^[a-zA-Z0-9\p{P}\p{S}\p{Z}]+$/u", // English text only
			'title.ka'              => "required|string|min:3|regex:/^[\p{Georgian}0-9\p{P}\p{S}\p{Z}]+$/u", // Georgian text only
			'description.en'        => "required|string|min:3|regex:/^[a-zA-Z0-9\p{P}\p{S}\p{Z}]+$/u", // English text only
			'description.ka'        => "required|string|min:3|regex:/^[\p{Georgian}0-9\p{P}\p{S}\p{Z}]+$/u", // Georgian text only
			'due_date'              => 'required|date|after_or_equal:today',
		];
	}

	public function messages()
	{
		return [
			'title.en.regex'                    => __('task-validation.title_en.regex'),
			'title.ka.regex'                    => __('task-validation.title_ka.regex'),
			'title.en.required'                 => __('task-validation.title_en.required'),
			'title.ka.required'                 => __('task-validation.title_ka.required'),
			'description.en.required'           => __('task-validation.description_en.required'),
			'description.ka.required'           => __('task-validation.description_ka.required'),
			'description.en.regex'              => __('task-validation.description_en.regex'),
			'description.ka.regex'              => __('task-validation.description_ka.regex'),
			'due_date.required'                 => __('task-validation.due_date_required'),
			'due_date.date'                     => __('task-validation.due_date.date'),
			'due_date.after_or_equal'           => __('task-validation.due_date.after_or_equal'),
		];
	}
}
