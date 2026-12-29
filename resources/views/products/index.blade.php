@extends('layouts.app')

@section('title', 'Product Catalogue')

@section('page-title', 'Product Catalogue')

@section('page-description', 'Manage registered pharmacy products and their catalogue information.')

@section('content')

    {{-- Flash Messages --}}

    @if(session('success'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
            {{ session('warning') }}
        </div>
    @endif


    {{-- Catalogue Filters --}}

    <div class="mb-6 flex flex-col justify-between gap-4 lg:flex-row">

        <form method="GET"
              action="{{ route('products.index') }}"
              class="grid flex-1 gap-3 sm:grid-cols-3 lg:max-w-4xl">

            <input
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Search product, SKU or barcode..."
                class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
            >

            <select
                name="category_id"
                class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-500"
            >

                <option value="">All Categories</option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected((string) $categoryId === (string) $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>

            <select
                name="status"
                class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-500"
            >
                <option value="all" @selected($status === 'all')>All Statuses</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="inactive" @selected($status === 'inactive')>Inactive</option>
            </select>

            <button
                type="submit"
                class="rounded-xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-900 sm:col-span-3"
            >
                Apply Filters
            </button>

        </form>


        @if(auth()->user()->hasPermission('products.create'))

            <a
                href="{{ route('products.create') }}"
                class="inline-flex h-fit items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-700"
            >
                + Register Product
            </a>

        @endif

    </div>


    {{-- Product Table --}}

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5">

            <h2 class="font-bold text-slate-900">
                Registered Products
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Product information, categories and stock summary.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">

                    <tr>
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">SKU / Barcode</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Base Unit</th>
                        <th class="px-6 py-4">Total Stock</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($products as $product)

                        <tr class="transition hover:bg-slate-50">

                            <td class="px-6 py-5">

                                <p class="font-semibold text-slate-900">
                                    {{ $product->name }}
                                </p>

                                @if($product->strength)
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $product->strength }}
                                        {{ $product->dosage_form ? ' · '.$product->dosage_form : '' }}
                                    </p>
                                @endif

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $product->manufacturer ?? 'Manufacturer not specified' }}
                                </p>

                            </td>


                            <td class="px-6 py-5">

                                <p class="font-medium text-slate-700">
                                    {{ $product->sku }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $product->barcode ?? 'No barcode' }}
                                </p>

                            </td>


                            <td class="px-6 py-5 text-slate-600">
                                {{ $product->category?->name ?? 'Uncategorized' }}
                            </td>


                            <td class="px-6 py-5 text-slate-600">
                                {{ $product->baseUnit?->name ?? 'Not assigned' }}
                                <span class="text-xs text-slate-400">
                                    ({{ $product->baseUnit?->abbreviation }})
                                </span>
                            </td>


                            <td class="px-6 py-5">

                                <p class="font-semibold text-slate-800">
                                    {{ number_format((float) ($product->stock_balances_sum_quantity_on_hand ?? 0), 3) }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $product->baseUnit?->abbreviation }}
                                </p>

                            </td>


                            <td class="px-6 py-5">

                                @if($product->is_active)

                                    <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                        Active
                                    </span>

                                @else

                                    <span class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                                        Inactive
                                    </span>

                                @endif

                                <p class="mt-2 text-xs text-slate-400">
                                    {{ $product->batches_count }} batches
                                </p>

                            </td>


                            <td class="px-6 py-5">

                                <div class="flex flex-col items-end gap-3">

                                    @if(auth()->user()->hasPermission('products.update'))

                                        <a
                                            href="{{ route('products.edit', $product) }}"
                                            class="text-xs font-semibold text-blue-700 hover:text-blue-900"
                                        >
                                            Edit Product
                                        </a>

                                    @endif


                                    @if(auth()->user()->hasPermission('products.deactivate'))

                                        <form
                                            method="POST"
                                            action="{{ route('products.toggle-status', $product) }}"
                                            onsubmit="return confirm('Are you sure you want to change this product status?')"
                                        >

                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="text-xs font-semibold {{ $product->is_active ? 'text-red-600' : 'text-emerald-700' }}"
                                            >
                                                {{ $product->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>

                                        </form>

                                    @endif

                                    @if(auth()->user()->hasPermission('batches.view'))
                                    <a href="{{ route('inventory.batches.index', ['product_id' => $product->id]) }}" 
                                    class="text-xs font-semibold text-emerald-700 hover:text-emerald-900"
                                    >
                                    View Batches
                                    </a>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="px-6 py-16 text-center">

                                <h3 class="font-semibold text-slate-700">
                                    No products registered yet
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    Start building your pharmacy catalogue by registering your first product.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <div class="border-t border-slate-200 px-6 py-4">
            {{ $products->links() }}
        </div>

    </div>

@endsection