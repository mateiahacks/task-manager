<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateUser extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'user:create';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Create a new user with email and password';

	/**
	 * Execute the console command.
	 */
	public function handle()
	{
		$email = $this->ask('Enter the email of the user');
		$password = $this->secret('Enter the password (at least 4 characters)');

		// Validate inputs using Laravel Validator
		$validator = Validator::make(
			[
				'email'    => $email,
				'password' => $password,
			],
			[
				'email'    => 'required|email|unique:users,email',
				'password' => 'required|min:4',
			]
		);

		if ($validator->fails()) {
			$this->error('Validation failed:');
			foreach ($validator->errors()->all() as $error) {
				$this->error('- ' . $error);
			}
			return parent::FAILURE;
		}

		// Create the user
		$user = User::create([
			'email'    => $email,
			'password' => $password,
		]);

		$this->info('User created successfully: ' . $user->email);

		return parent::SUCCESS;
	}
}
