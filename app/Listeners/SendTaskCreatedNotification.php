<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Jobs\SendTaskNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendTaskCreatedNotification implements ShouldQueue
{
	use InteractsWithQueue;

	public function handle(TaskCreated $event): void
	{
		dispatch(new SendTaskNotification($event->task, 'created'));
	}
}
