<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farms', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->restrictOnDelete();
    $table->string('name', 150);
    $table->string('location', 255);
    $table->decimal('land_area', 10, 2);
    $table->string('land_area_unit', 20)->default('ha');
    $table->string('soil_type', 100)->nullable();
    $table->string('irrigation_type', 100)->nullable();
    $table->string('photo_path')->nullable();
    $table->text('notes')->nullable();
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('farms');
    }
};