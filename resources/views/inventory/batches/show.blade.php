@extends('layouts.app')

@section('title', 'Batch Details')

@section('page-title', 'Batch Details')

@section('page-description', 'Inspect batch information, location balances and inventory history.')

@section('content')

    @php
        $batch = $productBatch;

        $availableTotal = 0;

        foreach ($batch->stockBalances as $balance) {
            $availableTotal +=
                (float) $balance->quantity_on_hand
                - (float) $balance->quantity_reserved;
        }

        $status = $batch->expiry_status;
    @endphp


    {{-- Flash Message --}}

    @if(session('success'))

        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            {{ session('success') }}
        </div>

    @endif


    {{-- Navigation --}}

    <div class="mb-6">

        <a
            href="{{ route('inventory.batches.index') }}"
            class="text-sm font-semibold text-emerald-700 hover:text-emerald-900"
        >
            ← Back to Batch Management
        </a>

    </div>


    {{-- Batch Header --}}

    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-start">

            <div>

                <p class="text-xs font-bold uppercase tracking-widest text-emerald-600">
                    {{ $batch->product->category?->name ?? 'Uncategorized' }}
                </p>

                <h2 class="mt-2 text-2xl font-bold text-slate-900">
                    {{ $batch->product->name }}
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    SKU: {{ $batch->product->sku }}
                    @if($batch->product->strength)
                        · {{ $batch->product->strength }}
                    @endif
                </p>

                <p class="mt-3 text-sm font-semibold text-slate-700">
                    Batch: {{ $batch->batch_number }}
                </p>

            </div>


            <div>

                @if($status === 'expired')

                    <span class="rounded-full bg-red-50 px-4 py-2 text-sm font-semibold text-red-700">
                        Expired
                    </span>

                @elseif($status === 'expiring')

                    <span class="rounded-full bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-700">
                        Near Expiry
                    </span>

                @elseif($status === 'valid')

                    <span class="rounded-full bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700">
                        Valid
                    </span>

                @else

                    <span class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-600">
                        Expiry Not Tracked
                    </span>

                @endif

            </div>

        </div>

    </div>


    {{-- Summary Cards --}}

    <div class="mb-7 grid gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-5">

            <p class="text-sm text-slate-500">
                Total Stock On Hand
            </p>

            <p class="mt-2 text-2xl font-bold text-slate-900">
                {{ number_format((float) $batch->stockBalances->sum('quantity_on_hand'), 3) }}
            </p>

            <p class="mt-1 text-xs text-slate-400">
                {{ $batch->product->baseUnit->abbreviation }}
            </p>

        </div>


        <div class="rounded-2xl border border-slate-200 bg-white p-5">

            <p class="text-sm text-slate-500">
                Available Stock
            </p>

            <p class="mt-2 text-2xl font-bold text-emerald-600">
                {{ number_format($availableTotal, 3) }}
            </p>

            <p class="mt-1 text-xs text-slate-400">
                After reservations
            </p>

        </div>


        <div class="rounded-2xl border border-slate-200 bg-white p-5">

            <p class="text-sm text-slate-500">
                Expiry Date
            </p>

            <p class="mt-2 text-xl font-bold text-slate-900">
                {{ $batch->expires_at?->format('d M Y') ?? 'Not tracked' }}
            </p>

            @if($batch->expires_at)

                <p class="mt-1 text-xs text-slate-400">
                    {{ $batch->expires_at->diffForHumans() }}
                </p>

            @endif

        </div>

    </div>


    {{-- Batch Information --}}

    <div class="mb-7 rounded-2xl border border-slate-200 bg-white p-6">

        <h2 class="font-bold text-slate-900">
            Batch Information
        </h2>

        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs text-slate-500">Manufacturer Batch Number</p>
                <p class="mt-1 font-semibold text-slate-900">{{ $batch->batch_number }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Manufacture Date</p>
                <p class="mt-1 font-semibold text-slate-900">
                    {{ $batch->manufactured_at?->format('d M Y') ?? 'Not supplied' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Date Received</p>
                <p class="mt-1 font-semibold text-slate-900">
                    {{ $batch->received_at?->format('d M Y') ?? 'Not supplied' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Product Base Unit</p>
                <p class="mt-1 font-semibold text-slate-900">
                    {{ $batch->product->baseUnit->name }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Manufacturer</p>
                <p class="mt-1 font-semibold text-slate-900">
                    {{ $batch->product->manufacturer ?? 'Not specified' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Number of Stock Locations</p>
                <p class="mt-1 font-semibold text-slate-900">
                    {{ $batch->stockBalances->count() }}
                </p>
            </div>

        </div>


        @if($batch->notes)

            <div class="mt-6 border-t border-slate-100 pt-5">

                <p class="text-xs text-slate-500">
                    Receiving Notes
                </p>

                <p class="mt-2 text-sm leading-6 text-slate-700">
                    {{ $batch->notes }}
                </p>

            </div>

        @endif

    </div>


    {{-- Location Balances --}}

    <div class="mb-7 overflow-hidden rounded-2xl border border-slate-200 bg-white">

        <div class="border-b border-slate-200 px-6 py-5">

            <h2 class="font-bold text-slate-900">
                Stock by Location
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Current quantity of this batch at each pharmacy location.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase text-slate-500">

                    <tr>
                        <th class="px-6 py-4">Location</th>
                        <th class="px-6 py-4">Quantity On Hand</th>
                        <th class="px-6 py-4">Reserved</th>
                        <th class="px-6 py-4">Available</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @foreach($batch->stockBalances as $balance)

                        <tr>

                            <td class="px-6 py-4 font-medium text-slate-800">
                                {{ $balance->location->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ number_format((float) $balance->quantity_on_hand, 3) }}
                            </td>

                            <td class="px-6 py-4">
                                {{ number_format((float) $balance->quantity_reserved, 3) }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-emerald-700">
                                {{ number_format($balance->quantity_available, 3) }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>


    {{-- Movement History --}}

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">

        <div class="border-b border-slate-200 px-6 py-5">

            <h2 class="font-bold text-slate-900">
                Stock Movement History
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Auditable transactions recorded for this product batch.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase text-slate-500">

                    <tr>

                        <th class="px-6 py-4">Date</th>

                        <th class="px-6 py-4">Movement</th>

                        <th class="px-6 py-4">Location</th>

                        <th class="px-6 py-4">Quantity</th>

                        <th class="px-6 py-4">Balance After</th>

                        <th class="px-6 py-4">Performed By</th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($batch->stockMovements->sortByDesc('created_at') as $movement)

                        <tr>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $movement->created_at->format('d M Y H:i') }}
                            </td>

                            <td class="px-6 py-4">

                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    {{ ucfirst(str_replace('_', ' ', $movement->movement_type)) }}
                                </span>

                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $movement->location->name }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-emerald-700">
                                {{ (float) $movement->quantity > 0 ? '+' : '' }}{{ number_format((float) $movement->quantity, 3) }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ number_format((float) $movement->balance_after, 3) }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $movement->performedBy?->name ?? 'System' }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">
                                No stock movements recorded for this batch.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection