<?php

namespace Database\Factories;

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
			'user_id'     => fake()->numberBetween(1, 2),
			'title'       => [
				'en' => fake('en_US')->realText(15),
				'ka' => fake('ka_GE')->realText(15),
			],
			'description' => [
				'en' => fake('en_US')->realText(100),
				'ka' => fake('ka_GE')->realText(100),
			],
			'due_date'    => now()->addDays(rand(-365, 365)),
		];
	}
}
