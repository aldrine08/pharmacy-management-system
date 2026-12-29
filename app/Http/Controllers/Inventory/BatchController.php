<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Services\Inventory\StockMovementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class BatchController extends Controller
{
    private const EXPIRY_WARNING_DAYS = 90;

    /**
     * Display all registered product batches.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $productId = $request->query('product_id');

        $locationId = $request->query('location_id');

        $expiryStatus = $request->query('expiry_status', 'all');

        $allowedStatuses = [
            'all',
            'expired',
            'expiring',
            'valid',
            'not_tracked',
        ];

        if (!in_array($expiryStatus, $allowedStatuses, true)) {
            $expiryStatus = 'all';
        }

        $today = today()->toDateString();

        $warningDate = today()
            ->addDays(self::EXPIRY_WARNING_DAYS)
            ->toDateString();

        // Only batches with physical stock are included in alerts.
        $stockedBatches = ProductBatch::whereHas(
            'stockBalances',
            fn ($query) => $query->where('quantity_on_hand', '>', 0)
        );

        $expiredCount = (clone $stockedBatches)
            ->whereNotNull('expires_at')
            ->whereDate('expires_at', '<', $today)
            ->count();

        $expiringCount = (clone $stockedBatches)
            ->whereNotNull('expires_at')
            ->whereDate('expires_at', '>=', $today)
            ->whereDate('expires_at', '<=', $warningDate)
            ->count();

        $query = ProductBatch::with([
            'product.category',
            'product.baseUnit',
            'stockBalances.location',
        ])
            ->withSum(
                'stockBalances as total_quantity_on_hand',
                'quantity_on_hand'
            )
            ->withSum(
                'stockBalances as total_quantity_reserved',
                'quantity_reserved'
            );

        // Search by batch number or product information.
        $query->when($search !== '', function ($query) use ($search) {

            $query->where(function ($subQuery) use ($search) {

                $subQuery
                    ->where('batch_number', 'like', "%{$search}%")

                    ->orWhereHas('product', function ($productQuery) use ($search) {

                        $productQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('sku', 'like', "%{$search}%")
                            ->orWhere('generic_name', 'like', "%{$search}%");

                    });

            });

        });

        if ($productId) {
            $query->where('product_id', $productId);
        }

        if ($locationId) {

            $query->whereHas('stockBalances', function ($balanceQuery) use ($locationId) {

                $balanceQuery->where('location_id', $locationId);

            });

        }

        // Expiry filters.
        if ($expiryStatus === 'expired') {

            $query
                ->whereNotNull('expires_at')
                ->whereDate('expires_at', '<', $today);

        } elseif ($expiryStatus === 'expiring') {

            $query
                ->whereNotNull('expires_at')
                ->whereDate('expires_at', '>=', $today)
                ->whereDate('expires_at', '<=', $warningDate);

        } elseif ($expiryStatus === 'valid') {

            $query
                ->whereNotNull('expires_at')
                ->whereDate('expires_at', '>', $warningDate);

        } elseif ($expiryStatus === 'not_tracked') {

            $query->whereNull('expires_at');

        }

        $batches = $query
            ->orderByRaw('expires_at IS NULL ASC')
            ->orderBy('expires_at')
            ->orderBy('received_at')
            ->paginate(15)
            ->withQueryString();

        $locations = Location::where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('inventory.batches.index', compact(
            'batches',
            'search',
            'productId',
            'locationId',
            'expiryStatus',
            'locations',
            'products',
            'expiredCount',
            'expiringCount'
        ));
    }

    /**
     * Display the batch registration form.
     */
    public function create(): View
    {
        $products = Product::with('baseUnit')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // Transit is deliberately excluded.
        $locations = Location::where('is_active', true)
            ->whereIn('type', ['warehouse', 'shop'])
            ->orderBy('name')
            ->get();

        return view('inventory.batches.create', compact(
            'products',
            'locations'
        ));
    }

    /**
     * Register an incoming batch and receive its stock.
     */
    public function store(
        Request $request,
        StockMovementService $stockMovementService
    ): RedirectResponse {

        $data = $request->validate([

            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')
                    ->where('is_active', true),
            ],

            'batch_number' => [
                'required',
                'string',
                'max:100',

                Rule::unique('product_batches', 'batch_number')
                    ->where(
                        fn ($query) => $query->where(
                            'product_id',
                            $request->input('product_id')
                        )
                    ),
            ],

            'manufactured_at' => [
                'nullable',
                'date',
                'before_or_equal:received_at',
            ],

            'expires_at' => [
                'nullable',
                'date',
            ],

            'received_at' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'location_id' => [
                'required',
                'integer',

                Rule::exists('locations', 'id')
                    ->where(fn ($query) => $query
                        ->where('is_active', true)
                        ->whereIn('type', ['warehouse', 'shop'])
                    ),
            ],

            'quantity_received' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,3',
                'max:999999999999999.999',
            ],

            'unit_cost' => [
                'nullable',
                'numeric',
                'min:0',
                'decimal:0,4',
                'max:99999999999999.9999',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],

        ]);

        $product = Product::findOrFail($data['product_id']);

        // Products configured to track expiry must have an expiry date.
        if ($product->tracks_expiry && empty($data['expires_at'])) {

            throw ValidationException::withMessages([
                'expires_at' => 'An expiry date is required for this product.',
            ]);

        }

        // Non-expiring products should not receive expiry dates.
        if (!$product->tracks_expiry && !empty($data['expires_at'])) {

            throw ValidationException::withMessages([
                'expires_at' => 'This product is not configured to track expiry dates.',
            ]);

        }

        // The batch must not have been manufactured after its receipt date.
        if (
            !empty($data['manufactured_at']) &&
            $data['manufactured_at'] > $data['received_at']
        ) {

            throw ValidationException::withMessages([
                'manufactured_at' => 'The manufacture date cannot be after the received date.',
            ]);

        }

        // Do not receive already expired stock.
        if (
            !empty($data['expires_at']) &&
            $data['expires_at'] < $data['received_at']
        ) {

            throw ValidationException::withMessages([
                'expires_at' => 'An already expired batch cannot be received into inventory.',
            ]);

        }

        try {

            $batch = DB::transaction(function () use (
                $data,
                $request,
                $stockMovementService
            ) {

                // Register batch metadata.
                $batch = ProductBatch::create([

                    'product_id' => $data['product_id'],

                    'batch_number' => trim($data['batch_number']),

                    'manufactured_at' => $data['manufactured_at'] ?? null,

                    'expires_at' => $data['expires_at'] ?? null,

                    'received_at' => $data['received_at'],

                    'notes' => $data['notes'] ?? null,

                ]);

                // Record stock receipt and update location balance.
                $stockMovementService->receiveBatch(

                    batch: $batch,

                    location: Location::findOrFail($data['location_id']),

                    quantity: (string) $data['quantity_received'],

                    unitCost: isset($data['unit_cost'])
                        ? (string) $data['unit_cost']
                        : null,

                    performedBy: $request->user(),

                    notes: $data['notes'] ?? null

                );

                return $batch;

            });

        } catch (Throwable $exception) {

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'The batch could not be received. No stock was posted. Please check the details and try again.');

        }

        return redirect()
            ->route('inventory.batches.show', $batch)
            ->with('success', 'Product batch registered and stock receipt recorded successfully.');
    }

    /**
     * Display batch information, location balances and stock history.
     */
    public function show(ProductBatch $productBatch): View
    {
        $productBatch->load([
            'product.category',
            'product.baseUnit',
            'stockBalances.location',
            'stockMovements.performedBy',
            'stockMovements.location',
        ]);

        return view('inventory.batches.show', compact('productBatch'));
    }
}