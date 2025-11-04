<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		$users = [
			['name' => 'Admin Manager', 'email' => 'admin@example.com'],
			['name' => 'Alice Johnson', 'email' => 'alice@example.com'],
			['name' => 'Bob Smith', 'email' => 'bob@example.com'],
			['name' => 'Charlie Brown', 'email' => 'charlie@example.com'],
			['name' => 'Diana Prince', 'email' => 'diana@example.com'],
		];

		foreach ($users as $u) {
			User::updateOrCreate(
				['email' => $u['email']],
				[
					'name' => $u['name'],
					'password' => Hash::make('password'),
				],
			);
		}
	}
}
