<x-docs-layout title="License" section="started.license"
    :navigation="[
        'license-text' => 'License text',
    ]"
>
    <x-header section="Getting Started" title="License" lead="Read the terms for using, modifying and distributing the software." />

    <h2 id="license-text" tabindex="-1">License text</h2>
    @foreach (preg_split('/\R\R/', trim(file_get_contents(base_path('LICENSE.md')))) as $paragraph)
        <p>{{ $paragraph }}</p>
    @endforeach

    <div class="doc-next">
        <x-sirius::link :href="route('started.ai-agent-skill')" wire:navigate>← AI Agent Skill</x-sirius::link>
        <x-sirius::link :href="route('started.changelog')" wire:navigate>Changelog →</x-sirius::link>
    </div>
</x-docs-layout>
