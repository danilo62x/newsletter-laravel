{{-- Editor do corpo da edição: tipo, conteúdo e ordem de cada bloco.
     Espelha newsletter/react components/nl/BlockEditor.tsx. Opera direto no
     rascunho do store `editor` (chave nl-editor). --}}
@php($control = 'focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body placeholder:text-muted')
@php($types = [
    ['type' => 'paragraph', 'icon' => 'file-text'],
    ['type' => 'heading', 'icon' => 'type'],
    ['type' => 'quote', 'icon' => 'quote'],
    ['type' => 'list', 'icon' => 'list'],
    ['type' => 'image', 'icon' => 'image'],
    ['type' => 'link', 'icon' => 'link'],
    ['type' => 'divider', 'icon' => 'divider'],
    ['type' => 'button', 'icon' => 'mouse-pointer'],
])
@php($seeds = ['edicao-capa', 'edicao-pauta', 'edicao-arquivo', 'edicao-numeros-abertos', 'edicao-bastidor'])
<div class="space-y-4" x-data="{
        get blocks() { return this.$store.editor.draft.blocks },
        changeType(index, type) { this.$store.editor.setBlock(index, window.nlHelpers.emptyBlock(type)) },
        /* x-model escreve direto no rascunho reativo (o cursor não pula);
           touch() só marca o rascunho como sujo e persiste. */
        touch() { this.$store.editor.dirty = true; this.$store.editor.persist() },
        patchBlock(index, patch) { this.$store.editor.setBlock(index, { ...this.blocks[index], ...patch }) },
        removeItem(index, j) {
            this.patchBlock(index, { items: (this.blocks[index].items || []).filter((_, k) => k !== j) });
        },
        addItem(index) {
            this.patchBlock(index, { items: [...(this.blocks[index].items || []), ''] });
        },
    }">
    <template x-for="(block, index) in blocks" :key="index">
        <div class="rounded-xl border border-themed p-4">
            <div class="mb-3 flex items-center justify-between gap-2">
                <select :value="block.type" @change="changeType(index, $event.target.value)" :aria-label="$t('editor.blockType')"
                    class="focus-ring h-8 rounded-lg border border-themed bg-transparent px-2 text-xs font-medium text-body">
                    @foreach ($types as $tp)
                        <option value="{{ $tp['type'] }}" x-text="$t('editor.blocks.{{ $tp['type'] }}')"></option>
                    @endforeach
                </select>
                <div class="flex items-center gap-1">
                    <button type="button" @click="$store.editor.moveBlock(index, -1)" :disabled="index === 0"
                        :aria-label="$t('editor.moveUp')"
                        class="flex h-8 w-8 items-center justify-center rounded-lg text-muted transition hover:text-heading disabled:opacity-30">
                        <x-icon name="arrow-up" :size="15" />
                    </button>
                    <button type="button" @click="$store.editor.moveBlock(index, 1)" :disabled="index === blocks.length - 1"
                        :aria-label="$t('editor.moveDown')"
                        class="flex h-8 w-8 items-center justify-center rounded-lg text-muted transition hover:text-heading disabled:opacity-30">
                        <x-icon name="arrow-down" :size="15" />
                    </button>
                    <button type="button" @click="$store.editor.removeBlock(index)" :aria-label="$t('common.remove')"
                        class="flex h-8 w-8 items-center justify-center rounded-lg text-muted transition hover:text-error-500">
                        <x-icon name="trash" :size="15" />
                    </button>
                </div>
            </div>

            <template x-if="block.type === 'list'">
                <div class="space-y-2">
                    <template x-for="(item, j) in (block.items || [])" :key="j">
                        <div class="flex gap-2">
                            <input x-model="blocks[index].items[j]" @input="touch()"
                                :placeholder="$t('editor.listItem')" class="{{ $control }}" />
                            <button type="button" @click="removeItem(index, j)" :aria-label="$t('common.remove')"
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-themed text-muted transition hover:text-error-500">
                                <x-icon name="x" :size="15" />
                            </button>
                        </div>
                    </template>
                    <button type="button" @click="addItem(index)"
                        class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body">
                        <x-icon name="plus" :size="13" />
                        <span x-text="$t('editor.addListItem')"></span>
                    </button>
                </div>
            </template>

            <template x-if="block.type === 'image'">
                <div class="grid gap-3 sm:grid-cols-[140px_1fr]">
                    <img :src="window.nlHelpers.nlImage(block.seed || 'edicao-capa', 280, 180)" alt=""
                        class="h-24 w-full rounded-lg object-cover sm:h-full" />
                    <div class="min-w-0 space-y-2">
                        <select :value="block.seed || 'edicao-capa'" @change="patchBlock(index, { seed: $event.target.value })"
                            :aria-label="$t('editor.imageSeed')" class="{{ $control }}">
                            @foreach ($seeds as $seed)
                                <option value="{{ $seed }}" x-text="$t('editor.seeds.{{ $seed }}')"></option>
                            @endforeach
                        </select>
                        <input x-model="blocks[index].text" @input="touch()"
                            :placeholder="$t('editor.placeholders.image')" class="{{ $control }}" />
                    </div>
                </div>
            </template>

            <template x-if="block.type === 'link'">
                <div class="space-y-2">
                    <input x-model="blocks[index].label" @input="touch()"
                        :placeholder="$t('editor.placeholders.linkLabel')" class="{{ $control }} font-medium" />
                    <input x-model="blocks[index].href" @input="touch()"
                        placeholder="https://" class="{{ $control }}" />
                    <input x-model="blocks[index].text" @input="touch()"
                        :placeholder="$t('editor.placeholders.linkText')" class="{{ $control }}" />
                </div>
            </template>

            <template x-if="block.type === 'button'">
                <div class="space-y-2">
                    <input x-model="blocks[index].label" @input="touch()"
                        :placeholder="$t('editor.placeholders.buttonLabel')" class="{{ $control }} font-medium" />
                    <input x-model="blocks[index].href" @input="touch()"
                        placeholder="/assinar" class="{{ $control }}" />
                </div>
            </template>

            <template x-if="block.type === 'divider'">
                <p class="rounded-lg border border-dashed border-themed px-3 py-4 text-center text-xs text-muted"
                    x-text="$t('editor.dividerHint')"></p>
            </template>

            <template x-if="block.type === 'heading'">
                <input x-model="blocks[index].text" @input="touch()"
                    :placeholder="$t('editor.placeholders.heading')" class="{{ $control }} font-semibold" />
            </template>

            <template x-if="block.type === 'paragraph' || block.type === 'quote'">
                <textarea x-model="blocks[index].text" @input="touch()"
                    :rows="block.type === 'quote' ? 3 : 4"
                    :placeholder="$t('editor.placeholders.' + block.type)" class="{{ $control }}"></textarea>
            </template>
        </div>
    </template>

    <div class="flex flex-wrap gap-2 border-t border-themed pt-4">
        <span class="self-center text-xs tracking-wider text-muted uppercase" x-text="$t('editor.addBlock')"></span>
        @foreach ($types as $tp)
            <button type="button" @click="$store.editor.addBlock(window.nlHelpers.emptyBlock('{{ $tp['type'] }}'))"
                class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                <x-icon name="{{ $tp['icon'] }}" :size="14" />
                <span x-text="$t('editor.blocks.{{ $tp['type'] }}')"></span>
            </button>
        @endforeach
    </div>
</div>
