<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transfer_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stock_transfer_id')
                ->constrained('stock_transfers')
                ->restrictOnDelete();

            $table->foreignId('product_batch_id')
                ->constrained('product_batches')
                ->restrictOnDelete();

            // Quantity requested when the transfer is drafted.
            $table->decimal('quantity_requested', 18, 3);

            // Quantity actually dispatched into transit.
            $table->decimal('quantity_dispatched', 18, 3)->default(0);

            // Quantity confirmed by the receiving location.
            $table->decimal('quantity_received', 18, 3)->default(0);

            $table->timestamps();

            // Prevent duplicate lines for the same batch in one transfer.
            $table->unique(
                ['stock_transfer_id', 'product_batch_id'],
                'stock_transfer_items_transfer_batch_unique'
            );

            $table->index('product_batch_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transfer_items');
    }
};