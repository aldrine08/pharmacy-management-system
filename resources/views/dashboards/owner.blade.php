@extends('layouts.app')

@section('title', 'System Owner Dashboard')

@section('page-title', 'System Owner Dashboard')

@section('page-description', 'Central administration and complete oversight of your pharmacy system.')

@section('content')

    {{-- Employee Management Quick Access --}}

    <div class="mb-8 rounded-2xl border border-emerald-100 bg-gradient-to-r from-emerald-50 to-white p-6 sm:p-8">

        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

            <div>

                <p class="text-xs font-bold uppercase tracking-widest text-emerald-700">
                    Administration
                </p>

                <h2 class="mt-2 text-xl font-bold text-slate-900">
                    Manage your pharmacy workforce
                </h2>

                <p class="mt-2 max-w-xl text-sm leading-6 text-slate-600">
                    Create employee accounts, assign roles, manage
                    location access and control account security.
                </p>

            </div>

            <a
                href="{{ route('owner.users.index') }}"
                class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700"
            >
                Manage Employees →
            </a>

        </div>

    </div>


    {{-- Other Administration Modules --}}

    @include('dashboards.partials.module-grid', [

        'welcomeTitle' => 'Your pharmacy administration centre.',

        'welcomeDescription' => 'Manage system settings, pharmacy locations, inventory operations and business performance from one centralized workspace.',

        'modules' => [

            [
                'name' => 'Roles & Permissions',
                'description' => 'Manage system access and authorization policies.',
            ],

            [
                'name' => 'Location Management',
                'description' => 'Oversee warehouses, shops and stock locations.',
            ],

            [
                'name' => 'Product Management',
                'description' => 'Manage the pharmacy product catalogue.',
            ],

            [
                'name' => 'Inventory Oversight',
                'description' => 'Monitor stock operations and inventory activities.',
            ],

            [
                'name' => 'Purchasing',
                'description' => 'Oversee pharmacy procurement and supplier operations.',
            ],

            [
                'name' => 'Reports & Analytics',
                'description' => 'Access business performance and operational reports.',
            ],

        ],

    ])

@endsection