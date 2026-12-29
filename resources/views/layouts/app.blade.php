<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Pharmacy Management System')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

    @php
        $currentUser = auth()->user();

        $currentRole = $currentUser->roles()->first();

        $primaryLocation = $currentUser->locations()
            ->wherePivot('is_primary', true)
            ->first();
    @endphp

    <div class="min-h-screen">

        {{-- Top Navigation --}}
        <header class="border-b border-slate-200 bg-white">

            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 sm:px-8">

                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-600 text-2xl font-bold text-white">
                        +
                    </div>

                    <div>
                        <p class="font-bold tracking-wide text-slate-900">
                            PHARMA
                        </p>

                        <p class="text-[10px] font-medium tracking-[0.2em] text-slate-500">
                            MANAGEMENT SYSTEM
                        </p>
                    </div>

                </a>

                {{-- Main Navigation --}}

<nav class="hidden items-center gap-2 md:flex">

    @if(auth()->user()->hasPermission('products.view'))

        <a
            href="{{ route('products.index') }}"
            class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700"
        >
            Product Catalogue
        </a>

    @endif

    @if(auth()->user()->hasPermission('products.create'))

        <a
            href="{{ route('products.create') }}"
            class="rounded-lg px-4 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50"
        >
            Register Product
        </a>

    @endif

    @if(auth()->user()->hasPermission('batches.view'))

    <a
        href="{{ route('inventory.batches.index') }}"
        class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700"
    >
        Batch & Expiry
    </a>

@endif

</nav>

                <div class="flex items-center gap-3 sm:gap-6">

                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-semibold text-slate-900">
                            {{ $currentUser->name }}
                        </p>

                        <p class="text-xs text-slate-500">
                            {{ $currentRole?->display_name ?? 'Authorized User' }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                        >
                            Sign Out
                        </button>
                    </form>

                </div>

            </div>

        </header>


        {{-- Main Content --}}
        <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8 lg:py-10">

            <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-600">
                        Pharmacy Operations
                    </p>

                    <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        @yield('page-title')
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        @yield('page-description')
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">

                    <p class="text-xs text-slate-500">
                        Primary Location
                    </p>

                    <p class="mt-1 text-sm font-semibold text-slate-900">
                        {{ $primaryLocation?->name ?? 'Not assigned' }}
                    </p>

                </div>

            </div>

            @yield('content')

        </main>


        <footer class="border-t border-slate-200 bg-white px-5 py-5 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} Pharmacy Management System.
            All rights reserved.
        </footer>

    </div>

    {{-- Render page-specific JavaScript --}}
@stack('scripts')

</body>
</html>