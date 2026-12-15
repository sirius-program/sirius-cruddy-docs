<x-docs-layout title="Quick start" section="preparation.quick-start"
    :navigation="[
        'prepare' => 'Prepare a book',
        'generate' => 'Generate the catalog',
        'open' => 'Open the Index',
        'demos' => 'Compare the live demos',
    ]"
>
    <x-header section="Preparation" title="Quick start" lead="Build a book catalog from a single required title and try both layouts in the live demos." />

    <h2 id="prepare" tabindex="-1">Prepare a book</h2>
    <p>Complete <x-sirius::link :href="route('started.installation')" wire:navigate>Installation</x-sirius::link> in a development application. If you already have a migrated model, substitute its name for <code>Book</code> throughout the guide. Otherwise create a model and migration.</p>
    <x-docs-code language="Shell" source="php artisan make:model Book -m" />
    <p>In the new migration, add this line to the <code>books</code> table between the ID and timestamps.</p>
    @php
        $example = <<<'EXAMPLE'
            $table->string('title');
            EXAMPLE;
    @endphp
    <x-docs-code language="PHP" :source="$example" />
    <p>Allow the model to accept the title when creating or updating a book. Add this property to <code>app/Models/Book.php</code>.</p>
    @php
        $example = <<<'EXAMPLE'
            protected $fillable = ['title'];
            EXAMPLE;
    @endphp
    <x-docs-code language="PHP" :source="$example" />
    <p>Review pending migrations and confirm the connection points at your development database.</p>
    @php
        $example = <<<'EXAMPLE'
            php artisan migrate
            php artisan make:crud --check
            EXAMPLE;
    @endphp
    <x-docs-code language="Shell" :source="$example" />

    <h2 id="generate" tabindex="-1">Generate the catalog</h2>
    <x-docs-code language="Shell" source="php artisan make:crud --model=Book --export=crud/book.json" />
    <p>Accept <code>Book</code> and <code>books</code>. Include <strong>Title</strong> as text. Keep the suggested validation and leave the key and timestamps out. Pick Pages, enable Create, Update and Delete, and request a policy if you need one.</p>
    <p>Check the Index URL and files in the review. Choose <strong>Generate</strong> to write them and save the answers to <code>crud/book.json</code>.</p>

    <h2 id="open" tabindex="-1">Open the Index</h2>
    <p>Configure <x-sirius::link :href="route('customization.actions-and-policies')" wire:navigate>policy permissions</x-sirius::link> for your test user. Sign in and open the reviewed Index URL. Create a book titled <em>Field Notes</em>, view it, edit the title and confirm the change in the list.</p>
    <p>Adapt the <x-sirius::link :href="route('verification.testing')" wire:navigate>Pest fixtures</x-sirius::link> to your application, then run the generated feature test.</p>
    <x-docs-code language="Shell" source="php vendor/bin/pest tests/Feature/Crud/BookTest.php" />

    <h2 id="demos" tabindex="-1">Compare the live demos</h2>
    <p>Open the <x-sirius::link :href="route('demo.pages.index')" wire:navigate>Pages demo</x-sirius::link> and add a title. Switch to the <x-sirius::link :href="route('demo.dialogs.index')" wire:navigate>Dialogs demo</x-sirius::link> in the same browser and edit it without leaving the list. Both demos use one library per session.</p>
    <p>Delete the book and filter by <strong>Is Trashed? → Yes</strong> to restore it. Choose <strong>Reset demo library</strong> to restore the two initial books in both layouts.</p>

    <div class="doc-next">
        <x-sirius::link :href="route('started.changelog')" wire:navigate>← Changelog</x-sirius::link>
        <x-sirius::link :href="route('preparation.models')" wire:navigate>Models and tables →</x-sirius::link>
    </div>
</x-docs-layout>
