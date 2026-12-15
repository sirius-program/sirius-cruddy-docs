<x-docs-layout title="Publish stubs" section="customization.stubs"
    :navigation="[
        'publish' => 'Publish templates',
        'example' => 'Wrap a generated view',
        'preview' => 'Preview the result',
    ]"
>
    <x-header section="Customization" title="Publish stubs" lead="Change what Builder generates for future resources in this application." />

    <h2 id="publish" tabindex="-1">Publish templates</h2>
    <x-docs-code language="Shell" source="php artisan vendor:publish --tag=sirius-builder-stubs" />
    <p>Edit the matching template under <code>stubs/sirius-builder</code>. Configure another directory through <code>sirius-builder.paths.stubs</code>. Publishing fills in missing files. Using <code>--force</code> replaces local edits.</p>

    <h2 id="example" tabindex="-1">Wrap a generated view</h2>
    <p>In <code>view.stub</code>, keep the content placeholder so Builder can insert the generated markup.</p>
    @php
        $example = <<<'EXAMPLE'
            <article class="resource-page">
                %{content}%
            </article>
            EXAMPLE;
    @endphp
    <x-docs-code language="Blade" :source="$example" />
    <p>Preserve required placeholder names and delimiters. Each template has its own contract. Unknown or missing tokens cause a generation error. Treat overrides as trusted application code.</p>

    <h2 id="preview" tabindex="-1">Preview the result</h2>
    <x-docs-code language="Shell" source="php artisan make:crud --import=crud/book.json --dry-run --no-interaction" />
    <p>Review the affected paths. Generate on a working branch, inspect the diff and run the resource tests. Removing an individual override restores the package template on the next generation.</p>
    <p>Shared files such as <code>App\Traits\DisplaysFields</code> are preserved. To adopt a newer default, compare the published <code>displays-fields.stub</code> with the existing trait and merge the changes you want.</p>

    <div class="doc-next">
        <x-sirius::link :href="route('customization.shared-traits')" wire:navigate>← Shared traits</x-sirius::link>
        <x-sirius::link :href="route('verification.testing')" wire:navigate>Pest tests →</x-sirius::link>
    </div>
</x-docs-layout>
