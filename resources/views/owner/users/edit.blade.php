@extends('layouts.app')

@section('title', 'Edit Employee')

@section('page-title', 'Edit Employee')

@section('page-description', 'Update employee information, roles and authorized locations.')

@section('content')

    @php
        $selectedRoles = old('roles', $user->roles->pluck('id')->all());

        $selectedLocations = old('locations', $user->locations->pluck('id')->all());
    @endphp


    @if($errors->any())

        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif


    <form method="POST"
          action="{{ route('owner.users.update', $user) }}"
          class="space-y-6">

        @csrf
        @method('PUT')


        {{-- Employee Details --}}

        <div class="rounded-2xl border border-slate-200 bg-white p-6">

            <h2 class="font-bold text-slate-900">
                Employee Information
            </h2>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">

                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        maxlength="255"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10"
                    >

                </div>


                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        maxlength="255"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10"
                    >

                </div>

            </div>

        </div>


        {{-- Roles --}}

        <div class="rounded-2xl border border-slate-200 bg-white p-6">

            <h2 class="font-bold text-slate-900">
                Assigned Roles
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Select the employee's operational responsibilities.
            </p>

            <div class="mt-6 grid gap-3 sm:grid-cols-2">

                @foreach($roles as $role)

                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 hover:border-emerald-300">

                        <input
                            type="checkbox"
                            name="roles[]"
                            value="{{ $role->id }}"
                            @checked(in_array($role->id, $selectedRoles))
                            class="mt-1 h-4 w-4 rounded border-slate-300 text-emerald-600"
                        >

                        <span>
                            <span class="block text-sm font-semibold text-slate-800">
                                {{ $role->display_name }}
                            </span>

                            <span class="mt-1 block text-xs text-slate-500">
                                {{ $role->description }}
                            </span>
                        </span>

                    </label>

                @endforeach

            </div>

        </div>


        {{-- Locations --}}

        <div class="rounded-2xl border border-slate-200 bg-white p-6">

            <h2 class="font-bold text-slate-900">
                Authorized Locations
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Update the locations this employee can access.
            </p>

            <div class="mt-6 grid gap-3 sm:grid-cols-3">

                @foreach($locations as $location)

                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4 hover:border-emerald-300">

                        <input
                            type="checkbox"
                            name="locations[]"
                            value="{{ $location->id }}"
                            @checked(in_array($location->id, $selectedLocations))
                            class="h-4 w-4 rounded border-slate-300 text-emerald-600"
                        >

                        <span>
                            <span class="block text-sm font-semibold">
                                {{ $location->name }}
                            </span>

                            <span class="block text-xs text-slate-500">
                                {{ $location->code }}
                            </span>
                        </span>

                    </label>

                @endforeach

            </div>


            <div class="mt-6">

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Primary Location
                </label>

                <select
                    name="primary_location"
                    required
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm focus:border-emerald-500 focus:outline-none"
                >

                    <option value="">Select primary location</option>

                    @foreach($locations as $location)

                        <option
                            value="{{ $location->id }}"
                            @selected((string) old('primary_location', $primaryLocationId) === (string) $location->id)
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


        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

            <a
                href="{{ route('owner.users.index') }}"
                class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-semibold text-slate-600"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white hover:bg-emerald-700"
            >
                Save Employee Changes
            </button>

        </div>

    </form>

@endsection