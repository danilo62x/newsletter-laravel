@php($selectClass = 'focus-ring h-11 rounded-lg border border-themed bg-transparent px-3 text-sm text-body')
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8" x-data="{
            term: '',
            series: '__all__',
            tag: '__all__',
            get published() { return window.nlHelpers.publishedCampaigns(this.$store.nl.campaigns) },
            get filtered() {
                let list = window.nlHelpers.searchCampaigns(this.published, this.term);
                if (this.series !== '__all__') list = list.filter((c) => c.series === this.series);
                if (this.tag !== '__all__') list = list.filter((c) => c.tags.includes(this.tag));
                return list;
            },
            get groups() { return window.nlHelpers.groupByMonth(this.filtered) },
            get dirty() { return this.term !== '' || this.series !== '__all__' || this.tag !== '__all__' },
            clear() { this.term = ''; this.series = '__all__'; this.tag = '__all__' },
        }">
        <header class="max-w-2xl">
            <h1 class="text-title-sm font-bold text-heading" x-text="$t('archive.title')">Arquivo de edições</h1>
            <p class="mt-3 text-sm text-muted" x-text="$t('archive.subtitle', { count: published.length })"></p>
        </header>

        <div class="mt-8 flex flex-col gap-3 lg:flex-row lg:items-center">
            <div class="relative w-full lg:max-w-sm">
                <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted">
                    <x-icon name="search" :size="16" />
                </span>
                <input x-model="term" :placeholder="$t('archive.searchPlaceholder')"
                    class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent pr-3 pl-9 text-sm text-body placeholder:text-muted" />
            </div>
            <div class="flex flex-wrap gap-3">
                <select x-model="series" :aria-label="$t('archive.series')" class="{{ $selectClass }}">
                    <option value="__all__" x-text="$t('archive.allSeries')"></option>
                    @foreach ($series as $s)
                        <option value="{{ $s }}">{{ $s }}</option>
                    @endforeach
                </select>
                <select x-model="tag" :aria-label="$t('archive.tag')" class="{{ $selectClass }}">
                    <option value="__all__" x-text="$t('archive.allTags')"></option>
                    @foreach ($tags as $t)
                        <option value="{{ $t }}">{{ $t }}</option>
                    @endforeach
                </select>
                <template x-if="dirty">
                    <button type="button" @click="clear()"
                        class="inline-flex h-11 items-center gap-1.5 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                        <x-icon name="x" :size="15" />
                        <span x-text="$t('archive.clear')"></span>
                    </button>
                </template>
            </div>
        </div>

        <p class="mt-4 text-xs text-muted" x-text="$t('archive.results', { count: filtered.length })"></p>

        <template x-if="groups.length === 0">
            <x-ui.empty-state icon="inbox" titleKey="archive.emptyTitle" descKey="archive.emptyDesc">
                <x-slot:action>
                    <button type="button" @click="clear()"
                        class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="refresh-cw" :size="16" />
                        <span x-text="$t('archive.clear')"></span>
                    </button>
                </x-slot:action>
            </x-ui.empty-state>
        </template>

        <template x-if="groups.length > 0">
            <div class="mt-8 space-y-10">
                <template x-for="group in groups" :key="group.key">
                    <section>
                        <h2 class="mb-4 text-sm font-semibold tracking-wider text-muted uppercase"
                            x-text="window.nlHelpers.monthLabel(group.year, group.month)"></h2>
                        <div class="space-y-3">
                            <template x-for="c in group.items" :key="c.id">
                                <div class="min-w-0"><x-nl.issue-card campaign="c" variant="row" /></div>
                            </template>
                        </div>
                    </section>
                </template>
            </div>
        </template>
    </div>
</x-layout.public>
