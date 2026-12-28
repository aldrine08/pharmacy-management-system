@extends('layouts.guest')

@section('title', 'Recover Password | Pharmacy Management System')

@section('content')

    <div class="mb-8">
        <p class="text-sm font-semibold uppercase tracking-widest text-emerald-600">
            Account recovery
        </p>

        <h2 class="mt-3 text-3xl font-bold text-slate-900">
            Forgot your password?
        </h2>

        <p class="mt-3 text-sm leading-6 text-slate-500">
            Enter your registered email address to request a password reset link.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">

        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                Email address
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="email"
                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                placeholder="name@example.com"
            >
        </div>

        <button
            type="submit"
            class="w-full rounded-xl bg-emerald-600 px-4 py-3.5 text-sm font-bold text-white transition hover:bg-emerald-700"
        >
            Send Password Reset Link
        </button>

    </form>

    <div class="mt-6 text-center">
        <a href="{{ route('login') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
            Back to sign in
        </a>
    </div>

@endsection