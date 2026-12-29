<?php

namespace App\Services\Inventory;

use App\Models\Location;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\StockBalance;
use App\Models\StockMovement;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class StockTransferService
{
    /**
     * Create a draft stock transfer.
     *
     * Items must contain:
     * [
     *     ['product_batch_id' => 1, 'quantity_requested' => '10.000'],
     * ]
     */
    public function createTransfer(
        Location $fromLocation,
        Location $toLocation,
        Location $transitLocation,
        array $items,
        User $requestedBy,
        ?string $notes = null
    ): StockTransfer {

        return DB::transaction(function () use (
            $fromLocation,
            $toLocation,
            $transitLocation,
            $items,
            $requestedBy,
            $notes
        ) {

            if (empty($items)) {
                throw new RuntimeException(
                    'A stock transfer must contain at least one item.'
                );
            }

            $preparedItems = [];
            $batchIds = [];
            $seenBatchIds = [];

            foreach ($items as $item) {

                if (!is_array($item)) {
                    throw new RuntimeException(
                        'Invalid stock transfer item.'
                    );
                }

                $batchId = (int) ($item['product_batch_id'] ?? 0);

                if ($batchId <= 0) {
                    throw new RuntimeException(
                        'A valid product batch is required.'
                    );
                }

                if (isset($seenBatchIds[$batchId])) {
                    throw new RuntimeException(
                        'A product batch cannot appear twice in the same transfer.'
                    );
                }

                $seenBatchIds[$batchId] = true;
                $batchIds[] = $batchId;

                $preparedItems[] = [
                    'product_batch_id' => $batchId,
                    'quantity_requested' => $this->normalizePositiveQuantity(
                        $item['quantity_requested'] ?? null
                    ),
                ];
            }

            // Lock batches in a consistent order.
            $batches = ProductBatch::query()
                ->whereIn('id', $batchIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($batches->count() !== count($batchIds)) {
                throw new RuntimeException(
                    'One or more selected product batches could not be found.'
                );
            }

            $this->assertProductsAreActive($batches);

            // Validate and lock the three locations.
            $this->lockLocations(
                $fromLocation->id,
                $toLocation->id,
                $transitLocation->id
            );

            $transferNumber = $this->generateTransferNumber();

            $transfer = StockTransfer::create([
                'transfer_number' => $transferNumber,
                'from_location_id' => $fromLocation->id,
                'to_location_id' => $toLocation->id,
                'transit_location_id' => $transitLocation->id,
                'status' => StockTransfer::STATUS_DRAFT,
                'requested_by' => $requestedBy->id,
                'notes' => $notes,
            ]);

            $transfer->items()->createMany($preparedItems);

            return $transfer->fresh([
                'items.productBatch.product',
                'fromLocation',
                'toLocation',
                'transitLocation',
                'requester',
            ]);
        }, 3);
    }

    /**
     * Dispatch all requested quantities into the transit location.
     *
     * This operation is only permitted once for a draft transfer.
     */
    public function dispatchTransfer(
        StockTransfer $transfer,
        User $dispatchedBy
    ): StockTransfer {

        return DB::transaction(function () use (
            $transfer,
            $dispatchedBy
        ) {

            $transfer = StockTransfer::query()
                ->lockForUpdate()
                ->findOrFail($transfer->id);

            if (!$transfer->isDraft()) {
                throw new RuntimeException(
                    'Only draft transfers can be dispatched.'
                );
            }

            $items = $transfer->items()
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                throw new RuntimeException(
                    'This transfer does not contain any items.'
                );
            }

            // Lock batches and products before locking locations.
            $batches = $this->lockBatchesForItems($items);

            [$from, $to, $transit] = $this->lockLocations(
                $transfer->from_location_id,
                $transfer->to_location_id,
                $transfer->transit_location_id
            );

            foreach ($items as $item) {

                $quantity = $this->normalizePositiveQuantity(
                    $item->quantity_requested
                );

                $quantityUnits = $this->quantityToMilliUnits($quantity);

                $batch = $batches->get($item->product_batch_id);

                if (!$batch) {
                    throw new RuntimeException(
                        'A product batch associated with this transfer no longer exists.'
                    );
                }

                // Lock the source balance.
                $sourceBalance = StockBalance::query()
                    ->where('location_id', $from->id)
                    ->where('product_batch_id', $batch->id)
                    ->lockForUpdate()
                    ->first();

                if (!$sourceBalance) {
                    throw new RuntimeException(
                        "There is no stock balance for batch {$batch->batch_number} at the sending location."
                    );
                }

                // Reservations must not be dispatched.
                $availableUnits =
                    $this->quantityToMilliUnits(
                        $sourceBalance->quantity_on_hand
                    )
                    -
                    $this->quantityToMilliUnits(
                        $sourceBalance->quantity_reserved
                    );

                if ($availableUnits < $quantityUnits) {
                    throw new RuntimeException(
                        "Insufficient available stock for batch {$batch->batch_number}."
                    );
                }

                // Lock or create the transit balance.
                $transitBalance = $this->lockOrCreateBalance(
                    $transit->id,
                    $batch->id
                );

                // Deduct from the sending location.
                $sourceBalance->decrement(
                    'quantity_on_hand',
                    $quantity
                );

                $sourceBalance->refresh();

                // Add the same quantity into transit.
                $transitBalance->increment(
                    'quantity_on_hand',
                    $quantity
                );

                $transitBalance->refresh();

                // Both ledger entries share a transaction UUID.
                $transactionUuid = (string) Str::uuid();

                $this->recordMovement(
                    $batch,
                    $from,
                    StockMovement::TYPE_TRANSFER_OUT,
                    '-' . $quantity,
                    $sourceBalance,
                    $transactionUuid,
                    $transfer,
                    $dispatchedBy,
                    'Stock dispatched from the sending location.'
                );

                $this->recordMovement(
                    $batch,
                    $transit,
                    StockMovement::TYPE_TRANSFER_IN,
                    $quantity,
                    $transitBalance,
                    $transactionUuid,
                    $transfer,
                    $dispatchedBy,
                    'Stock received into the transit location.'
                );

                $item->update([
                    'quantity_dispatched' => $quantity,
                ]);
            }

            $transfer->update([
                'status' => StockTransfer::STATUS_DISPATCHED,
                'dispatched_by' => $dispatchedBy->id,
                'dispatched_at' => now(),
            ]);

            return $transfer->fresh([
                'items.productBatch.product',
                'fromLocation',
                'toLocation',
                'transitLocation',
                'dispatcher',
            ]);
        }, 3);
    }

    /**
     * Receive full or partial quantities at the destination.
     *
     * $receivedQuantities must be keyed by stock_transfer_items.id.
     *
     * Example:
     * [
     *     1 => '5.000',
     *     2 => '3.000',
     * ]
     */
    public function receiveTransfer(
        StockTransfer $transfer,
        array $receivedQuantities,
        User $receivedBy,
        ?string $notes = null
    ): StockTransfer {

        return DB::transaction(function () use (
            $transfer,
            $receivedQuantities,
            $receivedBy,
            $notes
        ) {

            $transfer = StockTransfer::query()
                ->lockForUpdate()
                ->findOrFail($transfer->id);

            if (!$transfer->isInTransit()) {
                throw new RuntimeException(
                    'Only dispatched or partially received transfers can be received.'
                );
            }

            if (empty($receivedQuantities)) {
                throw new RuntimeException(
                    'Enter at least one quantity to receive.'
                );
            }

            $items = $transfer->items()
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $itemsById = $items->keyBy('id');
            $normalizedQuantities = [];

            foreach ($receivedQuantities as $itemId => $rawQuantity) {

                $itemId = (int) $itemId;

                if (!$itemsById->has($itemId)) {
                    throw new RuntimeException(
                        'A received quantity refers to an invalid transfer item.'
                    );
                }

                $normalizedQuantities[$itemId] =
                    $this->normalizePositiveQuantity($rawQuantity);
            }

            $batches = $this->lockBatchesForItems($items);

            [$from, $to, $transit] = $this->lockLocations(
                $transfer->from_location_id,
                $transfer->to_location_id,
                $transfer->transit_location_id
            );

            foreach ($normalizedQuantities as $itemId => $quantity) {

                $item = $itemsById->get($itemId);
                $batch = $batches->get($item->product_batch_id);

                if (!$batch) {
    throw new RuntimeException(
        'A product batch associated with this transfer could not be found.'
    );
}

                $quantityUnits = $this->quantityToMilliUnits($quantity);

                $dispatchedUnits = $this->quantityToMilliUnits(
                    $item->quantity_dispatched
                );

                $alreadyReceivedUnits = $this->quantityToMilliUnits(
                    $item->quantity_received
                );

                $outstandingUnits =
                    $dispatchedUnits - $alreadyReceivedUnits;

                if ($quantityUnits > $outstandingUnits) {
                    throw new RuntimeException(
                        "The received quantity exceeds the outstanding quantity for batch {$batch->batch_number}."
                    );
                }

                
                // Transit must actually contain the quantity being received.
                $transitBalance = StockBalance::query()
                    ->where('location_id', $transit->id)
                    ->where('product_batch_id', $batch->id)
                    ->lockForUpdate()
                    ->first();

                if (!$transitBalance) {
                    throw new RuntimeException(
                        "No transit stock balance exists for batch {$batch->batch_number}."
                    );
                }

                $availableTransitUnits =
                    $this->quantityToMilliUnits(
                        $transitBalance->quantity_on_hand
                    )
                    -
                    $this->quantityToMilliUnits(
                        $transitBalance->quantity_reserved
                    );

                if ($availableTransitUnits < $quantityUnits) {
                    throw new RuntimeException(
                        "Insufficient stock in transit for batch {$batch->batch_number}."
                    );
                }

                // Create the destination balance if this is its first receipt.
                $destinationBalance = $this->lockOrCreateBalance(
                    $to->id,
                    $batch->id
                );

                // Deduct only the quantity actually received.
                $transitBalance->decrement(
                    'quantity_on_hand',
                    $quantity
                );

                $transitBalance->refresh();

                // Add the confirmed quantity to the destination.
                $destinationBalance->increment(
                    'quantity_on_hand',
                    $quantity
                );

                $destinationBalance->refresh();

                $transactionUuid = (string) Str::uuid();

                $this->recordMovement(
                    $batch,
                    $transit,
                    StockMovement::TYPE_TRANSFER_OUT,
                    '-' . $quantity,
                    $transitBalance,
                    $transactionUuid,
                    $transfer,
                    $receivedBy,
                    'Stock dispatched from transit to the receiving location.'
                );

                $this->recordMovement(
                    $batch,
                    $to,
                    StockMovement::TYPE_TRANSFER_IN,
                    $quantity,
                    $destinationBalance,
                    $transactionUuid,
                    $transfer,
                    $receivedBy,
                    $notes ?? 'Stock received at the destination location.'
                );

                // Accumulate receipts instead of replacing previous receipts.
                $item->increment(
                    'quantity_received',
                    $quantity
                );

                $item->refresh();
            }

            // The transfer is complete only when every dispatched quantity
            // has been fully accounted for.
            $allReceived = $items->every(function ($item) {

                $item->refresh();

                $dispatched = $this->quantityToMilliUnits(
                    $item->quantity_dispatched
                );

                $received = $this->quantityToMilliUnits(
                    $item->quantity_received
                );

                return $dispatched > 0 && $received === $dispatched;
            });

            if ($allReceived) {

                $transfer->update([
                    'status' => StockTransfer::STATUS_RECEIVED,
                    'completed_by' => $receivedBy->id,
                    'completed_at' => now(),
                ]);

            } else {

                $transfer->update([
                    'status' => StockTransfer::STATUS_PARTIALLY_RECEIVED,
                ]);

            }

            return $transfer->fresh([
                'items.productBatch.product',
                'fromLocation',
                'toLocation',
                'transitLocation',
                'dispatcher',
                'completer',
            ]);
        }, 3);
    }

    /**
     * Cancel a draft transfer.
     *
     * Dispatched transfers cannot be cancelled using this operation.
     */
    public function cancelTransfer(
        StockTransfer $transfer
    ): StockTransfer {

        return DB::transaction(function () use ($transfer) {

            $transfer = StockTransfer::query()
                ->lockForUpdate()
                ->findOrFail($transfer->id);

            if (!$transfer->isDraft()) {
                throw new RuntimeException(
                    'Only draft transfers can be cancelled.'
                );
            }

            $transfer->update([
                'status' => StockTransfer::STATUS_CANCELLED,
            ]);

            return $transfer->fresh();
        }, 3);
    }

    /**
     * Lock and validate product batches and their products.
     */
    private function lockBatchesForItems(
        Collection $items
    ): Collection {

        $batchIds = $items
            ->pluck('product_batch_id')
            ->unique()
            ->sort()
            ->values()
            ->all();

        $batches = ProductBatch::query()
            ->whereIn('id', $batchIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        if ($batches->count() !== count($batchIds)) {
            throw new RuntimeException(
                'One or more product batches could not be found.'
            );
        }

        $this->assertProductsAreActive($batches);

        return $batches;
    }

    /**
     * Ensure all products represented by the batches are active.
     */
    private function assertProductsAreActive(
        Collection $batches
    ): void {

        $productIds = $batches
            ->pluck('product_id')
            ->unique()
            ->sort()
            ->values();

        $products = Product::query()
            ->whereIn('id', $productIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        if ($products->count() !== $productIds->count()) {
            throw new RuntimeException(
                'A product associated with a selected batch could not be found.'
            );
        }

        foreach ($products as $product) {

            if (!$product->is_active) {
                throw new RuntimeException(
                    "Stock transfer is not permitted for inactive product {$product->name}."
                );
            }
        }
    }

    /**
     * Lock all three locations in a consistent order.
     *
     * Returns [sending, receiving, transit].
     */
    private function lockLocations(
        int $fromId,
        int $toId,
        int $transitId
    ): array {

        if (count(array_unique([$fromId, $toId, $transitId])) !== 3) {
            throw new RuntimeException(
                'Sending, receiving and transit locations must be different.'
            );
        }

        $locations = Location::query()
            ->whereIn('id', [$fromId, $toId, $transitId])
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        if ($locations->count() !== 3) {
            throw new RuntimeException(
                'One or more transfer locations could not be found.'
            );
        }

        $from = $locations->get($fromId);
        $to = $locations->get($toId);
        $transit = $locations->get($transitId);

        foreach ([$from, $to] as $physicalLocation) {

            if (
                !$physicalLocation->is_active ||
                !in_array($physicalLocation->type, ['warehouse', 'shop'], true)
            ) {
                throw new RuntimeException(
                    'Sending and receiving locations must be active warehouses or shops.'
                );
            }
        }

        if (
            !$transit->is_active ||
            $transit->type !== 'transit' ||
            !$transit->is_system
        ) {
            throw new RuntimeException(
                'The transit location must be an active system-managed transit location.'
            );
        }

        return [$from, $to, $transit];
    }

    /**
     * Lock an existing stock balance or create a zero balance.
     *
     * The corresponding product batch is locked before this method is used,
     * protecting concurrent creation through inventory operations.
     */
    private function lockOrCreateBalance(
        int $locationId,
        int $batchId
    ): StockBalance {

        $balance = StockBalance::query()
            ->where('location_id', $locationId)
            ->where('product_batch_id', $batchId)
            ->lockForUpdate()
            ->first();

        if (!$balance) {

            $balance = StockBalance::create([
                'location_id' => $locationId,
                'product_batch_id' => $batchId,
                'quantity_on_hand' => '0.000',
                'quantity_reserved' => '0.000',
            ]);
        }

        return $balance;
    }

    /**
     * Record an immutable stock movement.
     */
    private function recordMovement(
        ProductBatch $batch,
        Location $location,
        string $movementType,
        string $quantity,
        StockBalance $balance,
        string $transactionUuid,
        StockTransfer $transfer,
        User $performedBy,
        string $notes
    ): StockMovement {

        return StockMovement::create([
            'product_batch_id' => $batch->id,
            'location_id' => $location->id,
            'movement_type' => $movementType,
            'quantity' => $quantity,
            'balance_after' => $balance->quantity_on_hand,
            'unit_cost' => null,
            'transaction_uuid' => $transactionUuid,
            'reference_type' => 'stock_transfer',
            'reference_id' => $transfer->id,
            'performed_by' => $performedBy->id,
            'notes' => $notes,
        ]);
    }

    /**
     * Convert a quantity into integer thousandths.
     *
     * This avoids floating-point arithmetic for inventory calculations.
     */
    private function quantityToMilliUnits(
        mixed $value
    ): int {

        if (!is_string($value) && !is_int($value) && !is_float($value)) {
            throw new RuntimeException(
                'Invalid stock quantity.'
            );
        }

        $value = trim((string) $value);

        if (!preg_match('/^\d{1,15}(?:\.\d{1,3})?$/D', $value)) {
            throw new RuntimeException(
                'Stock quantities must be positive decimal numbers with a maximum of three decimal places.'
            );
        }

        [$whole, $fraction] = array_pad(
            explode('.', $value, 2),
            2,
            ''
        );

        $whole = ltrim($whole, '0');

        if ($whole === '') {
            $whole = '0';
        }

        return ((int) $whole * 1000)
            + (int) str_pad($fraction, 3, '0');
    }

    /**
     * Validate and normalize a positive quantity.
     */
    private function normalizePositiveQuantity(
        mixed $quantity
    ): string {

        $units = $this->quantityToMilliUnits($quantity);

        if ($units <= 0) {
            throw new RuntimeException(
                'Stock quantity must be greater than zero.'
            );
        }

        return $this->formatMilliUnits($units);
    }

    /**
     * Convert integer thousandths back into a DECIMAL(18,3) string.
     */
    private function formatMilliUnits(int $units): string
    {
        return intdiv($units, 1000)
            . '.'
            . str_pad((string) ($units % 1000), 3, '0', STR_PAD_LEFT);
    }

    /**
     * Generate a unique human-readable transfer number.
     */
    private function generateTransferNumber(): string
    {
        do {

            $number = 'TRF-'
                . now()->format('Ymd')
                . '-'
                . Str::upper(Str::random(8));

        } while (
            StockTransfer::where('transfer_number', $number)->exists()
        );

        return $number;
    }
}
