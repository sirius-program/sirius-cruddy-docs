<x-docs-layout title="Fields and validation" section="generation.fields"
    :navigation="[
        'defaults' => 'Choose controls',
        'rules' => 'Edit validation',
        'options' => 'Provide select options',
        'special' => 'Check special fields',
    ]"
>
    <x-header section="Generation" title="Fields and validation" lead="Map database columns to Sirius UI controls and decide what Livewire should validate." />

    <h2 id="defaults" tabindex="-1">Choose controls</h2>
    <p>The wizard initially excludes <code>id</code>, names ending in <code>_at</code> and timestamp columns. Review each suggestion, including any mass assignment warning.</p>
    <div class="cruddy-guide-table">
        <table>
            <thead><tr><th>Column or choice</th><th>Suggested controls</th><th>Check before saving</th></tr></thead>
            <tbody>
                <tr><td>String or varchar</td><td>Text, Email, Password, URL or Phone</td><td>Length and accepted format</td></tr>
                <tr><td>Foreign key ending in <code>_id</code></td><td>Select, Number or Text</td><td>Related options and access</td></tr>
                <tr><td>Integer or decimal</td><td>Number or Currency</td><td>Range, scale and precision</td></tr>
                <tr><td>Boolean</td><td>Checkbox, Switch or Yes/No Radio</td><td>True and false values</td></tr>
                <tr><td>Text</td><td>Textarea or Richtext</td><td>HTML sanitization for rich text</td></tr>
                <tr><td>Date, time or timestamp</td><td>Datetime Picker</td><td>Format and application timezone</td></tr>
                <tr><td>Enum</td><td>Select or Radio</td><td>Matching enum cases in <code>app/Enums</code></td></tr>
            </tbody>
        </table>
    </div>

    <h2 id="rules" tabindex="-1">Edit validation</h2>
    <p>Separate Laravel rules with a pipe. For a required title limited to 120 characters, use the following combined rules.</p>
    <x-docs-code language="Validation" source="required|string|max:120" />
    <p>Nullable columns accept <code>null</code>. A non-nullable column with a database default can use <code>sometimes|required</code> to allow omission. Review the shared, Create and Update rules separately. The package retains structured constraints such as uniqueness and foreign keys.</p>
    <p>Livewire uses Laravel validation translations. Required inputs carry a visible asterisk. For passwords, customize the default <strong>Confirm {label}</strong> and leave the Update password blank to keep the current value.</p>

    <h2 id="options" tabindex="-1">Provide select options</h2>
    <p>Select a compatible PHP enum for local options. For a remote Select, enter a same-origin endpoint or leave it blank and implement it later. Handle search via <code>q</code> and resolve saved choices via <code>values[]</code>. Scope both requests to the current user.</p>
    @php
        $example = <<<'EXAMPLE'
            {"options":[{"value":"2","label":"Fiction"}],"hasMore":false}
            EXAMPLE;
    @endphp
    <x-docs-code language="JSON" :source="$example" />

    <h2 id="special" tabindex="-1">Check special fields</h2>
    <p>Install <code>ezyang/htmlpurifier</code> for Richtext. Configure the allowed phone countries in Sirius UI. Use decimal strings for currency to preserve precision. Test dates using the timezone your users edit in.</p>

    <div class="doc-next">
        <x-sirius::link :href="route('generation.make-crud')" wire:navigate>← CRUD wizard</x-sirius::link>
        <x-sirius::link :href="route('generation.saved-configurations')" wire:navigate>Import and export →</x-sirius::link>
    </div>
</x-docs-layout>
