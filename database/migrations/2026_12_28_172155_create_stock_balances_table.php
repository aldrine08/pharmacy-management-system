<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_balances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('location_id')
                ->constrained('locations')
                ->restrictOnDelete();

            $table->foreignId('product_batch_id')
                ->constrained('product_batches')
                ->restrictOnDelete();

            // Current physical stock, expressed in the product's base unit.
            $table->decimal('quantity_on_hand', 18, 3)->default(0);

            // Stock reserved for future operations.
            $table->decimal('quantity_reserved', 18, 3)->default(0);

            $table->timestamps();

            // Each batch can have only one balance per location.
            $table->unique(
                ['location_id', 'product_batch_id'],
                'stock_balances_location_batch_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_balances');
    }
};