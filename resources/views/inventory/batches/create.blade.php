@extends('layouts.app')

@section('title', 'Register Product Batch')

@section('page-title', 'Register Incoming Batch')

@section('page-description', 'Record manufacturer batch details and receive stock into a pharmacy location.')

@section('content')

    @if(session('error'))

        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>

    @endif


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


    @if($products->isEmpty())

        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6">

            <h2 class="font-bold text-amber-900">
                No active products available
            </h2>

            <p class="mt-2 text-sm text-amber-800">
                Register an active product in the Product Catalogue before receiving its batches.
            </p>

            @if(auth()->user()->hasPermission('products.create'))

                <a
                    href="{{ route('products.create') }}"
                    class="mt-4 inline-flex rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700"
                >
                    Register Product
                </a>

            @endif

        </div>

    @else

        <form
            method="POST"
            action="{{ route('inventory.batches.store') }}"
            class="space-y-6"
        >

            @csrf


            {{-- Product Selection --}}

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <h2 class="font-bold text-slate-900">
                    Product Selection
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Select the product to which this incoming batch belongs.
                </p>

                <div class="mt-6">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Product *
                    </label>

                    <select
                        name="product_id"
                        id="product_id"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                    >

                        <option value="">Select Product</option>

                        @foreach($products as $product)

                            <option
                                value="{{ $product->id }}"
                                data-base-unit="{{ $product->baseUnit->abbreviation }}"
                                data-tracks-expiry="{{ $product->tracks_expiry ? '1' : '0' }}"
                                @selected((string) old('product_id') === (string) $product->id)
                            >
                                {{ $product->name }} — {{ $product->sku }}
                            </option>

                        @endforeach

                    </select>

                    @error('product_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                <div id="product-expiry-notice"
                     class="mt-4 hidden rounded-xl bg-blue-50 p-4 text-sm text-blue-800">

                    This product requires expiry tracking. An expiry date must be supplied for each batch.

                </div>

            </div>


            {{-- Batch Information --}}

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <h2 class="font-bold text-slate-900">
                    Batch Information
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Enter the manufacturer's batch details.
                </p>

                <div class="mt-6 grid gap-5 sm:grid-cols-2">

                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Manufacturer Batch Number *
                        </label>

                        <input
                            type="text"
                            name="batch_number"
                            value="{{ old('batch_number') }}"
                            required
                            maxlength="100"
                            placeholder="e.g. PARA-2027-001"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                        >

                        <p class="mt-1 text-xs text-slate-400">
                            This number must be unique for the selected product.
                        </p>

                    </div>


                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Manufacture Date
                        </label>

                        <input
                            type="date"
                            name="manufactured_at"
                            value="{{ old('manufactured_at') }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                        >

                    </div>


                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Expiry Date
                            <span id="expiry-required-label" class="text-red-600">*</span>
                        </label>

                        <input
                            type="date"
                            name="expires_at"
                            id="expires_at"
                            value="{{ old('expires_at') }}"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                        >

                        <p id="expiry-help" class="mt-1 text-xs text-slate-400">
                            Required for expiry-tracked products.
                        </p>

                    </div>


                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Date Received *
                        </label>

                        <input
                            type="date"
                            name="received_at"
                            value="{{ old('received_at', today()->toDateString()) }}"
                            max="{{ today()->toDateString() }}"
                            required
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                        >

                    </div>

                </div>

            </div>


            {{-- Stock Receiving Information --}}

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <h2 class="font-bold text-slate-900">
                    Initial Stock Receipt
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Enter the quantity received and where it will be stored.
                </p>

                <div class="mt-6 grid gap-5 sm:grid-cols-2">

                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Receiving Location *
                        </label>

                        <select
                            name="location_id"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-500"
                        >

                            <option value="">Select Location</option>

                            @foreach($locations as $location)

                                <option
                                    value="{{ $location->id }}"
                                    @selected((string) old('location_id') === (string) $location->id)
                                >
                                    {{ $location->name }} ({{ $location->code }})
                                </option>

                            @endforeach

                        </select>

                        <p class="mt-1 text-xs text-slate-400">
                            Only physical warehouses and shops can receive direct stock.
                        </p>

                    </div>


                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Quantity Received *
                        </label>

                        <div class="relative">

                            <input
                                type="number"
                                name="quantity_received"
                                value="{{ old('quantity_received') }}"
                                required
                                min="0.001"
                                step="0.001"
                                placeholder="e.g. 500"
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 pr-20 text-sm outline-none focus:border-emerald-500"
                            >

                            <span
                                id="base-unit-display"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400"
                            >
                                Base unit
                            </span>

                        </div>

                        <p class="mt-1 text-xs text-slate-400">
                            Quantity must be expressed in the product's base unit.
                        </p>

                    </div>


                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Unit Cost per Base Unit
                        </label>

                        <input
                            type="number"
                            name="unit_cost"
                            value="{{ old('unit_cost') }}"
                            min="0"
                            step="0.0001"
                            placeholder="Optional"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                        >

                        <p class="mt-1 text-xs text-slate-400">
                            Optional cost in your database currency.
                        </p>

                    </div>


                    <div>

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Receiving Notes
                        </label>

                        <textarea
                            name="notes"
                            rows="3"
                            maxlength="2000"
                            placeholder="Optional receiving notes..."
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                        >{{ old('notes') }}</textarea>

                    </div>

                </div>

            </div>


            {{-- Inventory Safety Notice --}}

            <div class="rounded-xl border border-blue-200 bg-blue-50 p-5">

                <h3 class="text-sm font-bold text-blue-900">
                    Inventory Recording
                </h3>

                <p class="mt-2 text-sm leading-6 text-blue-800">
                    Submitting this form registers the product batch,
                    increases the selected location's stock balance
                    and creates an auditable stock receipt movement.
                    These changes are committed together.
                </p>

            </div>


            {{-- Buttons --}}

            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

                <a
                    href="{{ route('inventory.batches.index') }}"
                    class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white hover:bg-emerald-700"
                >
                    Register Batch & Receive Stock
                </button>

            </div>

        </form>

    @endif

@endsection


@push('scripts')

<script>
    (() => {

        const productSelect = document.getElementById('product_id');

        if (!productSelect) {
            return;
        }

        const unitDisplay = document.getElementById('base-unit-display');

        const expiryInput = document.getElementById('expires_at');

        const expiryNotice = document.getElementById('product-expiry-notice');

        const expiryRequiredLabel = document.getElementById('expiry-required-label');

        const expiryHelp = document.getElementById('expiry-help');

        function updateProductDetails() {

            const selected = productSelect.selectedOptions[0];

            const requiresExpiry = selected?.dataset.tracksExpiry === '1';

            const baseUnit = selected?.dataset.baseUnit || 'Base unit';

            unitDisplay.textContent = baseUnit;

            expiryInput.required = requiresExpiry;

            expiryRequiredLabel.classList.toggle('hidden', !requiresExpiry);

            expiryNotice.classList.toggle('hidden', !requiresExpiry);

            expiryHelp.textContent = requiresExpiry
                ? 'Required because this product tracks expiry.'
                : 'Not required for products configured without expiry tracking.';

        }

        productSelect.addEventListener('change', updateProductDetails);

        updateProductDetails();

    })();
</script>

@endpush