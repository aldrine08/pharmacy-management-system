<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_batch_id')
                ->constrained('product_batches')
                ->restrictOnDelete();

            $table->foreignId('location_id')
                ->constrained('locations')
                ->restrictOnDelete();

            // receipt, sale, adjustment, transfer, expiry, etc.
            $table->string('movement_type', 40);

            // Positive = stock in.
            // Negative = stock out.
            $table->decimal('quantity', 18, 3);

            // Stock quantity after this movement at this location.
            $table->decimal('balance_after', 18, 3)->nullable();

            // Cost per base unit, when available.
            $table->decimal('unit_cost', 18, 4)->nullable();

            // Groups related movements, especially transfer pairs.
            $table->uuid('transaction_uuid')->nullable();

            // Flexible references to future purchases, sales and transfers.
            $table->string('reference_type', 100)->nullable();

            $table->unsignedBigInteger('reference_id')->nullable();

            // User responsible for the operation.
            $table->foreignId('performed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(
                ['reference_type', 'reference_id'],
                'stock_movements_reference_index'
            );

            $table->index(
                ['location_id', 'created_at'],
                'stock_movements_location_date_index'
            );

            $table->index(
                ['product_batch_id', 'created_at'],
                'stock_movements_batch_date_index'
            );

            $table->index('transaction_uuid');

            $table->index('movement_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};