@props([
    'campaign' => 'c',
    'onDuplicate' => 'null',
    'onRemove' => 'null',
])
{{-- Uma linha da tabela de campanhas (espelha CampaignRow.tsx).
     Toda taxa aqui é derivada — nada de porcentagem gravada.
     `$campaign` é um identificador simples do escopo do chamador: dentro dos
     getters do x-data ele precisa do prefixo `this.` (o `with(scope)` só vale
     nas expressões de atributo). --}}
<tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5"
    x-data="{
        get row() { return this.{{ $campaign }} },
        get r() { return window.nlHelpers.rates(this.row) },
        get segment() { return this.$store.nl.segmentById(this.row.segmentId) },
        get late() { return window.nlHelpers.isLate(this.row) },
        get estimated() {
            return this.row.status === 'enviada'
                ? this.row.sent
                : window.nlHelpers.recipientsOf(this.row, this.$store.nl.segments, this.$store.nl.subscribers).length;
        },
        get when() {
            if (this.row.status === 'enviada' && this.row.sentAt) return this.$datetime(this.row.sentAt);
            return this.row.scheduledAt ? this.$datetime(this.row.scheduledAt) : '—';
        },
    }">
    <td class="px-5 py-4">
        <div class="min-w-0 max-w-md">
            <a :href="'{{ url('/app/campanhas') }}/' + row.id" class="block truncate font-medium text-heading hover:text-brand-500"
                x-text="row.title"></a>
            <p class="mt-0.5 truncate text-xs text-muted" x-text="row.subject"></p>
            <div class="mt-1.5 flex flex-wrap items-center gap-2">
                <x-nl.campaign-pill campaign="row" />
                <template x-if="row.subjectB">
                    <span class="inline-flex items-center gap-1 rounded-full bg-blue-light-50 px-2 py-0.5 text-[11px] font-medium text-blue-light-700 dark:bg-blue-light-500/15 dark:text-blue-light-500">
                        <x-icon name="split" :size="11" />
                        <span x-text="$t('campaigns.abBadge')"></span>
                    </span>
                </template>
            </div>
        </div>
    </td>
    <td class="px-5 py-4 text-sm">
        <span :class="late ? 'font-medium text-error-500' : 'text-body'" x-text="when"></span>
        <template x-if="late">
            <p class="mt-0.5 text-xs text-error-500" x-text="$t('campaigns.lateHint')"></p>
        </template>
    </td>
    <td class="px-5 py-4 text-sm">
        <template x-if="segment">
            <span class="inline-flex items-center gap-1.5 text-body">
                <span class="h-2 w-2 shrink-0 rounded-full" :style="`background-color: ${segment.color}`"></span>
                <span class="truncate" x-text="segment.name"></span>
            </span>
        </template>
        <template x-if="!segment">
            <span class="text-muted" x-text="$t('campaigns.allSubscribers')"></span>
        </template>
        <p class="mt-0.5 text-xs text-muted"
            x-text="row.status === 'enviada' ? $t('campaigns.sentCount', { count: estimated }) : $t('campaigns.estimated', { count: estimated })"></p>
    </td>
    <td class="px-5 py-4"><x-nl.rate-cell value="r.openRate" :bar="true" max="0.8" tone="success" /></td>
    <td class="px-5 py-4"><x-nl.rate-cell value="r.clickRate" :bar="true" max="0.4" tone="brand" /></td>
    <td class="px-5 py-4">
        <x-nl.rate-cell value="r.unsubRate" tone="error" />
        <template x-if="row.status === 'enviada'">
            <p class="mt-0.5 text-xs text-muted" x-text="$number(row.unsubscribed)"></p>
        </template>
    </td>
    <td class="px-5 py-4">
        <div class="flex items-center justify-end gap-1">
            <a :href="'{{ url('/app/campanhas') }}/' + row.id" :aria-label="$t('common.edit')" :title="$t('common.edit')"
                class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-brand-500">
                <x-icon name="edit" :size="15" />
            </a>
            <button type="button" @click="{{ $onDuplicate }}" :aria-label="$t('campaigns.duplicate')" :title="$t('campaigns.duplicate')"
                class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-brand-500">
                <x-icon name="copy" :size="15" />
            </button>
            <button type="button" @click="{{ $onRemove }}" :aria-label="$t('common.remove')" :title="$t('common.remove')"
                class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500">
                <x-icon name="trash" :size="15" />
            </button>
        </div>
    </td>
</tr>
