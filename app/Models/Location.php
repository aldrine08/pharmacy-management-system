<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = [
        'name',
        'code',
        'type',
        'address',
        'phone',
        'is_system',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Users assigned to this location.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'location_user')
            ->withPivot('is_primary')
            ->withTimestamps();
    }

    /**
     * Stock balances held at this location.
     */
    public function stockBalances(): HasMany
    {
        return $this->hasMany(StockBalance::class);
    }

    /**
     * Stock movements affecting this location.
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
 * Stock transfers sent from this location.
 */
public function stockTransfersSent(): HasMany
{
    return $this->hasMany(StockTransfer::class, 'from_location_id');
}

/**
 * Stock transfers received at this location.
 */
public function stockTransfersReceived(): HasMany
{
    return $this->hasMany(StockTransfer::class, 'to_location_id');
}

/**
 * Stock transfers currently assigned to this transit location.
 */
public function stockTransfersInTransit(): HasMany
{
    return $this->hasMany(StockTransfer::class, 'transit_location_id');
}

}