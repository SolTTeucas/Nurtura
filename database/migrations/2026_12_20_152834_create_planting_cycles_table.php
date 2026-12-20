<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planting_cycles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('farm_id')->constrained()->restrictOnDelete();
    $table->string('crop_name', 120);
    $table->string('crop_variety', 120)->nullable();
    $table->date('planting_date');
    $table->date('planting_end_date')->nullable(); // akhir kegiatan tanam, BUKAN akhir panen
    $table->date('actual_end_date')->nullable();
    $table->string('status', 30)->default('planned'); // planned|active|completed|cancelled
    $table->text('notes')->nullable();
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('planting_cycles');
    }
};