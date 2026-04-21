@extends('layouts.app')

@section('title', 'Phone Numbers ')

@section('content')
    <main class="mx-auto max-w-6xl p-6" x-data="phoneNumbersApp()" x-init="init()">
        <header class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold">Phone Numbers</h1>
                <p class="mt-1 text-sm text-slate-600">Filter by country and validity.</p>
            </div>
            <span class="text-sm text-slate-500" x-text="`${meta.total ?? 0} results`"></span>
        </header>

        <section class="mb-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div>
                <label class="mb-1 block text-sm font-medium" for="country">Country</label>
                <select id="country" x-model="filters.country" @change="onFilterChange()"
                    class="w-full rounded border border-slate-300 bg-white px-3 py-2">
                    <option value="">All countries</option>
                    <template x-for="c in countries" :key="c.value">
                        <option :value="c.value" x-text="`${c.label} (${c.dial})`"></option>
                    </template>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium" for="state">State</label>
                <select id="state" x-model="filters.state" @change="onFilterChange()"
                    class="w-full rounded border border-slate-300 bg-white px-3 py-2">
                    <option value="">All states</option>
                    <option value="valid">Valid</option>
                    <option value="invalid">Not valid</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="button" @click="resetFilters()"
                    class="w-full rounded border border-slate-300 bg-white px-4 py-2 hover:bg-slate-100">
                    Reset
                </button>
            </div>
        </section>

        <div class="overflow-hidden rounded border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Country</th>
                        <th class="px-4 py-3">State</th>
                        <th class="px-4 py-3">Code</th>
                        <th class="px-4 py-3">Number</th>
                        <th class="px-4 py-3">Name</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100" :class="loading && 'opacity-50'">
                    <template x-for="row in rows" :key="row.id">
                        <tr>
                            <td class="px-4 py-3 text-sm" x-text="row.country ?? 'Unknown'"></td>
                            <td class="px-4 py-3 text-sm">
                                <span class="inline-flex items-center rounded px-2 py-1 text-xs font-medium"
                                    :class="row.state === 'valid' ?
                                        'bg-emerald-50 text-emerald-700' :
                                        'bg-rose-50 text-rose-700'"
                                    x-text="row.state === 'valid' ? 'Valid' : 'Not valid'"></span>
                            </td>
                            <td class="px-4 py-3 text-sm" x-text="row.country_code ?? '—'"></td>
                            <td class="px-4 py-3 text-sm font-mono" x-text="row.number ?? '—'"></td>
                            <td class="px-4 py-3 text-sm text-slate-600" x-text="row.name ?? ''"></td>
                        </tr>
                    </template>
                    <tr x-show="!loading && rows.length === 0">
                        <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-600">No results.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <nav class="mt-6 flex items-center justify-between" x-show="meta.last_page > 1">
            <button type="button" @click="goTo(meta.current_page - 1)" :disabled="meta.current_page <= 1"
                class="rounded border border-slate-300 bg-white px-3 py-2 text-sm disabled:opacity-50">
                Previous
            </button>
            <span class="text-sm text-slate-600" x-text="`Page ${meta.current_page} of ${meta.last_page}`"></span>
            <button type="button" @click="goTo(meta.current_page + 1)" :disabled="meta.current_page >= meta.last_page"
                class="rounded border border-slate-300 bg-white px-3 py-2 text-sm disabled:opacity-50">
                Next
            </button>
        </nav>
    </main>

    <script>
        function phoneNumbersApp() {
            return {
                endpoint: "{{ route('api.phone-numbers.index') }}",
                loading: false,
                rows: [],
                countries: [],
                meta: {
                    current_page: 1,
                    last_page: 1,
                    total: 0
                },
                filters: {
                    country: new URLSearchParams(location.search).get('country') ?? '',
                    state: new URLSearchParams(location.search).get('state') ?? '',
                    page: Number(new URLSearchParams(location.search).get('page') ?? 1),
                },
                async init() {
                    await this.fetch();
                },
                onFilterChange() {
                    this.filters.page = 1;
                    this.fetch();
                },
                resetFilters() {
                    this.filters = {
                        country: '',
                        state: '',
                        page: 1
                    };
                    this.fetch();
                },
                goTo(page) {
                    if (page < 1 || page > this.meta.last_page) return;
                    this.filters.page = page;
                    this.fetch();
                },
                async fetch() {
                    this.loading = true;
                    const params = new URLSearchParams();
                    if (this.filters.country) params.set('country', this.filters.country);
                    if (this.filters.state) params.set('state', this.filters.state);
                    params.set('page', this.filters.page);

                    history.replaceState(null, '', `${location.pathname}?${params}`);

                    try {
                        const res = await fetch(`${this.endpoint}?${params}`, {
                            headers: {
                                Accept: 'application/json'
                            },
                        });
                        const json = await res.json();
                        this.rows = json.data ?? [];
                        this.meta = json.meta ?? this.meta;
                        this.countries = json.meta?.countries ?? this.countries;
                    } finally {
                        this.loading = false;
                    }
                },
            };
        }
    </script>
@endsection
