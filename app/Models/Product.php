<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'base_unit_id',
        'sku',
        'barcode',
        'name',
        'generic_name',
        'brand_name',
        'manufacturer',
        'strength',
        'dosage_form',
        'description',
        'reorder_level',
        'tracks_expiry',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'reorder_level' => 'decimal:3',
            'tracks_expiry' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Product category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    /**
     * Base unit of measurement.
     */
    public function baseUnit(): BelongsTo
    {
        return $this->belongsTo(UnitOfMeasure::class, 'base_unit_id');
    }

    /**
     * Alternative packaging units.
     */
    public function units(): HasMany
    {
        return $this->hasMany(ProductUnit::class);
    }

    /**
     * Product batches.
     */
    public function batches(): HasMany
    {
        return $this->hasMany(ProductBatch::class);
    }

    /**
     * All stock balances belonging to this product.
     */
    public function stockBalances(): HasManyThrough
    {
        return $this->hasManyThrough(
            StockBalance::class,
            ProductBatch::class,
            'product_id',
            'product_batch_id',
            'id',
            'id'
        );
    }

    /**
     * All stock movements belonging to this product.
     */
    public function stockMovements(): HasManyThrough
    {
        return $this->hasManyThrough(
            StockMovement::class,
            ProductBatch::class,
            'product_id',
            'product_batch_id',
            'id',
            'id'
        );
    }
}