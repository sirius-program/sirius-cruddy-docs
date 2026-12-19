<x-docs-layout title="Layouts and tables" section="customization.layouts-and-tables"
    :navigation="[
        'screens' => 'Choose the interaction',
        'columns' => 'Adjust the table',
        'filters' => 'Filter and select',
        'translate' => 'Translate the interface',
    ]"
>
    <x-header section="Customization" title="Layouts and tables" lead="Customize the list, detail view and forms without changing how the resource is saved." />

    <h2 id="screens" tabindex="-1">Choose the interaction</h2>
    <p>Use <strong>Pages</strong> when users need a shareable detail URL. Use <strong>Dialogs</strong> to edit a resource while keeping the current search and page. The modal opens after the selected data loads.</p>
    <p>Check which fields appear in the table, detail and form. Keep secrets out of visible columns and search. Generated edit forms leave passwords blank.</p>

    <h2 id="columns" tabindex="-1">Adjust the table</h2>
    <p>Tables and details share <code>DisplaysFields</code>. Sirius Utils formats numbers with the active Laravel locale. Numeric identifiers stay ungrouped. Date objects keep their timezone and existing formats. Raw time strings pass through unchanged.</p>
    <p>Currency fields use the locale's region, such as IDR for <code>id_ID</code> or USD for <code>en_US</code>. A language without a region uses <code>sirius-utils.fallback_currency</code> (USD by default). Changing the locale changes the currency label without converting the amount. For a fixed denomination, customize the trait before switching locales.</p>
    <p>These display rules leave form inputs, validation, filters and stored values unchanged.</p>
    <p>Open <code>ResourceTable</code> in the resource's Livewire folder. Its <code>FIELDS</code> metadata describes labels, types, search and sorting. Review the effect on detail views that use the same fields.</p>
    <p>Override <code>columns()</code> or <code>filters()</code> on this class for one resource. To give longer row controls more room, override the width.</p>
    @php
        $example = <<<'EXAMPLE'
            protected function actionsWidth(): string
            {
                return '200px';
            }
            EXAMPLE;
    @endphp
    <x-docs-code language="PHP" :source="$example" />

    <h2 id="filters" tabindex="-1">Filter and select</h2>
    <p>Use start and end filters for dates and times. Boolean filters offer All, Yes and No. <strong>Is Trashed?</strong> starts at No. Select Yes to show only deleted books or clear the filter for All. Reset returns to No.</p>
    <p>Select several eligible books to open the bulk menu. Confirm Delete, Restore or Permanent Delete as available. A completed row action removes that book from the current selection. Permanent deletion cannot be undone.</p>

    <h2 id="translate" tabindex="-1">Translate the interface</h2>
    <p>Edit <code>lang/en/sirius-crud.php</code> or add a translation group such as <code>lang/id/sirius-crud.php</code>. The package preserves existing translations. Add custom field labels and singular and plural resource names to <code>lang/id.json</code>.</p>
    @php
        $example = <<<'EXAMPLE'
            {"book":"buku","books":"buku","Title":"Judul"}
            EXAMPLE;
    @endphp
    <x-docs-code language="JSON" :source="$example" />
    <p>Keep stored enum values unchanged. Laravel supplies validation messages and Sirius UI supplies its table and pagination labels.</p>

    <div class="doc-next">
        <x-sirius::link :href="route('customization.actions-and-policies')" wire:navigate>← Actions and policies</x-sirius::link>
        <x-sirius::link :href="route('customization.shared-traits')" wire:navigate>Shared traits →</x-sirius::link>
    </div>
</x-docs-layout>
