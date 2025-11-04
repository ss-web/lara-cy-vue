<?php

namespace App\Jobs;

use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendTaskNotification implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	public function __construct(public Task $task, public string $action = 'created')
	{
		//
	}

	public function handle(): void
	{
		$user = User::find($this->task->assigned_user_id);
		if ($user) {
			$user->notify(new TaskAssignedNotification($this->task, $this->action));
		}
	}
}
