<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('product_categories')
                ->nullOnDelete();

            $table->foreignId('base_unit_id')
                ->constrained('units_of_measure')
                ->restrictOnDelete();

            // Unique internal product identifier.
            $table->string('sku', 60)->unique();

            // Optional barcode.
            $table->string('barcode', 100)->nullable()->unique();

            $table->string('name', 180);

            $table->string('generic_name', 180)->nullable();

            $table->string('brand_name', 120)->nullable();

            $table->string('manufacturer', 150)->nullable();

            // Example: 500mg, 250mg/5ml.
            $table->string('strength', 100)->nullable();

            // Examples: tablet, capsule, syrup, cream.
            $table->string('dosage_form', 80)->nullable();

            $table->text('description')->nullable();

            // Expressed in the product's base unit.
            $table->decimal('reorder_level', 18, 3)->default(0);

            $table->boolean('tracks_expiry')->default(true);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['name', 'is_active']);
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};