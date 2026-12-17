<x-docs-layout title="Introduction" section="started.introduction"
    :navigation="[
        'available-today' => 'Available today',
        'search' => 'Search the guides',
        'planned-workflow' => 'Interactive resource workflow',
        'read-next' => 'Read next'
    ]"
>
    <x-header
        section="Getting Started"
        title="Introduction"
        lead="Get to know the core concepts behind Sirius Cruddy."
    />

    <p>Sirius Cruddy turns an Eloquent model and its database table into a working Livewire resource. You choose the fields and operations. This package generates editable Laravel code with Sirius UI components.</p>
    <x-sirius::message variant="info">Run <code>php artisan make:crud</code> to configure a resource and review its files and routes. Choose Generate to write the reviewed scaffolds.</x-sirius::message>

    <h2 id="available-today" tabindex="-1">Available today</h2>
    <ul>
        <li><code>php artisan make:crud --check</code> checks dependencies, configured paths, and the default database connection.</li>
        <li>Publishable configuration for discovery paths, stub overrides, and route defaults.</li>
        <li>Named routes, policy checks and Pest tests for the operations you select.</li>
    </ul>

    <h2 id="search" tabindex="-1">Search the guides</h2>
    <p>Choose the magnifying glass or press <kbd>Ctrl + K</kbd> on Windows and Linux or <kbd>⌘ + K</kbd> on macOS. Type at least two characters. Try a section title, a command such as <code>make:crud</code>, a flag such as <code>--import</code>, or a class or trait name.</p>
    <p>Use the arrow keys to move through matches, Enter to open a section and Escape to close search. Select a spelling suggestion to run a new search. The last five searches you opened stay in this browser. Choose <strong>Clear history</strong> in the empty search dialog to remove them.</p>

    <h2 id="planned-workflow" tabindex="-1">Interactive resource workflow</h2>
    <p>Select an existing model, customize its resource and fields, choose a layout, and review the output. The wizard always includes Index and detail. Select the mutations to plan. Soft-deleting models also offer Restore and Permanent Delete. From review, edit a section, restart, or cancel.</p>
    <p>Generated output includes focused actions, Livewire classes, Blade views, named routes, and Pest tests. You can publish and customize the CRUD stubs now. Export a reviewed configuration to JSON and import it for noninteractive generation.</p>

    <h2 id="read-next" tabindex="-1">Read next</h2>
    <p>Already installed Cruddy? Follow the <x-sirius::link :href="route('preparation.quick-start')" wire:navigate>Book quick start</x-sirius::link> to generate your first resource.</p>
    <div class="doc-next">
        <x-sirius::link :href="route('started.installation')" wire:navigate>Set up the development package →</x-sirius::link>
        <x-sirius::link :href="route('started.architecture')" wire:navigate>Understand the architecture →</x-sirius::link>
    </div>
</x-docs-layout>
