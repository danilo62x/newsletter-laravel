@php($statuses = ['rascunho', 'agendada', 'enviada'])
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="campaignsPage()">
        <x-app.page-header title="campaigns.title" subtitle="campaigns.subtitle">
            <x-slot:action>
                <a href="{{ route('app.campaign-editor', 'nova') }}"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('campaigns.new')">Nova campanha</span>
                </a>
            </x-slot:action>
        </x-app.page-header>

        <div class="mb-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($statuses as $s)
                <button type="button" @click="status = status === '{{ $s }}' ? '__all__' : '{{ $s }}'"
                    class="surface-card rounded-2xl border p-4 text-left transition"
                    :class="status === '{{ $s }}' ? 'border-brand-500' : 'hover:border-brand-300'">
                    <p class="text-xs text-muted" x-text="$t('campaignStatuses.{{ $s }}')"></p>
                    <p class="mt-1 text-title-sm font-bold text-heading"
                        x-text="window.nlHelpers.countByStatus($store.nl.campaigns, '{{ $s }}')"></p>
                </button>
            @endforeach
            <div class="surface-card rounded-2xl border p-4"
                :class="late > 0 ? 'border-error-300 dark:border-error-500/40' : ''">
                <p class="text-xs text-muted" x-text="$t('campaignStatuses.atrasada')"></p>
                <p class="mt-1 text-title-sm font-bold" :class="late > 0 ? 'text-error-500' : 'text-heading'" x-text="late"></p>
            </div>
        </div>

        {{-- Barra de filtros --}}
        <div class="surface-card mb-5 flex flex-col gap-3 rounded-xl border p-4 lg:flex-row lg:items-center">
            <div class="relative w-full lg:max-w-xs">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted">
                    <x-icon name="search" :size="16" />
                </span>
                <input x-model="term" :placeholder="$t('campaigns.searchPlaceholder')"
                    class="focus-ring w-full rounded-lg border border-themed bg-transparent py-2 pr-3 pl-9 text-sm text-body" />
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <label class="flex items-center gap-2 text-sm text-muted">
                    <span class="whitespace-nowrap" x-text="$t('common.status')"></span>
                    <select x-model="status" class="focus-ring rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                        <option value="__all__" x-text="$t('common.all')"></option>
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" x-text="$t('campaignStatuses.{{ $s }}')"></option>
                        @endforeach
                    </select>
                </label>
                <label class="flex items-center gap-2 text-sm text-muted">
                    <span class="whitespace-nowrap" x-text="$t('campaigns.segment')"></span>
                    <select x-model="segment" class="focus-ring rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                        <option value="__all__" x-text="$t('common.all')"></option>
                        <option value="none" x-text="$t('campaigns.allSubscribers')"></option>
                        <template x-for="s in $store.nl.segments" :key="s.id">
                            <option :value="String(s.id)" x-text="s.name"></option>
                        </template>
                    </select>
                </label>
            </div>
        </div>

        <template x-if="filtered.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="send" titleKey="campaigns.emptyTitle" descKey="campaigns.emptyDesc">
                    <x-slot:action>
                        <button type="button" @click="reset()"
                            class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="refresh-cw" :size="16" />
                            <span x-text="$t('archive.clear')"></span>
                        </button>
                    </x-slot:action>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="filtered.length > 0">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed">
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('campaigns.campaign')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('campaigns.date')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('campaigns.recipients')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('metrics.openRate')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('metrics.clickRate')"></th>
                                <th class="px-5 py-3 font-medium text-muted" x-text="$t('metrics.unsubRate')"></th>
                                <th class="px-5 py-3 text-right font-medium text-muted" x-text="$t('common.actions')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="c in filtered" :key="c.id">
                                <x-nl.campaign-row campaign="c" onDuplicate="duplicate(c.id)" onRemove="toRemove = c.id" />
                            </template>
                        </tbody>
                    </table>
                </div>
                <p class="border-t border-themed px-5 py-3 text-xs text-muted" x-text="$t('campaigns.results', { count: filtered.length })"></p>
            </div>
        </template>

        <x-ui.modal open="toRemove !== null" close="toRemove = null" title="$t('campaigns.removeTitle')" size="sm">
            <p class="text-sm text-muted" x-text="$t('campaigns.removeDesc')"></p>
            <x-slot:footer>
                <button type="button" @click="toRemove = null"
                    class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                    x-text="$t('common.cancel')"></button>
                <button type="button" @click="confirmRemove()"
                    class="rounded-lg bg-error-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-error-600"
                    x-text="$t('common.remove')"></button>
            </x-slot:footer>
        </x-ui.modal>
    </div>

    @push('scripts')
        <script>
            function campaignsPage() {
                return {
                    term: '',
                    status: '__all__',
                    segment: '__all__',
                    toRemove: null,

                    get late() {
                        return window.nlHelpers.lateCampaigns(this.$store.nl.campaigns).length;
                    },
                    get filtered() {
                        let list = window.nlHelpers.searchCampaigns(this.$store.nl.campaigns, this.term);
                        if (this.status !== '__all__') list = list.filter((c) => c.status === this.status);
                        if (this.segment !== '__all__') {
                            list =
                                this.segment === 'none'
                                    ? list.filter((c) => c.segmentId === null)
                                    : list.filter((c) => String(c.segmentId) === this.segment);
                        }
                        return [...list].sort((a, b) => {
                            const at = new Date(a.sentAt ?? a.scheduledAt ?? 0).getTime();
                            const bt = new Date(b.sentAt ?? b.scheduledAt ?? 0).getTime();
                            return bt - at || b.id - a.id;
                        });
                    },
                    reset() {
                        this.term = '';
                        this.status = '__all__';
                        this.segment = '__all__';
                    },
                    duplicate(id) {
                        const copy = this.$store.nl.duplicateCampaign(id);
                        if (copy) {
                            this.$store.ui.notifySuccess(this.$t('campaigns.duplicated'));
                            window.location.href = '/app/campanhas/' + copy.id;
                        }
                    },
                    confirmRemove() {
                        if (this.toRemove === null) return;
                        this.$store.nl.removeCampaign(this.toRemove);
                        this.toRemove = null;
                        this.$store.ui.notifySuccess(this.$t('campaigns.removed'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
