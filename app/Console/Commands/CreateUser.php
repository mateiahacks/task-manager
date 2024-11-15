<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateUser extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'user:create 
                            {email : The email of the user} 
                            {password : The password of the user}';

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
		$email = $this->argument('email');
		$password = $this->argument('password');

		// Validation
		if (strlen($password) < 4) {
			$this->error('Password must be at least 4 characters long.');
			return parent::FAILURE;
		}

		if (User::where('email', $email)->exists()) {
			$this->error('A user with this email already exists.');
			return parent::FAILURE;
		}

		// Create the user
		$user = User::create([
			'email'    => $email,
			'password' => Hash::make($password),
		]);

		$this->info('User created successfully: ' . $user->email);

		return parent::SUCCESS;
	}
}
