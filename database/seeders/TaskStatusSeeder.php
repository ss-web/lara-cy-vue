<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TaskStatus;

class TaskStatusSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		$data = [
			['name' => 'Planned', 'slug' => 'planned', 'color' => '#6b7280', 'order' => 1],
			['name' => 'In Progress', 'slug' => 'in_progress', 'color' => '#3b82f6', 'order' => 2],
			['name' => 'Done', 'slug' => 'done', 'color' => '#10b981', 'order' => 3],
			['name' => 'Blocked', 'slug' => 'blocked', 'color' => '#ef4444', 'order' => 4],
		];

		foreach ($data as $row) {
			TaskStatus::updateOrCreate(['slug' => $row['slug']], $row);
		}
	}
}
