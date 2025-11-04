<?php

namespace App\Http\Controllers\Api;

use App\Events\TaskCreated;
use App\Events\TaskReassigned;
use App\Http\Controllers\Controller;
use App\Jobs\UpdateUserAvailability;
use App\Models\Task;
use App\Models\TaskStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
	/**
	 * Display a listing of the resource.
	 */
	public function index()
	{
		$query = Task::query()->with(['assignedUser', 'creator', 'status']);

		if (request('status_id')) {
			$query->where('status_id', request('status_id'));
		}
		if (request('assigned_user_id')) {
			$query->where('assigned_user_id', request('assigned_user_id'));
		}
		if ($search = request('q')) {
			$query->where(function (Builder $q) use ($search) {
				$q->where('title', 'like', "%$search%");
				$q->orWhere('description', 'like', "%$search%");
			});
		}

		return $query->orderByDesc('id')->paginate(20);
	}

	/**
	 * Store a newly created resource in storage.
	 */
	public function store(Request $request)
	{
		$validated = $request->validate([
			'title' => ['required', 'string', 'max:255'],
			'description' => ['nullable', 'string'],
			'start_date' => ['required', 'date'],
			'end_date' => ['required', 'date', 'after_or_equal:start_date'],
			'assigned_user_id' => ['required', 'exists:users,id'],
			'status_id' => ['required', Rule::exists('task_statuses', 'id')],
		]);

		// No-overlap validation
		$overlap = Task::query()
			->where('assigned_user_id', $validated['assigned_user_id'])
			->where(function (Builder $q) use ($validated) {
				$q->where('start_date', '<=', $validated['end_date'])->where(
					'end_date',
					'>=',
					$validated['start_date'],
				);
			})
			->exists();

		if ($overlap) {
			return response()->json(
				[
					'message' => 'User is not available in the selected date range.',
					'code' => 'USER_NOT_AVAILABLE',
				],
				422,
			);
		}

		$task = null;
		DB::transaction(function () use (&$task, $validated, $request) {
			$task = Task::create([
				...$validated,
				'created_by' => $request->user()?->id ?? $validated['assigned_user_id'],
			]);
		});

		dispatch(new UpdateUserAvailability($task->id));
		event(new TaskCreated($task));

		return response()->json($task->load(['assignedUser', 'creator', 'status']), 201);
	}

	/**
	 * Display the specified resource.
	 */
	public function show(string $id)
	{
		$task = Task::with(['assignedUser', 'creator', 'status'])->findOrFail($id);
		return $task;
	}

	/**
	 * Update the specified resource in storage.
	 */
	public function update(Request $request, string $id)
	{
		$task = Task::findOrFail($id);
		$validated = $request->validate([
			'title' => ['sometimes', 'string', 'max:255'],
			'description' => ['nullable', 'string'],
			'start_date' => ['sometimes', 'date'],
			'end_date' => ['sometimes', 'date', 'after_or_equal:start_date'],
			'assigned_user_id' => ['sometimes', 'exists:users,id'],
			'status_id' => ['sometimes', Rule::exists('task_statuses', 'id')],
		]);

		// If date or assignee changed, verify no-overlap
		$newAssigned = $validated['assigned_user_id'] ?? $task->assigned_user_id;
		$oldAssigned = $task->assigned_user_id;
		$newStart = $validated['start_date'] ?? $task->start_date;
		$newEnd = $validated['end_date'] ?? $task->end_date;

		$overlap = Task::query()
			->where('assigned_user_id', $newAssigned)
			->where('id', '!=', $task->id)
			->where(function (Builder $q) use ($newStart, $newEnd) {
				$q->where('start_date', '<=', $newEnd)->where('end_date', '>=', $newStart);
			})
			->exists();

		if ($overlap) {
			return response()->json(
				[
					'message' => 'User is not available in the selected date range.',
					'code' => 'USER_NOT_AVAILABLE',
				],
				422,
			);
		}

		$task->fill($validated)->save();
		dispatch(new UpdateUserAvailability($task->id));

		// Fire reassigned event if assignee changed
		if (isset($validated['assigned_user_id']) && $oldAssigned != $newAssigned) {
			event(new TaskReassigned($task, $oldAssigned));
		}

		return $task->load(['assignedUser', 'creator', 'status']);
	}

	/**
	 * Remove the specified resource from storage.
	 */
	public function destroy(string $id)
	{
		$task = Task::findOrFail($id);
		$task->delete();
		return response()->noContent();
	}

	/**
	 * Reassign a task to another user with availability validation
	 */
	public function reassign(Request $request, string $id)
	{
		$task = Task::findOrFail($id);

		$validated = $request->validate([
			'assigned_user_id' => ['required', 'exists:users,id'],
		]);

		$overlap = Task::query()
			->where('assigned_user_id', $validated['assigned_user_id'])
			->where('id', '!=', $task->id)
			->where(function (Builder $q) use ($task) {
				$q->where('start_date', '<=', $task->end_date)->where('end_date', '>=', $task->start_date);
			})
			->exists();

		if ($overlap) {
			return response()->json(
				[
					'message' => 'User is not available in the selected date range.',
					'code' => 'USER_NOT_AVAILABLE',
				],
				422,
			);
		}

		$oldUserId = $task->assigned_user_id;
		$task->assigned_user_id = $validated['assigned_user_id'];
		$task->save();
		dispatch(new UpdateUserAvailability($task->id));
		event(new TaskReassigned($task, $oldUserId));
		return $task->load(['assignedUser', 'creator', 'status']);
	}
}
