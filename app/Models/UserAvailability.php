<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAvailability extends Model
{
	use HasFactory;

	protected $table = 'user_availability';

	protected $fillable = ['user_id', 'task_id', 'start_date', 'end_date'];

	protected $casts = [
		'start_date' => 'date',
		'end_date' => 'date',
	];

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}

	public function task(): BelongsTo
	{
		return $this->belongsTo(Task::class);
	}
}
