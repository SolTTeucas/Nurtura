<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cycle_inputs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planting_cycle_id')->constrained()->restrictOnDelete();
            $table->string('input_type', 20); // fertilizer | pesticide
            $table->string('name', 150);
            $table->decimal('quantity', 12, 2)->nullable();
            $table->string('unit', 20)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cycle_inputs');
    }
};
