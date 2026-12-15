<x-docs-layout title="Pest tests" section="verification.testing"
    :navigation="[
        'setup' => 'Prepare the suite',
        'fixtures' => 'Adapt the fixtures',
        'feature' => 'Run feature tests',
        'browser' => 'Run browser tests',
    ]"
>
    <x-header section="Verification" title="Pest tests" lead="Run the generated Pest tests against an isolated application database." />

    <h2 id="setup" tabindex="-1">Prepare the suite</h2>
    <p>Use a disposable test database on every connection your resource uses. Apply migrations, load the generated routes and bind your Laravel test case to the test directories in <code>tests/Pest.php</code>.</p>
    <p>The default namespace is <code>Crud</code>. Change <code>sirius-builder.tests.namespace</code> before generation to use a different folder. Nested resource names add a matching subdirectory.</p>

    <h2 id="fixtures" tabindex="-1">Adapt the fixtures</h2>
    <p>In <code>beforeEach</code>, tailor <code>crudInput</code> to your validation rules and permitted related records. Update <code>crudFixture</code> for tenant context, required attributes and relationships. The fixture uses the model factory when available and falls back to sample attributes when it is missing.</p>
    <p>Use a test actor that satisfies your middleware. When you implement a scaffolded policy, adapt the initial denial example to cover the actual access rules.</p>

    <h2 id="feature" tabindex="-1">Run feature tests</h2>
    <x-docs-code language="Shell" source="php vendor/bin/pest tests/Feature/Crud/BookTest.php" />
    <p>Check valid submissions, invalid fields and denied operations. For soft deletes, verify active and deleted states and confirm that a failed bulk action leaves the selection unchanged in the database.</p>

    <h2 id="browser" tabindex="-1">Run browser tests</h2>
    <p>Choose browser tests in the wizard. Install a compatible Pest browser plugin, Playwright and Chromium. Load Livewire and Sirius UI in the application layout and build the assets before running the suite.</p>
    @php
        $example = <<<'EXAMPLE'
            npm run build
            php vendor/bin/pest tests/Browser/Crud/BookTest.php
            EXAMPLE;
    @endphp
    <x-docs-code language="Shell" :source="$example" />

    <div class="doc-next">
        <x-sirius::link :href="route('customization.stubs')" wire:navigate>← Publish stubs</x-sirius::link>
        <x-sirius::link :href="route('verification.deployment')" wire:navigate>Deployment →</x-sirius::link>
    </div>
</x-docs-layout>
