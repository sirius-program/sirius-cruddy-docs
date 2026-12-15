<x-docs-layout title="Actions and policies" section="customization.actions-and-policies"
    :navigation="[
        'access' => 'Grant access',
        'writes' => 'Customize a write',
        'bulk' => 'Protect bulk changes',
    ]"
>
    <x-header section="Customization" title="Actions and policies" lead="Give the right users access to each operation and keep writes inside application actions." />

    <h2 id="access" tabindex="-1">Grant access</h2>
    <p>Generated routes use <code>auth</code> by default. A scaffolded policy initially denies access. Start with <code>viewAny</code> for the Index and <code>view</code> for individual books. Then implement only the write abilities users should have.</p>
    <p>For example, if your application already defines a <code>manage-library</code> ability, a Book policy can delegate creation to it.</p>
    @php
        $example = <<<'EXAMPLE'
            public function create(User $user): bool
            {
                return $user->can('manage-library');
            }
            EXAMPLE;
    @endphp
    <x-docs-code language="PHP" :source="$example" />
    <p>Scope the table query to the books the user may discover. Enforce ownership in the policy for each row, including deleted books. Test an unauthorized user as well as an authorized one.</p>

    <h2 id="writes" tabindex="-1">Customize a write</h2>
    <p>The Livewire form validates input and calls the action's <code>handle()</code> method. Open <code>app/Actions/Book/CreateAction.php</code> to change which values are persisted. Preserve authorization, validation and the database transaction when adding business logic.</p>
    <p>Keep the input mapping explicit. If an Eloquent event cancels a save, delete or restore, the operation must fail without sending success feedback.</p>

    <h2 id="bulk" tabindex="-1">Protect bulk changes</h2>
    <p>Bulk actions resolve selected keys together and check each book's policy and deletion state. Individual Eloquent operations preserve lifecycle events. If one operation fails, the transaction rolls back the selection.</p>
    <p>Use the generated action for writes from another component so the same checks run there. Hiding a button alone cannot protect an operation.</p>

    <div class="doc-next">
        <x-sirius::link :href="route('generation.files-and-routes')" wire:navigate>← Files and routes</x-sirius::link>
        <x-sirius::link :href="route('customization.layouts-and-tables')" wire:navigate>Layouts and tables →</x-sirius::link>
    </div>
</x-docs-layout>
