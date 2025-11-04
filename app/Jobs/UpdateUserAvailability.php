<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\UserAvailability;
use App\Models\Task;

class UpdateUserAvailability implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	/**
	 * Create a new job instance.
	 */
	public function __construct(public int $taskId)
	{
		// data passed in constructor is auto-serialized
	}

	/**
	 * Execute the job.
	 */
	public function handle(): void
	{
		$task = Task::with(['assignedUser'])->find($this->taskId);
		if (!$task) {
			return;
		}

		// Upsert availability record for the user-task pair
		UserAvailability::updateOrCreate(
			[
				'user_id' => $task->assigned_user_id,
				'task_id' => $task->id,
			],
			[
				'start_date' => $task->start_date,
				'end_date' => $task->end_date,
			],
		);
	}
}
