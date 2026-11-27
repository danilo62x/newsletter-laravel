<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="automationsPage()">
        <x-app.page-header title="automations.title" subtitle="automations.subtitle" />

        <div class="grid gap-4 sm:grid-cols-3">
            <x-nl.kpi-card titleKey="automations.activeCount" value="activeCount + '/' + $store.nl.automations.length"
                icon="repeat" accent="success" hint="$t('automations.activeHint')" />
            <x-nl.kpi-card titleKey="automations.totalSent" value="$number(totalSent)" icon="send" accent="brand"
                hint="$t('automations.totalSentHint')" />
            <x-nl.kpi-card titleKey="metrics.openRate" value="$rate(totalSent > 0 ? totalOpened / totalSent : null)"
                icon="mail-open" accent="info" hint="$t('automations.openHint')" />
        </div>

        <div class="mt-6 mb-5 flex flex-wrap gap-2">
            @foreach ([['__all__', 'common.all'], ['active', 'automations.active'], ['paused', 'automations.paused']] as [$value, $key])
                <button type="button" @click="filter = '{{ $value }}'"
                    class="inline-flex h-9 items-center rounded-lg px-4 text-sm font-medium transition"
                    :class="filter === '{{ $value }}' ? 'bg-brand-500 text-white' : 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'"
                    x-text="$t('{{ $key }}')"></button>
            @endforeach
        </div>

        <template x-if="visible.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="repeat" titleKey="automations.emptyTitle" descKey="automations.emptyDesc">
                    <x-slot:action>
                        <button type="button" @click="filter = '__all__'"
                            class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="refresh-cw" :size="16" />
                            <span x-text="$t('archive.clear')"></span>
                        </button>
                    </x-slot:action>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="visible.length > 0">
            <div class="space-y-6">
                <template x-for="automation in visible" :key="automation.id">
                    <div class="min-w-0">
                        <x-nl.automation-flow automation="automation" onToggle="handleToggle(automation.id)"
                            onRemove="toRemove = automation.id" />
                    </div>
                </template>
            </div>
        </template>

        <x-ui.modal open="toRemove !== null" close="toRemove = null" title="$t('automations.removeTitle')" size="sm">
            <p class="text-sm text-muted" x-text="$t('automations.removeDesc')"></p>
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
            function automationsPage() {
                return {
                    filter: '__all__',
                    toRemove: null,

                    get visible() {
                        const list = this.$store.nl.automations;
                        if (this.filter === 'active') return list.filter((a) => a.active);
                        if (this.filter === 'paused') return list.filter((a) => !a.active);
                        return list;
                    },
                    get totalSent() {
                        return this.$store.nl.automations.reduce((t, a) => t + window.nlHelpers.automationSent(a), 0);
                    },
                    get totalOpened() {
                        return this.$store.nl.automations.reduce(
                            (t, a) => t + a.steps.reduce((s, st) => s + st.opened, 0),
                            0
                        );
                    },
                    get activeCount() {
                        return this.$store.nl.automations.filter((a) => a.active).length;
                    },
                    handleToggle(id) {
                        const automation = this.$store.nl.automations.find((a) => a.id === id);
                        const wasActive = automation ? automation.active : false;
                        this.$store.nl.toggleAutomation(id);
                        this.$store.ui.notifySuccess(
                            wasActive ? this.$t('automations.pausedToast') : this.$t('automations.activatedToast')
                        );
                    },
                    confirmRemove() {
                        if (this.toRemove !== null) this.$store.nl.removeAutomation(this.toRemove);
                        this.toRemove = null;
                        this.$store.ui.notifySuccess(this.$t('automations.removed'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
