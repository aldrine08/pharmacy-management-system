@extends('layouts.app')

@section('title', 'Batch & Expiry Management')

@section('page-title', 'Batch & Expiry Management')

@section('page-description', 'Monitor product batches, expiry dates and stock quantities across pharmacy locations.')

@section('content')

    {{-- Flash Messages --}}

    @foreach(['success', 'warning', 'error'] as $messageType)

        @if(session($messageType))

            <div class="mb-5 rounded-xl border p-4 text-sm
                {{ $messageType === 'success'
                    ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
                    : ($messageType === 'warning'
                        ? 'border-amber-200 bg-amber-50 text-amber-800'
                        : 'border-red-200 bg-red-50 text-red-700') }}">

                {{ session($messageType) }}

            </div>

        @endif

    @endforeach


    {{-- Expiry Summary Cards --}}

    <div class="mb-7 grid gap-4 sm:grid-cols-2">

        <div class="rounded-2xl border border-red-200 bg-white p-5">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Expired Batches
                    </p>

                    <p class="mt-2 text-3xl font-bold text-red-600">
                        {{ number_format($expiredCount) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Batches with remaining physical stock
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    
                    !
                </div>

            </div>

        </div>


        <div class="rounded-2xl border border-amber-200 bg-white p-5">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Expiring Within 90 Days
                    </p>

                    <p class="mt-2 text-3xl font-bold text-amber-600">
                        {{ number_format($expiringCount) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Batches requiring attention
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    !
                </div>

            </div>

        </div>

    </div>


    {{-- Filters --}}

    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-5">

        <form method="GET"
              action="{{ route('inventory.batches.index') }}"
              class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">

            <div>

                <label class="mb-2 block text-xs font-semibold text-slate-600">
                    Search
                </label>

                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Product or batch number"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500"
                >

            </div>


            <div>

                <label class="mb-2 block text-xs font-semibold text-slate-600">
                    Product
                </label>

                <select
                    name="product_id"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm"
                >

                    <option value="">All Products</option>

                    @foreach($products as $product)

                        <option
                            value="{{ $product->id }}"
                            @selected((string) $productId === (string) $product->id)
                        >
                            {{ $product->name }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div>

                <label class="mb-2 block text-xs font-semibold text-slate-600">
                    Location
                </label>

                <select
                    name="location_id"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm"
                >

                    <option value="">All Locations</option>

                    @foreach($locations as $location)

                        <option
                            value="{{ $location->id }}"
                            @selected((string) $locationId === (string) $location->id)
                        >
                            {{ $location->name }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div>

                <label class="mb-2 block text-xs font-semibold text-slate-600">
                    Expiry Status
                </label>

                <select
                    name="expiry_status"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm"
                >

                    <option value="all" @selected($expiryStatus === 'all')>
                        All Batches
                    </option>

                    <option value="expired" @selected($expiryStatus === 'expired')>
                        Expired
                    </option>

                    <option value="expiring" @selected($expiryStatus === 'expiring')>
                        Near Expiry
                    </option>

                    <option value="valid" @selected($expiryStatus === 'valid')>
                        Valid
                    </option>

                    <option value="not_tracked" @selected($expiryStatus === 'not_tracked')>
                        Expiry Not Tracked
                    </option>

                </select>

            </div>


            <div class="flex flex-wrap gap-3 md:col-span-2 lg:col-span-4">

                <button
                    type="submit"
                    class="rounded-xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-900"
                >
                    Apply Filters
                </button>

                <a
                    href="{{ route('inventory.batches.index') }}"
                    class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50"
                >
                    Clear Filters
                </a>

                @if(auth()->user()->hasPermission('batches.create')
                    && auth()->user()->hasPermission('stock.receive'))

                    <a
                        href="{{ route('inventory.batches.create') }}"
                        class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-700"
                    >
                        + Register Incoming Batch
                    </a>

                @endif

            </div>

        </form>

    </div>


    {{-- Batch Directory --}}

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5">

            <h2 class="font-bold text-slate-900">
                Registered Product Batches
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Each batch is tracked separately by product, expiry and location.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">

                    <tr>

                        <th class="px-6 py-4">Product</th>

                        <th class="px-6 py-4">Batch Number</th>

                        <th class="px-6 py-4">Expiry Date</th>

                        <th class="px-6 py-4">Stock Location</th>

                        <th class="px-6 py-4">Quantity On Hand</th>

                        <th class="px-6 py-4">Status</th>

                        <th class="px-6 py-4 text-right">Actions</th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($batches as $batch)

                        @php
                            $availableTotal = (float) $batch->total_quantity_on_hand
                                - (float) $batch->total_quantity_reserved;

                            $status = $batch->expiry_status;
                        @endphp

                        <tr class="transition hover:bg-slate-50">

                            <td class="px-6 py-5">

                                <p class="font-semibold text-slate-900">
                                    {{ $batch->product->name }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $batch->product->sku }}
                                </p>

                            </td>


                            <td class="px-6 py-5">

                                <p class="font-semibold text-slate-800">
                                    {{ $batch->batch_number }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Received {{ $batch->received_at?->format('d M Y') ?? 'N/A' }}
                                </p>

                            </td>


                            <td class="px-6 py-5">

                                @if($batch->expires_at)

                                    <p class="font-medium text-slate-800">
                                        {{ $batch->expires_at->format('d M Y') }}
                                    </p>

                                    @if($status === 'expired')

                                        <p class="mt-1 text-xs text-red-600">
                                            Expiry passed
                                        </p>

                                    @elseif($status === 'expiring')

                                        <p class="mt-1 text-xs text-amber-600">
                                            {{ max(0, $batch->days_until_expiry) }} days remaining
                                        </p>

                                    @endif

                                @else

                                    <span class="text-xs text-slate-400">
                                        Not tracked
                                    </span>

                                @endif

                            </td>


                            <td class="px-6 py-5">

                                <div class="space-y-1">

                                    @foreach($batch->stockBalances as $balance)

                                        @if((float) $balance->quantity_on_hand > 0)

                                            <p class="text-xs text-slate-600">
                                                {{ $balance->location->name }}
                                            </p>

                                        @endif

                                    @endforeach

                                </div>

                            </td>


                            <td class="px-6 py-5">

                                <p class="font-semibold text-slate-900">
                                    {{ number_format((float) $batch->total_quantity_on_hand, 3) }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Available:
                                    {{ number_format($availableTotal, 3) }}
                                    {{ $batch->product->baseUnit->abbreviation }}
                                </p>

                            </td>


                            <td class="px-6 py-5">

                                @if($status === 'expired')

                                    <span class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                                        Expired
                                    </span>

                                @elseif($status === 'expiring')

                                    <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">
                                        Near Expiry
                                    </span>

                                @elseif($status === 'valid')

                                    <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                        Valid
                                    </span>

                                @else

                                    <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                        Not Tracked
                                    </span>

                                @endif

                            </td>


                            <td class="px-6 py-5 text-right">

                                <a
                                    href="{{ route('inventory.batches.show', $batch) }}"
                                    class="text-xs font-semibold text-emerald-700 hover:text-emerald-900"
                                >
                                    View Batch
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="px-6 py-16 text-center">

                                <h3 class="font-semibold text-slate-700">
                                    No product batches registered
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    Incoming batches will appear here after they are registered and received.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <div class="border-t border-slate-200 px-6 py-4">

            {{ $batches->links() }}

        </div>

    </div>

@endsection