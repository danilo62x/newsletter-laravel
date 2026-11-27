@php($statuses = ['ativo', 'cancelado', 'rejeitado'])
@php($plans = ['gratis', 'mensal', 'anual'])
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="subscribersPage()">
        <x-app.page-header title="subscribers.title"
            subtitleText="$t('subscribers.subtitle', { count: $store.nl.subscribers.length })">
            <x-slot:action>
                <button type="button" @click="importOpen = true"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="upload" :size="16" />
                    <span x-text="$t('subscribers.import')">Importar CSV</span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="mb-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($statuses as $s)
                <button type="button" @click="status = status === '{{ $s }}' ? '__all__' : '{{ $s }}'; page = 1"
                    class="surface-card rounded-2xl border p-4 text-left transition"
                    :class="status === '{{ $s }}' ? 'border-brand-500' : 'hover:border-brand-300'">
                    <p class="text-xs text-muted" x-text="$t('subStatuses.{{ $s }}')"></p>
                    <p class="mt-1 text-title-sm font-bold text-heading"
                        x-text="$number($store.nl.subscribers.filter((x) => x.status === '{{ $s }}').length)"></p>
                </button>
            @endforeach
            <div class="surface-card rounded-2xl border p-4">
                <p class="text-xs text-muted" x-text="$t('subscribers.paying')"></p>
                <p class="mt-1 text-title-sm font-bold text-heading"
                    x-text="$number(window.nlHelpers.payingSubscribers($store.nl.subscribers).length)"></p>
            </div>
        </div>

        {{-- Barra de filtros --}}
        <div class="surface-card mb-5 flex flex-col gap-3 rounded-xl border p-4 lg:flex-row lg:items-center">
            <div class="relative w-full lg:max-w-xs">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted">
                    <x-icon name="search" :size="16" />
                </span>
                <input x-model="term" @input="page = 1" :placeholder="$t('subscribers.searchPlaceholder')"
                    class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2 pr-3 pl-9 text-sm text-body" />
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <label class="flex items-center gap-2 text-sm text-muted">
                    <span class="whitespace-nowrap" x-text="$t('common.status')"></span>
                    <select x-model="status" @change="page = 1" class="focus-ring rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                        <option value="__all__" x-text="$t('common.all')"></option>
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" x-text="$t('subStatuses.{{ $s }}')"></option>
                        @endforeach
                    </select>
                </label>
                <label class="flex items-center gap-2 text-sm text-muted">
                    <span class="whitespace-nowrap" x-text="$t('subscribers.plan')"></span>
                    <select x-model="plan" @change="page = 1" class="focus-ring rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                        <option value="__all__" x-text="$t('common.all')"></option>
                        @foreach ($plans as $p)
                            <option value="{{ $p }}" x-text="$t('plans.{{ $p }}.name')"></option>
                        @endforeach
                    </select>
                </label>
            </div>
            <template x-if="selected.length > 0">
                <div class="lg:ml-auto">
                    <button type="button" @click="tagOpen = true"
                        class="inline-flex h-10 items-center gap-2 rounded-lg border border-brand-500 px-4 text-sm font-medium text-brand-600 transition hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10">
                        <x-icon name="tag" :size="16" />
                        <span x-text="$t('subscribers.tagSelected', { count: selected.length })"></span>
                    </button>
                </div>
            </template>
        </div>

        <template x-if="filtered.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="users" titleKey="subscribers.emptyTitle" descKey="subscribers.emptyDesc">
                    <x-slot:action>
                        <button type="button" @click="resetFilters()"
                            class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="refresh-cw" :size="16" />
                            <span x-text="$t('archive.clear')"></span>
                        </button>
                    </x-slot:action>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="filtered.length > 0">
            <div>
                <div class="surface-card overflow-hidden rounded-2xl border">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[860px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-themed">
                                    <th class="px-5 py-3">
                                        <input type="checkbox" :checked="allOnPageSelected" @change="toggleAll()"
                                            :aria-label="$t('subscribers.selectAll')"
                                            class="h-4 w-4 rounded border-themed accent-brand-500" />
                                    </th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('subscribers.name')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('common.status')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('subscribers.plan')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('subscribers.tags')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('subscribers.engagement')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('subscribers.joined')"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="s in rows" :key="s.id">
                                    <tr class="cursor-pointer border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5"
                                        @click="openSub = s">
                                        <td class="px-5 py-3" @click.stop>
                                            <input type="checkbox" :checked="selected.includes(s.id)" @change="toggleOne(s.id)"
                                                :aria-label="s.name" class="h-4 w-4 rounded border-themed accent-brand-500" />
                                        </td>
                                        <td class="px-5 py-3">
                                            <div class="flex min-w-0 items-center gap-3">
                                                <x-ui.avatar src="s.avatar" name="s.name" size="sm" />
                                                <div class="min-w-0">
                                                    <p class="truncate font-medium text-heading" x-text="s.name"></p>
                                                    <p class="truncate text-xs text-muted" x-text="s.email"></p>
                                                    <div class="mt-0.5"><x-nl.source-pill source="s.source" /></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3"><x-nl.sub-status-pill status="s.status" /></td>
                                        <td class="px-5 py-3"><x-nl.plan-pill plan="s.plan" /></td>
                                        <td class="px-5 py-3">
                                            <div class="flex max-w-[160px] flex-wrap gap-1">
                                                <template x-if="s.tags.length === 0"><span class="text-xs text-muted">—</span></template>
                                                <template x-for="tg in s.tags.slice(0, 2)" :key="tg">
                                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300"
                                                        x-text="tg"></span>
                                                </template>
                                                <template x-if="s.tags.length > 2">
                                                    <span class="text-xs text-muted" x-text="'+' + (s.tags.length - 2)"></span>
                                                </template>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3">
                                            <span class="text-body" x-text="$t('subscribers.opensClicks', { opens: s.opens, clicks: s.clicks })"></span>
                                            <p class="text-xs text-muted" x-text="s.lastOpenAt ? $date(s.lastOpenAt) : $t('subscribers.neverOpened')"></p>
                                        </td>
                                        <td class="px-5 py-3 text-body" x-text="$date(s.joinedAt)"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-themed px-5 py-3">
                        <p class="text-xs text-muted" x-text="$t('subscribers.results', { count: filtered.length })"></p>
                        <template x-if="selected.length > 0">
                            <button type="button" @click="selected = []" class="text-xs font-medium text-brand-500"
                                x-text="$t('subscribers.clearSelection')"></button>
                        </template>
                    </div>
                </div>

                <div class="mt-6">
                    <x-ui.pagination page="current" totalPages="totalPages" set="page = p" />
                </div>
            </div>
        </template>

        <x-nl.subscriber-drawer subscriber="openSub" close="openSub = null" />
        <x-nl.import-csv-dialog open="importOpen" close="importOpen = false" />

        <x-ui.modal open="tagOpen" close="tagOpen = false" title="$t('subscribers.bulkTagTitle')"
            subtitle="$t('subscribers.bulkTagSubtitle', { count: selected.length })" size="sm">
            <input x-model="bulkTag" :placeholder="$t('subscribers.newTag')"
                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted" />
            <x-slot:footer>
                <button type="button" @click="tagOpen = false"
                    class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                    x-text="$t('common.cancel')"></button>
                <button type="button" @click="applyTag()" :disabled="!bulkTag.trim()"
                    class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-40"
                    x-text="$t('common.save')"></button>
            </x-slot:footer>
        </x-ui.modal>
    </div>

    @push('scripts')
        <script>
            const SUBSCRIBERS_PAGE_SIZE = 12;

            function subscribersPage() {
                return {
                    term: '',
                    status: '__all__',
                    plan: '__all__',
                    page: 1,
                    selected: [],
                    openSub: null,
                    importOpen: false,
                    tagOpen: false,
                    bulkTag: '',

                    get filtered() {
                        let list = window.nlHelpers.searchSubscribers(this.$store.nl.subscribers, this.term);
                        if (this.status !== '__all__') list = list.filter((s) => s.status === this.status);
                        if (this.plan !== '__all__') list = list.filter((s) => s.plan === this.plan);
                        return [...list].sort((a, b) => new Date(b.joinedAt).getTime() - new Date(a.joinedAt).getTime());
                    },
                    get totalPages() {
                        return window.nlHelpers.pageCount(this.filtered.length, SUBSCRIBERS_PAGE_SIZE);
                    },
                    get current() {
                        return Math.min(this.page, this.totalPages);
                    },
                    get rows() {
                        return window.nlHelpers.paginate(this.filtered, this.current, SUBSCRIBERS_PAGE_SIZE);
                    },
                    get allOnPageSelected() {
                        return this.rows.length > 0 && this.rows.every((r) => this.selected.includes(r.id));
                    },
                    toggleAll() {
                        if (this.allOnPageSelected) {
                            this.selected = this.selected.filter((id) => !this.rows.some((r) => r.id === id));
                        } else {
                            this.selected = [...new Set([...this.selected, ...this.rows.map((r) => r.id)])];
                        }
                    },
                    toggleOne(id) {
                        this.selected = this.selected.includes(id)
                            ? this.selected.filter((x) => x !== id)
                            : [...this.selected, id];
                    },
                    applyTag() {
                        const changed = this.$store.nl.tagSubscribers(this.selected, this.bulkTag);
                        this.tagOpen = false;
                        this.bulkTag = '';
                        this.selected = [];
                        this.$store.ui.notifySuccess(this.$t('subscribers.bulkTagged', { count: changed }));
                    },
                    resetFilters() {
                        this.term = '';
                        this.status = '__all__';
                        this.plan = '__all__';
                        this.page = 1;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
