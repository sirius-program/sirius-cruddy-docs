<x-docs-layout title="Database inspection" section="preparation.database-inspection"
    :navigation="[
        'check' => 'Check the connection',
        'metadata' => 'Read the inspection',
        'differences' => 'Review database differences',
    ]"
>
    <x-header section="Preparation" title="Database inspection" lead="Check the schema and suggested inputs before opening the interactive wizard." />

    <h2 id="check" tabindex="-1">Check the connection</h2>
    @php
        $example = <<<'EXAMPLE'
            php artisan make:crud --check
            php artisan sirius-builder:inspect --model=Book
            EXAMPLE;
    @endphp
    <x-docs-code language="Shell" :source="$example" />
    <p>The first command checks application prerequisites and the default connection. The second inspects Book on its own connection. A successful prerequisite check alone cannot confirm that the books table exists there.</p>

    <h2 id="metadata" tabindex="-1">Read the inspection</h2>
    <p>Compare the discovered columns with the last applied migration. Check nullability, defaults, lengths, indexes, foreign keys and soft deletes. Inspection reads metadata without modifying schema or records.</p>
    <x-docs-code language="Shell" source="php artisan sirius-builder:inspect --model=Book --json" />
    <p>Use the JSON report for automation. It describes decisions, available field types, the schema fingerprint and breadcrumb targets. A saved wizard configuration has a separate format. Use <x-sirius::link :href="route('generation.saved-configurations')" wire:navigate>export</x-sirius::link> to create one.</p>

    <h2 id="differences" tabindex="-1">Review database differences</h2>
    <p>SQLite, MySQL, MariaDB and PostgreSQL expose different type and index metadata. A partial or expression index may apply to only some values. Verify uniqueness against the actual constraint. For a composite key, confirm which fields must be unique together.</p>
    <p>Review dates, decimal precision and enum values against model casts. If a database type cannot be mapped safely, leave it out and add an application-specific input and validation after generation.</p>

    <div class="doc-next">
        <x-sirius::link :href="route('preparation.models')" wire:navigate>← Models and tables</x-sirius::link>
        <x-sirius::link :href="route('generation.make-crud')" wire:navigate>CRUD wizard →</x-sirius::link>
    </div>
</x-docs-layout>
