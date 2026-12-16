<x-docs-layout title="Models and tables" section="preparation.models"
    :navigation="[
        'discover' => 'Find your model',
        'table' => 'Choose the table',
        'writes' => 'Prepare for writes',
    ]"
>
    <x-header section="Preparation" title="Models and tables" lead="Decide which Eloquent model, connection and table Cruddy should inspect." />

    <h2 id="discover" tabindex="-1">Find your model</h2>
    <p>This package scans <code>app/Models</code> recursively. Keep namespaces aligned with filenames. A class in <code>app/Models/Catalog/Book.php</code> appears as <code>Catalog\Book</code>. The model must be a concrete Eloquent class that can be constructed without arguments.</p>
    <x-docs-code language="Shell" source="php artisan make:crud --model='Catalog\Book'" />
    <p>Run <code>php artisan make:crud</code> without a model to choose from the list. Publish the <x-sirius::link :href="route('started.installation')" wire:navigate>configuration</x-sirius::link> if your models or enums live outside the default directories.</p>

    <h2 id="table" tabindex="-1">Choose the table</h2>
    <p>The table suggestion comes from <code>getTable()</code>, so Laravel naming conventions and your explicit <code>$table</code> setting both work. This package inspects the selected model's connection. Migrate the table on that connection before running the wizard.</p>
    <p>Changing the resource name changes generated names and paths. It leaves the selected Eloquent model in place. Check the route key, primary key and casts before generating.</p>

    <h2 id="writes" tabindex="-1">Prepare for writes</h2>
    <p>Allow only intended user inputs through the model's mass assignment settings. The wizard still offers guarded columns and flags them in review. A generated action cannot make a guarded attribute writable.</p>
    <p>To enable Restore and Permanent Delete, configure the model with <code>Illuminate\Database\Eloquent\SoftDeletes</code> and migrate its deletion timestamp. Keep system columns out of the form.</p>

    <div class="doc-next">
        <x-sirius::link :href="route('preparation.quick-start')" wire:navigate>← Quick start</x-sirius::link>
        <x-sirius::link :href="route('preparation.database-inspection')" wire:navigate>Database inspection →</x-sirius::link>
    </div>
</x-docs-layout>
