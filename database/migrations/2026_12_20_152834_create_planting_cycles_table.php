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
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->string('crop_name');
            $table->string('crop_variety')->nullable();
            $table->date('planting_date');

            $table->date('planting_end_date'); // akhir kegiatan menanam, BUKAN akhir panen
            $table->date('actual_end_date')->nullable();
            $table->string('status', 20)->default('planned'); // planned | active | completed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planting_cycles');
    }
};