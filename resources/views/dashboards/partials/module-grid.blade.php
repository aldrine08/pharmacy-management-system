<div class="mb-8 rounded-2xl border border-emerald-100 bg-gradient-to-r from-emerald-50 to-white p-6 sm:p-8">

    <p class="text-sm font-semibold text-emerald-700">
        WELCOME, {{ strtoupper(auth()->user()->name) }}
    </p>

    <h2 class="mt-3 text-xl font-bold text-slate-900 sm:text-2xl">
        {{ $welcomeTitle }}
    </h2>

    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">
        {{ $welcomeDescription }}
    </p>

</div>


<div class="mb-5 flex items-center justify-between">
    <h2 class="text-lg font-bold text-slate-900">
        Your Workspace
    </h2>

    <span class="text-xs font-medium text-slate-400">
        Initial configuration
    </span>
</div>


<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

    @foreach($modules as $index => $module)

        <article class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-sm font-bold text-emerald-700">
                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
            </div>

            <h3 class="mt-5 text-base font-bold text-slate-900">
                {{ $module['name'] }}
            </h3>

            <p class="mt-2 min-h-12 text-sm leading-6 text-slate-500">
                {{ $module['description'] }}
            </p>

            <div class="mt-5 border-t border-slate-100 pt-4">
                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                    Planned module
                </span>
            </div>

        </article>

    @endforeach

</div>


<div class="mt-8 rounded-xl border border-slate-200 bg-white p-5">

    <div class="flex items-start gap-3">

        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
            i
        </div>

        <div>
            <h3 class="text-sm font-bold text-slate-800">
                Workspace initialization
            </h3>

            <p class="mt-1 text-sm leading-6 text-slate-500">
                Your role-specific workspace has been initialized.
                Operational modules will become available as their
                functionality is implemented and tested.
            </p>
        </div>

    </div>

</div>