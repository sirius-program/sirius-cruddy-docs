@props(['title', 'section', 'navigation' => []])
<!DOCTYPE html>
<html lang="en" class="sir-scrollbar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sirius Cruddy: action-based Livewire CRUD scaffolding, powered by Sirius UI. Explore the package, its architecture, and development progress.">
    <title>{{ $title }} - Sirius Cruddy</title>
    <script>
        (() => {
            let preference = null;
            try { preference = localStorage.getItem('sirius-cruddy-theme'); } catch {}
            const dark = preference === 'dark' || (preference !== 'light' && matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', dark);
            document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
        })();
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="cruddy-docs-shell">
    <x-sirius::link href="#main" class="skip-link">Skip to content</x-sirius::link>
    <aside class="cruddy-docs-sidebar" aria-label="Documentation sidebar">
        <div class="cruddy-docs-brand"><x-documentation-brand /></div>
        <div class="cruddy-docs-scroll"><x-documentation-navigation :section="$section" /></div>
    </aside>
    <div class="cruddy-docs-workspace">
        <header class="cruddy-docs-header">
            <div class="cruddy-docs-heading">
                <x-sirius::button variant="ghost" icon="heroicon-o-bars-3" class="cruddy-docs-mobile-toggle" data-sir-dialog-open="docs-navigation" aria-controls="docs-navigation" aria-label="Open navigation" />
                <div>
                    <p class="cruddy-docs-title">{{ $title }}</p>
                    {{ \Diglactic\Breadcrumbs\Breadcrumbs::view('partials.breadcrumbs', $section) }}
                </div>
            </div>
            <div class="flex items-center gap-1 sm:gap-3">
                <livewire:documentation-search />
                <x-sirius::button variant="ghost" size="sm" data-theme-toggle disabled aria-label="Toggle color theme" aria-pressed="false" icon="heroicon-o-sun" />
            </div>
        </header>
        <main id="main" class="cruddy-docs-main" tabindex="-1">
            <div id="docs-top" class="cruddy-docs-container" tabindex="-1">
                <div @class(['cruddy-docs-article-grid' => count($navigation) > 0])>
                    <article class="docs-content [&>.doc-next]:flex-row! [&>.doc-next]:justify-between [&>.doc-next]:mt-10">{{ $slot }}</article>
                    @if(count($navigation) > 0)
                        <aside class="cruddy-docs-page-navigation">
                            <x-documentation-toc :title="$title" :navigation="$navigation" />
                        </aside>
                    @endif
                </div>
                <x-sirius::separator class="cruddy-docs-separator" />
                <footer class="cruddy-docs-footer">
                    <span>Sirius Cruddy <span class="footer-dot">/</span> Built with <x-sirius::link href="https://github.com/sirius-program/sirius-ui">Sirius UI</x-sirius::link><span class="footer-dot">/</span>Developed with ❤️ by <x-sirius::link href="https://fathulhusnan.com/">Fathul Husnan</x-sirius::link></span>
                    <x-sirius::link href="#docs-top">Back to top</x-sirius::link></footer>
            </div>
        </main>
    </div>
    <x-sirius::slideover id="docs-navigation" side="left" size="sm" class="cruddy-docs-mobile-navigation" header-class="cruddy-docs-mobile-header" body-class="cruddy-docs-mobile-body">
        <x-slot:header><x-documentation-brand /></x-slot:header>
        <x-slot:body><x-documentation-navigation :section="$section" /></x-slot:body>
    </x-sirius::slideover>
    @livewireScripts
</body>
</html>
