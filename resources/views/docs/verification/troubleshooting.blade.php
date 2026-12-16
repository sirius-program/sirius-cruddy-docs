<x-docs-layout title="Troubleshooting" section="verification.troubleshooting"
    :navigation="[
        'discovery' => 'Missing model or table',
        'forbidden' => 'Forbidden after generation',
        'inputs' => 'Missing values or invalid fields',
        'conflicts' => 'Conflicts on regeneration',
    ]"
>
    <x-header section="Verification" title="Troubleshooting" lead="Identify the failing step before changing a model, template or generated file." />

    <h2 id="discovery" tabindex="-1">Missing model or table</h2>
    @php
        $example = <<<'EXAMPLE'
            php artisan make:crud --check
            php artisan sirius-cruddy:inspect --model=Book
            EXAMPLE;
    @endphp
    <x-docs-code language="Shell" :source="$example" />
    <p>Check the class namespace, discovery path and autoloading. Verify the model's own connection and table name, then confirm that migrations have run on that database.</p>

    <h2 id="forbidden" tabindex="-1">Forbidden after generation</h2>
    <p>Check the active guard and authenticated user. A new policy denies access initially. Verify <code>viewAny</code> and <code>view</code> before testing individual write permissions.</p>

    <h2 id="inputs" tabindex="-1">Missing values or invalid fields</h2>
    <p>Check mass assignment, casts, required relationships and the submitted format. For an empty Select, check its search and selected-value responses. For failing fixtures, adjust <code>crudInput</code> and <code>crudFixture</code> in the generated test.</p>

    <h2 id="conflicts" tabindex="-1">Conflicts on regeneration</h2>
    <p>Use <code>--dry-run</code> to inspect conflicts. Clear stale route caches, compare managed blocks with version control and choose distinct route names. Export a new configuration after schema changes.</p>

    <div class="doc-next">
        <x-sirius::link :href="route('verification.deployment')" wire:navigate>← Deployment</x-sirius::link>
    </div>
</x-docs-layout>
