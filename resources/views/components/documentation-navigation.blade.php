@props(['section'])
<x-sirius::menu label="Documentation" data-docs-navigation>
    @foreach (\App\Documentation::GROUPS as $key => $group)
        <x-sirius::menu.category :title="$group['label']" class="builder-docs-nav-section">
            @foreach ($group['pages'] as $slug => $page)
                @php($name = $key.'.'.$slug)
                <x-sirius::menu.item :icon="$page['icon']" :link="route($name)" wire:navigate :active="$section === $name">
                    {{ $page['title'] }}
                </x-sirius::menu.item>
            @endforeach
        </x-sirius::menu.category>
    @endforeach
    <x-sirius::menu.category title="Live demos" class="builder-docs-nav-section">
        <x-sirius::menu.item icon="heroicon-s-document-duplicate" :link="route('demo.pages.index')" wire:navigate :active="$section === 'demo.pages'">Pages demo</x-sirius::menu.item>
        <x-sirius::menu.item icon="heroicon-s-window" :link="route('demo.dialogs.index')" wire:navigate :active="$section === 'demo.dialogs'">Dialogs demo</x-sirius::menu.item>
    </x-sirius::menu.category>
    <x-sirius::menu.category title="Resources" class="builder-docs-nav-section">
        <x-sirius::menu.item icon="heroicon-o-code-bracket" link="https://github.com/sirius-program/sirius-laravel-builder" target="_blank">Source repository</x-sirius::menu.item>
        <x-sirius::menu.item icon="heroicon-o-sparkles" link="https://github.com/sirius-program/sirius-ui" target="_blank">Sirius UI</x-sirius::menu.item>
    </x-sirius::menu.category>
</x-sirius::menu>
