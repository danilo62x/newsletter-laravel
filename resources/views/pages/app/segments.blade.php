@php($colors = ['#465fff', '#12b76a', '#f79009', '#0ba5ec', '#f04438', '#7592ff'])
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="segmentsPage()">
        <x-app.page-header title="segments.title" subtitle="segments.subtitle">
            <x-slot:action>
                <button type="button" @click="startNew()"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" />
                    <span x-text="$t('segments.new')">Novo segmento</span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <template x-if="$store.nl.segments.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="filter" titleKey="segments.emptyTitle" descKey="segments.emptyDesc">
                    <x-slot:action>
                        <button type="button" @click="startNew()"
                            class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="plus" :size="16" />
                            <span x-text="$t('segments.new')"></span>
                        </button>
                    </x-slot:action>
                </x-ui.empty-state>
            </div>
        </template>

        <template x-if="$store.nl.segments.length > 0">
            <div class="grid gap-6 lg:grid-cols-2">
                <template x-for="segment in $store.nl.segments" :key="segment.id">
                    <div class="surface-card rounded-2xl border p-5 shadow-theme-sm md:p-6">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-start gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-white"
                                    :style="`background-color: ${segment.color}`">
                                    <x-icon name="filter" :size="20" />
                                </span>
                                <div class="min-w-0">
                                    <h2 class="truncate text-base font-semibold text-heading" x-text="segment.name"></h2>
                                    <p class="mt-0.5 text-xs text-muted"
                                        x-text="$t('segments.conditionCount', { count: segment.conditions.length })"></p>
                                </div>
                            </div>
                            <div class="flex shrink-0 items-center gap-1">
                                <button type="button" @click="startEdit(segment)" :aria-label="$t('common.edit')"
                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-brand-500">
                                    <x-icon name="edit" :size="15" />
                                </button>
                                <button type="button" @click="toRemove = segment.id" :aria-label="$t('common.remove')"
                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500">
                                    <x-icon name="trash" :size="15" />
                                </button>
                            </div>
                        </div>

                        <div class="mt-5 flex items-end justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-title-sm font-bold text-heading" x-text="$number(membersOf(segment).length)"></p>
                                <p class="text-xs text-muted" x-text="$t('segments.people', { share: shareOf(segment) })"></p>
                            </div>
                            <div class="flex -space-x-2">
                                <template x-for="s in membersOf(segment).slice(0, 5)" :key="s.id">
                                    <span class="rounded-full ring-2 ring-white dark:ring-gray-dark">
                                        <x-ui.avatar src="s.avatar" name="s.name" size="xs" />
                                    </span>
                                </template>
                            </div>
                        </div>

                        <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                            <div class="h-full rounded-full" :style="`width: ${shareOf(segment)}%; background-color: ${segment.color}`"></div>
                        </div>

                        <ul class="mt-4 space-y-1.5">
                            <template x-for="(c, i) in segment.conditions" :key="i">
                                <li class="flex items-center gap-2 text-xs text-muted">
                                    <x-icon name="corner-down-right" :size="13" class="text-gray-400" />
                                    <span class="truncate">
                                        <span x-text="$t('segments.fields.' + c.field) + ' · ' + $t('segments.operators.' + c.operator) + ' · '"></span>
                                        <span class="font-medium text-body" x-text="c.value"></span>
                                    </span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </template>
            </div>
        </template>

        {{-- Modal de edição, com contagem ao vivo --}}
        <x-ui.modal open="editing !== null" close="editing = null"
            title="editing && editing.id === null ? $t('segments.new') : $t('segments.edit')"
            subtitle="$t('segments.modalSubtitle')" size="xl">
            <template x-if="editing">
                <div class="space-y-5">
                    <div class="grid gap-4 sm:grid-cols-[1fr_auto]">
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('segments.name')"></span>
                            <input x-model="editing.name" :placeholder="$t('segments.namePlaceholder')"
                                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted" />
                        </label>
                        <div>
                            <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('segments.color')"></span>
                            <div class="flex gap-2">
                                @foreach ($colors as $color)
                                    <button type="button" @click="editing.color = '{{ $color }}'" aria-label="{{ $color }}"
                                        class="h-9 w-9 rounded-lg border-2 transition"
                                        :class="editing.color === '{{ $color }}' ? 'border-heading' : 'border-transparent'"
                                        style="background-color: {{ $color }}"></button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <x-nl.segment-builder conditions="editing.conditions" />
                </div>
            </template>
            <x-slot:footer>
                <button type="button" @click="editing = null"
                    class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                    x-text="$t('common.cancel')"></button>
                <button type="button" @click="save()"
                    class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('common.save')"></button>
            </x-slot:footer>
        </x-ui.modal>

        <x-ui.modal open="toRemove !== null" close="toRemove = null" title="$t('segments.removeTitle')" size="sm">
            <p class="text-sm text-muted" x-text="$t('segments.removeDesc')"></p>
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
            function segmentsPage() {
                return {
                    editing: null,
                    toRemove: null,

                    get active() {
                        return window.nlHelpers.activeSubscribers(this.$store.nl.subscribers);
                    },
                    membersOf(segment) {
                        return window.nlHelpers.segmentMembers(this.active, segment.conditions);
                    },
                    shareOf(segment) {
                        const total = this.active.length;
                        return total ? Math.round((this.membersOf(segment).length / total) * 100) : 0;
                    },
                    startNew() {
                        this.editing = {
                            id: null,
                            name: '',
                            color: window.nlHelpers.SEGMENT_COLORS[0],
                            conditions: [window.nlHelpers.defaultCondition()],
                        };
                    },
                    startEdit(segment) {
                        this.editing = {
                            id: segment.id,
                            name: segment.name,
                            color: segment.color,
                            conditions: JSON.parse(JSON.stringify(segment.conditions)),
                        };
                    },
                    save() {
                        if (!this.editing) return;
                        const name = this.editing.name.trim() || this.$t('segments.untitled');
                        const payload = { name, color: this.editing.color, conditions: this.editing.conditions };
                        if (this.editing.id === null) {
                            this.$store.nl.addSegment(payload);
                            this.$store.ui.notifySuccess(this.$t('segments.created'));
                        } else {
                            this.$store.nl.updateSegment(this.editing.id, payload);
                            this.$store.ui.notifySuccess(this.$t('segments.updated'));
                        }
                        this.editing = null;
                    },
                    confirmRemove() {
                        if (this.toRemove !== null) this.$store.nl.removeSegment(this.toRemove);
                        this.toRemove = null;
                        this.$store.ui.notifySuccess(this.$t('segments.removed'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
