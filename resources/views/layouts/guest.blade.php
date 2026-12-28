<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Pharmacy Management System')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">

    <div class="min-h-screen lg:grid lg:grid-cols-2">

        {{-- Branding panel --}}
        <section class="relative hidden overflow-hidden bg-slate-950 px-12 py-12 text-white lg:flex lg:flex-col lg:justify-between">

            <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full bg-emerald-500/20 blur-3xl"></div>

            <div class="relative z-10 flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500 text-white">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 5v14m-7-7h14"/>
                    </svg>
                </div>

                <div>
                    <p class="text-lg font-bold tracking-wide">PHARMA</p>
                    <p class="text-xs tracking-[0.2em] text-slate-400">
                        MANAGEMENT SYSTEM
                    </p>
                </div>
            </div>

            <div class="relative z-10 max-w-xl">
                <p class="mb-5 text-sm font-semibold uppercase tracking-[0.25em] text-emerald-400">
                    Inventory. Operations. Control.
                </p>

                <h1 class="text-5xl font-bold leading-tight tracking-tight">
                    One connected workspace for your pharmacy.
                </h1>

                <p class="mt-6 max-w-md text-lg leading-8 text-slate-400">
                    A secure and organized platform for managing pharmacy
                    operations and supporting better business decisions.
                </p>

                <div class="mt-10 grid grid-cols-2 gap-4">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <p class="text-emerald-400 text-sm font-semibold">01</p>
                        <p class="mt-2 font-medium">Secure access</p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <p class="text-emerald-400 text-sm font-semibold">02</p>
                        <p class="mt-2 font-medium">Centralized operations</p>
                    </div>
                </div>
            </div>

            <div class="relative z-10 text-sm text-slate-500">
                Authorized personnel only.
            </div>
        </section>

        {{-- Authentication content --}}
        <main class="flex min-h-screen items-center justify-center px-5 py-12 sm:px-8">

            <div class="w-full max-w-md">

                <div class="mb-10 flex items-center gap-3 lg:hidden">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-600 text-white">
                        <span class="text-2xl font-bold">+</span>
                    </div>

                    <div>
                        <p class="font-bold tracking-wide">PHARMA</p>
                        <p class="text-xs tracking-widest text-slate-500">
                            MANAGEMENT SYSTEM
                        </p>
                    </div>
                </div>

                @yield('content')

                <p class="mt-10 text-center text-xs text-slate-400">
                    &copy; {{ date('Y') }} Pharmacy Management System.
                    All rights reserved.
                </p>

            </div>
        </main>

    </div>

    @stack('scripts')

</body>
</html>