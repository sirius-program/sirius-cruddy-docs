@inject('changelog', 'App\Support\Changelog')

<x-docs-layout title="Changelog" section="started.changelog"
    :navigation="[
        'release-notes' => 'Release notes',
    ]"
>
    <x-header section="Getting Started" title="Changelog" lead="Follow changes to the generator and to this documentation site separately." />

    <h2 id="release-notes" tabindex="-1">Release notes</h2>
    <x-sirius::tabs id="builder-changelog" label="Changelog sources" :items="['package' => 'Builder package', 'documentation' => 'Documentation']">
        <x-slot:panel-package>
            <div data-changelog="package">
                {{ $changelog->builder() ?? 'Package release notes are currently unavailable.' }}
            </div>
        </x-slot:panel-package>
        <x-slot:panel-documentation>
            <div data-changelog="documentation">
                {{ $changelog->documentation() ?? 'Documentation updates are currently unavailable.' }}
            </div>
        </x-slot:panel-documentation>
    </x-sirius::tabs>

    <div class="doc-next">
        <x-sirius::link :href="route('started.license')" wire:navigate>← License</x-sirius::link>
        <x-sirius::link :href="route('preparation.quick-start')" wire:navigate>Quick start →</x-sirius::link>
    </div>
</x-docs-layout>
