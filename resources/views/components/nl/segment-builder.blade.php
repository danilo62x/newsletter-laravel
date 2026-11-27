@props([
    'conditions' => 'editing.conditions',
])
@php($control = 'focus-ring rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body placeholder:text-muted')
@php($fields = ['plano', 'tags', 'abriu', 'inscricao', 'origem', 'status'])
@php($operators = [
    'plano' => ['igual', 'diferente'],
    'status' => ['igual', 'diferente'],
    'origem' => ['igual', 'diferente'],
    'tags' => ['contem', 'nao-contem'],
    'abriu' => ['ultimos-dias', 'nao-contem'],
    'inscricao' => ['ultimos-dias', 'antes-de', 'depois-de'],
])
{{-- Construtor de condições com CONTAGEM AO VIVO: cada mudança refiltra a lista
     de assinantes de verdade e o número no topo acompanha.
     Espelha newsletter/react components/nl/SegmentBuilder.tsx. --}}
<div class="space-y-4" x-data="{
        get conditions() { return this.{{ $conditions }} },
        get members() { return window.nlHelpers.segmentMembers(this.$store.nl.subscribers, this.conditions) },
        get preview() { return this.members.slice(0, 6) },
        operatorsFor(field) { return window.nlHelpers.SEGMENT_OPERATORS[field] || [] },
        setField(index, field) {
            if (field === this.conditions[index].field) return;
            this.conditions.splice(index, 1, window.nlHelpers.defaultCondition(field));
        },
        setOperator(index, operator) {
            this.conditions.splice(index, 1, { ...this.conditions[index], operator });
        },
        setValue(index, value) {
            this.conditions.splice(index, 1, { ...this.conditions[index], value });
        },
        removeCondition(index) { this.conditions.splice(index, 1) },
        addCondition() { this.conditions.push(window.nlHelpers.defaultCondition()) },
    }">
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-brand-50 px-4 py-3 dark:bg-brand-500/10">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-500 text-white">
                <x-icon name="users" :size="18" />
            </span>
            <div class="min-w-0">
                <p class="text-lg font-bold text-heading">
                    <span x-text="$number(members.length)"></span>
                    <span class="text-sm font-normal text-muted"
                        x-text="$t('segments.ofTotal', { total: $number($store.nl.subscribers.length) })"></span>
                </p>
                <p class="text-xs text-muted" x-text="$t('segments.liveCount')"></p>
            </div>
        </div>
        <template x-if="preview.length > 0">
            <div class="flex -space-x-2">
                <template x-for="s in preview" :key="s.id">
                    <span class="rounded-full ring-2 ring-white dark:ring-gray-dark">
                        <x-ui.avatar src="s.avatar" name="s.name" size="sm" />
                    </span>
                </template>
            </div>
        </template>
    </div>

    <div class="space-y-3">
        <template x-for="(cond, index) in conditions" :key="index">
            <div class="rounded-xl border border-themed p-3">
                <div class="grid gap-2 sm:grid-cols-[1fr_1fr_1.2fr_auto]">
                    <select :value="cond.field" @change="setField(index, $event.target.value)"
                        :aria-label="$t('segments.field')" class="{{ $control }}">
                        @foreach ($fields as $f)
                            <option value="{{ $f }}" x-text="$t('segments.fields.{{ $f }}')"></option>
                        @endforeach
                    </select>

                    <select :value="cond.operator" @change="setOperator(index, $event.target.value)"
                        :aria-label="$t('segments.operator')" class="{{ $control }}">
                        @foreach ($operators as $field => $ops)
                            @foreach ($ops as $op)
                                <option value="{{ $op }}" x-show="cond.field === '{{ $field }}'"
                                    x-text="$t('segments.operators.{{ $op }}')"></option>
                            @endforeach
                        @endforeach
                    </select>

                    <div class="min-w-0">
                        <template x-if="['plano', 'status', 'origem'].includes(cond.field)">
                            <select :value="cond.value" @change="setValue(index, $event.target.value)"
                                :aria-label="$t('segments.value')" class="{{ $control }} w-full">
                                @foreach (['gratis', 'mensal', 'anual'] as $v)
                                    <option value="{{ $v }}" x-show="cond.field === 'plano'" x-text="$t('plans.{{ $v }}.name')"></option>
                                @endforeach
                                @foreach (['ativo', 'cancelado', 'rejeitado'] as $v)
                                    <option value="{{ $v }}" x-show="cond.field === 'status'" x-text="$t('subStatuses.{{ $v }}')"></option>
                                @endforeach
                                @foreach (['site', 'importado', 'indicacao', 'evento'] as $v)
                                    <option value="{{ $v }}" x-show="cond.field === 'origem'" x-text="$t('sources.{{ $v }}')"></option>
                                @endforeach
                            </select>
                        </template>

                        <template x-if="cond.field === 'inscricao' && cond.operator !== 'ultimos-dias'">
                            <input type="date" :value="cond.value" @input="setValue(index, $event.target.value)"
                                :aria-label="$t('segments.value')" class="{{ $control }} w-full" />
                        </template>

                        <template x-if="(cond.field === 'abriu') || (cond.field === 'inscricao' && cond.operator === 'ultimos-dias')">
                            <div class="flex items-center gap-2">
                                <input type="number" min="1" :value="cond.value" @input="setValue(index, $event.target.value)"
                                    :aria-label="$t('segments.value')" class="{{ $control }} w-full" />
                                <span class="shrink-0 text-xs text-muted" x-text="$t('segments.days')"></span>
                            </div>
                        </template>

                        <template x-if="cond.field === 'tags'">
                            <input :value="cond.value" @input="setValue(index, $event.target.value)"
                                :placeholder="$t('segments.tagPlaceholder')" :aria-label="$t('segments.value')"
                                class="{{ $control }} w-full" />
                        </template>
                    </div>

                    <button type="button" @click="removeCondition(index)" :aria-label="$t('common.remove')"
                        class="flex h-10 w-10 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500">
                        <x-icon name="trash" :size="16" />
                    </button>
                </div>
                <template x-if="index < conditions.length - 1">
                    <p class="mt-2 text-[11px] font-semibold tracking-wider text-muted uppercase" x-text="$t('segments.and')"></p>
                </template>
            </div>
        </template>

        <template x-if="conditions.length === 0">
            <p class="rounded-xl border border-dashed border-themed px-4 py-6 text-center text-sm text-muted"
                x-text="$t('segments.emptyConditions')"></p>
        </template>
    </div>

    <button type="button" @click="addCondition()"
        class="inline-flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
        <x-icon name="plus" :size="16" />
        <span x-text="$t('segments.addCondition')"></span>
    </button>
</div>
