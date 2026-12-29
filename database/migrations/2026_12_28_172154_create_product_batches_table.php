<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_batches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            // Manufacturer batch number or internally generated lot number.
            $table->string('batch_number', 100);

            $table->date('manufactured_at')->nullable();

            $table->date('expires_at')->nullable();

            $table->date('received_at')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            // The same batch number may exist for different products,
            // but not twice for the same product.
            $table->unique(
                ['product_id', 'batch_number'],
                'product_batches_product_batch_unique'
            );

            $table->index(['product_id', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_batches');
    }
};