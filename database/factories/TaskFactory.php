<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
	/**
	 * Define the model's default state.
	 *
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		return [
			'user_id'     => User::factory(),
			'title'       => [
				'en' => fake()->sentence(2),
				'ka' => 'სათაური',
			],
			'description' => [
				'en' => fake()->text(100),
				'ka' => 'ჩემი დავალების ქართული აღწერა',
			],
			'due_date'    => fake()->date(),
		];
	}
}
