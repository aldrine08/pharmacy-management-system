@extends('layouts.app')

@section('title', 'Add Employee')

@section('page-title', 'Add New Employee')

@section('page-description', 'Register a new member of your pharmacy team and configure their access.')

@section('content')

    @if($errors->any())

        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

            <p class="mb-2 font-semibold">
                Please correct the following:
            </p>

            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif


    <form method="POST" action="{{ route('owner.users.store') }}"
          class="space-y-6">

        @csrf


        {{-- Personal Information --}}

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <h2 class="font-bold text-slate-900">
                Employee Information
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Enter the employee's basic account details.
            </p>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">

                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        maxlength="255"
                        placeholder="Employee full name"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                    >

                </div>


                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        maxlength="255"
                        placeholder="employee@example.com"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                    >

                </div>

                {{-- Initial Password --}}

<div>

    <label class="mb-2 block text-sm font-semibold text-slate-700">
        Initial Password
    </label>

    <input
        type="password"
        name="password"
        required
        minlength="12"
        autocomplete="new-password"
        placeholder="Enter employee password"
        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
    >

    <p class="mt-2 text-xs leading-5 text-slate-500">
        Minimum 12 characters, including uppercase, lowercase,
        numbers and symbols.
    </p>

</div>


{{-- Confirm Password --}}

<div>

    <label class="mb-2 block text-sm font-semibold text-slate-700">
        Confirm Password
    </label>

    <input
        type="password"
        name="password_confirmation"
        required
        minlength="12"
        autocomplete="new-password"
        placeholder="Confirm employee password"
        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
    >

</div>

            </div>

        </div>


        {{-- Role Assignment --}}

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <h2 class="font-bold text-slate-900">
                Assign System Roles
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Select one or more roles for this employee.
            </p>

            <div class="mt-6 grid gap-3 sm:grid-cols-2">

                @foreach($roles as $role)

                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-emerald-300 hover:bg-emerald-50/40">

                        <input
                            type="checkbox"
                            name="roles[]"
                            value="{{ $role->id }}"
                            @checked(in_array($role->id, old('roles', [])))
                            class="mt-1 h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                        >

                        <span>

                            <span class="block text-sm font-semibold text-slate-800">
                                {{ $role->display_name }}
                            </span>

                            <span class="mt-1 block text-xs leading-5 text-slate-500">
                                {{ $role->description }}
                            </span>

                        </span>

                    </label>

                @endforeach

            </div>

            @error('roles')
                <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
            @enderror

        </div>


        {{-- Location Assignment --}}

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <h2 class="font-bold text-slate-900">
                Authorized Locations
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Select all locations where this employee is permitted to operate.
            </p>

            <div class="mt-6 grid gap-3 sm:grid-cols-3">

                @foreach($locations as $location)

                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4 hover:border-emerald-300">

                        <input
                            type="checkbox"
                            name="locations[]"
                            value="{{ $location->id }}"
                            @checked(in_array($location->id, old('locations', [])))
                            class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                        >

                        <span>
                            <span class="block text-sm font-semibold text-slate-800">
                                {{ $location->name }}
                            </span>

                            <span class="block text-xs text-slate-500">
                                {{ $location->code }}
                            </span>
                        </span>

                    </label>

                @endforeach

            </div>

            @error('locations')
                <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
            @enderror


            <div class="mt-6">

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Primary Location
                </label>

                <select
                    name="primary_location"
                    required
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                >

                    <option value="">Select primary location</option>

                    @foreach($locations as $location)

                        <option
                            value="{{ $location->id }}"
                            @selected((string) old('primary_location') === (string) $location->id)
                        >
                            {{ $location->name }} ({{ $location->code }})
                        </option>

                    @endforeach

                </select>

                @error('primary_location')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

            </div>

        </div>


        {{-- Password Setup Information --}}

        {{-- Employee Password Setup Information --}}

<div class="rounded-xl border border-blue-200 bg-blue-50 p-5">

    <div class="flex gap-3">

        <div class="text-blue-600">
            <span class="text-xl font-bold">i</span>
        </div>

        <div>

            <h3 class="text-sm font-bold text-blue-900">
                Employee Password Setup
            </h3>

            <p class="mt-2 text-sm leading-6 text-blue-800">

                An initial password will be configured by the System
                Owner during employee creation. The employee can
                use these credentials to access the pharmacy system.

                Automated password setup and recovery emails will
                be available once the email service is configured.

            </p>

        </div>

    </div>

</div>


        {{-- Actions --}}

        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

            <a
                href="{{ route('owner.users.index') }}"
                class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-emerald-700"
            >
                Create Employee Account
            </button>

        </div>

    </form>

@endsection