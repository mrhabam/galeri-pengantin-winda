@if (session('success'))
    <div role="alert" class="mb-5 rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div role="alert" class="mb-5 rounded-lg border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-900">
        {{ session('error') }}
    </div>
@endif