<x-docs-layout title="Import and export" section="generation.saved-configurations"
    :navigation="[
        'export' => 'Save the answers',
        'import' => 'Preview and apply',
        'changes' => 'Handle drift and conflicts',
    ]"
>
    <x-header section="Generation" title="Import and export" lead="Keep reviewed wizard answers in JSON and replay them against the same schema." />

    <h2 id="export" tabindex="-1">Save the answers</h2>
    <x-docs-code language="Shell" source="php artisan make:crud --model=Book --export=crud/book.json" />
    <p>The versioned file records selected fields, validation, layout, operations, access settings and route decisions. Check <code>resources/crud-v1.schema.json</code> in the package for the format. Keep secrets out of labels, endpoints and custom rules.</p>

    <h2 id="import" tabindex="-1">Preview and apply</h2>
    <p>Install development dependencies and apply the same migrations in the target application. Use a trusted file and omit <code>--model</code> because the import already identifies the model.</p>
    @php
        $example = <<<'EXAMPLE'
            php artisan make:crud --import=crud/book.json --dry-run --no-interaction
            php artisan make:crud --import=crud/book.json --no-interaction
            EXAMPLE;
    @endphp
    <x-docs-code language="Shell" :source="$example" />
    <p>Run the preview first. Apply the second command only after reviewing the plan. Without <code>--no-interaction</code> the import asks for confirmation.</p>

    <h2 id="changes" tabindex="-1">Handle drift and conflicts</h2>
    <p>The fingerprint covers schema metadata and relevant model and this package settings. When it changes, inspect the model again and export a fresh plan. Editing the fingerprint hides the difference you need to review.</p>
    <p>Each differing output file needs explicit approval. After reviewing the diff, pass one exact path per conflict. Remove the option when the file no longer conflicts.</p>
    <x-docs-code language="Shell" source="php artisan make:crud --import=crud/book.json --no-interaction --overwrite=app/Actions/Book/CreateAction.php" />

    <div class="doc-next">
        <x-sirius::link :href="route('generation.fields')" wire:navigate>← Fields and validation</x-sirius::link>
        <x-sirius::link :href="route('generation.files-and-routes')" wire:navigate>Files and routes →</x-sirius::link>
    </div>
</x-docs-layout>
