@props([
    'open' => 'importOpen',
    'close' => 'importOpen = false',
])
@php($select = 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body')
{{-- Importação de CSV DE VERDADE (espelha ImportCsvDialog.tsx): o arquivo é lido
     com FileReader no navegador, as colunas são mapeadas à mão e o resumo mostra
     o que entraria antes de confirmar. Nada sobe para lugar nenhum. --}}
<div x-data="{
        NONE: '-1',
        parsed: null,
        nameCol: '-1',
        emailCol: '-1',
        tagsCol: '-1',
        done: null,
        reset() {
            this.parsed = null;
            this.nameCol = '-1';
            this.emailCol = '-1';
            this.tagsCol = '-1';
            this.done = null;
            if (this.$refs.file) this.$refs.file.value = '';
        },
        handleClose() { this.reset(); this.{{ $close }} },
        handleFile(file) {
            const reader = new FileReader();
            reader.onload = () => {
                const result = window.nlHelpers.parseCsv(String(reader.result ?? ''), file.name);
                if (result.headers.length === 0) {
                    this.$store.ui.notifyError(this.$t('import.emptyFile'));
                    return;
                }
                this.parsed = result;
                const guess = (patterns) => {
                    const i = result.headers.findIndex((h) => patterns.test(h.toLowerCase()));
                    return i >= 0 ? String(i) : this.NONE;
                };
                this.emailCol = guess(/e-?mail|correo/);
                this.nameCol = guess(/nome|name|nombre/);
                this.tagsCol = guess(/tag|etiqueta|grupo/);
            };
            reader.onerror = () => this.$store.ui.notifyError(this.$t('import.readError'));
            reader.readAsText(file, 'utf-8');
        },
        get mapped() {
            if (!this.parsed || this.emailCol === this.NONE) return [];
            return this.parsed.rows.map((row) => ({
                name: this.nameCol === this.NONE ? '' : (row[Number(this.nameCol)] ?? ''),
                email: (row[Number(this.emailCol)] ?? '').toLowerCase(),
                tags: this.tagsCol === this.NONE
                    ? []
                    : (row[Number(this.tagsCol)] ?? '').split(/[;|]/).map((s) => s.trim()).filter(Boolean),
            }));
        },
        /** Resumo do que aconteceria — calculado antes de gravar qualquer coisa. */
        get preview() {
            const existing = new Set(this.$store.nl.subscribers.map((s) => s.email.toLowerCase()));
            const seen = new Set();
            let valid = 0, duplicated = 0, invalid = 0;
            for (const row of this.mapped) {
                if (!window.nlHelpers.EMAIL_RE.test(row.email)) invalid++;
                else if (existing.has(row.email) || seen.has(row.email)) duplicated++;
                else { seen.add(row.email); valid++; }
            }
            return { valid, duplicated, invalid, total: this.mapped.length };
        },
        confirm() {
            const summary = this.$store.nl.importSubscribers(this.mapped);
            this.done = summary;
            this.$store.ui.notifySuccess(this.$t('import.successToast', { count: summary.imported }));
        },
        emailOk(email) { return window.nlHelpers.EMAIL_RE.test(email) },
    }">
    <x-ui.modal open="{{ $open }}" close="handleClose()" title="$t('import.title')" subtitle="$t('import.subtitle')" size="lg">
        <template x-if="done">
            <div class="py-4 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-success-50 text-success-600 dark:bg-success-500/15">
                    <x-icon name="check-circle" :size="28" />
                </span>
                <h3 class="mt-4 text-lg font-semibold text-heading" x-text="$t('import.doneTitle')"></h3>
                <p class="mt-1 text-sm text-muted"
                    x-text="$t('import.doneDesc', { imported: done.imported, duplicated: done.duplicated, invalid: done.invalid })"></p>
            </div>
        </template>

        <template x-if="!done && !parsed">
            <div>
                <label for="csv-file"
                    class="flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-themed px-6 py-10 text-center transition hover:border-brand-300 hover:bg-brand-50/40 dark:hover:bg-brand-500/5">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="upload" :size="26" />
                    </span>
                    <span class="mt-4 text-sm font-medium text-heading" x-text="$t('import.pick')"></span>
                    <span class="mt-1 text-xs text-muted" x-text="$t('import.pickHint')"></span>
                </label>
                <input id="csv-file" x-ref="file" type="file" accept=".csv,text/csv" class="sr-only"
                    @change="$event.target.files?.[0] && handleFile($event.target.files[0])" />
                <div class="mt-4 rounded-lg border border-themed bg-gray-50/60 p-3 text-xs text-muted dark:bg-gray-900/40">
                    <p class="font-medium text-body" x-text="$t('import.exampleTitle')"></p>
                    <pre class="mt-1 overflow-x-auto font-mono">nome,email,tags
Ana Lima,ana@exemplo.com,produto|sp</pre>
                </div>
            </div>
        </template>

        <template x-if="!done && parsed">
            <div class="space-y-5">
                <div class="flex items-center gap-2 rounded-lg border border-themed px-3 py-2">
                    <x-icon name="file-text" :size="16" class="text-muted" />
                    <span class="min-w-0 flex-1 truncate text-sm text-body" x-text="parsed.fileName"></span>
                    <span class="shrink-0 text-xs text-muted" x-text="$t('import.rows', { count: parsed.rows.length })"></span>
                    <button type="button" @click="reset()" class="shrink-0 text-xs font-medium text-brand-500 hover:text-brand-600"
                        x-text="$t('import.changeFile')"></button>
                </div>

                <div class="grid gap-3 sm:grid-cols-3">
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-medium text-heading">
                            <span x-text="$t('import.mapEmail')"></span> <span class="text-error-500">*</span>
                        </span>
                        <select x-model="emailCol" class="{{ $select }}">
                            <option value="-1" x-text="$t('import.ignore')"></option>
                            <template x-for="(h, i) in parsed.headers" :key="i">
                                <option :value="String(i)" x-text="h || $t('import.column', { number: i + 1 })"></option>
                            </template>
                        </select>
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('import.mapName')"></span>
                        <select x-model="nameCol" class="{{ $select }}">
                            <option value="-1" x-text="$t('import.ignore')"></option>
                            <template x-for="(h, i) in parsed.headers" :key="i">
                                <option :value="String(i)" x-text="h || $t('import.column', { number: i + 1 })"></option>
                            </template>
                        </select>
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('import.mapTags')"></span>
                        <select x-model="tagsCol" class="{{ $select }}">
                            <option value="-1" x-text="$t('import.ignore')"></option>
                            <template x-for="(h, i) in parsed.headers" :key="i">
                                <option :value="String(i)" x-text="h || $t('import.column', { number: i + 1 })"></option>
                            </template>
                        </select>
                    </label>
                </div>

                <template x-if="emailCol === NONE">
                    <p class="rounded-lg bg-warning-50 px-4 py-3 text-sm text-warning-700 dark:bg-warning-500/15 dark:text-warning-500"
                        x-text="$t('import.needEmail')"></p>
                </template>

                <template x-if="emailCol !== NONE">
                    <div class="space-y-5">
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="rounded-xl border border-success-200 bg-success-50/60 p-3 dark:border-success-500/30 dark:bg-success-500/10">
                                <p class="text-xs text-muted" x-text="$t('import.willImport')"></p>
                                <p class="mt-1 text-xl font-bold text-success-700 dark:text-success-500" x-text="preview.valid"></p>
                            </div>
                            <div class="rounded-xl border border-themed p-3">
                                <p class="text-xs text-muted" x-text="$t('import.duplicated')"></p>
                                <p class="mt-1 text-xl font-bold text-heading" x-text="preview.duplicated"></p>
                            </div>
                            <div class="rounded-xl border border-themed p-3">
                                <p class="text-xs text-muted" x-text="$t('import.invalid')"></p>
                                <p class="mt-1 text-xl font-bold text-heading" x-text="preview.invalid"></p>
                            </div>
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-themed">
                            <table class="w-full min-w-[420px] text-left text-sm">
                                <thead>
                                    <tr class="border-b border-themed">
                                        <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('subscribers.name')"></th>
                                        <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('subscribers.email')"></th>
                                        <th class="px-4 py-2.5 font-medium text-muted" x-text="$t('subscribers.tags')"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(row, i) in mapped.slice(0, 5)" :key="i">
                                        <tr class="border-b border-themed last:border-0">
                                            <td class="px-4 py-2.5 text-body" x-text="row.name || '—'"></td>
                                            <td class="px-4 py-2.5">
                                                <span :class="emailOk(row.email) ? 'text-body' : 'text-error-500'" x-text="row.email || '—'"></span>
                                            </td>
                                            <td class="px-4 py-2.5 text-muted" x-text="row.tags.join(', ') || '—'"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <template x-if="mapped.length > 5">
                            <p class="text-xs text-muted" x-text="$t('import.andMore', { count: mapped.length - 5 })"></p>
                        </template>
                    </div>
                </template>
            </div>
        </template>

        <x-slot:footer>
            <template x-if="done">
                <button type="button" @click="handleClose()"
                    class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('common.close')"></button>
            </template>
            <template x-if="!done">
                <span class="flex items-center gap-2">
                    <button type="button" @click="handleClose()"
                        class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                        x-text="$t('common.cancel')"></button>
                    <button type="button" @click="confirm()" :disabled="preview.valid === 0"
                        class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-40"
                        x-text="$t('import.confirm', { count: preview.valid })"></button>
                </span>
            </template>
        </x-slot:footer>
    </x-ui.modal>
</div>
