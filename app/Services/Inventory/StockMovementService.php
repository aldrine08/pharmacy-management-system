<?php

namespace App\Services\Inventory;

use App\Models\Location;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\StockBalance;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;
use RuntimeException;

class StockMovementService
{
    /**
     * Record incoming stock against a product batch.
     *
     * This method MUST be executed inside an existing database
     * transaction so that the balance and movement remain consistent.
     */
    public function receiveBatch(
        ProductBatch $batch,
        Location $location,
        string $quantity,
        ?string $unitCost,
        User $performedBy,
        ?string $notes = null
    ): StockMovement {

        if (DB::transactionLevel() < 1) {
            throw new LogicException(
                'Stock movements must be recorded inside a database transaction.'
            );
        }

        if (!is_numeric($quantity) || (float) $quantity <= 0) {
            throw new RuntimeException(
                'The received stock quantity must be greater than zero.'
            );
        }

        // Lock the batch to prevent simultaneous balance updates.
        $lockedBatch = ProductBatch::query()
            ->lockForUpdate()
            ->findOrFail($batch->id);

        // Verify that the product is still active.
        $product = Product::query()
            ->lockForUpdate()
            ->findOrFail($lockedBatch->product_id);

        if (!$product->is_active) {
            throw new RuntimeException(
                'Stock cannot be received for an inactive product.'
            );
        }

        // Only physical stock locations may receive stock directly.
        $lockedLocation = Location::query()
            ->lockForUpdate()
            ->findOrFail($location->id);

        if (
            !$lockedLocation->is_active ||
            !in_array($lockedLocation->type, ['warehouse', 'shop'], true)
        ) {
            throw new RuntimeException(
                'Incoming stock can only be received at an active warehouse or shop.'
            );
        }

        // Find or create the balance for this batch and location.
        $balance = StockBalance::query()
            ->where('product_batch_id', $lockedBatch->id)
            ->where('location_id', $lockedLocation->id)
            ->lockForUpdate()
            ->first();

        if (!$balance) {

            $balance = StockBalance::create([
                'product_batch_id' => $lockedBatch->id,
                'location_id' => $lockedLocation->id,
                'quantity_on_hand' => '0.000',
                'quantity_reserved' => '0.000',
            ]);

        }

        // Let MySQL perform the DECIMAL arithmetic.
        // This avoids calculating financial/inventory quantities
        // using PHP floating-point arithmetic.
        $balance->increment(
            'quantity_on_hand',
            $quantity
        );

        $balance->refresh();

        // Record the corresponding immutable stock movement.
        return StockMovement::create([

            'product_batch_id' => $lockedBatch->id,

            'location_id' => $lockedLocation->id,

            'movement_type' => StockMovement::TYPE_RECEIPT,

            'quantity' => $quantity,

            'balance_after' => $balance->quantity_on_hand,

            'unit_cost' => $unitCost,

            'transaction_uuid' => (string) Str::uuid(),

            'reference_type' => 'product_batch',

            'reference_id' => $lockedBatch->id,

            'performed_by' => $performedBy->id,

            'notes' => $notes,

        ]);
    }
}