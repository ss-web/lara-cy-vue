<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification implements ShouldQueue
{
	use Queueable;

	public function __construct(public Task $task, public string $action = 'assigned')
	{
		//
	}

	public function via(object $notifiable): array
	{
		return ['database'];
	}

	public function toDatabase(object $notifiable): array
	{
		return [
			'task_id' => $this->task->id,
			'task_title' => $this->task->title,
			'action' => $this->action,
			'message' =>
				$this->action === 'created'
					? "You have been assigned a new task: {$this->task->title}"
					: "Task '{$this->task->title}' has been reassigned to you",
			'created_at' => now()->toDateTimeString(),
		];
	}

	public function toArray(object $notifiable): array
	{
		return $this->toDatabase($notifiable);
	}
}
