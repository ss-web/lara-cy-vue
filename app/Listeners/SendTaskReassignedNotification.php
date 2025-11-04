<?php

namespace App\Listeners;

use App\Events\TaskReassigned;
use App\Jobs\SendTaskNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendTaskReassignedNotification implements ShouldQueue
{
	use InteractsWithQueue;

	public function handle(TaskReassigned $event): void
	{
		dispatch(new SendTaskNotification($event->task, 'reassigned'));
	}
}
