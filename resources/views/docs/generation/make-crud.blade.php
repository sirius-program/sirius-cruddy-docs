<x-docs-layout title="CRUD wizard" section="generation.make-crud"
    :navigation="[
        'start' => 'Start a preview',
        'choose' => 'Choose the inputs',
        'access' => 'Configure access',
        'review' => 'Read the review',
    ]"
>
    <x-header section="Generation" title="CRUD wizard" lead="Choose a model, configure fields and review every planned change before writing files." />

    <h2 id="start" tabindex="-1">Start a preview</h2>
    <x-docs-code language="Shell" source="php artisan make:crud --dry-run" />
    <p>Use the searchable model list or start with <code>--model=Book</code>. Confirm the resource name and table. Running without <code>--dry-run</code> allows the final Generate choice to write files.</p>

    <h2 id="choose" tabindex="-1">Choose the inputs</h2>
    <p>For each column, decide whether to include it. Set the label, field type and control. Review the shared rules and any differences between Create and Update. See <x-sirius::link :href="route('generation.fields')" wire:navigate>Fields and validation</x-sirius::link> for examples.</p>
    <div class="builder-guide-table">
        <table>
            <thead><tr><th>Layout</th><th>Index and detail</th><th>Create and Edit</th></tr></thead>
            <tbody>
                <tr><td>Pages</td><td>Separate URLs you can bookmark</td><td>Separate routes for enabled forms</td></tr>
                <tr><td>Dialogs</td><td>Details open on the Index</td><td>Forms open over the current table</td></tr>
            </tbody>
        </table>
    </div>
    <p>Select write operations. Index and detail are always included. Leave all writes unchecked for a read-only resource. Soft-deleting models also offer Restore and Permanent Delete.</p>

    <h2 id="access" tabindex="-1">Configure access</h2>
    <p>Confirm the URL and route name prefixes, authentication, policy and browser test options. If Diglactic has multiple existing breadcrumb files, choose the file that should receive the new trails.</p>

    <h2 id="review" tabindex="-1">Read the review</h2>
    <p>Check the model, selected fields, validation, route names, policy, files and warnings. Use <strong>Edit a section</strong> to correct a decision, <strong>Restart</strong> to choose another model or <strong>Cancel</strong> to leave without applying changes.</p>
    <p>Choose <strong>Generate</strong> to finish the preview. When ready, start the wizard again without the preview flag. Add <code>--export</code> to keep the configuration.</p>
    <x-docs-code language="Shell" source="php artisan make:crud --model=Book --export=crud/book.json" />

    <div class="doc-next">
        <x-sirius::link :href="route('preparation.database-inspection')" wire:navigate>← Database inspection</x-sirius::link>
        <x-sirius::link :href="route('generation.fields')" wire:navigate>Fields and validation →</x-sirius::link>
    </div>
</x-docs-layout>
