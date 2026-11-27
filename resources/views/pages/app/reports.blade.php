<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="reportsPage()">
        <x-app.page-header title="reports.title" subtitle="reports.subtitle" />

        <template x-if="sentCount === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="bar-chart" titleKey="reports.emptyTitle" descKey="reports.emptyDesc" />
            </div>
        </template>

        <template x-if="sentCount > 0">
            <div>
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <x-nl.kpi-card titleKey="reports.sentCampaigns" value="sentCount" icon="send" accent="brand"
                        hint="$t('reports.sentHint')" />
                    <x-nl.kpi-card titleKey="metrics.openRate" value="$rate(openRate)" icon="mail-open" accent="success"
                        hint="$t('reports.weighted')" />
                    <x-nl.kpi-card titleKey="metrics.clickRate" value="$rate(clickRate)" icon="mouse-pointer" accent="info"
                        hint="$t('reports.weighted')" />
                    <x-nl.kpi-card titleKey="metrics.unsubRate" value="$rate(unsubRate)" icon="user-minus" accent="error"
                        hint="$t('reports.weighted')" />
                </div>

                {{-- Abertura e cliques por campanha --}}
                <div class="surface-card mt-6 min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="text-base font-semibold text-heading" x-text="$t('reports.byCampaign')"></h2>
                            <p class="mt-0.5 text-xs text-muted" x-text="$t('reports.byCampaignHint')"></p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <x-nl.apex-chart :height="340" options="window.nlHelpers.campaignChartOptions(this.performance)" />
                    </div>
                </div>

                <div class="mt-6 grid gap-6 xl:grid-cols-2">
                    {{-- Cliques por link (derivados do corpo das campanhas) --}}
                    <div class="surface-card min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6">
                        <h2 class="text-base font-semibold text-heading" x-text="$t('reports.byLink')"></h2>
                        <p class="mt-0.5 text-xs text-muted" x-text="$t('reports.byLinkHint')"></p>

                        <template x-if="links.length === 0">
                            <p class="mt-6 text-sm text-muted" x-text="$t('reports.noLinks')"></p>
                        </template>
                        <template x-if="links.length > 0">
                            <ul class="mt-4 space-y-3">
                                <template x-for="link in links" :key="link.url">
                                    <li class="min-w-0">
                                        <div class="flex items-baseline justify-between gap-3">
                                            <span class="min-w-0 truncate text-sm font-medium text-heading" x-text="link.label"></span>
                                            <span class="shrink-0 text-sm font-semibold text-brand-500" x-text="$number(link.clicks)"></span>
                                        </div>
                                        <p class="truncate text-xs text-muted" x-text="link.url"></p>
                                        <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                            <div class="h-full rounded-full bg-brand-500"
                                                :style="`width: ${(link.clicks / (links[0].clicks || 1)) * 100}%`"></div>
                                        </div>
                                    </li>
                                </template>
                            </ul>
                        </template>
                    </div>

                    {{-- Melhores horários (derivados de sentAt) --}}
                    <div class="surface-card min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="min-w-0">
                                <h2 class="text-base font-semibold text-heading" x-text="$t('reports.bestHours')"></h2>
                                <p class="mt-0.5 text-xs text-muted" x-text="$t('reports.bestHoursHint')"></p>
                            </div>
                            <template x-if="bestHour">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-success-50 px-3 py-1 text-xs font-medium text-success-700 dark:bg-success-500/15 dark:text-success-500">
                                    <x-icon name="clock" :size="12" />
                                    <span x-text="$t('reports.bestHourBadge', { hour: String(bestHour.hour).padStart(2, '0') + ':00', rate: $rate(bestHour.openRate, 0) })"></span>
                                </span>
                            </template>
                        </div>
                        <div class="mt-4">
                            <x-nl.apex-chart :height="260" options="window.nlHelpers.hoursChartOptions(this.hours)" />
                        </div>
                    </div>
                </div>

                {{-- Crescimento contra cancelamento --}}
                <div class="surface-card mt-6 min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('reports.growthVsChurn')"></h2>
                    <p class="mt-0.5 text-xs text-muted" x-text="$t('reports.growthVsChurnHint')"></p>
                    <div class="mt-4">
                        <x-nl.growth-chart points="growth" mode="net" :height="320" />
                    </div>
                </div>

                {{-- Teste A/B de assunto --}}
                <div class="surface-card mt-6 min-w-0 rounded-2xl border p-5 shadow-theme-sm md:p-6">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="text-base font-semibold text-heading" x-text="$t('reports.abTitle')"></h2>
                            <p class="mt-0.5 text-xs text-muted" x-text="$t('reports.abHint')"></p>
                        </div>
                        <template x-if="abList.length > 1">
                            <select x-model.number="abIndex" :aria-label="$t('reports.abTitle')"
                                class="focus-ring rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                                <template x-for="(c, i) in abList" :key="c.id">
                                    <option :value="i" x-text="c.title"></option>
                                </template>
                            </select>
                        </template>
                    </div>
                    <template x-if="currentAb">
                        <div><x-nl.ab-test-compare campaign="currentAb" /></div>
                    </template>
                    <template x-if="!currentAb">
                        <p class="rounded-xl border border-dashed border-themed px-4 py-6 text-center text-sm text-muted"
                            x-text="$t('reports.noAb')"></p>
                    </template>
                </div>

                {{-- Tabela completa --}}
                <div class="surface-card mt-6 overflow-hidden rounded-2xl border">
                    <div class="border-b border-themed px-5 py-4">
                        <h2 class="text-base font-semibold text-heading" x-text="$t('reports.tableTitle')"></h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[820px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-themed">
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('campaigns.campaign')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('campaigns.sentAt')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('metrics.sent')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('metrics.openRate')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('metrics.clickRate')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('metrics.ctor')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('metrics.bounceRate')"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="row in performance" :key="row.campaign.id">
                                    <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                        <td class="px-5 py-3">
                                            <a :href="'{{ url('/app/campanhas') }}/' + row.campaign.id"
                                                class="block max-w-[240px] truncate font-medium text-heading hover:text-brand-500"
                                                x-text="row.campaign.title"></a>
                                        </td>
                                        <td class="px-5 py-3 text-body" x-text="row.campaign.sentAt ? $date(row.campaign.sentAt) : '—'"></td>
                                        <td class="px-5 py-3 text-body" x-text="$number(row.campaign.sent)"></td>
                                        <td class="px-5 py-3"><x-nl.rate-cell value="row.rates.openRate" /></td>
                                        <td class="px-5 py-3"><x-nl.rate-cell value="row.rates.clickRate" /></td>
                                        <td class="px-5 py-3"><x-nl.rate-cell value="row.rates.ctor" /></td>
                                        <td class="px-5 py-3"><x-nl.rate-cell value="row.rates.bounceRate" /></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function reportsPage() {
                return {
                    abIndex: 0,

                    get campaigns() {
                        return this.$store.nl.campaigns;
                    },
                    get performance() {
                        return window.nlHelpers.campaignPerformance(this.campaigns);
                    },
                    get links() {
                        return window.nlHelpers.linkClicks(this.campaigns);
                    },
                    get hours() {
                        return window.nlHelpers.bestHours(this.campaigns);
                    },
                    get growth() {
                        return window.nlHelpers.growthSeries(this.$store.nl.subscribers, 12);
                    },
                    get abList() {
                        return window.nlHelpers.abCampaigns(this.campaigns);
                    },
                    get currentAb() {
                        return this.abList[this.abIndex] ?? null;
                    },
                    get sentCount() {
                        return window.nlHelpers.publishedCampaigns(this.campaigns).length;
                    },
                    get openRate() {
                        return window.nlHelpers.averageOpenRate(this.campaigns);
                    },
                    get clickRate() {
                        return window.nlHelpers.averageClickRate(this.campaigns);
                    },
                    get unsubRate() {
                        return window.nlHelpers.averageUnsubRate(this.campaigns);
                    },
                    get bestHour() {
                        const list = this.hours;
                        if (!list.length) return null;
                        return [...list].sort((a, b) => b.openRate - a.openRate)[0];
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
