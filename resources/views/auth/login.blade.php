@extends('layouts.guest')

@section('title', 'Sign In | Pharmacy Management System')

@section('content')

    <div class="mb-8">
        <p class="text-sm font-semibold uppercase tracking-widest text-emerald-600">
            Welcome back
        </p>

        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">
            Sign in to your account
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            Enter your authorized credentials to access the pharmacy system.
        </p>
    </div>

    @if ($errors->any())
        <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="space-y-6">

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
                autocomplete="username"
                autofocus
                required
                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                placeholder="name@example.com"
            >
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between">
                <label for="password" class="text-sm font-semibold text-slate-700">
                    Password
                </label>
            </div>

            <div class="relative">
                <input
                    id="password"
                    type="password"
                    name="password"
                    autocomplete="current-password"
                    required
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 pr-20 text-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                    placeholder="Enter your password"
                >

                <button
                    type="button"
                    id="togglePassword"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-emerald-700 hover:text-emerald-900"
                >
                    Show
                </button>
            </div>
        </div>

        <div class="flex items-center justify-between gap-4">

            <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    @checked(old('remember'))
                    class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                >
                Remember me
            </label>

            <a
                href="{{ route('password.request') }}"
                class="text-sm font-semibold text-emerald-700 hover:text-emerald-900"
            >
                Forgot password?
            </a>

        </div>

        <button
            type="submit"
            class="w-full rounded-xl bg-emerald-600 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-500/20"
        >
            Sign In
        </button>

    </form>

    <div class="mt-8 border-t border-slate-200 pt-6 text-center">
        <p class="text-xs leading-6 text-slate-500">
            This system is restricted to authorized pharmacy personnel.
            Contact your system administrator if you need access.
        </p>
    </div>

@endsection

@push('scripts')
<script>
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        const password = document.getElementById('password');

        const isHidden = password.type === 'password';

        password.type = isHidden ? 'text' : 'password';

        this.textContent = isHidden ? 'Hide' : 'Show';
    });
</script>
@endpush