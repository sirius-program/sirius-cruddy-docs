<x-docs-layout title="Files and routes" section="generation.files-and-routes"
    :navigation="[
        'output' => 'Inspect the output',
        'routes' => 'Check routes and breadcrumbs',
        'repeat' => 'Regenerate safely',
    ]"
>
    <x-header section="Generation" title="Files and routes" lead="Find the generated files and understand what happens when you run the command again." />

    <h2 id="output" tabindex="-1">Inspect the output</h2>
    <div class="cruddy-guide-table">
        <table>
            <thead><tr><th>Location</th><th>Responsibility</th></tr></thead>
            <tbody>
                <tr><td><code>app/Livewire/Book</code></td><td>Index, table and any separate pages</td></tr>
                <tr><td><code>resources/views/livewire/book</code></td><td>Blade screens and controls</td></tr>
                <tr><td><code>app/Actions/Book</code></td><td>Authorized write operations</td></tr>
                <tr><td><code>app/Validation</code></td><td>Resource validation</td></tr>
                <tr><td><code>app/Traits</code> and <code>app/Enums</code></td><td>Defaults shared across resources</td></tr>
                <tr><td><code>tests/Feature/Crud</code></td><td>Generated Pest tests</td></tr>
            </tbody>
        </table>
    </div>

    <h2 id="routes" tabindex="-1">Check routes and breadcrumbs</h2>
    <x-docs-code language="Shell" source="php artisan route:list" />
    <p>Compare the registered GET routes with the preview. Pages have separate detail and enabled form routes. Dialogs use a single Index route. Livewire handles changes through the generated actions.</p>
    <p>This package manages one marked block per resource in the configured web route file. If Diglactic is installed and a breadcrumb target is selected, it manages a matching block there. Keep custom registrations outside these blocks.</p>

    <h2 id="repeat" tabindex="-1">Regenerate safely</h2>
    <p>Commit or back up your work before regenerating. This package leaves identical files alone and asks about each changed resource file. Declining one overwrite cancels the write. Shared traits and enums are preserved.</p>
    <p>After a layout or operation change, check for old standalone files outside the new plan. Remove obsolete files only after reviewing references and tests. If a managed block has changed, compare it with version control and restore its generated content before retrying.</p>

    <div class="doc-next">
        <x-sirius::link :href="route('generation.saved-configurations')" wire:navigate>← Import and export</x-sirius::link>
        <x-sirius::link :href="route('customization.actions-and-policies')" wire:navigate>Actions and policies →</x-sirius::link>
    </div>
</x-docs-layout>
