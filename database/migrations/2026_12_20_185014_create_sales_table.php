<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('harvest_id')->constrained()->restrictOnDelete();
            $table->date('sale_date');
            $table->decimal('quantity_sold', 12, 2);
            $table->decimal('unit_price', 14, 2);
            $table->decimal('gross_amount', 14, 2); // dihitung server
            $table->string('buyer_name', 150)->nullable();
            $table->string('payment_status', 30)->default('unpaid'); // unpaid|partially_paid|paid
            $table->decimal('paid_amount', 14, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};