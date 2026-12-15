<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_cost_ledgers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->nullable()->index();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('production_history_id')->nullable()->constrained('production_histories')->nullOnDelete();
            $table->foreignId('purchase_id')->nullable()->constrained('purchases')->nullOnDelete();
            $table->decimal('unit_cost', 15, 4)->default(0);
            $table->integer('qty_good')->default(0);
            $table->integer('qty_wastage')->default(0);
            $table->decimal('batch_cost', 15, 4)->default(0);
            $table->decimal('stock_qty_after', 15, 4)->default(0);
            $table->decimal('stock_value_after', 15, 4)->default(0);
            $table->decimal('avg_cost_after', 15, 4)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_cost_ledgers');
    }
};
