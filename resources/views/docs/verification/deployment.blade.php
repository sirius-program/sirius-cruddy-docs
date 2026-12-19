<x-docs-layout title="Deployment" section="verification.deployment"
    :navigation="[
        'review' => 'Review the change set',
        'dependencies' => 'Keep runtime dependencies',
        'upgrade' => 'Upgrade existing resources',
    ]"
>
    <x-header section="Verification" title="Deployment" lead="Ship generated application code and keep the generator in development." />

    <h2 id="review" tabindex="-1">Review the change set</h2>
    <p>Check actions, policies, translations, routes, shared traits and Blade views into source control with the resource. Include any application migrations it depends on. Review the generated permissions and run the feature and browser tests before release.</p>

    <h2 id="dependencies" tabindex="-1">Keep runtime dependencies</h2>
    <p>Keep Livewire, Sirius UI and Sirius Utils available in production. Include <code>diglactic/laravel-breadcrumbs</code> when using breadcrumb trails and <code>ezyang/htmlpurifier</code> when using Richtext. Leave Sirius Cruddy in <code>require-dev</code>.</p>
    <p>In a clean deployment build, install production dependencies and verify the registered routes.</p>
    @php
        $example = <<<'EXAMPLE'
            composer install --no-dev --optimize-autoloader
            php artisan route:list
            EXAMPLE;
    @endphp
    <x-docs-code language="Shell" :source="$example" />
    <p>Build the frontend assets and open the resource as an authorized user in staging. Check a denied action and a successful save. Ensure custom code has no dependency on Cruddy at runtime.</p>

    <h2 id="upgrade" tabindex="-1">Upgrade existing resources</h2>
    <p>To adopt locale-aware formatting, install both runtime packages first. Compare <code>vendor/sirius/cruddy/stubs/displays-fields.stub</code> with <code>app/Traits/DisplaysFields.php</code> and any published copy in <code>stubs/sirius-cruddy</code>. Merge your changes manually. Cruddy preserves existing copies.</p>
    <p>Review older <code>ResourceTable::FIELDS</code> entries. Set <code>'identifier' =&gt; true</code> for numeric keys and supply the database scale for currency fields, including zero for integer amounts.</p>
    <p>After upgrading in development, compare published stubs, shared traits and translations against the new defaults. Preview saved configurations on the current schema, review the diff and rerun tests. Keep a previous application build available for rollback.</p>

    <div class="doc-next">
        <x-sirius::link :href="route('verification.testing')" wire:navigate>← Pest tests</x-sirius::link>
        <x-sirius::link :href="route('verification.troubleshooting')" wire:navigate>Troubleshooting →</x-sirius::link>
    </div>
</x-docs-layout>
