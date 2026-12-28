@extends('layouts.guest')

@section('title', 'Dashboard | Pharmacy Management System')

@section('content')

    <div class="mb-8">

        <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <p class="text-sm font-semibold uppercase tracking-widest text-emerald-600">
            Authentication successful
        </p>

        <h1 class="mt-3 text-3xl font-bold text-slate-900">
            Welcome, {{ auth()->user()->name }}
        </h1>

        <p class="mt-3 text-sm leading-6 text-slate-500">
            You are successfully authenticated in the Pharmacy Management System.
        </p>

    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5">

        <p class="text-sm font-semibold text-slate-800">
            Account information
        </p>

        <div class="mt-4 space-y-3 text-sm">

            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Name</span>
                <span class="font-medium text-slate-900">
                    {{ auth()->user()->name }}
                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Email</span>
                <span class="font-medium text-slate-900">
                    {{ auth()->user()->email }}
                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Assigned role</span>

                <span class="font-medium text-slate-900">
                    {{ auth()->user()->roles->pluck('display_name')->join(', ') ?: 'Not assigned' }}
                </span>
            </div>

        </div>

    </div>

    <form method="POST" action="{{ route('logout') }}" class="mt-6">
        @csrf

        <button
            type="submit"
            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
        >
            Sign Out
        </button>
    </form>

    <p class="mt-6 text-center text-xs text-slate-400">
        Temporary dashboard. Role-specific dashboards will be implemented next.
    </p>

@endsection