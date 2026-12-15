<x-docs-layout title="AI Agent Skill" section="started.ai-agent-skill"
    :navigation="[
        'install' => 'Install the skill',
        'prompt' => 'Ask for a resource',
        'workflow' => 'Review what the agent does',
        'update' => 'Update the skill',
    ]"
>
    <x-header section="Getting Started" title="AI Agent Skill" lead="Give Codex or Claude Code a repeatable way to generate a resource before tailoring it to your application." />

    <h2 id="install" tabindex="-1">Install the skill</h2>
    <p>Install Builder in your Laravel project first. From the application root, preview the files for Codex and then install them.</p>
    @php
        $example = <<<'EXAMPLE'
            php artisan sirius-builder:skills:install --agent=codex --dry-run
            php artisan sirius-builder:skills:install --agent=codex
            EXAMPLE;
    @endphp
    <x-docs-code language="Shell" :source="$example" />
    <p>For Claude Code, use its own target.</p>
    <x-docs-code language="Shell" source="php artisan sirius-builder:skills:install --agent=claude-code" />
    <p>If Laravel Boost already manages your project skills, run <code>php artisan boost:install --skills</code> and select the Builder skill. Use one installer per copy.</p>

    <h2 id="prompt" tabindex="-1">Ask for a resource</h2>
    <p>Open the application in your agent and invoke <code>sirius-laravel-builder-development</code>. Include the model, layout, permissions and any behavior beyond the generated screens.</p>
    @php
        $example = <<<'EXAMPLE'
            $sirius-laravel-builder-development
            Build a Book CRUD with dialogs and soft deletes.
            Only librarians may edit books. Add a Books link to the sidebar
            and test that a reader cannot delete a book.
            EXAMPLE;
    @endphp
    <x-docs-code language="Prompt" :source="$example" />

    <h2 id="workflow" tabindex="-1">Review what the agent does</h2>
    <p>For a new resource the skill directs the agent to prepare the model and migrated table, then inspect the schema. The agent can edit existing resources directly.</p>
    @php
        $example = <<<'EXAMPLE'
            php artisan make:crud --check
            php artisan sirius-builder:inspect --model=Book --json
            EXAMPLE;
    @endphp
    <x-docs-code language="Shell" :source="$example" />
    <p>The agent writes a temporary configuration using your request and Builder defaults. It previews the plan and runs the same import without <code>--dry-run</code>. The filename below is an example.</p>
    @php
        $example = <<<'EXAMPLE'
            php artisan make:crud --import=crud/.temporary/book-a71f492b.json --dry-run --no-interaction
            php artisan make:crud --import=crud/.temporary/book-a71f492b.json --no-interaction
            EXAMPLE;
    @endphp
    <x-docs-code language="Shell" :source="$example" />
    <p>Review conflicts before approving any overwrites. After successful generation the agent removes its unchanged temporary JSON unless you ask to keep it. A failed run retains the file for recovery. The agent then implements the remaining changes, including navigation, permissions and tests outside the generated files.</p>

    <h2 id="update" tabindex="-1">Update the skill</h2>
    <p>After upgrading Builder, repeat the standalone preview and install. Keep <code>.sirius-builder-skill.json</code> with the skill. Review local changes and backups before replacing customized instructions. For a Boost installation, use <code>php artisan boost:update</code>.</p>

    <div class="doc-next">
        <x-sirius::link :href="route('started.architecture')" wire:navigate>← Architecture</x-sirius::link>
        <x-sirius::link :href="route('started.license')" wire:navigate>License →</x-sirius::link>
    </div>
</x-docs-layout>
