<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // User who performed the action.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // The affected record, e.g. Expense.
            $table->string('subject_type');
            $table->unsignedBigInteger('subject_id')->nullable();

            // created, updated, or deleted.
            $table->string('action', 20);

            // Snapshot before and after the operation.
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();

            // Human-readable activity description.
            $table->string('description');

            $table->timestamps();

            $table->index(['subject_type', 'subject_id']);
            $table->index(['user_id', 'created_at']);
            $table->index(['action', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};