<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\UnitOfMeasure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display the product catalogue.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $categoryId = $request->query('category_id');

        $status = $request->query('status', 'all');

        $products = Product::with([
            'category:id,name',
            'baseUnit:id,name,abbreviation',
        ])
            ->withCount('batches')
            ->withSum('stockBalances', 'quantity_on_hand')

            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%")
                        ->orWhere('generic_name', 'like', "%{$search}%")
                        ->orWhere('brand_name', 'like', "%{$search}%");
                });
            })

            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })

            ->when($status === 'active', function ($query) {
                $query->where('is_active', true);
            })

            ->when($status === 'inactive', function ($query) {
                $query->where('is_active', false);
            })

            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $categories = ProductCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('products.index', compact(
            'products',
            'categories',
            'search',
            'categoryId',
            'status'
        ));
    }

    /**
     * Display the product registration form.
     */
    public function create(): View
    {
        return view('products.create', [
            'categories' => ProductCategory::where('is_active', true)
                ->orderBy('name')
                ->get(),

            'units' => UnitOfMeasure::where('is_active', true)
                ->orderBy('name')
                ->get(),

        ]);
    }

    /**
     * Store a new product.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);

        $alternativeUnits = $data['units'] ?? [];

        unset($data['units']);

        DB::transaction(function () use ($data, $alternativeUnits) {

            $product = Product::create($data);

            $this->saveAlternativeUnits(
                $product,
                $alternativeUnits
            );

        });

        return redirect()
            ->route('products.index')
            ->with('success', 'Product registered successfully.');
    }

    /**
     * Display the product editing form.
     */
    public function edit(Product $product): View
    {
        $product->load([
            'category',
            'baseUnit',
            'units.unitOfMeasure',
        ]);

        $packagingLocked = $product->stockMovements()->exists();

        $productUnits = $product->units->map(function ($unit) {
            return [
                'unit_of_measure_id' => $unit->unit_of_measure_id,
                'conversion_factor' => $unit->conversion_factor,
                'can_purchase' => $unit->can_purchase,
                'can_sell' => $unit->can_sell,
            ];
        })->all();

        return view('products.edit', [
            'product' => $product,
            'categories' => ProductCategory::where('is_active', true)
                ->orderBy('name')
                ->get(),
            'units' => UnitOfMeasure::where('is_active', true)
                ->orderBy('name')
                ->get(),
            'productUnits' => $productUnits,
            'packagingLocked' => $packagingLocked,
        ]);
    }

    /**
     * Update product information.
     */
    public function update(
        Request $request,
        Product $product
    ): RedirectResponse {

        $packagingLocked = $product->stockMovements()->exists();

        $data = $this->validateProduct(
            $request,
            $product,
            !$packagingLocked
        );

        $alternativeUnits = $data['units'] ?? [];

        unset($data['units']);

        DB::transaction(function () use (
            $product,
            $data,
            $alternativeUnits,
            $packagingLocked
        ) {

            $product->update($data);

            // Packaging conversions become immutable after
            // stock movements have been recorded.
            if (!$packagingLocked) {

                $product->units()->delete();

                $this->saveAlternativeUnits(
                    $product,
                    $alternativeUnits
                );

            }

        });

        return redirect()
            ->route('products.index')
            ->with('success', 'Product information updated successfully.');
    }

    /**
     * Activate or deactivate a product.
     */
    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->is_active = !$product->is_active;

        $product->save();

        return back()->with(
            'success',
            $product->is_active
                ? 'Product activated successfully.'
                : 'Product deactivated successfully.'
        );
    }

    /**
     * Validate product information and alternative units.
     */
    private function validateProduct(
        Request $request,
        ?Product $product = null,
        bool $includeUnits = true
    ): array {

        // Normalize SKU before validation.
        $request->merge([
            'sku' => mb_strtoupper(
                trim((string) $request->input('sku'))
            ),
        ]);

        $skuRule = Rule::unique('products', 'sku');

        $barcodeRule = Rule::unique('products', 'barcode');

        if ($product) {
            $skuRule->ignore($product->id);
            $barcodeRule->ignore($product->id);
        }

        $rules = [

            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('product_categories', 'id')
                    ->where('is_active', true),
            ],

            'base_unit_id' => [
                'required',
                'integer',
                Rule::exists('units_of_measure', 'id')
                    ->where('is_active', true),
            ],

            'sku' => [
                'required',
                'string',
                'max:60',
                $skuRule,
            ],

            'barcode' => [
                'nullable',
                'string',
                'max:100',
                $barcodeRule,
            ],

            'name' => [
                'required',
                'string',
                'max:180',
            ],

            'generic_name' => [
                'nullable',
                'string',
                'max:180',
            ],

            'brand_name' => [
                'nullable',
                'string',
                'max:120',
            ],

            'manufacturer' => [
                'nullable',
                'string',
                'max:150',
            ],

            'strength' => [
                'nullable',
                'string',
                'max:100',
            ],

            'dosage_form' => [
                'nullable',
                'string',
                'max:80',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'reorder_level' => [
                'required',
                'numeric',
                'min:0',
            ],

            'tracks_expiry' => [
                'required',
                'boolean',
            ],

        ];

        // Do not permit packaging conversion changes after
        // inventory movements have been recorded.
        if ($includeUnits) {

            $rules['units'] = [
                'nullable',
                'array',
            ];

            $rules['units.*.unit_of_measure_id'] = [
                'required',
                'integer',
                'distinct',
                Rule::exists('units_of_measure', 'id')
                    ->where('is_active', true),
            ];

            $rules['units.*.conversion_factor'] = [
                'required',
                'numeric',
                'gt:0',
                'max:999999999999.999999',
            ];

            $rules['units.*.can_purchase'] = [
                'sometimes',
                'boolean',
            ];

            $rules['units.*.can_sell'] = [
                'sometimes',
                'boolean',
            ];
        }

        $data = $request->validate($rules);

        // Normalize the expiry tracking checkbox.
        $data['tracks_expiry'] = $request->boolean('tracks_expiry');

        // Check the packaging configuration.
        if ($includeUnits) {

            foreach ($data['units'] ?? [] as $index => $unit) {

                if (
                    (int) $unit['unit_of_measure_id'] ===
                    (int) $data['base_unit_id']
                ) {
                    throw ValidationException::withMessages([
                        "units.{$index}.unit_of_measure_id" =>
                            'The base unit cannot also be an alternative packaging unit.',
                    ]);
                }

                $canPurchase = $request->boolean(
                    "units.{$index}.can_purchase"
                );

                $canSell = $request->boolean(
                    "units.{$index}.can_sell"
                );

                if (!$canPurchase && !$canSell) {
                    throw ValidationException::withMessages([
                        "units.{$index}.can_purchase" =>
                            'An alternative unit must be enabled for purchasing, selling or both.',
                    ]);
                }

                $data['units'][$index]['can_purchase'] = $canPurchase;
                $data['units'][$index]['can_sell'] = $canSell;
            }
        }

        return $data;
    }

    /**
     * Save product-specific alternative packaging units.
     */
    private function saveAlternativeUnits(
        Product $product,
        array $units
    ): void {

        foreach ($units as $unit) {

            $product->units()->create([
                'unit_of_measure_id' => $unit['unit_of_measure_id'],
                'conversion_factor' => $unit['conversion_factor'],
                'can_purchase' => $unit['can_purchase'],
                'can_sell' => $unit['can_sell'],
                'is_active' => true,
            ]);

        }
    }
}