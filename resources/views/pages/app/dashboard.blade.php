<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="dashboardPage()">
        <x-app.page-header title="dashboard.title" subtitle="dashboard.subtitle">
            <x-slot:action>
                <a href="{{ route('app.campaign-editor', 'nova') }}"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('campaigns.new')">Nova campanha</span>
                </a>
            </x-slot:action>
        </x-app.page-header>

        {{-- KPIs — toda taxa é derivada --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-nl.kpi-card titleKey="dashboard.kpi.subscribers" value="$number(active)" icon="users" accent="brand"
                hint="$t('dashboard.kpi.subscribersHint', { total: $store.nl.subscribers.length })" />
            <x-nl.kpi-card titleKey="dashboard.kpi.growth" value="(net >= 0 ? '+' : '') + $number(net)"
                icon="trending-up" accentExpr="net >= 0 ? 'success' : 'error'"
                trend="net >= 0 ? 'up' : 'down'" trendValue="$t('dashboard.kpi.thisMonth')"
                hint="$t('dashboard.kpi.growthHint', { joined, canceled })" />
            <x-nl.kpi-card titleKey="metrics.openRate" value="$rate(openRate)" icon="mail-open" accent="info"
                hint="$t('dashboard.kpi.averageHint')" />
            <x-nl.kpi-card titleKey="dashboard.kpi.revenue" value="$currency(revenue)" icon="dollar" accent="warning"
                hint="$t('dashboard.kpi.revenueHint')" />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            <div class="surface-card min-w-0 rounded-2xl border border-themed p-5 shadow-theme-sm md:p-6 xl:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.chart.title')">Crescimento da lista</h2>
                        <p class="mt-0.5 text-xs text-muted" x-text="$t('dashboard.chart.subtitle')"></p>
                    </div>
                    <span class="text-xs text-muted" x-text="$t('dashboard.chart.lastMonths', { count: 12 })"></span>
                </div>
                <div class="mt-4">
                    <x-nl.growth-chart points="growth" mode="total" />
                </div>
            </div>

            <div class="surface-card min-w-0 rounded-2xl border border-themed p-5 shadow-theme-sm md:p-6">
                <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.upcoming.title')">Próximos envios</h2>
                <template x-if="upcoming.length === 0">
                    <p class="mt-6 text-sm text-muted" x-text="$t('dashboard.upcoming.empty')"></p>
                </template>
                <template x-if="upcoming.length > 0">
                    <ul class="mt-4 space-y-3">
                        <template x-for="c in upcoming" :key="c.id">
                            <li>
                                <a :href="'{{ url('/app/campanhas') }}/' + c.id"
                                    class="block rounded-xl border border-themed p-3 transition hover:border-brand-300">
                                    <span class="flex items-start justify-between gap-2">
                                        <span class="min-w-0 flex-1 truncate text-sm font-medium text-heading" x-text="c.title"></span>
                                        <x-nl.campaign-pill campaign="c" />
                                    </span>
                                    <span class="mt-1 block text-xs text-muted" x-text="c.scheduledAt ? $date(c.scheduledAt) : '—'"></span>
                                </a>
                            </li>
                        </template>
                    </ul>
                </template>

                <div class="mt-6 border-t border-themed pt-5">
                    <h3 class="text-sm font-semibold text-heading" x-text="$t('dashboard.clickRate')">Cliques médios</h3>
                    <div class="mt-2">
                        <x-nl.rate-cell value="clickRate" :bar="true" max="0.4" label="$t('dashboard.kpi.averageHint')" />
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            <div class="surface-card min-w-0 rounded-2xl border border-themed p-5 shadow-theme-sm md:p-6 xl:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.latest.title')">Últimas campanhas</h2>
                    <a href="{{ route('app.campaigns') }}" class="text-xs font-medium text-brand-500" x-text="$t('common.viewAll')"></a>
                </div>

                <template x-if="latest.length === 0">
                    <x-ui.empty-state icon="send" titleKey="dashboard.latest.emptyTitle" descKey="dashboard.latest.emptyDesc" />
                </template>

                <template x-if="latest.length > 0">
                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full min-w-[560px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-themed">
                                    <th class="py-2.5 pr-4 font-medium text-muted" x-text="$t('campaigns.campaign')"></th>
                                    <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('campaigns.sentAt')"></th>
                                    <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('metrics.openRate')"></th>
                                    <th class="py-2.5 pl-4 font-medium text-muted" x-text="$t('metrics.clickRate')"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="c in latest" :key="c.id">
                                    <tr class="border-b border-themed last:border-0">
                                        <td class="py-3 pr-4">
                                            <a :href="'{{ url('/app/campanhas') }}/' + c.id"
                                                class="block max-w-[220px] truncate font-medium text-heading hover:text-brand-500" x-text="c.title"></a>
                                            <p class="text-xs text-muted" x-text="$t('campaigns.sentCount', { count: c.sent })"></p>
                                        </td>
                                        <td class="px-4 py-3 text-body" x-text="c.sentAt ? $date(c.sentAt) : '—'"></td>
                                        <td class="px-4 py-3">
                                            <x-nl.rate-cell value="window.nlHelpers.rates(c).openRate" :bar="true" max="0.8" tone="success" />
                                        </td>
                                        <td class="py-3 pl-4">
                                            <x-nl.rate-cell value="window.nlHelpers.rates(c).clickRate" :bar="true" max="0.4" />
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </template>
            </div>

            <div class="surface-card min-w-0 rounded-2xl border border-themed p-5 shadow-theme-sm md:p-6">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.churn.title')">Cancelamentos recentes</h2>
                    <a href="{{ route('app.subscribers') }}" class="text-xs font-medium text-brand-500" x-text="$t('common.viewAll')"></a>
                </div>
                <p class="mt-0.5 text-xs text-muted" x-text="$t('dashboard.churn.subtitle')"></p>

                <template x-if="churn.length === 0">
                    <p class="mt-6 text-sm text-muted" x-text="$t('dashboard.churn.empty')"></p>
                </template>
                <template x-if="churn.length > 0">
                    <ul class="mt-4 space-y-3">
                        <template x-for="s in churn" :key="s.id">
                            <li class="flex items-center gap-3">
                                <x-ui.avatar src="s.avatar" name="s.name" size="sm" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-heading" x-text="s.name"></p>
                                    <p class="truncate text-xs text-muted" x-text="s.email"></p>
                                </div>
                                <span class="shrink-0 text-xs text-muted" x-text="s.canceledAt ? $date(s.canceledAt) : ''"></span>
                            </li>
                        </template>
                    </ul>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Os magics do Alpine chegam por `this` — esta fábrica vive fora do x-data.
            // (window.$store / window.$t também existem, pelo shim em resources/js/app.js.)
            function dashboardPage() {
                return {
                    get subscribers() {
                        return this.$store.nl.subscribers;
                    },
                    get campaigns() {
                        return this.$store.nl.campaigns;
                    },
                    get active() {
                        return window.nlHelpers.activeSubscribers(this.subscribers).length;
                    },
                    get net() {
                        return window.nlHelpers.netGrowthThisMonth(this.subscribers);
                    },
                    get joined() {
                        return window.nlHelpers.joinedThisMonth(this.subscribers);
                    },
                    get canceled() {
                        return window.nlHelpers.canceledThisMonth(this.subscribers);
                    },
                    get openRate() {
                        return window.nlHelpers.averageOpenRate(this.campaigns);
                    },
                    get clickRate() {
                        return window.nlHelpers.averageClickRate(this.campaigns);
                    },
                    get revenue() {
                        return window.nlHelpers.monthlyRevenue(this.subscribers);
                    },
                    get growth() {
                        return window.nlHelpers.growthSeries(this.subscribers, 12);
                    },
                    get latest() {
                        return window.nlHelpers.publishedCampaigns(this.campaigns).slice(0, 5);
                    },
                    get upcoming() {
                        return window.nlHelpers.scheduledCampaigns(this.campaigns).slice(0, 3);
                    },
                    get churn() {
                        return window.nlHelpers.recentCancellations(this.subscribers, 5);
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
