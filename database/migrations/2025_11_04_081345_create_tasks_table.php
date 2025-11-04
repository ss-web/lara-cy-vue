<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		Schema::create('tasks', function (Blueprint $table) {
			$table->id();
			$table->string('title');
			$table->text('description')->nullable();
			$table->date('start_date');
			$table->date('end_date');
			$table->foreignId('assigned_user_id')->constrained('users')->onDelete('cascade');
			$table->foreignId('status_id')->constrained('task_statuses')->onDelete('restrict');
			$table->foreignId('created_by')->constrained('users')->onDelete('cascade');
			$table->timestamps();

			// Indexes for search and filtering
			$table->index('title');
			$table->index('assigned_user_id');
			$table->index('status_id');
			$table->index('start_date');
			$table->index('end_date');
			$table->index(['assigned_user_id', 'start_date', 'end_date']); // For availability checks
			// MySQL 8: fulltext for search across title/description
			$table->fullText(['title', 'description']);
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('tasks');
	}
};
