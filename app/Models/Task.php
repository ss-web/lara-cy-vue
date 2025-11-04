<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
	use HasFactory;

	protected $fillable = [
		'title',
		'description',
		'start_date',
		'end_date',
		'assigned_user_id',
		'status_id',
		'created_by',
	];

	protected $casts = [
		'start_date' => 'date',
		'end_date' => 'date',
	];

	public function assignedUser(): BelongsTo
	{
		return $this->belongsTo(User::class, 'assigned_user_id');
	}

	public function creator(): BelongsTo
	{
		return $this->belongsTo(User::class, 'created_by');
	}

	public function status(): BelongsTo
	{
		return $this->belongsTo(TaskStatus::class, 'status_id');
	}

	public function availability(): \Illuminate\Database\Eloquent\Relations\HasOne
	{
		return $this->hasOne(UserAvailability::class);
	}
}
