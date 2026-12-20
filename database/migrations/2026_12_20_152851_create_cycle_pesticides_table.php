<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cycle_pesticides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planting_cycle_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('quantity', 12, 2)->nullable();
            $table->string('unit', 20)->nullable(); // liter | ml | kg | gram | botol

            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cycle_pesticides');
    }
};