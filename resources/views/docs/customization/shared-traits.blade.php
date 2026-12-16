<x-docs-layout title="Shared traits" section="customization.shared-traits"
    :navigation="[
        'scope' => 'Choose the scope',
        'contracts' => 'Provide settings',
        'override' => 'Override a single method',
    ]"
>
    <x-header section="Customization" title="Shared traits" lead="Change one screen locally or share a default across all generated resources." />

    <h2 id="scope" tabindex="-1">Choose the scope</h2>
    <p>This package creates missing shared files once under <code>app/Traits</code>. Later runs keep your copies. Editing a trait affects every component that imports it. A method on a component takes precedence over the matching trait method.</p>
    <div class="cruddy-guide-table">
        <table>
            <thead><tr><th>Trait</th><th>Responsibility</th></tr></thead>
            <tbody>
                <tr><td>DefaultShowAction</td><td>Detail key, open, close and computed details</td></tr>
                <tr><td>DefaultForm</td><td>Form state, validation and submission</td></tr>
                <tr><td>DefaultCreateAction and DefaultUpdateAction</td><td>Open and save the selected form</td></tr>
                <tr><td>DefaultDeleteAction, DefaultRestoreAction and DefaultForceDeleteAction</td><td>Row operations through HandlesRowActions</td></tr>
                <tr><td>DefaultBulkActions</td><td>Available operations, message and submission</td></tr>
                <tr><td>DefaultTableColumns and DefaultTableFilters</td><td>Table presentation and filters</td></tr>
                <tr><td>DisplaysFields</td><td>Formatting values for display</td></tr>
            </tbody>
        </table>
    </div>

    <h2 id="contracts" tabindex="-1">Provide settings</h2>
    <p>Implement the abstract methods required by each trait in the consuming class. For tables, check <code>modelClass()</code>, <code>fields()</code> and <code>rowActsView()</code>. Bulk actions also require <code>bulkActsView()</code>, <code>bulkActClass()</code>, <code>allowedBulkOperations()</code> and <code>enforcesPolicy()</code>.</p>
    <p>Optional settings have defaults. For example, <code>confirmations()</code> returns an empty array unless the resource needs confirmation fields. Override only the settings your resource changes.</p>

    <h2 id="override" tabindex="-1">Override a single method</h2>
    <p>In the Dialogs <code>IndexPage</code>, replace the existing show trait import with this adaptation. The alias keeps the scoped lookup, policy checks and visibility rules. Only the order changes.</p>
    @php
        $example = <<<'EXAMPLE'
            use \App\Traits\DefaultShowAction {
                details as protected defaultDetails;
            }

            #[\Livewire\Attributes\Computed]
            public function details(): array
            {
                return array_reverse($this->defaultDetails());
            }
            EXAMPLE;
    @endphp
    <x-docs-code language="PHP" :source="$example" />
    <p>In a Pages <code>ShowPage</code>, preserve the existing private adaptations for opening and closing dialogs. To update shared defaults after a package upgrade, compare the published stubs with the application traits and merge your changes.</p>

    <div class="doc-next">
        <x-sirius::link :href="route('customization.layouts-and-tables')" wire:navigate>← Layouts and tables</x-sirius::link>
        <x-sirius::link :href="route('customization.stubs')" wire:navigate>Publish stubs →</x-sirius::link>
    </div>
</x-docs-layout>
