<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\TaskStatusController;
use App\Http\Controllers\Api\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/login', function (Request $request) {
	$credentials = $request->validate([
		'email' => ['required', 'email'],
		'password' => ['required'],
	]);
	if (!auth()->attempt($credentials)) {
		return response()->json(['message' => 'Invalid credentials'], 422);
	}
	/** @var \App\Models\User $user */
	$user = $request->user();
	$token = $user->createToken('api')->plainTextToken;
	return response()->json(['token' => $token, 'user' => $user]);
});

Route::middleware('auth:sanctum')->group(function () {
	Route::get('/me', function (Request $request) {
		return $request->user();
	});

	Route::get('/users', [UserController::class, 'index']);
	Route::get('/statuses', [TaskStatusController::class, 'index']);

	Route::get('/tasks', [TaskController::class, 'index']);
	Route::post('/tasks', [TaskController::class, 'store']);
	Route::get('/tasks/{id}', [TaskController::class, 'show']);
	Route::put('/tasks/{id}', [TaskController::class, 'update']);
	Route::patch('/tasks/{id}/reassign', [TaskController::class, 'reassign']);
	Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);

	Route::get('/notifications', [NotificationController::class, 'index']);
	Route::get('/notifications/unread', [NotificationController::class, 'unread']);
	Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
	Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
});
