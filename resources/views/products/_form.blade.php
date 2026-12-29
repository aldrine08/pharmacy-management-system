@php
    $product = $product ?? null;

    $unitRows = old(
        'units',
        $productUnits ?? []
    );

    $selectedBaseUnit = old(
        'base_unit_id',
        $product?->base_unit_id
    );
@endphp


@if($errors->any())

    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">

        <p class="mb-2 font-bold">
            Please correct the following errors:
        </p>

        <ul class="list-inside list-disc space-y-1">

            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach

        </ul>

    </div>

@endif


<form
    method="POST"
    action="{{ $formAction }}"
    class="space-y-6"
>

    @csrf

    @if($httpMethod !== 'POST')
        @method($httpMethod)
    @endif


    {{-- PRODUCT DETAILS --}}

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="border-b border-slate-100 pb-4">

            <h2 class="font-bold text-slate-900">
                Product Information
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Enter the product's identification and classification details.
            </p>

        </div>


        <div class="mt-6 grid gap-5 sm:grid-cols-2">


            {{-- Product Name --}}

            <div class="sm:col-span-2">

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Product Name *
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $product?->name) }}"
                    required
                    maxlength="180"
                    placeholder="e.g. Paracetamol 500mg Tablets"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                >

            </div>


            {{-- SKU --}}

            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Product SKU *
                </label>

                <input
                    type="text"
                    name="sku"
                    value="{{ old('sku', $product?->sku) }}"
                    required
                    maxlength="60"
                    placeholder="e.g. MED-PAR-001"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                >

                <p class="mt-1 text-xs text-slate-400">
                    Unique internal product identifier.
                </p>

            </div>


            {{-- Barcode --}}

            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Barcode
                </label>

                <input
                    type="text"
                    name="barcode"
                    value="{{ old('barcode', $product?->barcode) }}"
                    maxlength="100"
                    placeholder="Enter product barcode"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                >

            </div>


            {{-- Category --}}

            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Product Category
                </label>

                <select
                    name="category_id"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-500"
                >

                    <option value="">Select Category</option>

                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            @selected((string) old('category_id', $product?->category_id) === (string) $category->id)
                        >
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Base Unit --}}

            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Base Unit of Measurement *
                </label>

                <select
                    name="base_unit_id"
                    id="base_unit_id"
                    required
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-500"
                >

                    <option value="">Select Base Unit</option>

                    @foreach($units as $unit)

                        <option
                            value="{{ $unit->id }}"
                            @selected((string) $selectedBaseUnit === (string) $unit->id)
                        >
                            {{ $unit->name }} ({{ $unit->abbreviation }})
                        </option>

                    @endforeach

                </select>

                <p class="mt-1 text-xs text-slate-400">
                    All inventory quantities will use this unit.
                </p>

            </div>


            {{-- Generic Name --}}

            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Generic Name
                </label>

                <input
                    type="text"
                    name="generic_name"
                    value="{{ old('generic_name', $product?->generic_name) }}"
                    maxlength="180"
                    placeholder="e.g. Paracetamol"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                >

            </div>


            {{-- Brand --}}

            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Brand Name
                </label>

                <input
                    type="text"
                    name="brand_name"
                    value="{{ old('brand_name', $product?->brand_name) }}"
                    maxlength="120"
                    placeholder="Enter brand name"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                >

            </div>


            {{-- Manufacturer --}}

            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Manufacturer
                </label>

                <input
                    type="text"
                    name="manufacturer"
                    value="{{ old('manufacturer', $product?->manufacturer) }}"
                    maxlength="150"
                    placeholder="Manufacturer name"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                >

            </div>


            {{-- Strength --}}

            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Strength
                </label>

                <input
                    type="text"
                    name="strength"
                    value="{{ old('strength', $product?->strength) }}"
                    maxlength="100"
                    placeholder="e.g. 500mg or 250mg/5ml"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                >

            </div>


            {{-- Dosage Form --}}

            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Dosage Form / Product Form
                </label>

                <input
                    type="text"
                    name="dosage_form"
                    value="{{ old('dosage_form', $product?->dosage_form) }}"
                    maxlength="80"
                    placeholder="e.g. Tablet, Syrup, Cream, Injection"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                >

            </div>


            {{-- Reorder Level --}}

            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Reorder Level *
                </label>

                <input
                    type="number"
                    name="reorder_level"
                    value="{{ old('reorder_level', $product?->reorder_level ?? '0.000') }}"
                    min="0"
                    step="0.001"
                    required
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                >

                <p class="mt-1 text-xs text-slate-400">
                    Expressed in the selected base unit.
                </p>

            </div>


            {{-- Expiry Tracking --}}

            <div class="sm:col-span-2">

                <input type="hidden" name="tracks_expiry" value="0">

                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4">

                    <input
                        type="checkbox"
                        name="tracks_expiry"
                        value="1"
                        @checked(old('tracks_expiry', $product?->tracks_expiry ?? true))
                        class="mt-1 h-4 w-4 rounded border-slate-300 text-emerald-600"
                    >

                    <span>

                        <span class="block text-sm font-semibold text-slate-800">
                            Track Product Expiry
                        </span>

                        <span class="mt-1 block text-xs leading-5 text-slate-500">
                            Enable batch expiry tracking for products that have expiry dates.
                        </span>

                    </span>

                </label>

            </div>


            {{-- Description --}}

            <div class="sm:col-span-2">

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Product Description
                </label>

                <textarea
                    name="description"
                    rows="4"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                    placeholder="Additional product details..."
                >{{ old('description', $product?->description) }}</textarea>

            </div>

        </div>

    </div>


    {{-- PACKAGING CONFIGURATION --}}

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

            <div>

                <h2 class="font-bold text-slate-900">
                    Alternative Packaging Units
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Define purchasing and selling units using your selected base unit.
                </p>

            </div>

            @if(!$packagingLocked)

                <button
                    type="button"
                    id="add-packaging-unit"
                    class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700 hover:bg-emerald-100"
                >
                    + Add Packaging Unit
                </button>

            @endif

        </div>


        @if($packagingLocked)

            <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                Packaging conversions are locked because stock movements already exist for this product. Historical inventory quantities must retain their original conversion definitions.
            </div>

            <div class="mt-4 space-y-3">

                @forelse($product->units as $unit)

                    <div class="rounded-xl border border-slate-200 p-4">

                        <p class="font-semibold text-slate-800">
                            {{ $unit->unitOfMeasure->name }}
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            1 {{ $unit->unitOfMeasure->abbreviation }}
                            = {{ number_format((float) $unit->conversion_factor, 6) }}
                            {{ $product->baseUnit->abbreviation }}
                        </p>

                    </div>

                @empty

                    <p class="py-4 text-sm text-slate-500">
                        No alternative packaging units configured.
                    </p>

                @endforelse

            </div>

        @else

            <div class="mt-6">

                <div
                    id="packaging-units-container"
                    class="space-y-4"
                >

                    @foreach($unitRows as $index => $row)

                        <div class="packaging-row rounded-xl border border-slate-200 p-4">

                            <div class="grid gap-4 sm:grid-cols-3">

                                <div>

                                    <label class="mb-2 block text-xs font-semibold text-slate-600">
                                        Alternative Unit
                                    </label>

                                    <select
                                        name="units[{{ $index }}][unit_of_measure_id]"
                                        class="packaging-unit-select w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm"
                                        required
                                    >

                                        <option value="">Select Unit</option>

                                        @foreach($units as $unit)

                                            <option
                                                value="{{ $unit->id }}"
                                                @selected((string) ($row['unit_of_measure_id'] ?? '') === (string) $unit->id)
                                            >
                                                {{ $unit->name }} ({{ $unit->abbreviation }})
                                            </option>

                                        @endforeach

                                    </select>

                                </div>


                                <div>

                                    <label class="mb-2 block text-xs font-semibold text-slate-600">
                                        Conversion Factor
                                    </label>

                                    <input
                                        type="number"
                                        name="units[{{ $index }}][conversion_factor]"
                                        value="{{ $row['conversion_factor'] ?? '' }}"
                                        min="0.000001"
                                        step="0.000001"
                                        required
                                        placeholder="e.g. 100"
                                        class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm"
                                    >

                                </div>


                                <div class="flex items-center justify-end">

                                    <button
                                        type="button"
                                        class="remove-packaging-unit rounded-lg px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50"
                                    >
                                        Remove Unit
                                    </button>

                                </div>

                            </div>


                            <div class="mt-4 flex flex-wrap gap-6">

                                <label class="flex items-center gap-2 text-xs text-slate-600">

                                    <input
                                        type="hidden"
                                        name="units[{{ $index }}][can_purchase]"
                                        value="0"
                                    >

                                    <input
                                        type="checkbox"
                                        name="units[{{ $index }}][can_purchase]"
                                        value="1"
                                        @checked($row['can_purchase'] ?? false)
                                        class="h-4 w-4 rounded border-slate-300 text-emerald-600"
                                    >

                                    Can be purchased

                                </label>


                                <label class="flex items-center gap-2 text-xs text-slate-600">

                                    <input
                                        type="hidden"
                                        name="units[{{ $index }}][can_sell]"
                                        value="0"
                                    >

                                    <input
                                        type="checkbox"
                                        name="units[{{ $index }}][can_sell]"
                                        value="1"
                                        @checked($row['can_sell'] ?? false)
                                        class="h-4 w-4 rounded border-slate-300 text-emerald-600"
                                    >

                                    Can be sold

                                </label>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>


            <template id="packaging-row-template">

                <div class="packaging-row rounded-xl border border-slate-200 p-4">

                    <div class="grid gap-4 sm:grid-cols-3">

                        <div>

                            <label class="mb-2 block text-xs font-semibold text-slate-600">
                                Alternative Unit
                            </label>

                            <select
                                name="units[__INDEX__][unit_of_measure_id]"
                                class="packaging-unit-select w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm"
                                required
                            >

                                <option value="">Select Unit</option>

                                @foreach($units as $unit)

                                    <option value="{{ $unit->id }}">
                                        {{ $unit->name }} ({{ $unit->abbreviation }})
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div>

                            <label class="mb-2 block text-xs font-semibold text-slate-600">
                                Conversion Factor
                            </label>

                            <input
                                type="number"
                                name="units[__INDEX__][conversion_factor]"
                                min="0.000001"
                                step="0.000001"
                                required
                                placeholder="e.g. 100"
                                class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm"
                            >

                        </div>


                        <div class="flex items-center justify-end">

                            <button
                                type="button"
                                class="remove-packaging-unit rounded-lg px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50"
                            >
                                Remove Unit
                            </button>

                        </div>

                    </div>


                    <div class="mt-4 flex flex-wrap gap-6">

                        <label class="flex items-center gap-2 text-xs text-slate-600">

                            <input
                                type="hidden"
                                name="units[__INDEX__][can_purchase]"
                                value="0"
                            >

                            <input
                                type="checkbox"
                                name="units[__INDEX__][can_purchase]"
                                value="1"
                                class="h-4 w-4 rounded border-slate-300 text-emerald-600"
                            >

                            Can be purchased

                        </label>


                        <label class="flex items-center gap-2 text-xs text-slate-600">

                            <input
                                type="hidden"
                                name="units[__INDEX__][can_sell]"
                                value="0"
                            >

                            <input
                                type="checkbox"
                                name="units[__INDEX__][can_sell]"
                                value="1"
                                class="h-4 w-4 rounded border-slate-300 text-emerald-600"
                            >

                            Can be sold

                        </label>

                    </div>

                </div>

            </template>

        @endif

    </div>


    {{-- FORM ACTIONS --}}

    <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

        <a
            href="{{ route('products.index') }}"
            class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50"
        >
            Cancel
        </a>


        <button
            type="submit"
            class="rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-emerald-700"
        >
            {{ $submitLabel }}
        </button>

    </div>

</form>


@if(!$packagingLocked)

    @push('scripts')

        <script>
            (() => {

                const addButton = document.getElementById('add-packaging-unit');

                const container = document.getElementById('packaging-units-container');

                const template = document.getElementById('packaging-row-template');

                const baseUnitSelect = document.getElementById('base_unit_id');

                let nextIndex = {{ count($unitRows) }};

                function updateBaseUnitOptions() {

                    const baseUnit = baseUnitSelect.value;

                    container.querySelectorAll('.packaging-unit-select').forEach(select => {

                        [...select.options].forEach(option => {

                            if (!option.value) return;

                            option.disabled = option.value === baseUnit;

                        });

                        if (select.value === baseUnit) {
                            select.value = '';
                        }

                    });

                }

                addButton.addEventListener('click', () => {

                    const html = template.innerHTML.replaceAll(
                        '__INDEX__',
                        nextIndex++
                    );

                    container.insertAdjacentHTML('beforeend', html);

                    updateBaseUnitOptions();

                });

                container.addEventListener('click', event => {

                    const button = event.target.closest('.remove-packaging-unit');

                    if (!button) return;

                    button.closest('.packaging-row').remove();

                });

                baseUnitSelect.addEventListener(
                    'change',
                    updateBaseUnitOptions
                );

                container.addEventListener(
                    'change',
                    event => {
                        if (event.target.matches('.packaging-unit-select')) {
                            updateBaseUnitOptions();
                        }
                    }
                );

                updateBaseUnitOptions();

            })();
        </script>

    @endpush

@endif