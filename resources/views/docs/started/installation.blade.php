<x-docs-layout title="Installation" section="started.installation"
    :navigation="[
        'requirements' => 'Requirements',
        'install-package' => 'Install the development package',
        'check-application' => 'Check your application',
        'publish-configuration' => 'Publish configuration',
        'asset-setup' => 'Asset setup'
    ]"
>
    <x-header
        section="Getting Started"
        title="Installation"
        lead="Prepare a Laravel application for Livewire CRUD generation.">
    </x-header>

    <p>Try the prerequisite checks in a compatible Laravel application. The wizard can write resource scaffolds after review.</p>

    <h2 id="requirements" tabindex="-1">Requirements</h2>
    <ul>
        <li>PHP 8.3 or newer</li>
        <li>Laravel ^12.61.1 or ^13.12.0</li>
        <li>Livewire 4, Sirius UI ^0.1.4 and Sirius Utils ^2.0</li>
        <li>PHP extensions <code>intl</code>, <code>mbstring</code> and <code>openssl</code></li>
        <li>A configured database connection and an existing models directory</li>
    </ul>

    <h2 id="install-package" tabindex="-1">Install the development package</h2>
    <p>Run these commands from your Laravel application root. Composer installs the latest compatible release of <x-sirius::link href="https://packagist.org/packages/sirius/cruddy">Sirius Cruddy</x-sirius::link> from Packagist.</p>
    @include('partials.code.install-dev-package')
    <p>Laravel discovers the provider automatically. Your application must list both <code>sirius/ui</code> and <code>sirius/utils</code> in <code>require</code>. Cruddy checks both packages before generation. A development-only installation would leave the generated screens without their dependencies after <code>composer install --no-dev</code>.</p>
    <p>For rich text, also run <code>composer require ezyang/htmlpurifier</code>. Resources that generate breadcrumb routes require <code>diglactic/laravel-breadcrumbs</code> in production.</p>

    <h2 id="check-application" tabindex="-1">Check your application</h2>
    @include('partials.code.make-crud-check')
    <p>A successful check returns exit code 0. Invalid paths, missing dependencies, or an unavailable connection return exit code 1 with a diagnostic. The check connects to the default database without querying records. The interactive wizard then inspects the selected model on its own connection.</p>
    <p>Running <code>make:crud</code> without <code>--check</code> opens the interactive resource wizard. Review the planned files, routes, validation, and breadcrumbs. Choose Generate to apply the plan, or Cancel to exit. Use <code>php artisan make:crud --dry-run</code> to preview the same plan without applying it.</p>

    <h2 id="publish-configuration" tabindex="-1">Publish configuration</h2>
    @include('partials.code.publish-config')
    <p>Edit <code>config/sirius-cruddy.php</code>. Paths are relative to the application root. Defaults are <code>app/Models</code>, <code>app/Enums</code>, <code>stubs/sirius-cruddy</code>, and <code>routes/web.php</code>. Enum and stub directories are optional at this stage. Re-publishing preserves your configuration unless you explicitly use <code>--force</code>.</p>

    <p>To customize the generator templates, run <code>php artisan vendor:publish --tag=sirius-cruddy-stubs</code>. Edit the individual templates under <code>stubs/sirius-cruddy</code>. Publishing again preserves existing files unless you pass <code>--force</code>.</p>

    <h2 id="asset-setup" tabindex="-1">Asset setup</h2>
    <p>With Vite, import <code>vendor/sirius/ui/dist/sirius.css</code> into your app CSS and <code>vendor/sirius/ui/dist/sirius.js</code> into your app JavaScript using paths relative to those files. Load Livewire assets once and run your frontend build.</p>

    <div class="doc-next">
        <x-sirius::link :href="route('started.introduction')" wire:navigate>← Introduction</x-sirius::link>
        <x-sirius::link :href="route('started.architecture')" wire:navigate>Architecture →</x-sirius::link>
    </div>
</x-docs-layout>
