<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planting_cycle_id')->constrained()->cascadeOnDelete();
            $table->string('category');
            $table->date('expense_date');
            $table->string('item_name');

            $table->decimal('quantity', 12, 2);
            $table->string('unit', 20);
            $table->decimal('unit_price', 14, 2);
            $table->string('receipt')->nullable(); // path file nota
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};