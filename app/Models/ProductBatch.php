<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductBatch extends Model
{
    protected $fillable = [
        'product_id',
        'batch_number',
        'manufactured_at',
        'expires_at',
        'received_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'manufactured_at' => 'date',
            'expires_at' => 'date',
            'received_at' => 'date',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function stockBalances(): HasMany
    {
        return $this->hasMany(StockBalance::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Determine the expiry status.
     */
    public function getExpiryStatusAttribute(): string
    {
        if (!$this->expires_at) {
            return 'not_tracked';
        }

        $today = today();

        if ($this->expires_at->lt($today)) {
            return 'expired';
        }

        if ($this->expires_at->lte($today->copy()->addDays(90))) {
            return 'expiring';
        }

        return 'valid';
    }

    /**
     * Number of days remaining until expiry.
     */
    public function getDaysUntilExpiryAttribute(): ?int
    {
        if (!$this->expires_at) {
            return null;
        }

        return (int) today()->diffInDays(
            $this->expires_at,
            false
        );
    }

    /**
     * Retrieve batches with available stock at a particular location,
     * prioritizing the earliest expiry date.
     *
     * This prepares the system for FEFO stock issuing.
     */
    public function scopeAvailableForIssue(
        Builder $query,
        int $locationId
    ): Builder {

        return $query

            // Exclude expired batches.
            ->where(function ($subQuery) {
                $subQuery
                    ->whereNull('expires_at')
                    ->orWhereDate('expires_at', '>=', today()->toDateString());
            })

            // Require stock available after reservations.
            ->whereHas('stockBalances', function ($balanceQuery) use ($locationId) {

                $balanceQuery
                    ->where('location_id', $locationId)
                    ->whereColumn(
                        'quantity_on_hand',
                        '>',
                        'quantity_reserved'
                    );

            })

            // Earliest expiry first; non-expiring batches last.
            ->orderByRaw('expires_at IS NULL ASC')
            ->orderBy('expires_at')
            ->orderBy('received_at')
            ->orderBy('id');
    }

    /**
 * Stock transfer items associated with this product batch.
 */
public function stockTransferItems(): HasMany
{
    return $this->hasMany(StockTransferItem::class);
}
}