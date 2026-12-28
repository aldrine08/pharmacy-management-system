@extends('layouts.app')

@section('title', 'Employee Management')

@section('page-title', 'Employee Management')

@section('page-description', 'Create, manage and control access for pharmacy personnel.')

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

    @if(session('error'))
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif


    {{-- Page Toolbar --}}

    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row">

        <form method="GET" action="{{ route('owner.users.index') }}"
              class="flex flex-1 gap-2 sm:max-w-lg">

            <input
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Search employee name or email..."
                class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
            >

            <button
                type="submit"
                class="rounded-xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-900"
            >
                Search
            </button>

        </form>

        <a
            href="{{ route('owner.users.create') }}"
            class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700"
        >
            + Add New Employee
        </a>

    </div>


    {{-- Employee Table --}}

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5">

            <h2 class="font-bold text-slate-900">
                Pharmacy Employees
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Registered employee accounts and their access assignments.
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">

                    <tr>
                        <th class="px-6 py-4">Employee</th>
                        <th class="px-6 py-4">Assigned Roles</th>
                        <th class="px-6 py-4">Locations</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($users as $employee)

                        <tr class="transition hover:bg-slate-50">

                            <td class="px-6 py-5">

                                <p class="font-semibold text-slate-900">
                                    {{ $employee->name }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $employee->email }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Employee ID: #{{ $employee->id }}
                                </p>

                            </td>


                            <td class="px-6 py-5">

                                <div class="flex max-w-xs flex-wrap gap-1">

                                    @forelse($employee->roles as $role)

                                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                            {{ $role->display_name }}
                                        </span>

                                    @empty

                                        <span class="text-xs text-slate-400">
                                            No role assigned
                                        </span>

                                    @endforelse

                                </div>

                            </td>


                            <td class="px-6 py-5">

                                <div class="space-y-1">

                                    @forelse($employee->locations as $location)

                                        <p class="text-xs text-slate-600">

                                            {{ $location->name }}

                                            @if($location->pivot->is_primary)
                                                <span class="ml-1 font-semibold text-emerald-600">
                                                    Primary
                                                </span>
                                            @endif

                                        </p>

                                    @empty

                                        <span class="text-xs text-slate-400">
                                            No location
                                        </span>

                                    @endforelse

                                </div>

                            </td>


                            <td class="px-6 py-5">

                                @if($employee->is_active)

                                    <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                        Active
                                    </span>

                                @else

                                    <span class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                                        Inactive
                                    </span>

                                @endif

                            </td>


                            <td class="px-6 py-5">

                                <div class="flex flex-col items-end gap-2">

                                    @if($employee->hasAnyRole('owner'))

                                        <span class="rounded-lg bg-purple-50 px-3 py-2 text-xs font-semibold text-purple-700">
                                            Protected System Owner
                                        </span>

                                    @else

                                        <a
                                            href="{{ route('owner.users.edit', $employee) }}"
                                            class="text-xs font-semibold text-blue-700 hover:text-blue-900"
                                        >
                                            Edit Employee
                                        </a>


                                        <form
                                            method="POST"
                                            action="{{ route('owner.users.toggle-status', $employee) }}"
                                            onsubmit="return confirm('Are you sure you want to change this employee account status?')"
                                        >

                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="text-xs font-semibold {{ $employee->is_active ? 'text-red-600' : 'text-emerald-700' }}"
                                            >
                                                {{ $employee->is_active ? 'Deactivate Account' : 'Activate Account' }}
                                            </button>

                                        </form>


                                        <form
                                            method="POST"
                                            action="{{ route('owner.users.password-reset', $employee) }}"
                                            onsubmit="return confirm('Send a password setup/reset link to this employee?')"
                                        >

                                            @csrf

                                            <button
                                                type="submit"
                                                class="text-xs font-semibold text-slate-600 hover:text-slate-900"
                                            >
                                                Send Password Reset Link
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">

                                <h3 class="font-semibold text-slate-700">
                                    No employees found
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    Try another search or create your first employee.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="border-t border-slate-200 px-6 py-4">
            {{ $users->links() }}
        </div>

    </div>

@endsection