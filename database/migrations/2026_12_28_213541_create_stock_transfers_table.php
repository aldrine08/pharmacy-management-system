<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transfers', function (Blueprint $table) {
            $table->id();

            // Unique reference for each transfer.
            $table->string('transfer_number', 40)->unique();

            // Physical sending location.
            $table->foreignId('from_location_id')
                ->constrained('locations')
                ->restrictOnDelete();

            // Physical receiving location.
            $table->foreignId('to_location_id')
                ->constrained('locations')
                ->restrictOnDelete();

            // The logical transit location.
            $table->foreignId('transit_location_id')
                ->constrained('locations')
                ->restrictOnDelete();

            // draft, dispatched, partially_received, received, cancelled.
            $table->string('status', 30)->default('draft');

            // User who created the transfer.
            $table->foreignId('requested_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // User who dispatched the stock.
            $table->foreignId('dispatched_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // User who completed the transfer.
            $table->foreignId('completed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('dispatched_at')->nullable();

            $table->timestamp('completed_at')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['status', 'created_at']);

            $table->index(['from_location_id', 'status']);

            $table->index(['to_location_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transfers');
    }
};