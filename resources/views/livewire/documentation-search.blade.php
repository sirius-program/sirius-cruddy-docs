@php
    $links = [
        ['label' => 'Installation', 'path' => route('started.installation', absolute: false)],
        ['label' => 'Generate CRUD', 'path' => route('generation.make-crud', absolute: false)],
        ['label' => 'Configuration', 'path' => route('started.installation', absolute: false).'#publish-configuration'],
        ['label' => 'AI Agent Skill', 'path' => route('started.ai-agent-skill', absolute: false)],
    ];
@endphp

<div x-data="docsSearch(@js($links), query => $wire.search(query))" x-on:keydown.window="shortcut($event)">
    <x-sirius::button variant="outline" size="sm" icon="heroicon-o-magnifying-glass"
        class="docs-search-trigger" data-sir-dialog-open="docs-search" aria-haspopup="dialog"
        aria-label="Search documentation" aria-keyshortcuts="Control+k Meta+k">
        <span>Search docs</span>
        <kbd x-text="shortcutLabel"></kbd>
    </x-sirius::button>

    <x-sirius::dialog id="docs-search" aria-label="Search documentation" size="lg"
        initial-focus="#docs-query" x-on:dialog:open="open()" x-on:dialog:close="close()">
        <x-slot:header class="min-w-0 flex-1">
            <x-sirius::input id="docs-query" type="search" placeholder="Search documentation…"
                aria-label="Search documentation" autocomplete="off" spellcheck="false" maxlength="120"
                role="combobox" aria-autocomplete="list" aria-controls="docs-results"
                x-bind:aria-expanded="items.length > 0" x-bind:aria-activedescendant="items.length ? 'docs-option-' + active : null"
                x-bind:value="query" x-on:input="change($event.target.value)"
                x-on:keydown.escape.prevent="$dispatch('dialog:hide', { id: 'docs-search' })"
                x-on:keydown.down.prevent="move(1)" x-on:keydown.up.prevent="move(-1)"
                x-on:keydown.enter.prevent="choose(items[active])">
                <x-slot:prefix><x-sirius::icon name="heroicon-o-magnifying-glass" /></x-slot:prefix>
            </x-sirius::input>
        </x-slot:header>

        <div role="status" aria-live="polite" x-bind:class="items.length ? 'sr-only' : 'docs-search-status'" x-text="status"></div>
        <template x-if="suggestion">
            <div class="text-center pb-4">
                Did you mean
                <x-sirius::button variant="ghost" size="sm" x-on:click="repeat(suggestion)">
                    <span x-text="suggestion"></span>
                </x-sirius::button>?
            </div>
        </template>

        <div x-show="!query.trim() && recent.length" class="flex items-center justify-between px-3 pb-1">
            <span class="docs-search-caption">Recent searches</span>
            <x-sirius::button size="sm" variant="ghost" x-on:click="saveHistory([])">Clear history</x-sirius::button>
        </div>
        <div id="docs-results" role="listbox" aria-label="Search results">
            <template x-for="(item, index) in items" :key="item.path || item.label">
                <div role="presentation">
                    <template x-if="!query.trim() && index === recent.length">
                        <div class="docs-search-caption px-3 py-2">Quick links</div>
                    </template>
                    <div role="option" class="docs-search-option" :id="'docs-option-' + index"
                        :aria-selected="index === active" @click="choose(item)" @pointermove="active = index">
                        <div class="min-w-0">
                            <div class="docs-search-path" x-show="item.category" x-text="item.category + ' / ' + item.page"></div>
                            <div class="font-semibold">
                                <template x-for="(part, i) in item.label.split(/[\x01\x02]/)" :key="i">
                                    <span :class="{ 'docs-match': i % 2 }" x-text="part"></span>
                                </template>
                            </div>
                            <div class="docs-search-excerpt" x-show="item.excerpt">
                                <template x-for="(part, i) in (item.excerpt || '').split(/[\x01\x02]/)" :key="i">
                                    <span :class="{ 'docs-match': i % 2 }" x-text="part"></span>
                                </template>
                            </div>
                        </div>
                        <span aria-hidden="true" class="shrink-0">
                            <template x-if="item.path"><x-sirius::icon name="heroicon-o-arrow-right" /></template>
                            <template x-if="!item.path"><x-sirius::icon name="heroicon-o-clock" /></template>
                        </span>
                    </div>
                </div>
            </template>
        </div>

        <x-slot:footer>
            <div class="docs-search-help">
                <span><kbd>↑</kbd> <kbd>↓</kbd> Navigate</span>
                <span><kbd>Enter</kbd> Open</span>
                <span><kbd>Esc</kbd> Close</span>
            </div>
        </x-slot:footer>
    </x-sirius::dialog>
</div>
